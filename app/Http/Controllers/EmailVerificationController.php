<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class EmailVerificationController extends Controller
{
    private const OTP_TTL_MINUTES = 5;
    private const OTP_MAX_ATTEMPTS = 5;
    private const RESEND_COOLDOWN_SECONDS = 60;
    private const MAX_SENDS_PER_TEN_MINUTES = 5;

    /**
     * Validate registration details and send an email verification OTP.
     * The merchant account is NOT created until the OTP is verified.
     */
    public function send(Request $request)
    {
        abort_unless(config('auth.allow_registration', false), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'business_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $email = Str::lower(trim($data['email']));

        // Keep the password encrypted in the session while OTP verification is pending.
        // It is decrypted only when the account is created after successful verification.
        $pending = [
            'name' => trim($data['name']),
            'business_name' => trim($data['business_name']),
            'email' => $email,
            'phone' => isset($data['phone']) && trim($data['phone']) !== ''
                ? trim($data['phone'])
                : null,
            'password_encrypted' => Crypt::encryptString($data['password']),
        ];

        $request->session()->put('pending_registration', $pending);
        $request->session()->regenerate();

        return $this->sendOtp($request, $pending);
    }

    /** Show the OTP entry screen. */
    public function show(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!is_array($pending) || empty($pending['email'])) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Please enter your registration details first.']);
        }

        return view('auth.verify-email', [
            'maskedEmail' => $this->maskEmail($pending['email']),
        ]);
    }

    /** Verify the submitted six-digit OTP and create the merchant account. */
    public function verify(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!is_array($pending) || empty($pending['email']) || empty($pending['password_encrypted'])) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Your registration session has expired. Please register again.']);
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $otpKey = $this->otpCacheKey($request, $pending['email']);
        $record = Cache::get($otpKey);

        if (!is_array($record) || empty($record['hash']) || empty($record['expires_at'])) {
            return back()->withErrors([
                'otp' => 'Your verification code has expired. Please request a new code.',
            ]);
        }

        if ((int) $record['expires_at'] <= now()->timestamp) {
            Cache::forget($otpKey);

            return back()->withErrors([
                'otp' => 'Your verification code has expired. Please request a new code.',
            ]);
        }

        if (!Hash::check($validated['otp'], $record['hash'])) {
            $record['attempts'] = (int) ($record['attempts'] ?? 0) + 1;

            if ($record['attempts'] >= self::OTP_MAX_ATTEMPTS) {
                Cache::forget($otpKey);

                return back()->withErrors([
                    'otp' => 'Too many incorrect codes. Please request a new verification code.',
                ]);
            }

            $remainingSeconds = max(1, (int) $record['expires_at'] - now()->timestamp);
            Cache::put($otpKey, $record, now()->addSeconds($remainingSeconds));

            return back()->withErrors([
                'otp' => 'The verification code is incorrect. Please try again.',
            ])->onlyInput('otp');
        }

        // Recheck uniqueness in case another registration used this email meanwhile.
        if (User::where('email', $pending['email'])->exists()) {
            $this->clearPendingRegistration($request, $pending['email']);

            return redirect()->route('register')->withErrors([
                'email' => 'An account with this email address already exists. Please log in.',
            ]);
        }

        try {
            $plainPassword = Crypt::decryptString($pending['password_encrypted']);

            $user = DB::transaction(function () use ($pending, $plainPassword) {
                $user = User::create([
                    'name' => $pending['name'],
                    'business_name' => $pending['business_name'],
                    'email' => $pending['email'],
                    'phone' => $pending['phone'],
                    'password' => $plainPassword,
                    'role' => 'merchant',
                ]);

                // Mark verified when this project has the standard Laravel column.
                if (Schema::hasColumn('users', 'email_verified_at')) {
                    $user->email_verified_at = now();
                    $user->save();
                }

                $user->regenerateApiCredentials();

                return $user;
            });
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'otp' => 'We could not complete your registration. Please try again.',
            ]);
        }

        $this->clearPendingRegistration($request, $pending['email']);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('accounts.create')->with(
            'status',
            'Your email has been verified. Welcome! Add your first UPI account to start accepting payments.'
        );
    }

    /** Resend a fresh OTP to the pending registration email. */
    public function resend(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!is_array($pending) || empty($pending['email'])) {
            return redirect()->route('register')->withErrors([
                'email' => 'Your registration session has expired. Please register again.',
            ]);
        }

        return $this->sendOtp($request, $pending);
    }

    /** Send email and apply per-email/IP and per-session resend limits. */
    private function sendOtp(Request $request, array $pending)
    {
        $email = $pending['email'];
        $emailIpKey = 'registration-otp-send:' . hash('sha256', $email . '|' . $request->ip());
        $cooldownKey = 'registration-otp-cooldown:' . hash('sha256', $request->session()->getId());

        if (RateLimiter::tooManyAttempts($emailIpKey, self::MAX_SENDS_PER_TEN_MINUTES)) {
            return back()->withErrors([
                'email' => 'Too many verification emails requested. Please try again later.',
            ]);
        }

        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            $seconds = RateLimiter::availableIn($cooldownKey);

            return back()->withErrors([
                'email' => 'Please wait ' . $seconds . ' seconds before requesting another code.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(self::OTP_TTL_MINUTES);

        $appName = (string) config('app.name', 'Grow97 UPI Gateway');

        $message = "Hello {$pending['name']},\n\n"
            . "Your {$appName} email verification code is: {$otp}\n\n"
            . "This code expires in " . self::OTP_TTL_MINUTES . " minutes.\n"
            . "Do not share this code with anyone. Grow97 support will never ask you for it.\n\n"
            . "If you did not start this registration, you can ignore this email.\n\n"
            . "Regards,\n{$appName}";

        try {
            $mailer = config('mail.default');
            if (in_array(config("mail.mailers.{$mailer}.transport"), ['log', 'array'], true)) {
                throw new \RuntimeException('Registration requires a delivery mailer.');
            }

            $sent = Mail::raw($message, function ($mail) use ($email, $appName) {
                $mail->to($email)->subject('Verify your email address - ' . $appName);
            });
            if ($sent === null) {
                throw new \RuntimeException('Registration email dispatch was cancelled.');
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'email' => 'We could not send the verification email. Please check mail settings and try again.',
            ])->withInput($request->except(['password', 'password_confirmation', 'otp']));
        }

        // Preserve the previous code and its attempt count if a resend fails.
        Cache::put(
            $this->otpCacheKey($request, $email),
            [
                'hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => $expiresAt->timestamp,
            ],
            $expiresAt
        );

        RateLimiter::hit($emailIpKey, 600);
        RateLimiter::hit($cooldownKey, self::RESEND_COOLDOWN_SECONDS);

        return redirect()->route('register.verify-email')->with(
            'status',
            'A 6-digit verification code has been sent to your email address.'
        );
    }

    private function otpCacheKey(Request $request, string $email): string
    {
        return 'registration-email-otp:' . hash(
            'sha256',
            $request->session()->getId() . '|' . $email
        );
    }

    private function clearPendingRegistration(Request $request, string $email): void
    {
        Cache::forget($this->otpCacheKey($request, $email));
        $request->session()->forget('pending_registration');
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);

        if (count($parts) !== 2) {
            return $email;
        }

        $name = $parts[0];
        $visible = mb_substr($name, 0, 1);

        return $visible . str_repeat('*', max(3, mb_strlen($name) - 1)) . '@' . $parts[1];
    }
}

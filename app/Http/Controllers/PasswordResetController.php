<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /** Display the forgot-password form. */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /** Send a password reset link to the supplied email address. */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->withErrors(['email' => 'Unable to send the reset link right now. Please try again later.'])
                ->withInput($request->only('email'));
        }

        // Use the same response for unknown email addresses to avoid account enumeration.
        if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER) {
            return back()
                ->with('status', 'If an account exists for that email address, a password reset link has been sent. Please check your inbox and spam folder.')
                ->withInput($request->only('email'));
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withErrors(['email' => 'A reset link was requested recently. Please wait a moment before trying again.'])
                ->withInput($request->only('email'));
        }

        return back()
            ->withErrors(['email' => 'Unable to send the reset link right now. Please try again later.'])
            ->withInput($request->only('email'));
    }

    /** Display the new-password form. */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => is_string($request->query('email')) ? $request->query('email') : '',
        ]);
    }

    /** Validate the reset token and save the new password. */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'confirmed', 'string', 'min:10'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Your password has been reset successfully. You can now log in with your new password.');
        }

        $message = match ($status) {
            Password::INVALID_USER => 'We could not find an account with that email address.',
            Password::INVALID_TOKEN => 'This password reset link is invalid or has expired. Please request a new link.',
            Password::RESET_THROTTLED => 'Please wait a moment before trying another reset link.',
            default => 'Unable to reset the password. Please request a new reset link and try again.',
        };

        return back()
            ->withErrors(['email' => $message])
            ->withInput($request->only('email'));
    }
}

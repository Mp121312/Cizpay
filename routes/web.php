<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TransactionDebuggerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ConfirmPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MobileDeviceController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentAccountController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\SandboxCheckoutController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Middleware\RedirectIfInstalled;
use App\Support\DeploymentUrl;
use App\Support\InstallationManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

// Public diagnostic metadata only; POST proves a session-bound CSRF round trip.
Route::get('/__upi_deployment_check', function (Request $request, InstallationManager $installer) {
    $probe = bin2hex(random_bytes(16));
    $diagnosticToken = bin2hex(random_bytes(16));

    $request->session()->put('deployment.probe', $probe);
    $request->session()->put('deployment.diagnostic', $diagnosticToken);

    $isInstalled = $installer->isInstalled();

    $basePath = $isInstalled
        ? rtrim((string) parse_url(config('app.url'), PHP_URL_PATH), '/')
        : DeploymentUrl::basePath($request->server->all());

    return response()->json([
        'application' => 'upi-gateway',
        'routing' => true,
        'runtime' => 'laravel',
        'base_path' => $basePath,
        'cookie_path' => config('session.path'),
        'csrf_token' => csrf_token(),
        'probe' => $probe,
        'diagnostic_token' => $diagnosticToken,
        'secure' => $request->isSecure(),
        'php_fpm' => PHP_SAPI === 'fpm-fcgi',
        'php_handler' => $installer->detectPhpHandler(
            $request->server('PHP_SAPI') ?: $request->server('HTTP_PHP_SAPI')
        ),
        'login_url' => route('login'),
        'dashboard_url' => route('dashboard'),
        'installed' => $isInstalled,
    ])->header('Cache-Control', 'no-store');
});

Route::post('/__upi_deployment_check', function (Request $request, InstallationManager $installer) {
    if ($request->boolean('diagnostic_report')) {
        if ($installer->isInstalled()) {
            abort(403, 'Application is already installed.');
        }

        abort_unless(
            is_string($request->input('diagnostic_token'))
            && hash_equals(
                (string) $request->session()->pull('deployment.diagnostic'),
                $request->input('diagnostic_token')
            ),
            403
        );

        $data = $request->validate([
            'stage' => ['required', 'string', 'max:40', 'regex:/^[a-z_]+$/'],
            'message' => ['required', 'string', 'max:500'],
        ]);

        $sanitizedMessage = preg_replace(
            '/(?:\x1b\[[0-9;]*[a-zA-Z]|[\x00-\x1f\x7f])/',
            ' ',
            $data['message']
        );

        $sanitizedMessage = trim(
            preg_replace('/\s+/', ' ', (string) $sanitizedMessage)
        );

        Log::warning('Installer browser readiness check failed', [
            'stage' => $data['stage'],
            'message' => mb_substr($sanitizedMessage, 0, 500),
            'url_prefix' => rtrim(
                (string) parse_url(config('app.url'), PHP_URL_PATH),
                '/'
            ),
        ]);

        return response()->json(['logged' => true])
            ->header('Cache-Control', 'no-store');
    }

    abort_unless(
        is_string($request->input('probe'))
        && hash_equals(
            (string) $request->session()->pull('deployment.probe'),
            $request->input('probe')
        ),
        403
    );

    return response()->json([
        'session' => true,
        'csrf' => true,
    ])->header('Cache-Control', 'no-store');
});

// ── Installer ─────────────────────────────────────────────────────────────────

Route::any('/install.php', function () {
    http_response_code(200);
    $GLOBALS['__installer_location'] = null;

    @header_remove();
    ob_start();

    try {
        require base_path('install.php');
    } finally {
        $content = (string) ob_get_clean();
    }

    $code = http_response_code() ?: 200;

    if (! empty($GLOBALS['__installer_location'])) {
        return redirect(
            $GLOBALS['__installer_location'],
            $code === 200 ? 302 : $code
        );
    }

    $response = response($content, $code);

    foreach (headers_list() as $header) {
        if (str_contains($header, ': ')) {
            [$name, $value] = explode(': ', $header, 2);

            if (in_array(
                strtolower($name),
                ['location', 'content-type', 'cache-control'],
                true
            )) {
                $response->header($name, $value);
            }
        }
    }

    @header_remove();

    return $response;
})->name('install.php');

Route::middleware(RedirectIfInstalled::class)
    ->prefix('install')
    ->name('install.')
    ->group(function () {
        Route::get('/', [InstallController::class, 'index'])->name('index');

        Route::post('/recheck', [InstallController::class, 'recheck'])
            ->name('recheck');

        Route::get('/database', [InstallController::class, 'database'])
            ->name('database');

        Route::post('/database', [InstallController::class, 'databaseSave'])
            ->name('database.save');

        Route::get('/migrate', [InstallController::class, 'migrate'])
            ->name('migrate');

        Route::post('/migrate', [InstallController::class, 'migrateRun'])
            ->name('migrate.run');

        Route::get('/admin', [InstallController::class, 'admin'])
            ->name('admin');

        Route::post('/admin', [InstallController::class, 'adminSave'])
            ->name('admin.save');

        Route::get('/done', [InstallController::class, 'done'])
            ->name('done');
    });

Route::view('/', 'welcome')->name('home');

Route::view('/docs', 'docs')->name('docs');

Route::get('/storage/{path}', PublicStorageController::class)
    ->where('path', '.*')
    ->name('storage.public');

// ── Public checkout pages ─────────────────────────────────────────────────────

Route::get('/pay/{order}', [CheckoutController::class, 'show'])
    ->name('pay.show');

Route::get('/pay/{order}/status', [CheckoutController::class, 'status'])
    ->middleware('throttle:40,1')
    ->name('pay.status');

Route::post('/pay/{order}/start', [CheckoutController::class, 'start'])
    ->middleware('throttle:20,1')
    ->name('pay.start');

Route::match(['get', 'post'], '/pay/{order}/return', [CheckoutController::class, 'return'])
    ->middleware('throttle:30,1')
    ->name('pay.return');

Route::post('/pay/{order}/utr', [CheckoutController::class, 'submitUtr'])
    ->middleware('throttle:10,1')
    ->name('pay.utr');

Route::get('/pay/{order}/qr.svg', [CheckoutController::class, 'qr'])
    ->name('pay.qr');

Route::get('/sandbox/pay/{order}', [SandboxCheckoutController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('sandbox.pay.show');

Route::post('/sandbox/pay/{order}/simulate', [SandboxCheckoutController::class, 'simulate'])
    ->middleware('throttle:20,1')
    ->name('sandbox.pay.simulate');

// ── Public authentication and password reset ─────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Registration sends an email OTP. The account is created after verification.
    Route::post('/register', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:5,1');

    Route::get('/register/verify-email', [EmailVerificationController::class, 'show'])
        ->name('register.verify-email');

    Route::post('/register/verify-email', [EmailVerificationController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('register.verify-email.submit');

    Route::post('/register/resend-otp', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('register.resend-otp');

    // Forgot password: show form and email reset link.
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    // Reset password: display form from emailed link and save new password.
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

// ── Password confirmation ─────────────────────────────────────────────────────

Route::middleware('auth')->group(function () {
    Route::get('/confirm-password', [ConfirmPasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('/confirm-password', [ConfirmPasswordController::class, 'confirm']);
});

// ── Authenticated routes ──────────────────────────────────────────────────────

Route::middleware(['auth', 'active'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Subscription plans remain available to expired merchants so they can renew.
    Route::get('/subscription/plans', [SubscriptionController::class, 'plans'])
        ->name('subscription.plans');
    Route::post('/subscription/checkout/{plan}', [SubscriptionController::class, 'checkout'])
        ->name('subscription.checkout');

    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // Grow97 PayBridge: merchant-specific mobile app pairing and device management.
    Route::get('/mobile-app', [MobileDeviceController::class, 'index'])
        ->name('mobile-app.index');
    Route::post('/mobile-app/pair-code', [MobileDeviceController::class, 'createPairCode'])
        ->name('mobile-app.pair-code');
    Route::delete('/mobile-app/devices/{device}', [MobileDeviceController::class, 'revoke'])
        ->name('mobile-app.devices.revoke');

    // ── Payment accounts ──────────────────────────────────────────────────────

    Route::get('/accounts', [PaymentAccountController::class, 'index'])
        ->name('accounts.index');

    Route::get('/accounts/create', [PaymentAccountController::class, 'create'])
        ->name('accounts.create');

    Route::post('/accounts', [PaymentAccountController::class, 'store'])
        ->name('accounts.store');

    // Update existing payment account details.
    Route::put('/accounts/{account}', [PaymentAccountController::class, 'update'])
        ->name('accounts.update')
        ->can('update', 'account');

    // Account ownership is also verified inside the controller.
    Route::post('/accounts/{account}/limit', [PaymentAccountController::class, 'updateLimit'])
        ->name('accounts.limit')
        ->can('update', 'account');

    Route::post('/accounts/{account}/toggle', [PaymentAccountController::class, 'toggle'])
        ->name('accounts.toggle')
        ->can('update', 'account');

    Route::post('/accounts/{account}/default', [PaymentAccountController::class, 'makeDefault'])
        ->name('accounts.default')
        ->can('update', 'account');

    Route::delete('/accounts/{account}', [PaymentAccountController::class, 'destroy'])
        ->name('accounts.destroy')
        ->can('delete', 'account');

    // ── Orders ─────────────────────────────────────────────────────────────────

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::post('/orders/{order}/recheck', [OrderController::class, 'recheck'])
        ->name('orders.recheck');

    Route::post('/orders/{order}/approve-utr', [OrderController::class, 'approveUtr'])
        ->name('orders.approve-utr');

    Route::post('/orders/{order}/reject-utr', [OrderController::class, 'rejectUtr'])
        ->name('orders.reject-utr');

    Route::post('/orders/{order}/mark-paid', [OrderController::class, 'markPaid'])
        ->name('orders.mark-paid');

    // ── Settings ───────────────────────────────────────────────────────────────

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings');

    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])
        ->name('settings.profile');

    Route::post('/settings/webhook', [SettingsController::class, 'updateWebhook'])
        ->name('settings.webhook');

    Route::post('/settings/sandbox/webhook', [SettingsController::class, 'updateSandboxWebhook'])
        ->name('settings.sandbox.webhook');

    Route::post('/settings/sandbox/regenerate-keys', [SettingsController::class, 'regenerateSandboxKeys'])
        ->name('settings.sandbox.regenerate');

    Route::post('/settings/sandbox/revoke-keys', [SettingsController::class, 'revokeSandboxKeys'])
        ->name('settings.sandbox.revoke');

    Route::post('/settings/rotation', [SettingsController::class, 'updateRotation'])
        ->name('settings.rotation');

    Route::post('/settings/redirect-domains', [SettingsController::class, 'updateRedirectDomains'])
        ->name('settings.redirect-domains');

    Route::post('/settings/regenerate-keys', [SettingsController::class, 'regenerateKeys'])
        ->name('settings.regenerate');

    Route::post('/settings/regenerate-webhook-secret', [SettingsController::class, 'regenerateWebhookSecret'])
        ->name('settings.regenerate-webhook-secret');

    Route::post('/settings/sandbox/regenerate-webhook-secret', [SettingsController::class, 'regenerateSandboxWebhookSecret'])
        ->name('settings.sandbox.regenerate-webhook-secret');

    // Password change — uses Auth::logoutOtherDevices to sign out other sessions.
    Route::get('/settings/password', [ChangePasswordController::class, 'show'])
        ->name('password.change.show');

    Route::put('/settings/password', [ChangePasswordController::class, 'update'])
        ->name('password.change');

    // Admin routes — require password re-confirmation within the last 15 minutes.
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['admin', 'password.confirm:,900'])
        ->group(function () {

            Route::get('/merchants', [AdminController::class, 'merchants'])
                ->name('merchants');

            Route::post('/merchants/{user}/toggle', [AdminController::class, 'toggleMerchant'])
                ->name('merchants.toggle');

            Route::get('/orders', [AdminController::class, 'orders'])
                ->name('orders');

            Route::get('/orders/{order}', [AdminController::class, 'showOrder'])
                ->name('order.show');

            Route::post('/orders/{order}/manual-payment-override', [AdminController::class, 'manualPaymentOverride'])
                ->can('manual-payment-override')
                ->name('orders.manual-payment-override');

            Route::get('/transaction-debugger', [TransactionDebuggerController::class, 'index'])
                ->name('transactions.index');

            Route::get('/transaction-debugger/{order}', [TransactionDebuggerController::class, 'show'])
                ->name('transactions.show');
        });
});

// Temporary, read-only public summary. Remove this route after diagnosis.
Route::get('/paytm-fetch-health', static function () {
    $now = time();
    abort_if($now >= strtotime('2026-12-17T14:30:00+05:30'), 404);
    $latest = 0;
    $flags = [];
    $seen = false;
    try {
        $path = storage_path('logs/paytm-verification.log');
        if (is_readable($path)) {
            $tail = file_get_contents($path, false, null, max(0, filesize($path) - 65536), 65536);
            foreach (explode("\n", (string) $tail) as $line) {
                $row = json_decode($line, true, 8);
                if (!is_string($row['checked_at'] ?? null) || !is_string($row['outcome'] ?? null)) {
                    continue;
                }
                $at = strtotime($row['checked_at']);
                if (!$at || $at < $now - 1800 || $at > $now) {
                    continue;
                }
                $seen = true;
                $latest = max($latest, $at);
                $status = (int) ($row['http_status'] ?? 0);
                $label = match (true) {
                    $row['outcome'] === 'timeout' => 'Request timeout',
                    $row['outcome'] === 'connection_failed' => 'Connection failed',
                    $status === 429 => 'Rate limited',
                    $status >= 500 && $status <= 599 => 'Provider server error',
                    $status >= 400 && $status <= 499 => 'Request rejected',
                    ($row['response_is_json'] ?? null) === false => 'Unexpected response format',
                    $row['outcome'] === 'http_error' => 'HTTP request failed',
                    $row['outcome'] === 'verification_error' => 'Status check failed',
                    default => null,
                };
                if ($label !== null) {
                    $flags[$label] = ($flags[$label] ?? 0) + 1;
                }
            }
        }
    } catch (\Throwable) {
        $seen = false;
        $flags = [];
    }
    ksort($flags);
    $heading = !$seen ? 'No recent data' : ($flags ? 'Fetch issues detected' : 'No listed fetch errors');
    $last = $seen ? gmdate('d M, H:i', $latest + 19800).' IST' : 'Unavailable';
    $updated = gmdate('H:i:s', $now + 19800).' IST';
    $rows = '';
    foreach ($flags as $label => $count) {
        $rows .= '<li>'.e($label).'<b>'.$count.'</b></li>';
    }
    if (!$rows) {
        $rows = $seen ? '<li>No matching errors in this sample.</li>' : '<li>No recent checks found or log unavailable.</li>';
    }
    $html = <<<HTML
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="refresh" content="60"><title>Paytm fetch status | CizPay</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5fc;color:#122743;font:16px/1.5 system-ui,sans-serif}
main{max-width:580px;padding:24px 16px;margin:auto}header,li,footer{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
strong{font-size:24px;letter-spacing:-1px}span{color:#078660}a{color:#174cc4;background:white;padding:11px 18px;border-radius:14px;text-decoration:none;font-weight:650}
section,article{border-radius:22px;padding:22px;margin:20px 0;background:white;box-shadow:0 8px 24px #1234560a}
section{background:radial-gradient(circle at 108% 115%,#217690,transparent 55%),linear-gradient(120deg,#102448,#1644ad);color:white}
h1{font-size:clamp(24px,6vw,32px);line-height:1.2;margin:14px 0}h2{font-size:19px;margin:0}p,footer{color:#50627b;font-size:14px}ul{padding:0;margin:0}li{border-top:1px solid #e6ebf4;padding:14px 0}b{color:#983704;background:#fff1df;padding:3px 12px;border-radius:12px}
</style></head><body><main><header><strong>Ciz<span>Pay</span></strong><a href="/paytm-fetch-health">Refresh ↻</a></header>
<section>Paytm Business · Fetch status<h1>{$heading}</h1>Last check · {$last}</section>
<article><h2>Error breakdown</h2><p>Last 30 minutes · Latest 64 KB of logs</p><ul>{$rows}</ul></article>
<footer>Updated {$updated} <small>Auto-refresh every 60s</small></footer>
<p>Counts include retries. This page does not confirm payments or show individual orders.</p>
<p>Available until 17 Dec 2026, 2:30 PM IST.</p></main></body></html>
HTML;
    return response($html)
        ->header('Cache-Control', 'private, no-store')
        ->header('X-Robots-Tag', 'noindex, nofollow');
})->middleware('throttle:10,1');


<?php

use App\Http\Controllers\Api\AccountApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\MobileApiController;
use App\Http\Middleware\AuthenticateMobileDevice;
use Illuminate\Support\Facades\Route;

// Per-key (120/min) and per-IP (600/min) throttling is handled inside
// the api.key middleware (AuthenticateApiKey), so no separate throttle:X,1
// is needed here. Public unauthenticated API endpoints need their own limits.
Route::prefix('v1')->middleware(['api.key'])->group(function () {
    Route::get('accounts', [AccountApiController::class, 'index']);
    Route::post('orders', [OrderApiController::class, 'store']);
    Route::get('orders/{orderNo}', [OrderApiController::class, 'show']);
});

// Per-installation merchant mobile API.
// Device tokens are unique and revocable.
Route::prefix('mobile/v1')->group(function () {

    // Device pairing
    Route::post('pair', [MobileApiController::class, 'pair'])
        ->middleware('throttle:10,1');

    // Authenticated and paired mobile-device endpoints
    Route::middleware([
        AuthenticateMobileDevice::class,
        'throttle:120,1'
    ])->group(function () {

        // Dashboard
        Route::get('dashboard', [MobileApiController::class, 'dashboard']);

        // Alerts
        Route::get('alerts', [MobileApiController::class, 'alerts']);
        Route::post('alerts/{alert}/ack', [MobileApiController::class, 'acknowledge']);

        // Orders
        Route::post('orders/{orderNo}/approve-utr', [MobileApiController::class, 'approveUtr']);
        Route::post('orders/{orderNo}/reject-utr', [MobileApiController::class, 'rejectUtr']);
        Route::post('orders/{orderNo}/recheck', [MobileApiController::class, 'recheck']);

        // Notifications
        Route::get('notifications', [MobileApiController::class, 'notifications']);
        Route::post('notifications', [MobileApiController::class, 'storeNotification']);

        // Device settings and heartbeat
        Route::post('device/settings', [MobileApiController::class, 'deviceSettings']);
        Route::post('device/heartbeat', [MobileApiController::class, 'heartbeat']);

        // Gmail read-only integration
        Route::get('gmail/config', [MobileApiController::class, 'gmailConfig']);
        Route::get('gmail/status', [MobileApiController::class, 'gmailStatus']);
        Route::post('gmail/connect', [MobileApiController::class, 'gmailConnect']);
        Route::post('gmail/sync', [MobileApiController::class, 'gmailSync']);
        Route::post('gmail/disconnect', [MobileApiController::class, 'gmailDisconnect']);
    });
});

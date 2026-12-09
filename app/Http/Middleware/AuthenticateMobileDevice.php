<?php

namespace App\Http\Middleware;

use App\Models\MerchantMobileDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMobileDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = (string) $request->header('Authorization');
        if (! str_starts_with($header, 'Bearer ')) {
            return response()->json(['success' => false, 'message' => 'Device pairing required.'], 401);
        }
        $plain = trim(substr($header, 7));
        if ($plain === '' || strlen($plain) < 40) {
            return response()->json(['success' => false, 'message' => 'Invalid device token.'], 401);
        }
        $device = MerchantMobileDevice::with('user')
            ->where('token_hash', hash('sha256', $plain))
            ->whereNull('revoked_at')
            ->first();
        if (! $device || ! $device->user || ! $device->user->is_active) {
            return response()->json(['success' => false, 'message' => 'Device access revoked or merchant disabled.'], 401);
        }
        // Mobile eligibility is tied to an active Any UPI ID (manual verify)
        // account at pairing time. Do not reintroduce subscription gating here;
        // Paytm/BharatPe flows remain untouched.
        if (! $device->last_seen_at || $device->last_seen_at->lt(now()->subMinute())) {
            $device->forceFill(['last_seen_at' => now()])->save();
        }
        $request->attributes->set('mobile_device', $device);
        $request->setUserResolver(fn () => $device->user);
        return $next($request);
    }
}

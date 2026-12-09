<?php

namespace App\Http\Controllers;

use App\Models\MerchantMobileDevice;
use App\Models\MerchantMobilePairCode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MobileDeviceController extends Controller
{
    public function index(Request $request)
    {
        abort_if($request->user()->isAdmin(), 404);
        return view('mobile-app.index', [
            'devices' => $request->user()->mobileDevices()->latest()->get(),
        ]);
    }

    public function createPairCode(Request $request)
    {
        abort_if($request->user()->isAdmin(), 404);
        $request->user()->mobilePairCodes()->whereNull('used_at')->update(['expires_at' => now()]);
        $code = strtoupper(Str::random(8));
        MerchantMobilePairCode::create([
            'user_id' => $request->user()->id,
            'code_hash' => hash('sha256', $code),
            'expires_at' => now()->addMinutes(5),
        ]);
        return redirect()->route('mobile-app.index')->with('pair_code', $code)->with('pair_expires_at', now()->addMinutes(5)->toIso8601String());
    }

    public function revoke(Request $request, MerchantMobileDevice $device)
    {
        abort_unless($device->user_id === $request->user()->id && ! $request->user()->isAdmin(), 404);
        $device->forceFill(['revoked_at' => now()])->save();
        return redirect()->route('mobile-app.index')->with('status', 'Mobile device disconnected.');
    }
}

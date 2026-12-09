(
set -eu
cd "$HOME/domains/cizpay.com/public_html"
php=/usr/local/php84/bin/php
test -x "$php"
test -f artisan
stage="$(mktemp -d)"

cat > "$stage/mobile-app.patch" <<'PATCH'
--- a/routes/web.php
+++ b/routes/web.php
@@ -310,2 +310,6 @@
         ->name('mobile-app.devices.revoke');
+    Route::delete('/mobile-app/devices/{device}/remove', [MobileDeviceController::class, 'remove'])
+        ->name('mobile-app.devices.remove');
+    Route::get('/mobile-app/download', [MobileDeviceController::class, 'download'])
+        ->name('mobile-app.download');
 
--- a/app/Http/Controllers/MobileDeviceController.php
+++ b/app/Http/Controllers/MobileDeviceController.php
@@ -15,3 +15,7 @@
         return view('mobile-app.index', [
-            'devices' => $request->user()->mobileDevices()->latest()->get(),
+            'devices' => $request->user()->mobileDevices()
+                ->whereNull('removed_at')
+                ->orderByRaw('CASE WHEN revoked_at IS NULL THEN 0 ELSE 1 END')
+                ->latest()->get(),
+            'apkAvailable' => is_readable($this->apkPath()),
         ]);
@@ -38,2 +42,36 @@
     }
+
+    public function remove(Request $request, MerchantMobileDevice $device)
+    {
+        abort_if($request->user()->isAdmin(), 404);
+
+        $updated = $request->user()->mobileDevices()
+            ->whereKey($device->getKey())
+            ->whereNull('removed_at')
+            ->update([
+                'removed_at' => now(),
+                'revoked_at' => $device->revoked_at ?? now(),
+            ]);
+
+        abort_unless($updated, 404);
+
+        return redirect()->route('mobile-app.index')->with('status', 'Mobile device removed.');
+    }
+
+    public function download(Request $request)
+    {
+        abort_if($request->user()->isAdmin(), 404);
+        abort_unless(is_readable($this->apkPath()), 404);
+
+        return response()->download($this->apkPath(), 'CizPay-8.5.12.apk', [
+            'Content-Type' => 'application/vnd.android.package-archive',
+            'Cache-Control' => 'private, no-store',
+        ]);
+    }
+
+    private function apkPath(): string
+    {
+        return storage_path('app/private/cizpay/CizPay-8.5.12.apk');
+    }
+
 }
PATCH

migration=2026_12_09_094500_add_removed_at_to_merchant_mobile_devices.php
cat > "$stage/$migration" <<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('merchant_mobile_devices', 'removed_at')) {
            Schema::table('merchant_mobile_devices', function (Blueprint $table) {
                $table->timestamp('removed_at')->nullable();
            });
        }
    }
};
PHP

cat > "$stage/index.blade.php" <<'BLADE'
@extends('layouts.app')

@section('title', 'Mobile App')
@section('subtitle', 'Install CizPay for Android and manage paired phones')

@section('content')
<style>
.cp-app {
    max-width: 68rem; margin-inline: auto; color: #18223a;
    display: grid; gap: 1rem;
}
.cp-app h2, .cp-app p { margin: 0; }
.cp-app h2 { font-size: 1.22rem; font-weight: 750; letter-spacing: -.025em; }
.cp-app p { line-height: 1.55; }
.cp-hero {
    color: white; border-radius: 1.35rem; padding: clamp(1.35rem,5vw,2.4rem);
    background: radial-gradient(ellipse at 100% 0%, #4651b8, transparent 58%),
                linear-gradient(130deg,#151e43,#302673);
    display: grid; gap: 1rem;
}
.cp-hero h2 { font-size: clamp(1.7rem,5vw,2.5rem); line-height: 1.1; }
.cp-hero p { color: #dde5ff; max-width: 33rem; }
.cp-hero-icon {
    display: grid; place-items: center; width: 3rem; height: 3rem;
    border-radius: .85rem; background: #fff2;
}
.cp-actions, .cp-heading, .cp-row {
    display: flex; align-items: center; gap: .65rem; flex-wrap: wrap;
}
.cp-heading, .cp-row { justify-content: space-between; }
.cp-button {
    display: inline-flex; gap: .5rem; align-items: center; justify-content: center;
    min-height: 44px; padding: .55rem .9rem; border: 1px solid #dce1ed;
    border-radius: .75rem; font-weight: 650; text-decoration: none;
    background: white; color: #202b47; cursor: pointer;
}
.cp-primary { color: white; background: #4438ca; border-color: #4438ca; }
.cp-hero .cp-button { color: #292264; }
.cp-link { color: #4338ca; text-decoration: underline; text-underline-offset: .17em; }
.cp-button:focus-visible, .cp-link:focus-visible { outline-offset: 4px; }
.cp-grid { display: grid; gap: 1rem; }
.cp-card {
    border: 1px solid #e1e6f1; background: white;
    padding: clamp(1rem,4vw,1.5rem); border-radius: 1.15rem;
}
.cp-card > * + * { margin-top: .75rem; }
.cp-muted { color: #56647d; font-size: .9rem; }
.cp-code {
    padding: .9rem; border-radius: .8rem; background: #f0f2ff;
    overflow-wrap: anywhere;
}
.cp-code strong {
    display: block; font-size: clamp(1.5rem,5vw,2rem);
    letter-spacing: .12em; margin: .2rem 0;
}
.cp-list { list-style: none; padding: 0; margin-bottom: 0; }
.cp-list > li { border-top: 1px solid #edf0f6; padding: .85rem 0; }
.cp-list > li:last-child { padding-bottom: 0; }
.cp-device { display: flex; align-items: center; gap: .65rem; min-width: 0; }
.cp-device strong { overflow-wrap: anywhere; }
.cp-device-icon {
    display: grid; place-items: center; flex: 0 0 2.35rem; height: 2.35rem;
    color: #4544aa; border-radius: .65rem; background: #f0f1ff;
}
.cp-status {
    display: inline-block; border-radius: 1rem; padding: .14rem .5rem;
    background: #e5f6ee; color: #146148; font-size: .75rem; font-weight: 650;
}
.cp-danger { color: #a62236; }
.cp-confirm { background: #fff5f5; margin-top: .65rem; padding: .75rem; border-radius: .65rem; }
.cp-confirm form { margin-top: .5rem; }
.cp-steps { padding-left: 1.2rem; list-style: decimal; line-height: 1.6; }
.cp-app summary.cp-button { list-style: none; }
.cp-app summary.cp-button::-webkit-details-marker { display: none; }
@media (min-width: 800px) {
    .cp-grid { grid-template-columns: 1fr 1fr; align-items: start; }
}
</style>

<div class="cp-app">
    @if(session('status'))
        <div class="cp-card" role="status">{{ session('status') }}</div>
    @endif

    <section class="cp-hero">
        <div class="cp-hero-icon"><x-icon name="phone" /></div>
        <h2>CizPay for Android</h2>
        <p>Pair your merchant phone to receive payment alerts for eligible UPI orders.</p>
        @if($apkAvailable)
            <div class="cp-actions">
                <a class="cp-button" href="{{ route('mobile-app.download') }}">Download APK</a>
                <span>Version 8.5.12</span>
            </div>
        @else
            <p>APK download is currently unavailable.</p>
        @endif
    </section>

    <div class="cp-grid">
        <section class="cp-card">
            <h2>Install the app</h2>
            <ol class="cp-steps">
                <li>Download the APK from this page and open it on your Android phone.</li>
                <li>Follow Android’s install prompts. Keep Google Play Protect enabled.</li>
                <li>Open CizPay and enter your one-time pairing code.</li>
            </ol>
            <p class="cp-muted">If Play Protect blocks the app, share the warning and app version with CizPay support for review.</p>
            <a class="cp-link" href="https://support.google.com/googleplay/answer/2812853"
               target="_blank" rel="noopener noreferrer">Google Play Protect help</a>
        </section>

        <section class="cp-card">
            <h2>Pair a phone</h2>
            <p class="cp-muted">Generate a code and enter it in CizPay. It expires in 5 minutes and works once.</p>

            @if(session('pair_code'))
                <div class="cp-code" role="status">
                    Your pairing code
                    <strong>{{ session('pair_code') }}</strong>
                    @if(session('pair_expires_at'))
                        <span class="cp-muted">
                            Expires {{ \Carbon\Carbon::parse(session('pair_expires_at'))->format('d M Y, h:i A') }}
                        </span>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('mobile-app.pair-code') }}">
                @csrf
                <button class="cp-button cp-primary" type="submit">Generate pairing code</button>
            </form>
        </section>
    </div>

    <section class="cp-card">
        <div class="cp-heading">
            <h2>Connected devices</h2>
            <span class="cp-status">{{ $devices->whereNull('revoked_at')->count() }} connected</span>
        </div>

        <ul class="cp-list">
            @forelse($devices as $device)
                <li>
                    <div class="cp-row">
                        <div class="cp-device">
                            <span class="cp-device-icon"><x-icon name="phone" /></span>
                            <div>
                                <strong>{{ $device->device_name }}</strong>
                                <p class="cp-muted">
                                    {{ $device->revoked_at ? 'Disconnected' : 'Connected' }} ·
                                    {{ $device->last_seen_at ? 'Last seen '.$device->last_seen_at->diffForHumans() : 'Not yet seen' }}
                                </p>
                            </div>
                        </div>
                        <div class="cp-actions">
                            @if(! $device->revoked_at)
                                <form method="POST" action="{{ route('mobile-app.devices.revoke', $device) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cp-button" type="submit">Disconnect</button>
                                </form>
                            @endif
                            <details>
                                <summary class="cp-button cp-danger"><x-icon name="trash" /> Remove</summary>
                                <div class="cp-confirm">
                                    <p class="cp-muted">Remove this phone from the list and revoke its access? Payment history is retained.</p>
                                    <form method="POST" action="{{ route('mobile-app.devices.remove', $device) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="cp-button cp-danger" type="submit">Confirm removal</button>
                                    </form>
                                </div>
                            </details>
                        </div>
                    </div>
                </li>
            @empty
                <li><p class="cp-muted">No paired phones. Generate a code to connect your first device.</p></li>
            @endforelse
        </ul>
    </section>

    <section class="cp-card">
        <h2>UPI eligibility</h2>
        <p class="cp-muted">
            CizPay for Android supports <strong>Any UPI ID (manual verify)</strong>.
            Verify the exact amount and 12-digit UTR in your receiving bank account
            before approving a payment manually.
        </p>
    </section>
</div>
@endsection
BLADE

patch --batch --forward --dry-run -p1 -i "$stage/mobile-app.patch"
mkdir -p storage/app/private/cizpay database/migrations

backup="$(mktemp -d storage/app/private/cizpay-mobile-backup.XXXXXX)"
cp routes/web.php app/Http/Controllers/MobileDeviceController.php \
   resources/views/mobile-app/index.blade.php "$backup/"
printf 'Backup saved in %s\n' "$backup"

install -m 644 "$stage/$migration" "database/migrations/$migration"
"$php" artisan migrate --path="database/migrations/$migration" --force
patch --batch --forward -p1 -i "$stage/mobile-app.patch"
install -m 644 "$stage/index.blade.php" resources/views/mobile-app/index.blade.php
"$php" artisan route:clear
"$php" artisan view:clear
"$php" artisan route:list --path=mobile-app
)
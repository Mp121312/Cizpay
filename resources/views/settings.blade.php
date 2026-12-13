
@extends('layouts.app')

@section('title', 'API & Webhooks')
@section('subtitle', 'Manage your API credentials, webhooks and integrations.')

@section('actions')
    <a href="{{ route('docs') }}" class="btn btn-secondary">
        <x-icon name="book" class="w-4 h-4" />
        Read API docs
    </a>
@endsection

@section('content')

@php
    $liveSecretOnce = session('live_api_secret_once_encrypted')
        ? Crypt::decryptString(session('live_api_secret_once_encrypted'))
        : null;

    $sandboxSecretOnce = session('sandbox_api_secret_once_encrypted')
        ? Crypt::decryptString(session('sandbox_api_secret_once_encrypted'))
        : null;

    $liveWhSecretOnce = session('live_webhook_secret_once_encrypted')
        ? Crypt::decryptString(session('live_webhook_secret_once_encrypted'))
        : null;

    $sbWhSecretOnce = session('sandbox_webhook_secret_once_encrypted')
        ? Crypt::decryptString(session('sandbox_webhook_secret_once_encrypted'))
        : null;
@endphp

<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* ==================================================
   GROW97 SETTINGS - PREMIUM RESPONSIVE UI
================================================== */

.g97-settings {
    --ink: #202a40;
    --muted: #8290a3;
    --border: #e7eaf1;
    min-width: 0;
    color: var(--ink);
}

.g97-settings *,
.g97-settings *::before,
.g97-settings *::after {
    box-sizing: border-box;
}

.g97-settings a {
    text-decoration: none;
}

/* Top introduction */

.gs-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 20px 22px;
    margin-bottom: 17px;
    border-radius: 16px;
    background:
        radial-gradient(circle at 90% 10%, rgba(255,255,255,.19), transparent 27%),
        linear-gradient(115deg, #087865, #0f9f86 55%, #347bd5);
    box-shadow: 0 8px 22px rgba(75,60,170,.13);
}

.gs-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    right: -65px;
    top: -135px;
    width: 220px;
    height: 220px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 50%;
    box-shadow: 0 0 0 24px rgba(255,255,255,.035);
}

.gs-hero-copy {
    min-width: 0;
}

.gs-hero-kicker {
    display: flex;
    align-items: center;
    gap: 7px;
    color: rgba(255,255,255,.8);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.1px;
}

.gs-hero-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #72efb0;
    box-shadow: 0 0 0 4px rgba(114,239,176,.16);
}

.gs-hero-title {
    margin-top: 8px;
    color: #fff;
    font-size: 21px;
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -.5px;
}

.gs-hero-description {
    max-width: 530px;
    margin-top: 5px;
    color: rgba(255,255,255,.79);
    font-size: 11px;
    line-height: 1.6;
}

.gs-hero-link {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 39px;
    padding: 0 14px;
    border-radius: 9px;
    background: #fff;
    color: #0f8f7a;
    font-size: 10px;
    font-weight: 800;
    transition: .2s ease;
}

.gs-hero-link:hover {
    transform: translateY(-1px);
    background: #eaf9f5;
    color: #0f8f7a;
}

/* Quick navigation */

.gs-nav {
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: auto;
    margin-bottom: 20px;
    padding: 2px 1px 6px;
    scrollbar-width: none;
}

.gs-nav::-webkit-scrollbar {
    display: none;
}

.gs-nav a {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 37px;
    padding: 0 12px;
    border: 1px solid #e7eaf1;
    border-radius: 9px;
    background: #fff;
    color: #68748a;
    font-size: 10px;
    font-weight: 800;
    transition: .18s ease;
}

.gs-nav a:hover {
    border-color: #bcecdf;
    background: #f0faf7;
    color: #0f8f7a;
}

/* Sections - separate visual identity */

.gs-section {
    --accent: #0f8f7a;
    --soft: #e7f8f3;
    --line: #ccefe6;

    overflow: hidden;
    min-width: 0;
    margin-bottom: 19px;
    border: 1px solid var(--line);
    border-left: 4px solid var(--accent);
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(24,35,62,.03);
    scroll-margin-top: 90px;
}

.gs-section-live {
    --accent: #0f9f86;
    --soft: #e7f8f3;
    --line: #d7f3eb;
}

.gs-section-sandbox {
    --accent: #c48727;
    --soft: #fff7e9;
    --line: #f2dfb8;
}

.gs-section-webhook {
    --accent: #3181ca;
    --soft: #eef7ff;
    --line: #d4e8fa;
}

.gs-section-redirect {
    --accent: #15966c;
    --soft: #edfaf4;
    --line: #cdebdc;
}

.gs-section-profile {
    --accent: #ca637a;
    --soft: #fff2f4;
    --line: #f2dce1;
}

.gs-section-head {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    padding: 16px 18px;
    background: var(--soft);
    border-bottom: 1px solid var(--line);
}

.gs-section-icon {
    display: grid;
    flex: 0 0 41px;
    width: 41px;
    height: 41px;
    place-items: center;
    border-radius: 12px;
    color: var(--accent);
    background: #fff;
    box-shadow: 0 2px 6px rgba(20,30,50,.045);
}

.gs-section-heading-copy {
    flex: 1;
    min-width: 0;
}

.gs-section-title {
    color: #202a40;
    font-size: 15px;
    line-height: 1.4;
    font-weight: 800;
    letter-spacing: -.2px;
}

.gs-section-description {
    width: 100%;
    max-width: 650px;
    margin-top: 4px;
    color: #78869b;
    font-size: 11px;
    line-height: 1.65;
    overflow-wrap: anywhere;
}

.gs-section-badge {
    flex: 0 0 auto;
    padding: 6px 10px;
    border-radius: 30px;
    background: rgba(255,255,255,.8);
    color: var(--accent);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .4px;
}

.gs-section-body {
    min-width: 0;
    padding: 19px;
}

/* Card heading inside section */

.gs-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding-bottom: 14px;
    margin-bottom: 16px;
    border-bottom: 1px solid #edf0f5;
}

.gs-card-title {
    color: #273249;
    font-size: 13px;
    font-weight: 800;
}

.gs-card-subtitle {
    margin-top: 4px;
    color: #8b96a8;
    font-size: 10px;
    line-height: 1.5;
}

.gs-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 30px;
    background: #e6f8ef;
    color: #0c8b5e;
    font-size: 9px;
    font-weight: 800;
}

/* Proper input field design */

.gs-field {
    display: block;
    min-width: 0;
    width: 100%;
    margin-bottom: 16px;
}

.gs-field:last-child {
    margin-bottom: 0;
}

.gs-label {
    display: block;
    width: 100%;
    margin-bottom: 7px;
    color: #354158;
    font-size: 12px;
    line-height: 1.4;
    font-weight: 750;
}

.gs-input {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 45px;
    padding: 11px 13px;
    border: 1px solid #dce2ec !important;
    border-radius: 10px;
    background: #fbfcff !important;
    color: #263249 !important;
    font-family: inherit;
    font-size: 13px;
    line-height: 1.45;
    box-shadow: 0 1px 2px rgba(20,30,50,.025);
    appearance: none;
    -webkit-appearance: none;
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
}

.gs-input:hover {
    border-color: #c5ccda !important;
}

.gs-input:focus {
    border-color: #8d79e4 !important;
    box-shadow: 0 0 0 3px rgba(104,81,207,.10) !important;
    outline: none;
}

.gs-input[readonly] {
    background: #f7f8fc !important;
    color: #344057 !important;
}

.gs-input:disabled {
    cursor: not-allowed;
    background: #f1f3f7 !important;
    color: #7e899a !important;
    opacity: 1;
}

.gs-input::placeholder {
    color: #a2aabb;
}

.gs-mono {
    font-family: 'JetBrains Mono', ui-monospace, monospace !important;
    font-size: 12px !important;
}

.gs-control {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    min-width: 0;
}

.gs-control .gs-input {
    flex: 1;
    width: 0;
    min-width: 0;
}

.gs-copy {
    flex: 0 0 auto;
}

.gs-help {
    display: block;
    margin-top: 7px;
    color: #8490a2;
    font-size: 10px;
    line-height: 1.6;
}

.gs-error {
    display: block;
    margin-top: 6px;
    color: #dc3545;
    font-size: 11px;
    line-height: 1.5;
}

.gs-textarea {
    min-height: 108px;
    resize: vertical;
    line-height: 1.7;
}

/* Field dividers */

.gs-divider {
    height: 1px;
    margin: 18px 0;
    background: #edf0f5;
}

/* One-time secrets */

.gs-secret {
    width: 100%;
    min-width: 0;
    padding: 14px;
    border: 1px solid;
    border-radius: 11px;
}

.gs-secret-live {
    border-color: #bfe5d0;
    background: #f0faf4;
}

.gs-secret-sandbox {
    border-color: #f0deb7;
    background: #fffbf1;
}

.gs-secret-live .gs-label {
    color: #16714e;
}

.gs-secret-sandbox .gs-label {
    color: #956513;
}

.gs-secret-live .gs-help {
    color: #448065;
}

.gs-secret-sandbox .gs-help {
    color: #99752f;
}

/* Warnings and information */

.gs-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px;
    border: 1px solid;
    border-radius: 10px;
    font-size: 11px;
    line-height: 1.65;
}

.gs-notice-amber {
    border-color: #eeddb7;
    background: #fffbf2;
    color: #94600f;
}

.gs-notice-green {
    border-color: #c7e8d5;
    background: #f0faf4;
    color: #287550;
}

/* Destructive actions */

.gs-danger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px;
    border: 1px solid #f0d8dd;
    border-radius: 11px;
    background: #fff7f8;
}

.gs-danger-title {
    color: #a32f43;
    font-size: 12px;
    font-weight: 800;
}

.gs-danger-description {
    max-width: 390px;
    margin-top: 4px;
    color: #a56d77;
    font-size: 10px;
    line-height: 1.6;
}

/* Action buttons */

.gs-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 13px;
}

.gs-actions .btn,
.gs-danger .btn {
    min-height: 38px;
    border-radius: 9px;
    font-size: 10px;
}

/* Profile grid */

.gs-profile-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0 15px;
}

/* Footer */

.gs-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 18px 5px 4px;
    color: #9aa3b1;
    font-size: 10px;
}

/* ==================================================
   MOBILE DESIGN
================================================== */

@media (max-width: 700px) {

    .gs-hero {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
        padding: 17px;
        margin-bottom: 14px;
        border-radius: 14px;
    }

    .gs-hero-title {
        font-size: 19px;
    }

    .gs-hero-description {
        font-size: 10px;
    }

    .gs-hero-link {
        min-height: 36px;
    }

    .gs-nav {
        flex-wrap: nowrap;
        overflow-x: auto;
        margin-bottom: 16px;
    }

    .gs-section {
        margin-bottom: 16px;
        border-radius: 13px;
    }

    .gs-section-head {
        display: grid;
        grid-template-columns: 39px minmax(0, 1fr);
        align-items: start;
        column-gap: 10px;
        padding: 14px;
    }

    .gs-section-icon {
        grid-column: 1;
        grid-row: 1 / span 3;
        width: 39px;
        height: 39px;
    }

    .gs-section-heading-copy {
        grid-column: 2;
        grid-row: 1;
        width: 100%;
        min-width: 0;
    }

    .gs-section-title {
        font-size: 14px;
    }

    .gs-section-description {
        width: 100% !important;
        max-width: none !important;
        font-size: 11px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .gs-section-badge {
        grid-column: 2;
        grid-row: 2;
        justify-self: start;
        margin-top: 6px;
        padding: 5px 8px;
    }

    .gs-section-body {
        padding: 14px;
    }

    .gs-card-heading {
        margin-bottom: 15px;
        padding-bottom: 12px;
    }

    .gs-input {
        min-height: 46px;
        padding: 11px 12px;
        font-size: 14px;
    }

    .gs-mono {
        font-size: 11px !important;
    }

    .gs-label {
        font-size: 12px;
    }

    .gs-field {
        margin-bottom: 15px;
    }

    .gs-danger {
        align-items: stretch;
        flex-direction: column;
    }

    .gs-danger form,
    .gs-danger form button {
        width: 100%;
    }

    .gs-danger form button {
        justify-content: center;
    }

    .gs-profile-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
    }

    .gs-actions {
        gap: 8px;
    }

    .gs-actions .btn {
        min-height: 40px;
    }
}

@media (max-width: 380px) {

    .gs-section-body {
        padding: 11px;
    }

    .gs-section-head {
        padding: 12px;
    }

    .gs-hero {
        padding: 14px;
    }

    .gs-control {
        gap: 5px;
    }

    .gs-mono {
        font-size: 10px !important;
    }

    .gs-nav a {
        padding: 0 9px;
        font-size: 9px;
    }
}
</style>


<div class="g97-settings">

    {{-- ==========================================
         INTRO BANNER
    =========================================== --}}

    <div class="gs-hero">

        <div class="gs-hero-copy">

            <div class="gs-hero-kicker">
                <span class="gs-hero-dot"></span>
                GROW97 DEVELOPER CENTER
            </div>

            <h2 class="gs-hero-title">
                Manage your payment integrations.
            </h2>

            <p class="gs-hero-description">
                Secure your API credentials, configure payment notifications and manage your business settings.
            </p>

        </div>

        <a href="{{ route('docs') }}" class="gs-hero-link">
            <x-icon name="book" class="w-4 h-4" />
            Read API documentation
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>

    </div>


    {{-- ==========================================
         QUICK NAVIGATION
    =========================================== --}}

    <nav class="gs-nav" aria-label="Settings sections">

        <a href="#live-credentials">
            <x-icon name="key" class="w-4 h-4" />
            API Keys
        </a>

        <a href="#sandbox-settings">
            <x-icon name="shield" class="w-4 h-4" />
            Sandbox
        </a>

        <a href="#webhook-settings">
            <x-icon name="refresh" class="w-4 h-4" />
            Webhooks
        </a>

        <a href="#redirect-settings">
            <x-icon name="link" class="w-4 h-4" />
            Redirect Domains
        </a>

        <a href="#profile-settings">
            <x-icon name="users" class="w-4 h-4" />
            Profile
        </a>

    </nav>


    {{-- ==========================================
         LIVE API CREDENTIALS
    =========================================== --}}

    <section id="live-credentials" class="gs-section gs-section-live">

        <div class="gs-section-head">

            <span class="gs-section-icon">
                <x-icon name="key" class="w-5 h-5" />
            </span>

            <div class="gs-section-heading-copy">

                <h2 class="gs-section-title">
                    API credentials
                </h2>

                <p class="gs-section-description">
                    Send these as X-Api-Key and X-Api-Secret headers. Keep your secret on your server only.
                </p>

            </div>

            <span class="gs-section-badge">
                LIVE · PRODUCTION
            </span>

        </div>


        <div class="gs-section-body">

            <div class="gs-card-heading">

                <div>
                    <div class="gs-card-title">Live API authentication</div>
                    <div class="gs-card-subtitle">Your production API credential pair</div>
                </div>

                <span class="gs-status">
                    <x-icon name="check-circle" class="w-3.5 h-3.5" />
                    ACTIVE
                </span>

            </div>


            {{-- API Key --}}
            <div class="gs-field">

                <label for="live-api-key" class="gs-label">
                    API key
                </label>

                <div class="gs-control">

                    <input
                        id="live-api-key"
                        type="text"
                        readonly
                        value="{{ $user->api_key }}"
                        class="gs-input gs-mono"
                    >

                    <x-copy :text="$user->api_key" class="gs-copy" />

                </div>

                <p class="gs-help">
                    Include this key in the X-Api-Key header of every API request.
                </p>

            </div>


            <div class="gs-divider"></div>


            {{-- API Secret --}}
            @if ($liveSecretOnce)

                <div class="gs-secret gs-secret-live">

                    <div class="gs-field">

                        <label for="live-api-secret" class="gs-label">
                            Live API secret · copy now (shown once)
                        </label>

                        <div class="gs-control">

                            <input
                                id="live-api-secret"
                                type="text"
                                readonly
                                value="{{ $liveSecretOnce }}"
                                class="gs-input gs-mono"
                            >

                            <x-copy :text="$liveSecretOnce" class="gs-copy" />

                        </div>

                        <p class="gs-help">
                            Store this secret securely on your server. It is also used to sign webhooks (HMAC-SHA256).
                        </p>

                    </div>

                </div>

            @else

                <div class="gs-field">

                    <label class="gs-label">
                        API secret
                    </label>

                    <input
                        type="text"
                        readonly
                        disabled
                        value="••••••••••••••••••••••••••••••••••••••••"
                        class="gs-input gs-mono"
                    >

                    <p class="gs-help">
                        Hidden for security. If you lost your secret, regenerate your API keys below.
                    </p>

                </div>

            @endif


            <div class="gs-divider"></div>


            {{-- Regenerate API Keys --}}
            <div class="gs-danger">

                <div>
                    <div class="gs-danger-title">
                        Regenerate API keys
                    </div>

                    <div class="gs-danger-description">
                        Old keys stop working immediately. Update your integration after regeneration.
                    </div>
                </div>

                <form method="POST" action="{{ route('settings.regenerate') }}">
                    @csrf

                    <button
                        type="submit"
                        data-confirm="Old keys will stop working immediately. Continue?"
                        class="btn btn-danger"
                    >
                        <x-icon name="refresh" class="w-4 h-4" />
                        Regenerate keys
                    </button>
                </form>

            </div>

        </div>

    </section>



    {{-- ==========================================
         SANDBOX CREDENTIALS
    =========================================== --}}

    <section id="sandbox-settings" class="gs-section gs-section-sandbox">

        <div class="gs-section-head">

            <span class="gs-section-icon">
                <x-icon name="shield" class="w-5 h-5" />
            </span>

            <div class="gs-section-heading-copy">

                <h2 class="gs-section-title">
                    Sandbox credentials
                </h2>

                <p class="gs-section-description">
                    Create simulated payments without contacting Paytm, PhonePe, banks or UPI providers.
                </p>

            </div>

            <span class="gs-section-badge">
                SANDBOX · TEST ONLY
            </span>

        </div>


        <div class="gs-section-body">

            <div class="gs-card-heading">

                <div>
                    <div class="gs-card-title">Test environment</div>
                    <div class="gs-card-subtitle">
                        Separate test credentials and webhook configuration
                    </div>
                </div>

                <span class="gs-section-badge">
                    TEST MODE
                </span>

            </div>


            @if ($user->sandbox_api_key)

                {{-- Sandbox API Key --}}
                <div class="gs-field">

                    <label for="sandbox-api-key" class="gs-label">
                        Sandbox API key
                    </label>

                    <div class="gs-control">

                        <input
                            id="sandbox-api-key"
                            type="text"
                            readonly
                            value="{{ $user->sandbox_api_key }}"
                            class="gs-input gs-mono"
                        >

                        <x-copy :text="$user->sandbox_api_key" class="gs-copy" />

                    </div>

                </div>


                <div class="gs-divider"></div>


                {{-- Sandbox API Secret --}}
                @if ($sandboxSecretOnce)

                    <div class="gs-secret gs-secret-sandbox">

                        <div class="gs-field">

                            <label for="sandbox-api-secret" class="gs-label">
                                Sandbox API secret · copy now (shown once)
                            </label>

                            <div class="gs-control">

                                <input
                                    id="sandbox-api-secret"
                                    type="text"
                                    readonly
                                    value="{{ $sandboxSecretOnce }}"
                                    class="gs-input gs-mono"
                                >

                                <x-copy :text="$sandboxSecretOnce" class="gs-copy" />

                            </div>

                            <p class="gs-help">
                                Copy this now. It cannot be retrieved after leaving this page.
                            </p>

                        </div>

                    </div>

                @else

                    <div class="gs-notice gs-notice-amber">
                        <x-icon name="shield" class="w-4 h-4 shrink-0 mt-0.5" />

                        <span>
                            The Sandbox secret is stored encrypted and cannot be displayed again. Regenerate it if lost.
                        </span>
                    </div>

                @endif


                <div class="gs-actions">

                    <form method="POST" action="{{ route('settings.sandbox.revoke') }}">
                        @csrf

                        <button
                            type="submit"
                            data-confirm="Revoke Sandbox credentials? Existing TEST integrations will stop working."
                            class="btn btn-danger"
                        >
                            Revoke credentials
                        </button>
                    </form>

                    <form method="POST" action="{{ route('settings.sandbox.regenerate') }}">
                        @csrf

                        <button
                            type="submit"
                            data-confirm="Regenerate Sandbox credentials? The old TEST credentials will stop working."
                            class="btn btn-secondary"
                        >
                            <x-icon name="refresh" class="w-4 h-4" />
                            Regenerate
                        </button>
                    </form>

                </div>

            @else

                <div class="gs-notice gs-notice-amber">
                    <x-icon name="alert" class="w-4 h-4 shrink-0 mt-0.5" />

                    <span>
                        No Sandbox credentials have been generated. Generate a separate key and secret pair to start testing.
                    </span>
                </div>

                <form method="POST" action="{{ route('settings.sandbox.regenerate') }}"
                      class="gs-actions">
                    @csrf

                    <button type="submit" class="btn btn-primary">
                        <x-icon name="plus" class="w-4 h-4" />
                        Generate Sandbox credentials
                    </button>
                </form>

            @endif


            <div class="gs-divider"></div>


            {{-- Sandbox Webhook URL --}}
            <form method="POST" action="{{ route('settings.sandbox.webhook') }}">
                @csrf

                <div class="gs-field">

                    <label for="sandbox_webhook_url" class="gs-label">
                        Sandbox webhook endpoint
                    </label>

                    <input
                        id="sandbox_webhook_url"
                        name="sandbox_webhook_url"
                        type="url"
                        value="{{ old('sandbox_webhook_url', $user->sandbox_webhook_url) }}"
                        placeholder="https://sandbox.yoursite.com/webhook"
                        class="gs-input gs-mono @error('sandbox_webhook_url') border-red-400 @enderror"
                    >

                    @error('sandbox_webhook_url')
                        <span class="gs-error">{{ $message }}</span>
                    @else
                        <p class="gs-help">
                            Must differ from the Live webhook URL. TEST events are signed only with the Sandbox webhook secret.
                        </p>
                    @enderror

                </div>

                <div class="gs-actions">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        Save Sandbox webhook
                    </button>
                </div>

            </form>


            <div class="gs-divider"></div>


            {{-- Sandbox webhook secret --}}
            <div>

                <div class="gs-card-title">
                    Sandbox Webhook Signing Secret
                </div>

                <div class="gs-card-subtitle mb-4">
                    Dedicated signing credential for Sandbox events
                </div>


                @if ($sbWhSecretOnce)

                    <div class="gs-secret gs-secret-sandbox">

                        <div class="gs-field">

                            <label for="sandbox-webhook-secret" class="gs-label">
                                Sandbox Webhook Secret · copy now (shown once)
                            </label>

                            <div class="gs-control">

                                <input
                                    id="sandbox-webhook-secret"
                                    type="text"
                                    readonly
                                    value="{{ $sbWhSecretOnce }}"
                                    class="gs-input gs-mono"
                                >

                                <x-copy :text="$sbWhSecretOnce" class="gs-copy" />

                            </div>

                            <p class="gs-help">
                                Copy this now. It cannot be retrieved after leaving this page.
                            </p>

                        </div>

                    </div>

                @else

                    <input
                        type="text"
                        readonly
                        disabled
                        value="{{ $user->sandbox_webhook_secret ? '••••••••••••••••••••••••••••••••••••••••' : 'Using Sandbox API secret (fallback)' }}"
                        class="gs-input gs-mono"
                    >

                    <p class="gs-help">
                        Dedicated secret used to sign Sandbox webhooks, separate from API authentication keys.
                    </p>

                @endif


                <div class="gs-actions">

                    <form method="POST" action="{{ route('settings.sandbox.regenerate-webhook-secret') }}">
                        @csrf

                        <button
                            type="submit"
                            data-confirm="Generate a new Sandbox webhook signing secret?"
                            class="btn btn-secondary"
                        >
                            <x-icon name="refresh" class="w-4 h-4" />
                            Regenerate Sandbox Secret
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </section>



    {{-- ==========================================
         LIVE WEBHOOK
    =========================================== --}}

    <section id="webhook-settings" class="gs-section gs-section-webhook">

        <div class="gs-section-head">

            <span class="gs-section-icon">
                <x-icon name="refresh" class="w-5 h-5" />
            </span>

            <div class="gs-section-heading-copy">

                <h2 class="gs-section-title">
                    Webhook integration
                </h2>

                <p class="gs-section-description">
                    Receive automatic payment updates on your server. We POST order.paid and order.expired events here, retrying up to 6 times.
                </p>

            </div>

            <span class="gs-section-badge">
                LIVE EVENTS
            </span>

        </div>


        <div class="gs-section-body">

            <div class="gs-card-heading">
                <div>
                    <div class="gs-card-title">Live webhook configuration</div>
                    <div class="gs-card-subtitle">
                        Configure your payment event notification endpoint
                    </div>
                </div>
            </div>


            {{-- Live webhook endpoint --}}
            <form method="POST" action="{{ route('settings.webhook') }}">
                @csrf

                <div class="gs-field">

                    <label for="webhook_url" class="gs-label">
                        Endpoint URL
                    </label>

                    <input
                        id="webhook_url"
                        name="webhook_url"
                        type="url"
                        value="{{ old('webhook_url', $user->webhook_url) }}"
                        placeholder="https://yoursite.com/upi/webhook"
                        class="gs-input gs-mono @error('webhook_url') border-red-400 @enderror"
                    >

                    @error('webhook_url')
                        <span class="gs-error">{{ $message }}</span>
                    @else
                        <p class="gs-help">
                            Verify the X-Signature header on every request. See the API docs for sample code.
                        </p>
                    @enderror

                </div>

                <div class="gs-actions">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        Save webhook
                    </button>
                </div>

            </form>


            <div class="gs-divider"></div>


            {{-- Live webhook secret --}}
            <div>

                <div class="gs-card-title">
                    Dedicated Webhook Signing Secret
                </div>

                <p class="gs-card-subtitle mb-4">
                    Separate signing credential for Live webhook events
                </p>


                @if ($liveWhSecretOnce)

                    <div class="gs-secret gs-secret-live">

                        <div class="gs-field">

                            <label for="live-webhook-secret" class="gs-label">
                                Live Webhook Secret · copy now (shown once)
                            </label>

                            <div class="gs-control">

                                <input
                                    id="live-webhook-secret"
                                    type="text"
                                    readonly
                                    value="{{ $liveWhSecretOnce }}"
                                    class="gs-input gs-mono"
                                >

                                <x-copy :text="$liveWhSecretOnce" class="gs-copy" />

                            </div>

                            <p class="gs-help">
                                Copy this now. It cannot be retrieved after leaving this page.
                            </p>

                        </div>

                    </div>

                @else

                    <input
                        type="text"
                        readonly
                        disabled
                        value="{{ $user->webhook_secret ? '••••••••••••••••••••••••••••••••••••••••' : 'Using Live API secret (fallback)' }}"
                        class="gs-input gs-mono"
                    >

                    <p class="gs-help">
                        Dedicated secret used to sign Live webhooks, separate from API authentication keys.
                    </p>

                @endif


                <div class="gs-actions">

                    <form method="POST" action="{{ route('settings.regenerate-webhook-secret') }}">
                        @csrf

                        <button
                            type="submit"
                            data-confirm="Generate a new Live webhook signing secret?"
                            class="btn btn-secondary"
                        >
                            <x-icon name="refresh" class="w-4 h-4" />
                            Regenerate Webhook Secret
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </section>



    {{-- ==========================================
         REDIRECT DOMAINS
    =========================================== --}}

    <section id="redirect-settings" class="gs-section gs-section-redirect">

        <div class="gs-section-head">

            <span class="gs-section-icon">
                <x-icon name="link" class="w-5 h-5" />
            </span>

            <div class="gs-section-heading-copy">

                <h2 class="gs-section-title">
                    Allowed redirect domains
                </h2>

                <p class="gs-section-description">
                    After a successful payment, customers can return to a URL on one of your approved domains.
                </p>

            </div>

            <span class="gs-section-badge">
                URL SECURITY
            </span>

        </div>


        <div class="gs-section-body">

            <div class="gs-card-heading">
                <div>
                    <div class="gs-card-title">Redirect allowlist</div>
                    <div class="gs-card-subtitle">
                        Only approved hosts can receive payment return redirects
                    </div>
                </div>
            </div>


            <form method="POST" action="{{ route('settings.redirect-domains') }}">
                @csrf

                <div class="gs-field">

                    <label for="redirect_domains" class="gs-label">
                        Approved domains
                    </label>

                    <textarea
                        id="redirect_domains"
                        name="redirect_domains"
                        rows="4"
                        maxlength="2000"
                        class="gs-input gs-textarea gs-mono @error('redirect_domains') border-red-400 @enderror"
                        placeholder="example.com&#10;shop.example.com"
                    >{{ old('redirect_domains', implode("\n", $user->allowedRedirectDomains())) }}</textarea>

                    @error('redirect_domains')
                        <span class="gs-error">{{ $message }}</span>
                    @else
                        <p class="gs-help">
                            Enter one hostname per line, without https:// or a path. Only these domains can receive payment return redirects.
                        </p>
                    @enderror

                </div>


                <div class="gs-actions">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        Save allowed domains
                    </button>
                </div>

            </form>

        </div>

    </section>



    {{-- ==========================================
         BUSINESS PROFILE
    =========================================== --}}

    <section id="profile-settings" class="gs-section gs-section-profile">

        <div class="gs-section-head">

            <span class="gs-section-icon">
                <x-icon name="users" class="w-5 h-5" />
            </span>

            <div class="gs-section-heading-copy">

                <h2 class="gs-section-title">
                    Business profile
                </h2>

                <p class="gs-section-description">
                    Keep your account and business information updated. Your business name is shown to customers on the checkout page.
                </p>

            </div>

            <span class="gs-section-badge">
                BUSINESS DETAILS
            </span>

        </div>


        <div class="gs-section-body">

            <div class="gs-card-heading">
                <div>
                    <div class="gs-card-title">
                        Business information
                    </div>

                    <div class="gs-card-subtitle">
                        Your public checkout identity and account information
                    </div>
                </div>
            </div>


            <form method="POST" action="{{ route('settings.profile') }}">
                @csrf

                <div class="gs-profile-grid">

                    {{-- Name --}}
                    <div class="gs-field">

                        <label for="profile-name" class="gs-label">
                            Your name
                        </label>

                        <input
                            id="profile-name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="gs-input @error('name') border-red-400 @enderror"
                            placeholder="Enter your name"
                        >

                        @error('name')
                            <span class="gs-error">{{ $message }}</span>
                        @enderror

                    </div>


                    {{-- Business Name --}}
                    <div class="gs-field">

                        <label for="profile-business-name" class="gs-label">
                            Business name
                        </label>

                        <input
                            id="profile-business-name"
                            name="business_name"
                            type="text"
                            value="{{ old('business_name', $user->business_name) }}"
                            required
                            class="gs-input @error('business_name') border-red-400 @enderror"
                            placeholder="Enter business name"
                        >

                        @error('business_name')
                            <span class="gs-error">{{ $message }}</span>
                        @enderror

                    </div>


                    {{-- Phone --}}
                    <div class="gs-field">

                        <label for="profile-phone" class="gs-label">
                            Phone
                        </label>

                        <input
                            id="profile-phone"
                            name="phone"
                            type="text"
                            value="{{ old('phone', $user->phone) }}"
                            class="gs-input @error('phone') border-red-400 @enderror"
                            placeholder="Enter phone number"
                        >

                        @error('phone')
                            <span class="gs-error">{{ $message }}</span>
                        @enderror

                    </div>


                    {{-- Email --}}
                    <div class="gs-field">

                        <label for="profile-email" class="gs-label">
                            Email
                        </label>

                        <input
                            id="profile-email"
                            type="email"
                            value="{{ $user->email }}"
                            disabled
                            class="gs-input"
                        >

                        <p class="gs-help">
                            Your registered email address.
                        </p>

                    </div>

                </div>


                <div class="gs-actions">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        Save profile
                    </button>
                </div>

            </form>

        </div>

    </section>


    {{-- Footer --}}
    <div class="gs-footer">
        <x-icon name="shield" class="w-4 h-4 text-emerald-500" />
        Grow97 · Secure developer settings
    </div>

</div>

@endsection

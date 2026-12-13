@extends('layouts.app')

@section('title', '')
@section('subtitle', '')

@push('head')
<style>
.cp-password-page {
    --cp-ink: #102a43;
    --cp-muted: #6b7c8f;
    --cp-line: #dce8ee;
    --cp-navy: #123b52;
    --cp-teal: #0f9f86;
    width: 100%;
    max-width: 920px;
    margin: 0 auto;
}

main:has(.cp-password-page) > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
}

.cp-password-hero {
    position: relative;
    overflow: hidden;
    display: grid;
    gap: 14px;
    margin-bottom: 16px;
    padding: 24px;
    border-radius: 24px;
    color: #fff;
    background:
        radial-gradient(circle at 92% 0%, rgba(46, 213, 170, .38), transparent 34%),
        linear-gradient(135deg, #102f46 0%, #0d5260 54%, #0f8f7a 100%);
    box-shadow: 0 18px 38px rgba(16, 42, 67, .18);
}

.cp-password-hero::after {
    content: '';
    position: absolute;
    width: 150px;
    height: 150px;
    right: -45px;
    bottom: -70px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 50%;
}

.cp-password-kicker {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: #b9fff0;
}

.cp-password-kicker span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #55e6bd;
    box-shadow: 0 0 0 6px rgba(85,230,189,.14);
}

.cp-password-hero h1 {
    margin: 0;
    max-width: 620px;
    font-size: clamp(28px, 6vw, 42px);
    line-height: 1.04;
    letter-spacing: -.04em;
}

.cp-password-hero p {
    margin: 0;
    max-width: 580px;
    color: #d9f5f1;
    font-size: 14px;
    line-height: 1.65;
}

.cp-password-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(230px, .65fr);
    gap: 16px;
    align-items: start;
}

.cp-password-card,
.cp-security-card {
    border: 1px solid var(--cp-line);
    border-radius: 22px;
    background: rgba(255,255,255,.94);
    box-shadow: 0 14px 34px rgba(16,42,67,.08);
}

.cp-password-card { padding: 24px; }
.cp-security-card { padding: 20px; }

.cp-field { margin-bottom: 18px; }
.cp-field:last-of-type { margin-bottom: 0; }

.cp-field label {
    display: block;
    margin-bottom: 8px;
    color: var(--cp-ink);
    font-size: 13px;
    font-weight: 850;
}

.cp-field input {
    width: 100%;
    min-height: 50px;
    padding: 0 15px;
    border: 1px solid #cddbe3;
    border-radius: 14px;
    color: var(--cp-ink);
    background: #f9fbfc;
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
}

.cp-field input:focus {
    border-color: var(--cp-teal);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(15,159,134,.12);
}

.cp-field input.cp-input-error {
    border-color: #ef6b73;
    box-shadow: 0 0 0 4px rgba(239,107,115,.10);
}

.cp-error {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    margin-top: 7px;
    color: #c9444d;
    font-size: 12px;
    font-weight: 700;
}

.cp-help {
    margin: 7px 0 0;
    color: var(--cp-muted);
    font-size: 12px;
}

.cp-password-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 24px;
}

.cp-password-actions a,
.cp-password-actions button {
    display: inline-flex;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 18px;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 900;
    text-decoration: none;
}

.cp-cancel {
    border: 1px solid var(--cp-line);
    color: var(--cp-ink);
    background: #fff;
}

.cp-submit {
    border: 1px solid var(--cp-teal);
    color: #fff;
    background: linear-gradient(135deg, var(--cp-teal), #087865);
    box-shadow: 0 10px 22px rgba(15,159,134,.23);
}

.cp-security-title {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 14px;
    color: var(--cp-ink);
    font-size: 15px;
    font-weight: 900;
}

.cp-security-list {
    display: grid;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.cp-security-list li {
    display: grid;
    grid-template-columns: 28px 1fr;
    gap: 9px;
    align-items: start;
    color: var(--cp-muted);
    font-size: 12px;
    line-height: 1.5;
}

.cp-security-list span {
    display: grid;
    width: 28px;
    height: 28px;
    place-items: center;
    border-radius: 9px;
    color: var(--cp-teal);
    background: #e7f8f3;
    font-weight: 900;
}

@media (max-width: 760px) {
    .cp-password-page { margin-top: -4px; }
    .cp-password-hero { padding: 21px 18px; border-radius: 20px; }
    .cp-password-grid { grid-template-columns: 1fr; }
    .cp-password-card { padding: 18px 16px; border-radius: 18px; }
    .cp-security-card { padding: 17px 16px; border-radius: 18px; }
    .cp-password-actions { flex-direction: column-reverse; }
    .cp-password-actions a,
    .cp-password-actions button { width: 100%; min-height: 52px; }
}

@media (prefers-reduced-motion: reduce) {
    .cp-password-page * { transition: none !important; }
}
</style>
@endpush

@section('content')
<div class="cp-password-page">
    <section class="cp-password-hero">
        <div class="cp-password-kicker"><span></span> Account security</div>
        <h1>Protect your CizPay account.</h1>
        <p>Choose a strong, unique password. After the update, other active sessions will be signed out for your protection.</p>
    </section>

    <div class="cp-password-grid">
        <div class="cp-password-card">
            <form method="POST" action="{{ route('password.change') }}">
                @csrf
                @method('PUT')

                <div class="cp-field">
                    <label for="current_password">Current password</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password" @class(['cp-input-error' => $errors->has('current_password')])>
                    @error('current_password')
                        <p class="cp-error"><x-icon name="alert" class="mt-px w-3.5 h-3.5" /> <span>{{ $message }}</span></p>
                    @enderror
                </div>

                <div class="cp-field">
                    <label for="password">New password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" @class(['cp-input-error' => $errors->has('password')])>
                    @error('password')
                        <p class="cp-error"><x-icon name="alert" class="mt-px w-3.5 h-3.5" /> <span>{{ $message }}</span></p>
                    @enderror
                    <p class="cp-help">Use at least 10 characters and avoid passwords used elsewhere.</p>
                </div>

                <div class="cp-field">
                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>

                <div class="cp-password-actions">
                    <a href="{{ route('settings') }}" class="cp-cancel">Cancel</a>
                    <button type="submit" class="cp-submit">
                        <x-icon name="shield" class="w-4 h-4" />
                        Update password
                    </button>
                </div>
            </form>
        </div>

        <aside class="cp-security-card">
            <h2 class="cp-security-title"><x-icon name="shield" class="w-5 h-5 text-emerald-600" /> Security checklist</h2>
            <ul class="cp-security-list">
                <li><span>1</span><div>Use a password that is unique to CizPay.</div></li>
                <li><span>2</span><div>Never share your password or verification code.</div></li>
                <li><span>3</span><div>Review your account if you notice unfamiliar activity.</div></li>
            </ul>
        </aside>
    </div>
</div>
@endsection

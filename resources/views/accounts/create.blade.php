
@extends('layouts.app')

@section('title', '')

@section('back', route('accounts.index'))

@push('head')
<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* =========================================================
   GROW97 — ADD PAYMENT ACCOUNT PAGE
========================================================= */

.account-create-page {
    --primary: #0f9f86;
    --primary-dark: #087865;
    --border: #d8e0ec;
    --text: #19233c;
    --muted: #64718a;

    width: 100%;
    max-width: 1300px;
    margin: 0 auto;
}

main:has(.account-create-page) {
    padding-top: 10px !important;
}

main:has(.account-create-page) > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
}

/* =========================================================
   HERO
========================================================= */

.create-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 20px;
    padding: 22px;
    border: 1px solid #087865;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(115deg,#3023a9,#0f9f86 58%,#745de9);
    box-shadow: 0 10px 25px rgba(67,56,190,.18);
}

.create-hero::after {
    position: absolute;
    content: "";
    width: 200px;
    height: 200px;
    top: -125px;
    right: -65px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    pointer-events: none;
}

.create-back {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 16px;
    color: rgba(255,255,255,.88);
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
}

.create-back:hover {
    color: #fff;
}

.create-back svg {
    width: 17px;
    height: 17px;
}

.create-hero-main {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
}

.create-hero-icon {
    display: grid;
    place-items: center;
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 15px;
    color: #fff;
    background: rgba(255,255,255,.16);
}

.create-hero-icon svg {
    width: 25px;
    height: 25px;
}

.create-hero h1 {
    color: #fff;
    font-size: 24px;
    font-weight: 900;
    line-height: 1.25;
    letter-spacing: -.5px;
}

.create-hero p {
    margin-top: 5px;
    color: rgba(255,255,255,.88);
    font-size: 12px;
    line-height: 1.55;
}

/* =========================================================
   LAYOUT
========================================================= */

.create-layout {
    display: grid;
    grid-template-columns: minmax(0,1.7fr) minmax(260px,.8fr);
    align-items: start;
    gap: 20px;
}

.create-main-card,
.create-side-card {
    border: 1px solid #dce2ed;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(24,33,58,.06);
}

.create-main-card {
    min-width: 0;
    padding: 22px;
}

.create-side {
    display: grid;
    gap: 13px;
}

.create-side-card {
    padding: 17px;
}

.create-side-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #202c46;
    font-size: 13px;
    font-weight: 850;
}

.create-side-title svg {
    width: 19px;
    height: 19px;
    color: #0f9f86;
}

.create-side-text {
    margin-top: 9px;
    color: #68758d;
    font-size: 12px;
    line-height: 1.7;
}

/* =========================================================
   FORM SECTIONS
========================================================= */

.create-section-title {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 13px;
    color: #1e2941;
    font-size: 15px;
    font-weight: 850;
}

.create-section-title svg {
    width: 19px;
    height: 19px;
    color: #0f9f86;
}

.create-section-description {
    margin-top: -7px;
    margin-bottom: 15px;
    color: #758198;
    font-size: 11px;
    line-height: 1.55;
}

/* =========================================================
   PROVIDER OPTIONS
========================================================= */

.provider-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 11px;
    margin-bottom: 21px;
}

.provider-option {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 11px;
    min-width: 0;
    min-height: 111px;
    padding: 14px;
    overflow: hidden;
    border: 1px solid #d9e0eb;
    border-radius: 13px;
    background: #fff;
    cursor: pointer;
    transition: border-color .18s ease, background .18s ease, box-shadow .18s ease;
}

.provider-option:hover {
    border-color: #a8a0ef;
    background: #faf9ff;
}

.provider-option:has(input:checked) {
    border: 2px solid #0f9f86;
    padding: 13px;
    background: #f4f2ff;
    box-shadow: 0 5px 14px rgba(81,69,220,.10);
}

.provider-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.provider-option-icon {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border: 1px solid #e2e6f0;
    border-radius: 11px;
    color: #0f9f86;
    background: #f0efff;
}

.provider-option-icon svg {
    width: 21px;
    height: 21px;
}

.provider-option:has(input:checked) .provider-option-icon {
    color: #fff;
    border-color: #0f9f86;
    background: #0f9f86;
}

.provider-option-body {
    min-width: 0;
    flex: 1;
}

.provider-option-title {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    color: #1d2943;
    font-size: 13px;
    font-weight: 850;
    line-height: 1.4;
}

.provider-option-description {
    margin-top: 5px;
    color: #68758d;
    font-size: 11px;
    line-height: 1.55;
}

.provider-badge {
    display: inline-flex;
    padding: 3px 6px;
    border-radius: 6px;
    font-size: 8px;
    font-weight: 850;
    letter-spacing: .25px;
    text-transform: uppercase;
}

.provider-badge.official {
    color: #087b53;
    background: #ddf8ec;
}

.provider-badge.experimental {
    color: #965500;
    background: #fff0c7;
}

.provider-badge.manual {
    color: #0f9f86;
    background: #eeecff;
}

.provider-selected-mark {
    position: absolute;
    top: 9px;
    right: 9px;
    display: none;
    color: #0f9f86;
}

.provider-selected-mark svg {
    width: 17px;
    height: 17px;
}

.provider-option:has(input:checked) .provider-selected-mark {
    display: block;
}

/* =========================================================
   INPUTS
========================================================= */

.create-form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 14px;
}

.create-field {
    min-width: 0;
}

.create-field.full {
    grid-column: 1 / -1;
}

.create-field label {
    display: block;
    margin-bottom: 6px;
    color: #46536d;
    font-size: 12px;
    font-weight: 750;
}

.create-field input,
.create-field select {
    width: 100%;
    min-width: 0;
    min-height: 44px;
    padding: 10px 12px;
    border: 1px solid #cfd8e6;
    border-radius: 10px;
    color: #24324b;
    background: #fff;
    font-size: 13px;
    outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
}

.create-field input:focus,
.create-field select:focus {
    border-color: #7468e5;
    box-shadow: 0 0 0 3px rgba(81,69,220,.11);
}

.create-field input::placeholder {
    color: #a0a8b8;
}

.create-field-help {
    margin-top: 5px;
    color: #8490a5;
    font-size: 10px;
    line-height: 1.55;
}

.create-divider {
    height: 1px;
    margin: 22px 0;
    background: #e9edf4;
}

/* Provider specific field groups */

.provider-fields[hidden],
.provider-info[hidden] {
    display: none !important;
}

.provider-fields {
    margin-top: 17px;
    padding: 16px;
    border: 1px solid #dce2ef;
    border-radius: 13px;
    background: #f8f9fd;
}

.provider-fields-heading {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: #24314b;
    font-size: 13px;
    font-weight: 850;
}

.provider-fields-heading svg {
    width: 18px;
    height: 18px;
    color: #0f9f86;
}

/* =========================================================
   ENVIRONMENT SELECTOR
========================================================= */

.environment-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
}

.environment-option {
    display: block;
    padding: 12px;
    border: 1px solid #d5deeb;
    border-radius: 10px;
    background: #fff;
    cursor: pointer;
}

.environment-option:has(input:checked) {
    border-color: #0f9f86;
    background: #f2f0ff;
    box-shadow: 0 3px 9px rgba(81,69,220,.08);
}

.environment-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.environment-name {
    display: block;
    color: #24314b;
    font-size: 12px;
    font-weight: 850;
}

.environment-description {
    display: block;
    margin-top: 4px;
    color: #77839a;
    font-size: 10px;
    line-height: 1.45;
}

/* =========================================================
   ADVISORY BOXES
========================================================= */

.create-advisory {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 15px;
    padding: 13px;
    border: 1px solid #f0d99e;
    border-radius: 11px;
    color: #765014;
    background: #fff9e8;
}

.create-advisory > svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
    color: #c18419;
}

.create-advisory-title {
    color: #70470a;
    font-size: 12px;
    font-weight: 850;
}

.create-advisory-text {
    margin-top: 4px;
    color: #795e30;
    font-size: 10px;
    line-height: 1.65;
}

/* =========================================================
   SAVE ACTIONS
========================================================= */

.create-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 23px;
    padding-top: 17px;
    border-top: 1px solid #e7ebf2;
}

.create-actions .btn {
    min-height: 43px;
    justify-content: center;
    font-size: 12px;
}

.create-save-button {
    min-width: 155px;
}

/* =========================================================
   SIDE PANEL
========================================================= */

.create-side-card {
    overflow: hidden;
}

.create-side-card.highlight {
    border-color: #c9c4f7;
    background: linear-gradient(145deg,#fff,#f7f6ff);
}

.create-side-list {
    display: grid;
    gap: 12px;
    margin-top: 13px;
}

.create-side-step {
    display: flex;
    align-items: flex-start;
    gap: 9px;
}

.create-side-number {
    display: grid;
    place-items: center;
    width: 23px;
    height: 23px;
    flex-shrink: 0;
    border-radius: 7px;
    color: #0f9f86;
    background: #eeecff;
    font-size: 10px;
    font-weight: 850;
}

.create-side-step-text {
    color: #64718a;
    font-size: 11px;
    line-height: 1.55;
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    main:has(.account-create-page) {
        padding-top: 8px !important;
    }

    .account-create-page {
        margin: 0 auto;
    }

    .create-hero {
        margin-bottom: 13px;
        padding: 14px;
        border-radius: 15px;
    }

    .create-back {
        margin-bottom: 12px;
        font-size: 11px;
    }

    .create-hero-main {
        gap: 10px;
    }

    .create-hero-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
    }

    .create-hero-icon svg {
        width: 20px;
        height: 20px;
    }

    .create-hero h1 {
        font-size: 18px;
    }

    .create-hero p {
        font-size: 10px;
    }

    .create-layout {
        grid-template-columns: minmax(0,1fr);
        gap: 13px;
    }

    .create-main-card {
        padding: 14px;
        border-radius: 14px;
    }

    .create-side {
        grid-template-columns: minmax(0,1fr);
        gap: 10px;
    }

    .create-side-card {
        padding: 13px;
        border-radius: 13px;
    }

    .create-section-title {
        font-size: 13px;
    }

    .create-section-description {
        font-size: 10px;
    }

    .provider-grid {
        grid-template-columns: minmax(0,1fr);
        gap: 8px;
        margin-bottom: 17px;
    }

    .provider-option {
        min-height: 75px;
        padding: 10px;
        border-radius: 11px;
    }

    .provider-option:has(input:checked) {
        padding: 9px;
    }

    .provider-option-icon {
        width: 37px;
        height: 37px;
        border-radius: 10px;
    }

    .provider-option-icon svg {
        width: 19px;
        height: 19px;
    }

    .provider-option-title {
        font-size: 12px;
    }

    .provider-option-description {
        margin-top: 3px;
        font-size: 10px;
    }

    .provider-badge {
        font-size: 7px;
    }

    .create-form-grid {
        grid-template-columns: minmax(0,1fr);
        gap: 11px;
    }

    .create-field.full {
        grid-column: auto;
    }

    .create-field label {
        font-size: 11px;
    }

    .create-field input,
    .create-field select {
        min-height: 42px;
        font-size: 12px;
    }

    .provider-fields {
        margin-top: 13px;
        padding: 12px;
        border-radius: 11px;
    }

    .provider-fields-heading {
        font-size: 12px;
    }

    .environment-grid {
        gap: 7px;
    }

    .environment-option {
        padding: 9px;
    }

    .environment-name {
        font-size: 11px;
    }

    .environment-description {
        font-size: 9px;
    }

    .create-advisory {
        margin-top: 11px;
        padding: 10px;
    }

    .create-advisory-title {
        font-size: 11px;
    }

    .create-advisory-text {
        font-size: 9px;
    }

    .create-actions {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 7px;
        margin-top: 17px;
        padding-top: 13px;
    }

    .create-actions .btn {
        width: 100%;
        min-height: 42px;
        padding: 8px;
        font-size: 11px;
    }

    .create-save-button {
        min-width: 0;
    }

    .create-side-list {
        gap: 9px;
    }
}

@media (max-width: 360px) {
    .create-hero h1 {
        font-size: 16px;
    }

    .provider-option-title {
        font-size: 11px;
    }

    .create-actions .btn {
        font-size: 10px;
    }
}
</style>
@endpush

@section('content')

@php
    $meta = [
        'paytm_business' => [
            'Paytm for Business',
            'Your Paytm Business QR. Confirmed automatically via MID polling.',
            'bolt',
            'Unofficial / Experimental',
            'experimental',
        ],

        'bharatpe_business' => [
            'BharatPe for Business',
            'Your BharatPe Business QR. Transaction history polling for automatic status checks.',
            'bolt',
            'Unofficial / Experimental',
            'experimental',
        ],

        'phonepe_pg' => [
            'PhonePe PG',
            'Official PhonePe Payment Gateway. UPI, cards and netbanking.',
            'shield',
            'Official',
            'official',
        ],

        'paytm_pg' => [
            'Paytm PG',
            'Official Paytm Payment Gateway with signed APIs.',
            'shield',
            'Official',
            'official',
        ],

        'manual' => [
            'Any UPI ID',
            'Any bank or app. Customer submits UTR and you confirm it.',
            'qr',
            'Manual verification',
            'manual',
        ],
    ];

    $selected = old('provider', '');
@endphp

<div class="account-create-page">

    {{-- =================================================
         HERO
    ================================================== --}}

    <section class="create-hero">

        <a href="{{ route('accounts.index') }}" class="create-back">
            <x-icon name="arrow-left" />
            Back to UPI accounts
        </a>

        <div class="create-hero-main">

            <div class="create-hero-icon">
                <x-icon name="plus" />
            </div>

            <div class="min-w-0">

                <h1>
                    Add payment account
                </h1>

                <p>
                    Customers pay directly into this account.
                    Choose your preferred payment method.
                </p>

            </div>

        </div>

    </section>

    {{-- =================================================
         FORM AND INFORMATION
    ================================================== --}}

    <div class="create-layout">

        {{-- MAIN FORM --}}

        <form
            method="POST"
            action="{{ route('accounts.store') }}"
            class="create-main-card"
        >

            @csrf

            {{-- PROVIDER SELECTION --}}

            <div class="create-section-title">
                <x-icon name="layers" />
                Select account type
            </div>

            <p class="create-section-description">
                Choose how your customers will pay and how payments will be verified.
            </p>

            <div class="provider-grid">

                @foreach ($providers as $key => $provider)

                    @php
                        [
                            $title,
                            $description,
                            $icon,
                            $badge,
                            $badgeClass
                        ] = $meta[$key] ?? [
                            $provider['label'],
                            '',
                            'qr',
                            null,
                            null
                        ];
                    @endphp

                    <label class="provider-option">

                        <input
                            type="radio"
                            name="provider"
                            value="{{ $key }}"
                            @checked($selected === $key)
                            data-provider-choice
                            required
                        >

                        <span class="provider-option-icon">
                            <x-icon :name="$icon" />
                        </span>

                        <span class="provider-option-body">

                            <span class="provider-option-title">

                                {{ $title }}

                                @if ($badge)
                                    <span class="provider-badge {{ $badgeClass }}">
                                        {{ $badge }}
                                    </span>
                                @endif

                            </span>

                            <span class="provider-option-description">
                                {{ $description }}
                            </span>

                        </span>

                        <span class="provider-selected-mark">
                            <x-icon name="check-circle" />
                        </span>

                    </label>

                @endforeach

            </div>

            @error('provider')
                <p class="mb-4 text-xs font-semibold text-red-600">
                    {{ $message }}
                </p>
            @enderror

            <div class="create-divider"></div>

            {{-- BASIC DETAILS --}}

            <div class="create-section-title">
                <x-icon name="user" />
                Account information
            </div>

            <div class="create-form-grid">

                <div class="create-field">

                    <label for="account_label">
                        Account label
                    </label>

                    <input
                        id="account_label"
                        type="text"
                        name="label"
                        value="{{ old('label') }}"
                        maxlength="60"
                        placeholder="e.g. Main shop"
                        required
                    >

                    @error('label')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                <div class="create-field">

                    <label for="payee_name">
                        Business / Payee name
                    </label>

                    <input
                        id="payee_name"
                        type="text"
                        name="payee_name"
                        value="{{ old('payee_name', auth()->user()->displayName()) }}"
                        maxlength="60"
                        placeholder="Registered beneficiary name"
                        required
                    >

                    <p class="create-field-help">
                        Shown to customers while paying.
                    </p>

                    @error('payee_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- UPI ID FOR NON-HOSTED PROVIDERS --}}

                <div
                    class="create-field full provider-fields"
                    data-provider-fields="paytm_business bharatpe_business manual"
                    hidden
                >

                    <div class="provider-fields-heading">
                        <x-icon name="qr" />
                        UPI payment details
                    </div>

                    <label for="upi_id">
                        UPI ID / VPA
                    </label>

                    <input
                        id="upi_id"
                        type="text"
                        name="upi_id"
                        value="{{ old('upi_id') }}"
                        maxlength="100"
                        placeholder="yourname@bank"
                        autocomplete="off"
                        required
                        disabled
                    >

                    <p class="create-field-help">
                        Enter the UPI ID connected to the selected business or bank account.
                    </p>

                    @error('upi_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- =================================================
                 PAYTM BUSINESS FIELDS
            ================================================== --}}

            <div
                class="provider-fields"
                data-provider-fields="paytm_business"
                hidden
            >

                <div class="provider-fields-heading">
                    <x-icon name="bolt" />
                    Paytm for Business credentials
                </div>

                <div class="create-form-grid">

                    <div class="create-field full">

                        <label for="paytm_mid">
                            Paytm Merchant ID (MID)
                        </label>

                        <input
                            id="paytm_mid"
                            type="text"
                            name="mid"
                            value="{{ old('mid') }}"
                            maxlength="40"
                            autocomplete="off"
                            placeholder="Enter Paytm MID"
                            required
                            disabled
                        >

                        <p class="create-field-help">
                            Paytm for Business app / merchant dashboard.
                        </p>

                        @error('mid')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- =================================================
                 BHARATPE FIELDS
            ================================================== --}}

            <div
                class="provider-fields"
                data-provider-fields="bharatpe_business"
                hidden
            >

                <div class="provider-fields-heading">
                    <x-icon name="bolt" />
                    BharatPe Business credentials
                </div>

                <div class="create-form-grid">

                    <div class="create-field full">

                        <label for="bharatpe_merchant_id">
                            BharatPe Merchant ID
                        </label>

                        <input
                            id="bharatpe_merchant_id"
                            type="text"
                            name="bharatpe_merchant_id"
                            value="{{ old('bharatpe_merchant_id') }}"
                            maxlength="80"
                            autocomplete="off"
                            placeholder="Enter BharatPe Merchant ID"
                            required
                            disabled
                        >

                        @error('bharatpe_merchant_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="create-field full">

                        <label for="bharatpe_token">
                            BharatPe Session Token
                        </label>

                        <input
                            id="bharatpe_token"
                            type="password"
                            name="bharatpe_token"
                            value="{{ old('bharatpe_token') }}"
                            maxlength="4096"
                            autocomplete="new-password"
                            placeholder="Paste session token"
                            required
                            disabled
                        >

                        @error('bharatpe_token')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="create-field full">

                        <label for="bharatpe_cookie">
                            BharatPe Session Cookie
                            <span class="text-slate-400 font-normal">(Optional)</span>
                        </label>

                        <input
                            id="bharatpe_cookie"
                            type="password"
                            name="bharatpe_cookie"
                            maxlength="8192"
                            autocomplete="new-password"
                            placeholder="Paste session cookie if required"
                            disabled
                        >

                        @error('bharatpe_cookie')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <p class="create-field-help mt-3">
                    Session credentials are sensitive. Keep them private and use only credentials belonging to your own authorized merchant account.
                </p>

            </div>

            {{-- =================================================
                 HOSTED PG ENVIRONMENT
            ================================================== --}}

            <div
                class="provider-fields"
                data-provider-fields="phonepe_pg paytm_pg"
                hidden
            >

                <div class="provider-fields-heading">
                    <x-icon name="shield" />
                    Payment environment
                </div>

                <div class="environment-grid">

                    <label class="environment-option">

                        <input
                            type="radio"
                            name="environment"
                            value="sandbox"
                            @checked(old('environment', 'sandbox') === 'sandbox')
                            required
                            disabled
                        >

                        <span class="environment-name">
                            Sandbox / Test
                        </span>

                        <span class="environment-description">
                            Test credentials. No real money.
                        </span>

                    </label>

                    <label class="environment-option">

                        <input
                            type="radio"
                            name="environment"
                            value="production"
                            @checked(old('environment') === 'production')
                            required
                            disabled
                        >

                        <span class="environment-name">
                            Production / Live
                        </span>

                        <span class="environment-description">
                            Live credentials and real payments.
                        </span>

                    </label>

                </div>

                @error('environment')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror

            </div>

            {{-- =================================================
                 PAYTM MID
            ================================================== --}}

            <div
                class="provider-fields"
                data-provider-fields="paytm_pg"
                hidden
            >

                <div class="provider-fields-heading">
                    <x-icon name="bolt" />
                    Paytm PG credentials
                </div>

                <div class="create-form-grid">

                    <div class="create-field full">

                        <label for="paytm_pg_mid">
                            Paytm Merchant ID (MID)
                        </label>

                        <input
                            id="paytm_pg_mid"
                            type="text"
                            name="mid"
                            value="{{ old('mid') }}"
                            maxlength="40"
                            autocomplete="off"
                            placeholder="Enter Paytm MID"
                            required
                            disabled
                        >

                    </div>

                    <div class="create-field full">

                        <label for="merchant_key">
                            Merchant Key
                        </label>

                        <input
                            id="merchant_key"
                            type="password"
                            name="merchant_key"
                            value="{{ old('merchant_key') }}"
                            maxlength="100"
                            autocomplete="new-password"
                            placeholder="Enter Merchant Key"
                            required
                            disabled
                        >

                        <p class="create-field-help">
                            Paytm merchant dashboard → Developer settings → API keys.
                        </p>

                    </div>

                    <div class="create-field full">

                        <label for="website_name">
                            Website name
                        </label>

                        <input
                            id="website_name"
                            type="text"
                            name="website_name"
                            value="{{ old('website_name') }}"
                            maxlength="40"
                            placeholder="WEBSTAGING / DEFAULT"
                            disabled
                        >

                        <p class="create-field-help">
                            Leave empty to use WEBSTAGING for sandbox or DEFAULT for production.
                        </p>

                    </div>

                </div>

            </div>

            {{-- =================================================
                 PHONEPE PG
            ================================================== --}}

            <div
                class="provider-fields"
                data-provider-fields="phonepe_pg"
                hidden
            >

                <div class="provider-fields-heading">
                    <x-icon name="shield" />
                    PhonePe PG credentials
                </div>

                <div class="create-form-grid">

                    <div class="create-field full">

                        <label for="client_id">
                            PhonePe Client ID
                        </label>

                        <input
                            id="client_id"
                            type="text"
                            name="client_id"
                            value="{{ old('client_id') }}"
                            maxlength="150"
                            autocomplete="off"
                            placeholder="Enter Client ID"
                            required
                            disabled
                        >

                        @error('client_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="create-field">

                        <label for="client_version">
                            Client Version
                        </label>

                        <input
                            id="client_version"
                            type="text"
                            name="client_version"
                            value="{{ old('client_version', '1') }}"
                            maxlength="10"
                            placeholder="e.g. 1"
                            required
                            disabled
                        >

                        @error('client_version')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="create-field">

                        <label for="client_secret">
                            Client Secret
                        </label>

                        <input
                            id="client_secret"
                            type="password"
                            name="client_secret"
                            value="{{ old('client_secret') }}"
                            maxlength="200"
                            autocomplete="new-password"
                            placeholder="Enter Client Secret"
                            required
                            disabled
                        >

                        @error('client_secret')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- =================================================
                 PROVIDER ADVISORIES
            ================================================== --}}

            <div
                class="create-advisory provider-info"
                data-provider-info="paytm_business"
                hidden
            >
                <x-icon name="alert" />

                <div>
                    <div class="create-advisory-title">
                        Paytm for Business Integration Advisory
                    </div>

                    <p class="create-advisory-text">
                        Status verification relies on an unofficial merchant status endpoint without signed response verification or API SLAs. Paytm may rate-limit, change or discontinue the endpoint. For production-critical operations, an official payment gateway is recommended.
                    </p>
                </div>
            </div>

            <div
                class="create-advisory provider-info"
                data-provider-info="bharatpe_business"
                hidden
            >
                <x-icon name="alert" />

                <div>
                    <div class="create-advisory-title">
                        BharatPe Integration Advisory
                    </div>

                    <p class="create-advisory-text">
                        Automatic status verification depends on the configured BharatPe merchant integration and session credentials. Provider changes, expired sessions or access restrictions may affect status checks. Use only your own authorized merchant credentials.
                    </p>
                </div>
            </div>

            <div
                class="create-advisory provider-info"
                data-provider-info="manual"
                hidden
            >
                <x-icon name="alert" />

                <div>
                    <div class="create-advisory-title">
                        Commercial UPI Compliance Advisory
                    </div>

                    <p class="create-advisory-text">
                        For commercial collections, use a registered merchant or current-account VPA. Personal savings-account VPAs used for business collections may face restrictions under bank terms. This gateway does not independently verify bank account ownership or legal account classification.
                    </p>
                </div>
            </div>

            {{-- DAILY LIMIT --}}

            <div class="create-divider"></div>

            <div class="create-form-grid">

                <div class="create-field full">

                    <label for="daily_limit">
                        Daily limit (₹)
                    </label>

                    <input
                        id="daily_limit"
                        type="number"
                        name="daily_limit"
                        min="1"
                        max="10000000"
                        step="1"
                        value="{{ old('daily_limit', '100000') }}"
                        placeholder="100000"
                    >

                    <p class="create-field-help">
                        Maximum amount this account accepts per day. Leave empty for no limit.
                    </p>

                    @error('daily_limit')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- FORM ACTIONS --}}

            <div class="create-actions">

                <a
                    href="{{ route('accounts.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn btn-primary create-save-button"
                >
                    <x-icon name="check" class="w-4 h-4" />
                    Save account
                </button>

            </div>

        </form>

        {{-- =================================================
             RIGHT SIDE INFORMATION
        ================================================== --}}

        <aside class="create-side">

            <div class="create-side-card highlight">

                <div class="create-side-title">
                    <x-icon name="shield" />
                    Your money stays yours
                </div>

                <p class="create-side-text">
                    Payments go straight to your own UPI or PG account.
                    {{ config('app.name') }} creates the payment and checks its status.
                    We never hold or settle your funds.
                </p>

            </div>

            <div class="create-side-card">

                <div class="create-side-title">
                    <x-icon name="list" />
                    How it works
                </div>

                <div class="create-side-list">

                    <div class="create-side-step">
                        <span class="create-side-number">1</span>
                        <span class="create-side-step-text">
                            Choose an account type and enter the required details.
                        </span>
                    </div>

                    <div class="create-side-step">
                        <span class="create-side-number">2</span>
                        <span class="create-side-step-text">
                            Save your account and configure its daily limit.
                        </span>
                    </div>

                    <div class="create-side-step">
                        <span class="create-side-number">3</span>
                        <span class="create-side-step-text">
                            Select a default account or use your rotation setting.
                        </span>
                    </div>

                </div>

            </div>

            <div
                class="create-side-card provider-info"
                data-provider-info="phonepe_pg paytm_pg"
                hidden
            >

                <div class="create-side-title">
                    <x-icon name="shield" />
                    Official PG checkout
                </div>

                <p class="create-side-text">
                    Customers are sent to the payment provider's secure checkout.
                    Payment status is verified through its official Status API.
                    Settlement and charges follow your provider agreement.
                </p>

            </div>

            <div
                class="create-side-card provider-info"
                data-provider-info="paytm_business"
                hidden
            >

                <div class="create-side-title">
                    <x-icon name="bolt" />
                    Paytm Business
                </div>

                <p class="create-side-text">
                    Uses the configured Paytm merchant status endpoint for automatic status checks. Endpoint availability and response behavior may change.
                </p>

            </div>

            <div
                class="create-side-card provider-info"
                data-provider-info="bharatpe_business"
                hidden
            >

                <div class="create-side-title">
                    <x-icon name="bolt" />
                    BharatPe Business
                </div>

                <p class="create-side-text">
                    Requires the merchant ID and valid session credentials used by your configured BharatPe integration.
                </p>

            </div>

            <div
                class="create-side-card provider-info"
                data-provider-info="manual"
                hidden
            >

                <div class="create-side-title">
                    <x-icon name="receipt" />
                    Manual verification
                </div>

                <p class="create-side-text">
                    Customer pays to the UPI ID and submits the 12-digit UTR. You verify it against your bank or UPI app and approve the payment.
                </p>

            </div>

        </aside>

    </div>

</div>

@endsection

@push('scripts')
<script nonce="{{ $csp_nonce ?? '' }}">
(() => {

    const initializeProviderForm = () => {

        const choices = Array.from(
            document.querySelectorAll('[data-provider-choice]')
        );

        const fieldGroups = Array.from(
            document.querySelectorAll('[data-provider-fields]')
        );

        const infoGroups = Array.from(
            document.querySelectorAll('[data-provider-info]')
        );

        const syncProvider = () => {

            const selected = document.querySelector(
                'input[name="provider"]:checked'
            )?.value || '';

            fieldGroups.forEach((group) => {

                const allowed = (group.dataset.providerFields || '')
                    .split(/\s+/)
                    .filter(Boolean);

                const visible = allowed.includes(selected);

                group.hidden = !visible;

                group.querySelectorAll('input,select,textarea').forEach((field) => {
                    field.disabled = !visible;
                });

            });

            infoGroups.forEach((group) => {

                const allowed = (group.dataset.providerInfo || '')
                    .split(/\s+/)
                    .filter(Boolean);

                group.hidden = !allowed.includes(selected);

            });

        };

        choices.forEach((choice) => {
            choice.addEventListener('change', syncProvider);
        });

        syncProvider();

    };

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeProviderForm,
            { once: true }
        );

    } else {

        initializeProviderForm();

    }

})();
</script>
@endpush

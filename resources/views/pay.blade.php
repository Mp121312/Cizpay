
@extends('layouts.base')
@section('title', 'Grow97 Payment - ₹'.number_format($order->amount, 2))

@php
    $cspNonce = $csp_nonce ?? '';

    // Active merchant name from the saved payment account.
    $account = $order->paymentAccount;

    $merchantFallback = $order->user
        ? $order->user->displayName()
        : config('app.name', 'Grow97');

    $rawIntent = $order->upiIntentUrl() ?? '';
    $intentQuery = [];

    if ($rawIntent !== '') {
        $parsedIntentUrl = parse_url($rawIntent);

        if (!empty($parsedIntentUrl['query'])) {
            parse_str($parsedIntentUrl['query'], $intentQuery);
        }
    }

    $activePayeeName = trim((string) (
        data_get($account, 'payee_name')
        ?? data_get($account, 'merchant_name')
        ?? data_get($account, 'holder_name')
        ?? ($intentQuery['pn'] ?? '')
    ));

    $merchant = $activePayeeName !== ''
        ? $activePayeeName
        : $merchantFallback;

    $activePayeeName = $merchant;

    $amount = number_format($order->amount, 2);
    $upiAmount = number_format((float) $order->amount, 2, '.', '');
    $orderNumber = $order->order_no;

    $expiryDate = $order->expires_at
        ?? now()->addMinutes((int) config('gateway.order_expiry_minutes', 15));

    $totalSeconds = max(1, $order->created_at->diffInSeconds($expiryDate));
    $expiresAtMs = $expiryDate->getTimestampMs();

    $recoveryEndsAtMs = $order->expires_at
        ? $order->expires_at->copy()->addHours(
            (int) config('gateway.late_payment_grace_hours', 24)
        )->getTimestampMs()
        : 0;

    $merchantInitials = collect(preg_split('/\s+/', trim($merchant)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->implode('');

    $activeUpiId = data_get($account, 'upi_id')
        ?? data_get($account, 'vpa')
        ?? data_get($account, 'upi')
        ?? ($intentQuery['pa'] ?? '');

    $activeMerchantCode = data_get($account, 'merchant_code')
        ?? data_get($account, 'mcc')
        ?? ($intentQuery['mc'] ?? '');

    $activeSignature = data_get($account, 'signature')
        ?? data_get($account, 'sign')
        ?? ($intentQuery['sign'] ?? '');
@endphp

@push('head')

<meta name="robots" content="noindex">
<meta name="theme-color" content="#363795">

<link
    rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
>

<style @if($cspNonce !== '') nonce="{{ $cspNonce }}" @endif>

/* =====================================================
   GROW97 PAYMENT PAGE
===================================================== */

:root {
    --primary: #4e54c8;
    --primary-dark: #363795;
    --secondary: #8f94fb;
    --accent: #00b09b;
    --danger: #ff4757;
    --success: #2ed573;
    --warning: #ffa502;
    --light: #f5f6fa;
    --dark: #2f3542;
    --gray: #a4b0be;
    --white: #ffffff;
    --card-bg: rgba(255, 255, 255, 0.95);
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    --transition: all 0.25s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    -webkit-tap-highlight-color: transparent;
}

html,
body {
    width: 100%;
    min-width: 0;
    margin: 0;
    -webkit-text-size-adjust: 100%;
    scroll-behavior: smooth;
}

body {
    overflow-x: hidden;
}

/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes fadeInUp {
    from {
        transform: translate3d(0, 18px, 0);
        opacity: 0;
    }
    to {
        transform: translate3d(0, 0, 0);
        opacity: 1;
    }
}

@keyframes shine {
    0% {
        transform: translateX(-100%) skewX(-30deg);
    }
    100% {
        transform: translateX(100%) skewX(-30deg);
    }
}

@keyframes timerPulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(229, 57, 53, 0);
    }
    50% {
        box-shadow: 0 0 0 6px rgba(229, 57, 53, .035);
    }
}

@keyframes qrPulse {
    0%, 100% {
        box-shadow: 0 15px 35px rgba(78, 84, 200, 0.16);
    }
    50% {
        box-shadow: 0 15px 40px rgba(78, 84, 200, 0.23);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-4px);
    }
}

@keyframes galaxyGlow {
    0%, 100% { opacity: .38; }
    50% { opacity: .65; }
}

@keyframes shootingStar {
    0% {
        opacity: 0;
        transform: translate3d(0, 0, 0) rotate(-35deg);
    }
    3% { opacity: 1; }
    12% { opacity: .8; }
    20%, 100% {
        opacity: 0;
        transform: translate3d(150vw, 75vh, 0) rotate(-35deg);
    }
}

/* =====================================================
   PAYMENT SUCCESS ANIMATION
===================================================== */

@keyframes successOverlayIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes successCardIn {
    0% {
        opacity: 0;
        transform: translateY(12px) scale(.94);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes successCheckIn {
    0% {
        opacity: 0;
        transform: scale(.3) rotate(-25deg);
    }
    65% {
        opacity: 1;
        transform: scale(1.12) rotate(5deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0);
    }
}

@keyframes successRing {
    0% {
        transform: scale(.75);
        opacity: .7;
    }
    100% {
        transform: scale(1.35);
        opacity: 0;
    }
}

.pp-success-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(18, 24, 45, .32);

    opacity: 0;
    visibility: hidden;
    pointer-events: none;

    transition:
        opacity .2s ease,
        visibility .2s ease;
}

.pp-success-overlay.show {
    opacity: 1;
    visibility: visible;
    animation: successOverlayIn .2s ease forwards;
}

.pp-success-card {
    width: 100%;
    max-width: 265px;

    padding: 24px 20px 21px;

    border-radius: 17px;
    background: #ffffff;

    box-shadow: 0 18px 55px rgba(0, 0, 0, .18);

    text-align: center;
    opacity: 0;
}

.pp-success-overlay.show .pp-success-card {
    animation: successCardIn .35s ease forwards;
}

.pp-success-icon {
    position: relative;

    width: 58px;
    height: 58px;

    margin: 0 auto 13px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;
    background: #e9fbf1;
    color: #0c9b69;
}

.pp-success-icon::before {
    content: '';

    position: absolute;
    inset: -5px;

    border: 2px solid rgba(46, 213, 115, .35);
    border-radius: 50%;

    animation: successRing .9s ease-out infinite;
}

.pp-success-icon svg {
    width: 29px;
    height: 29px;

    stroke: #0c9b69;
    stroke-width: 3;
    fill: none;

    stroke-linecap: round;
    stroke-linejoin: round;

    animation: successCheckIn .45s cubic-bezier(.2,.8,.2,1) both;
}

.pp-success-title {
    display: block;
    color: #20263a;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.4;
}

.pp-success-subtitle {
    display: block;
    margin-top: 5px;
    color: #718096;
    font-size: 12px;
    font-weight: 500;
}

/* =====================================================
   PAGE BACKGROUND
===================================================== */

.pp-page {
    position: relative;
    isolation: isolate;

    width: 100%;
    min-height: 100vh;
    min-height: 100dvh;

    padding: 20px;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow-x: hidden;

    background:
        radial-gradient(
            circle at 12% 15%,
            rgba(143, 148, 251, .32),
            transparent 35%
        ),
        radial-gradient(
            circle at 90% 80%,
            rgba(0, 176, 155, .14),
            transparent 38%
        ),
        linear-gradient(
            135deg,
            var(--primary-dark),
            var(--primary)
        );
}

.pp-page::before,
.pp-page::after {
    content: '';
    position: fixed;
    z-index: 1;

    width: 330px;
    height: 330px;

    border-radius: 50%;
    pointer-events: none;

    filter: blur(12px);
}

.pp-page::before {
    top: -170px;
    left: -130px;

    background: radial-gradient(
        circle,
        rgba(190, 160, 255, .38),
        rgba(110, 120, 255, .1) 45%,
        transparent 72%
    );

    animation: galaxyGlow 12s ease-in-out infinite;
}

.pp-page::after {
    right: -145px;
    bottom: -175px;

    background: radial-gradient(
        circle,
        rgba(70, 210, 255, .25),
        rgba(120, 100, 255, .1) 45%,
        transparent 72%
    );

    animation: galaxyGlow 16s ease-in-out infinite reverse;
}

/* =====================================================
   PARTICLES CANVAS
===================================================== */

.pp-particles {
    position: fixed;
    inset: 0;

    width: 100%;
    height: 100%;

    z-index: 2;

    display: block;
    pointer-events: none;
}

/* Shooting stars */

.pp-shooting-star {
    position: fixed;
    z-index: 3;

    width: 130px;
    height: 2px;

    border-radius: 50%;
    opacity: 0;
    pointer-events: none;

    background: linear-gradient(
        90deg,
        transparent,
        rgba(190, 220, 255, .7),
        #ffffff
    );

    box-shadow:
        0 0 8px #ffffff,
        0 0 18px rgba(150, 190, 255, .8);

    animation: shootingStar 11s linear infinite;
}

.pp-shooting-star.s1 {
    top: 12%;
    left: -25%;
    animation-delay: 1s;
}

.pp-shooting-star.s2 {
    top: 42%;
    left: -25%;
    width: 105px;
    animation-delay: 4.5s;
}

.pp-shooting-star.s3 {
    top: 76%;
    left: -25%;
    width: 120px;
    animation-delay: 7s;
}

/* =====================================================
   MAIN CONTAINER
===================================================== */

.pp-wrapper {
    position: relative;
    z-index: 10;

    width: 100%;
    max-width: 420px;

    margin: auto;

    animation: fadeInUp .65s ease-out both;

    opacity: 0;
    transform: translate3d(0, 18px, 0);
}

.pp-container {
    width: 100%;

    background: var(--card-bg);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    box-shadow: var(--shadow);

    border-radius: 20px;
    overflow: hidden;

    border: 1px solid rgba(255, 255, 255, .3);
}

/* =====================================================
   HEADER SECTION
===================================================== */

.pp-header {
    background: linear-gradient(
        135deg,
        var(--primary),
        var(--primary-dark)
    );

    color: var(--white);

    padding: 25px 20px;

    display: flex;
    flex-direction: column;
    align-items: center;

    position: relative;
    overflow: hidden;

    text-align: center;

    border-bottom: 3px solid rgba(255, 255, 255, .1);
}

.pp-header::before {
    content: '';

    position: absolute;
    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    background: linear-gradient(
        to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, .1) 50%,
        rgba(255, 255, 255, 0) 100%
    );

    transform: translateX(-100%) skewX(-30deg);

    animation: shine 3.5s ease-in-out infinite;

    pointer-events: none;
}

.pp-header-content {
    position: relative;
    z-index: 2;
    width: 100%;
}

/* =====================================================
   BHIM ICON
===================================================== */

.pp-logo-container {
    width: 70px;
    height: 70px;

    margin: 0 auto 10px;

    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    background: var(--white);

    border-radius: 50%;
    padding: 5px;

    box-shadow: 0 5px 15px rgba(0, 0, 0, .1);

    animation: float 4s ease-in-out infinite;

    overflow: hidden;
}

.pp-logo {
    width: 60px;
    height: 60px;

    border-radius: 50%;

    object-fit: contain;

    background: #ffffff;

    border: 0;

    position: relative;
    z-index: 2;

    display: block;
}

/* Merchant name */

.pp-merchant-name {
    font-weight: 700;
    font-size: 18px;

    text-shadow: 0 2px 5px rgba(0, 0, 0, .2);

    margin-bottom: 5px;

    letter-spacing: .5px;

    overflow-wrap: anywhere;
}

/* Verified badge */

.pp-verified-badge {
    font-size: 12px;

    background: linear-gradient(
        135deg,
        var(--success),
        #26de81
    );

    padding: 4px 12px;

    border-radius: 20px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    box-shadow: 0 4px 10px rgba(46, 213, 115, .3);

    backdrop-filter: blur(5px);

    font-weight: 600;
}

.pp-verified-badge svg {
    width: 13px;
    height: 13px;
    margin-right: 5px;
    flex: 0 0 13px;
}

/* Amount */

.pp-amount-container {
    margin-top: 15px;

    display: flex;
    flex-direction: column;
    align-items: center;

    color: var(--white);
}

.pp-amount-display {
    font-size: 28px;
    font-weight: bold;

    text-shadow: 0 2px 5px rgba(0, 0, 0, .2);

    letter-spacing: 1px;

    font-variant-numeric: tabular-nums;
}

/* =====================================================
   TIMER SECTION
===================================================== */

.pp-timer {
    background: rgba(248, 248, 248, .95);

    padding: 12px;

    text-align: center;

    font-weight: bold;
    color: var(--danger);

    font-size: 15px;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    border-bottom: 1px solid rgba(0, 0, 0, .05);

    animation: timerPulse 3s ease-in-out infinite;
}

.pp-timer svg {
    width: 16px;
    height: 16px;
    flex: 0 0 16px;
}

.pp-timer-label {
    font-size: 15px;
    font-weight: 700;
    color: var(--danger);
}

.pp-timer-value {
    display: inline;

    color: var(--danger);

    font-family: 'Poppins', sans-serif;

    font-size: 15px;
    font-weight: 800;

    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

/* =====================================================
   QR CODE SECTION
===================================================== */

.pp-qr-section {
    padding: 25px 20px;
    text-align: center;
    border-bottom: 1px solid rgba(0, 0, 0, .05);
}

.pp-qr-container {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.pp-qr-image {
    width: 220px;
    height: 220px;

    border: 1px solid #eee;
    padding: 12px;
    border-radius: 15px;

    box-shadow: 0 15px 35px rgba(0, 0, 0, .1);

    background: var(--white);

    animation: qrPulse 3s ease-in-out infinite;
    transition: var(--transition);

    object-fit: contain;
    display: block;
}

.pp-scan-text {
    color: var(--dark);
    margin-bottom: 20px;
    font-size: 15px;
    line-height: 1.5;
    opacity: .8;
    font-weight: 500;
}

/* =====================================================
   DOWNLOAD BUTTON
===================================================== */

.pp-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 0 20px 20px;
}

.pp-button {
    padding: 14px;

    border-radius: 12px;

    font-size: 16px;
    font-weight: 600;

    border: none;
    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    transition: var(--transition);

    position: relative;
    overflow: hidden;

    z-index: 1;

    width: 100%;
    min-height: 50px;

    font-family: 'Poppins', sans-serif;
}

.pp-button::before {
    content: '';

    position: absolute;
    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    background: linear-gradient(
        to right,
        rgba(255, 255, 255, .1) 0%,
        rgba(255, 255, 255, .3) 50%,
        rgba(255, 255, 255, .1) 100%
    );

    transform: translateX(-100%);
    transition: transform .6s ease;
}

.pp-button:hover::before {
    transform: translateX(100%);
}

.pp-button:active {
    transform: translateY(0);
}

.pp-button svg {
    width: 19px;
    height: 19px;
    flex: 0 0 19px;
}

.pp-button-primary {
    background: linear-gradient(
        135deg,
        var(--primary),
        var(--primary-dark)
    );

    color: var(--white);

    box-shadow: 0 8px 20px rgba(78, 84, 200, .3);
}

.pp-button-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(78, 84, 200, .4);
}

.pp-button-primary:disabled {
    opacity: .65;
    cursor: wait;
}

/* =====================================================
   PAYTM AND GOOGLE PAY BUTTONS
===================================================== */

.pp-app-buttons {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    padding: 0 20px 20px;
}

.pp-app-button {
    width: 100%;
    min-width: 0;
    min-height: 70px;

    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;

    gap: 5px;

    padding: 8px;

    border: 1px solid rgba(0, 0, 0, .06);
    border-radius: 13px;

    background: #ffffff;
    color: #2f3542;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;

    box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
    transition: var(--transition);
}

.pp-app-button img {
    width: 35px;
    height: 35px;
    object-fit: contain;
    border-radius: 7px;
}

.pp-app-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(0, 0, 0, .13);
}

.pp-app-button:active {
    transform: scale(.98);
}

.pp-app-button:disabled {
    opacity: .65;
    cursor: wait;
}

.pp-share-status {
    grid-column: 1 / -1;
    min-height: 18px;
    text-align: center;
    color: #718096;
    font-size: 11px;
    padding: 0 5px;
}

/* =====================================================
   FOOTER SECTION
===================================================== */

.pp-footer {
    padding: 20px;

    background: linear-gradient(
        135deg,
        #f5f5f5,
        #e0e0e0
    );

    text-align: center;
    font-size: 13px;
    color: #666;

    border-top: 1px solid rgba(0, 0, 0, .05);
    position: relative;
}

.pp-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;

    width: 100%;
    height: 3px;

    background: linear-gradient(
        90deg,
        var(--primary),
        var(--primary-dark),
        var(--primary)
    );
}

.pp-footer-text {
    margin-bottom: 10px;
    font-weight: 500;
    color: #444;
}

.pp-security-badges {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.pp-security-badge {
    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 11px;

    background: rgba(255, 255, 255, .8);

    padding: 5px 9px;
    border-radius: 15px;

    box-shadow: 0 3px 10px rgba(0, 0, 0, .05);

    color: #555;
    font-weight: 600;
}

.pp-security-badge svg {
    width: 12px;
    height: 12px;
    margin-right: 4px;
    color: var(--primary);
}

/* =====================================================
   PAYMENT STATUS
===================================================== */

.pp-state {
    padding: 35px 22px;

    display: flex;
    flex-direction: column;
    align-items: center;

    text-align: center;
}

.pp-state-icon {
    width: 72px;
    height: 72px;
    margin-bottom: 16px;

    display: grid;
    place-items: center;

    border-radius: 50%;
}

.pp-state-icon svg {
    width: 34px;
    height: 34px;
}

.pp-state-icon.success {
    color: #fff;
    background: #2ed573;
    box-shadow: 0 8px 24px rgba(46, 213, 115, .25);
}

.pp-state-icon.review {
    color: #0284c7;
    background: #e0f2fe;
}

.pp-state-icon.expired {
    color: #64748b;
    background: #f1f5f9;
}

.pp-state-icon.hosted {
    color: #fff;
    background: var(--primary);
}

.pp-state h2 {
    margin: 0;
    color: #2f3542;
    font-size: 21px;
    font-weight: 800;
}

.pp-state p {
    max-width: 340px;
    margin-top: 9px;
    color: #747d8c;
    font-size: 13px;
    line-height: 1.6;
}

.pp-state-info {
    width: 100%;
    max-width: 320px;
    margin-top: 19px;
    overflow: hidden;

    border: 1px solid #e7eaf0;
    border-radius: 12px;

    background: #fff;
    text-align: left;
}

.pp-state-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 13px;
    font-size: 12px;
}

.pp-state-row + .pp-state-row {
    border-top: 1px solid #edf0f5;
}

.pp-state-row dt {
    color: #8992a1;
}

.pp-state-row dd {
    max-width: 65%;
    overflow: hidden;
    color: #2f3542;
    font-weight: 700;
    text-align: right;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.pp-state-alert,
.pp-state-error {
    width: 100%;
    max-width: 330px;
    margin-top: 15px;
    padding: 12px;

    border: 1px solid #fde68a;
    border-radius: 12px;

    background: #fffbeb;
    color: #92400e;

    font-size: 12px;
    line-height: 1.5;
    text-align: left;
}

.pp-state-error {
    border-color: #fecaca;
    background: #fef2f2;
    color: #b91c1c;
}

.pp-state-note {
    margin-top: 18px;
    color: #929baa;
    font-size: 11px;
}

.pp-state-button {
    width: 100%;
    max-width: 320px;
    min-height: 48px;
    margin-top: 18px;
    padding: 12px;

    border: 0;
    border-radius: 12px;

    background: linear-gradient(
        135deg,
        var(--primary),
        var(--primary-dark)
    );

    color: #fff;

    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

/* =====================================================
   MOBILE RESPONSIVE
===================================================== */

@media (max-width: 480px) {

    .pp-page {
        padding: 20px 20px;
        align-items: center;
    }

    .pp-container {
        border-radius: 15px;
    }

    .pp-header {
        padding: 20px 15px;
    }

    .pp-logo-container {
        width: 60px;
        height: 60px;
    }

    .pp-logo {
        width: 50px;
        height: 50px;
    }

    .pp-merchant-name {
        font-size: 16px;
    }

    .pp-amount-display {
        font-size: 24px;
    }

    .pp-timer {
        padding: 12px;
        font-size: 14px;
    }

    .pp-timer-label {
        font-size: 14px;
    }

    .pp-timer-value {
        font-size: 14px;
    }

    .pp-qr-section {
        padding: 25px 20px;
    }

    .pp-qr-image {
        width: 200px;
        height: 200px;
    }

    .pp-scan-text {
        font-size: 14px;
    }

    .pp-actions {
        padding: 0 15px 15px;
    }

    .pp-button {
        padding: 12px;
        font-size: 14px;
    }

    .pp-app-buttons {
        padding: 0 15px 15px;
        gap: 8px;
    }

    .pp-app-button {
        min-height: 66px;
        font-size: 11px;
    }

    .pp-app-button img {
        width: 32px;
        height: 32px;
    }

    .pp-footer {
        padding: 20px 15px;
    }
}

/* =====================================================
   SMALL PHONES
===================================================== */

@media (max-width: 350px) {

    .pp-page {
        padding: 16px 12px;
    }

    .pp-logo-container {
        width: 55px;
        height: 55px;
    }

    .pp-logo {
        width: 45px;
        height: 45px;
    }

    .pp-qr-image {
        width: 190px;
        height: 190px;
    }

    .pp-timer {
        gap: 6px;
        font-size: 12px;
    }

    .pp-timer-label,
    .pp-timer-value {
        font-size: 12px;
    }

    .pp-app-button {
        font-size: 10px;
    }
}

/* =====================================================
   REDUCED MOTION
===================================================== */

@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}

</style>
@endpush

@section('body')

<div class="pp-page">

    {{-- PARTICLES CANVAS --}}

    <canvas
        id="pp-particles-canvas"
        class="pp-particles"
        aria-hidden="true"
    ></canvas>

    {{-- SHOOTING STARS --}}

    <div class="pp-shooting-star s1" aria-hidden="true"></div>
    <div class="pp-shooting-star s2" aria-hidden="true"></div>
    <div class="pp-shooting-star s3" aria-hidden="true"></div>

    {{-- MAIN PAYMENT CARD --}}

    <div class="pp-wrapper">

        <div class="pp-container">

            {{-- MERCHANT HEADER --}}

            <header class="pp-header">

                <div class="pp-header-content">

                    {{-- LOCAL BHIM ICON --}}

                    <div class="pp-logo-container">

                        <img
                            src="{{ asset('images/upi/bhim.png') }}"
                            class="pp-logo"
                            alt="BHIM App Icon"
                            loading="eager"
                            decoding="async"
                        >

                    </div>

                    {{-- DEFAULT PAYMENT ACCOUNT MERCHANT NAME --}}

                    <h1 class="pp-merchant-name">
                        {{ $merchant }}
                    </h1>

                    {{-- VERIFIED BADGE --}}

                    <div class="pp-verified-badge">

                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1 14.2-4-4 1.4-1.4L11 13.4l4.6-4.6L17 10.2l-6 6Z"/>
                        </svg>

                        Verified Merchant

                    </div>

                    {{-- AMOUNT --}}

                    <div class="pp-amount-container">

                        <div class="pp-amount-display">
                            ₹{{ $amount }}
                        </div>

                    </div>

                </div>

            </header>

            {{-- COUNTDOWN TIMER --}}

            @if ($order->isPending() && !$order->paymentAccount->isHosted())

                <div class="pp-timer">

                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5v5.2l3.2 1.9-.9 1.5L11 13V7h2Z"/>
                    </svg>

                    <span class="pp-timer-label">
                        Complete payment in
                    </span>

                    <span data-timeout class="pp-timer-value">
                        --:--
                    </span>

                </div>

            @endif

            {{-- MAIN PAYMENT CONTENT --}}

            @if ($order->status === 'paid')

                <div class="pp-state">

                    <div class="pp-state-icon success">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12.5 4.5 4.5L19 7.5"/>
                        </svg>

                    </div>

                    <h2>Payment Successful</h2>

                    <p>
                        ₹{{ $amount }} paid to {{ $merchant }}
                    </p>

                    <dl class="pp-state-info">

                        @if ($order->utr)

                            <div class="pp-state-row">
                                <dt>UTR</dt>
                                <dd>{{ $order->utr }}</dd>
                            </div>

                        @endif

                        <div class="pp-state-row">
                            <dt>Paid at</dt>
                            <dd>{{ $order->paid_at?->format('d M Y, h:i A') }}</dd>
                        </div>

                    </dl>

                    <p class="pp-state-note">
                        You can safely close this page.
                    </p>

                </div>

            @elseif ($order->status === 'review')

                <div class="pp-state">

                    <div class="pp-state-icon review">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>

                    </div>

                    <h2>Verifying Your Payment</h2>

                    <p>
                        {{ $merchant }} is confirming your UTR with their bank. This page updates automatically once approved.
                    </p>

                    <dl class="pp-state-info">

                        <div class="pp-state-row">
                            <dt>Your UTR</dt>
                            <dd>{{ $order->customer_utr }}</dd>
                        </div>

                        <div class="pp-state-row">
                            <dt>Submitted</dt>
                            <dd>{{ $order->utr_submitted_at?->format('d M, h:i A') }}</dd>
                        </div>

                    </dl>

                    <p class="pp-state-note">
                        Don't pay again. You can close this page.
                    </p>

                </div>

            @elseif ($order->status === 'expired')

                <div class="pp-state">

                    <div class="pp-state-icon expired">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>

                    </div>

                    <h2>Payment Link Expired</h2>

                    @if ($order->canRecoverLatePayment())

                        <p>
                            Already paid? Don't pay again. We can still check with the provider until
                            {{ $order->expires_at->copy()->addHours((int) config('gateway.late_payment_grace_hours', 24))->format('d M, h:i A') }}.
                        </p>

                    @endif

                    @if ($order->acceptsCustomerUtr())

                        <p>
                            If you already paid, submit your UTR below so the merchant can confirm it.
                        </p>

                        @include('pay._utr-form', ['class' => 'mt-4 w-full max-w-sm'])

                    @else

                        <p>
                            Please ask {{ $merchant }} for a new payment link.
                        </p>

                        <div class="pp-state-alert">
                            If money was debited from your account, don't pay again. Share your UTR with the merchant.
                        </div>

                    @endif

                </div>

            @elseif ($order->paymentAccount->isHosted())

                @php
                    $pgName = $order->paymentAccount->provider === 'phonepe_pg'
                        ? 'PhonePe'
                        : 'Paytm';
                @endphp

                <div class="pp-state">

                    <div class="pp-state-icon hosted">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>

                    </div>

                    <h2>Pay Securely with {{ $pgName }}</h2>

                    <p>
                        Complete the payment on {{ $pgName }}'s secure checkout. You will return here automatically.
                    </p>

                    @error('checkout')
                        <div class="pp-state-error">{{ $message }}</div>
                    @enderror

                    <form method="POST" action="{{ route('pay.start', $order) }}" class="w-full">
                        @csrf

                        <button type="submit" class="pp-state-button">
                            Pay ₹{{ $amount }} with {{ $pgName }}
                        </button>

                    </form>

                    @if ($order->provider_checkout)
                        <p>
                            Already paid? Stay on this page while we check your payment.
                        </p>
                    @endif

                </div>

                @if ($order->isPending())

                    <div class="pp-timer">

                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5v5.2l3.2 1.9-.9 1.5L11 13V7h2Z"/>
                        </svg>

                        <span class="pp-timer-label">
                            Complete payment in
                        </span>

                        <span data-timeout class="pp-timer-value">
                            --:--
                        </span>

                    </div>

                @endif

            @else

                {{-- NORMAL UPI QR PAYMENT --}}

                <section class="pp-qr-section" id="qr-section">

                    <div class="pp-qr-container">

                        <img
                            id="qr-image"
                            src="{{ route('pay.qr', $order) }}"
                            class="pp-qr-image"
                            alt="UPI QR Code for ₹{{ $amount }}"
                            loading="eager"
                            decoding="async"
                        >

                    </div>

                    <p class="pp-scan-text">
                        Scan this QR code with any UPI app to pay
                    </p>

                </section>

                {{-- DOWNLOAD PORTRAIT PAYMENT CARD --}}

                <div class="pp-actions">

                    <button
                        type="button"
                        id="download-qr"
                        class="pp-button pp-button-primary"
                    >

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <path d="m7 10 5 5 5-5"/>
                            <path d="M12 15V3"/>
                        </svg>

                        <span>Download QR Code</span>

                    </button>

                </div>

                {{-- PAYTM AND GOOGLE PAY BUTTONS --}}

                <div class="pp-app-buttons">

                    {{-- PAYTM BUTTON --}}

                    <button
                        type="button"
                        class="pp-app-button"
                        data-upi-app="paytm"
                        aria-label="Pay with Paytm"
                    >

                        <img
                            src="{{ asset('images/upi/paytm.png') }}"
                            alt="Paytm"
                        >

                        <span>Paytm</span>

                    </button>

                    {{-- GOOGLE PAY BUTTON: SHARE QR IMAGE --}}

                    <button
                        type="button"
                        class="pp-app-button"
                        id="gpay-share-button"
                        aria-label="Share QR image"
                        disabled
                    >

                        <img
                            src="{{ asset('images/upi/gpay.png') }}"
                            alt="Google Pay"
                        >

                        <span id="gpay-button-label">
                            Preparing QR...
                        </span>

                    </button>

                    <div
                        id="gpay-share-status"
                        class="pp-share-status"
                        role="status"
                        aria-live="polite"
                    >
                        Preparing QR image...
                    </div>

                </div>

                {{-- UTR FORM --}}

                @if ($order->acceptsCustomerUtr())

                    <details style="margin: 0 20px 18px;">

                        <summary style="list-style:none; padding:8px; text-align:center; color:#4e54c8; font-size:13px; font-weight:700; cursor:pointer;">
                            Already paid? Submit UTR
                        </summary>

                        <div style="padding:13px; margin-top:7px; border:1px solid #e2e8f0; border-radius:13px; background:#fff;">

                            @include('pay._utr-form', ['class' => 'w-full'])

                        </div>

                    </details>

                @endif

            @endif

            {{-- FOOTER --}}

            <footer class="pp-footer">

                <div class="pp-footer-text">
                    {{ config('app.name') }} Secure Payment Gateway
                </div>

                <div class="pp-security-badges">

                    <div class="pp-security-badge">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>

                        Secure Payment

                    </div>

                    <div class="pp-security-badge">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m13 2-3 8h7l-6 12 2-9H6l7-11z"/>
                        </svg>

                        UPI Payment

                    </div>

                </div>

            </footer>

        </div>

    </div>

    {{-- PAYMENT SUCCESS OVERLAY --}}

    <div
        id="pp-payment-success"
        class="pp-success-overlay"
        aria-hidden="true"
    >

        <div
            class="pp-success-card"
            role="status"
            aria-live="assertive"
        >

            <div class="pp-success-icon">

                <svg viewBox="0 0 24 24">
                    <path d="m5 12 4.5 4.5L19 7"/>
                </svg>

            </div>

            <strong class="pp-success-title">
                Payment successful
            </strong>

            <span class="pp-success-subtitle">
                Redirecting you...
            </span>

        </div>

    </div>

</div>

@endsection

{{-- =====================================================
     PAGE ANIMATION + TIMER + PAYMENT STATUS + QR
===================================================== --}}

@push('scripts')

<script @if($cspNonce !== '') nonce="{{ $cspNonce }}" @endif>
(() => {

    'use strict';

    /* =================================================
       PERFORMANCE-OPTIMIZED PARTICLES

       - Fewer particles
       - No expensive shadowBlur per particle
       - Pause while scrolling
       - Pause when tab is hidden
       - Reduced-motion support
    ================================================== */

    const canvas = document.getElementById('pp-particles-canvas');

    if (canvas) {

        const ctx = canvas.getContext('2d', {
            alpha: true
        });

        if (ctx) {

            let width = window.innerWidth;
            let height = window.innerHeight;

            let dpr = Math.min(
                window.devicePixelRatio || 1,
                1.5
            );

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            const particleCount = window.innerWidth < 600 ? 22 : 34;
            const connectDistance = 115;

            let particles = [];

            let animationFrame = null;
            let lastFrameTime = 0;
            let scrollResumeTimer = null;

            let isScrolling = false;

            const createParticle = () => {

                const speed = .2 + Math.random() * .35;
                const angle = Math.random() * Math.PI * 2;

                return {
                    x: Math.random() * width,
                    y: Math.random() * height,

                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed,

                    radius: .8 + Math.random() * 1.1,

                    opacity: .25 + Math.random() * .5
                };

            };

            const createParticles = () => {

                particles = [];

                for (let i = 0; i < particleCount; i++) {
                    particles.push(createParticle());
                }

            };

            const resizeCanvas = () => {

                width = window.innerWidth;
                height = window.innerHeight;

                dpr = Math.min(
                    window.devicePixelRatio || 1,
                    1.5
                );

                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);

                canvas.style.width = width + 'px';
                canvas.style.height = height + 'px';

                ctx.setTransform(
                    dpr,
                    0,
                    0,
                    dpr,
                    0,
                    0
                );

                createParticles();

                drawScene();

            };

            const updateParticles = () => {

                for (const particle of particles) {

                    particle.x += particle.vx;
                    particle.y += particle.vy;

                    if (particle.x < -5) {
                        particle.x = width + 5;
                    }

                    if (particle.x > width + 5) {
                        particle.x = -5;
                    }

                    if (particle.y < -5) {
                        particle.y = height + 5;
                    }

                    if (particle.y > height + 5) {
                        particle.y = -5;
                    }

                }

            };

            const drawScene = () => {

                ctx.clearRect(
                    0,
                    0,
                    width,
                    height
                );

                // Draw subtle connections.
                for (let i = 0; i < particles.length; i++) {

                    const p1 = particles[i];

                    for (let j = i + 1; j < particles.length; j++) {

                        const p2 = particles[j];

                        const dx = p1.x - p2.x;
                        const dy = p1.y - p2.y;

                        const distanceSquared =
                            dx * dx + dy * dy;

                        if (
                            distanceSquared <
                            connectDistance * connectDistance
                        ) {

                            const distance = Math.sqrt(distanceSquared);

                            const opacity =
                                .15 * (1 - distance / connectDistance);

                            ctx.beginPath();

                            ctx.moveTo(p1.x, p1.y);
                            ctx.lineTo(p2.x, p2.y);

                            ctx.strokeStyle =
                                `rgba(255,255,255,${opacity})`;

                            ctx.lineWidth = .7;

                            ctx.stroke();

                        }

                    }

                }

                // Draw simple particles without expensive shadow effects.
                for (const particle of particles) {

                    ctx.beginPath();

                    ctx.arc(
                        particle.x,
                        particle.y,
                        particle.radius,
                        0,
                        Math.PI * 2
                    );

                    ctx.fillStyle =
                        `rgba(255,255,255,${particle.opacity})`;

                    ctx.fill();

                }

            };

            const stopAnimation = () => {

                if (animationFrame !== null) {

                    cancelAnimationFrame(animationFrame);

                    animationFrame = null;

                }

            };

            const animateParticles = (time) => {

                if (
                    document.hidden ||
                    isScrolling ||
                    reducedMotion
                ) {

                    stopAnimation();
                    return;

                }

                // Keep the animation light at approximately 24 FPS.
                if (time - lastFrameTime >= 40) {

                    lastFrameTime = time;

                    updateParticles();
                    drawScene();

                }

                animationFrame = requestAnimationFrame(
                    animateParticles
                );

            };

            const startAnimation = () => {

                if (
                    reducedMotion ||
                    document.hidden ||
                    isScrolling ||
                    animationFrame !== null
                ) {
                    return;
                }

                animationFrame = requestAnimationFrame(
                    animateParticles
                );

            };

            resizeCanvas();

            if (!reducedMotion) {
                startAnimation();
            }

            window.addEventListener(
                'resize',
                resizeCanvas,
                { passive: true }
            );

            // Pause background animation while the customer scrolls.
            window.addEventListener('scroll', () => {

                isScrolling = true;

                stopAnimation();

                if (scrollResumeTimer !== null) {
                    window.clearTimeout(scrollResumeTimer);
                }

                scrollResumeTimer = window.setTimeout(() => {

                    isScrolling = false;
                    startAnimation();

                }, 180);

            }, { passive: true });

            document.addEventListener('visibilitychange', () => {

                if (document.hidden) {

                    stopAnimation();

                } else {

                    startAnimation();

                }

            });

        }

    }

})();
</script>

@endpush

@if (in_array($order->status, ['pending', 'review']) || $order->canRecoverLatePayment())

@push('scripts')

<script @if($cspNonce !== '') nonce="{{ $cspNonce }}" @endif>
(() => {

    'use strict';

    const initialStatus = @json($order->status);

    const recoveryEndsAt = {{ $recoveryEndsAtMs }};

    const pollDelay = initialStatus === 'expired' ? 30000 : 4000;

    const expiresAt = {{ $expiresAtMs }};

    const totalSeconds = {{ $totalSeconds }};

    const statusUrl = @json(route('pay.status', $order));

    const qrUrl = @json(route('pay.qr', $order));

    const upiIntentUrl = @json($order->upiIntentUrl());

    const orderNumber = @json($orderNumber);

    const merchantName = @json($merchant);

    const paymentAmount = @json($upiAmount);

    /* =================================================
       PAYTM CONFIGURATION
    ================================================== */

    const paytmConfig = {
        upiId: @json($activeUpiId),
        merchantName: @json($activePayeeName),
        amount: @json($upiAmount),
        currency: 'INR',
        merchantCode: @json($activeMerchantCode),
        signature: @json($activeSignature),
        featureType: 'money_transfer'
    };

    /* =================================================
       CREATE UNIQUE TRANSACTION ID
    ================================================== */

    const createTransactionId = () => {

        let randomPart = '';

        if (
            window.crypto &&
            typeof window.crypto.getRandomValues === 'function'
        ) {

            const randomBytes = new Uint8Array(8);

            window.crypto.getRandomValues(randomBytes);

            randomPart = Array.from(randomBytes)
                .map((byte) => byte.toString(16).padStart(2, '0'))
                .join('')
                .toUpperCase();

        } else {

            randomPart = Math.random()
                .toString(36)
                .substring(2, 18)
                .toUpperCase();

        }

        return (
            'G97' +
            Date.now().toString(36).toUpperCase() +
            randomPart
        );

    };

    /* =================================================
       BUILD PAYTM DEEPLINK
       EXISTING FLOW PRESERVED
    ================================================== */

    const createPaytmDeepLink = () => {

        const transactionId = createTransactionId();

        const params = new URLSearchParams();

        if (paytmConfig.upiId) {
            params.set('pa', paytmConfig.upiId);
        }

        if (paytmConfig.merchantName) {
            params.set('pn', paytmConfig.merchantName);
        }

        if (paytmConfig.amount) {
            params.set('am', paytmConfig.amount);
        }

        params.set('cu', paytmConfig.currency);

        params.set('tr', orderNumber);

        params.set('tn', transactionId);

        if (paytmConfig.merchantCode) {
            params.set('mc', paytmConfig.merchantCode);
        }

        if (paytmConfig.signature) {
            params.set('sign', paytmConfig.signature);
        }

        params.set('featuretype', paytmConfig.featureType);

        return {
            url: 'paytmmp://cash_wallet?' + params.toString(),
            transactionId: transactionId
        };

    };

    /* =================================================
       COUNTDOWN TIMER
    ================================================== */

    const timers = document.querySelectorAll('[data-timeout]');

    const updateTimer = () => {

        if (!timers.length) {
            return;
        }

        const remaining = Math.max(
            0,
            Math.floor((expiresAt - Date.now()) / 1000)
        );

        const minutes = Math.floor(remaining / 60);

        const seconds = remaining % 60;

        const formatted =
            minutes + ':' + String(seconds).padStart(2, '0');

        const color = remaining <= 60 ? '#ff4757' : '#e53935';

        timers.forEach((timer) => {
            timer.textContent = formatted;
            timer.style.color = color;
        });

    };

    updateTimer();

    const timerInterval = window.setInterval(updateTimer, 1000);

    /* =================================================
       PAYTM BUTTON
       EXISTING BEHAVIOUR PRESERVED
    ================================================== */

    const paytmButton = document.querySelector(
        '[data-upi-app="paytm"]'
    );

    if (paytmButton) {

        paytmButton.addEventListener('click', () => {

            if (paytmButton.disabled) {
                return;
            }

            if (!paytmConfig.upiId && upiIntentUrl) {
                window.location.href = upiIntentUrl;
                return;
            }

            if (!paytmConfig.upiId) {
                alert('Active UPI ID is not configured. Please scan the QR code.');
                return;
            }

            const paytmLink = createPaytmDeepLink();

            paytmButton.disabled = true;

            paytmButton.setAttribute(
                'aria-label',
                'Opening Paytm payment'
            );

            console.info(
                'Grow97 Paytm transaction note reference:',
                paytmLink.transactionId
            );

            window.location.href = paytmLink.url;

            window.setTimeout(() => {

                paytmButton.disabled = false;

                paytmButton.setAttribute(
                    'aria-label',
                    'Pay with Paytm'
                );

            }, 2500);

        });

    }

    /* =================================================
       WAIT FOR EXISTING VISIBLE QR IMAGE
    ================================================== */

    const visibleQrImage = document.getElementById('qr-image');

    const waitForVisibleQr = async (image) => {

        if (!image) {
            throw new Error('QR image element was not found.');
        }

        if (image.complete && image.naturalWidth > 0) {
            return image;
        }

        if (image.complete && image.naturalWidth === 0) {
            throw new Error('The QR image failed to load.');
        }

        await new Promise((resolve, reject) => {

            const onLoad = () => {
                cleanup();
                resolve();
            };

            const onError = () => {
                cleanup();
                reject(new Error('The QR image could not be loaded.'));
            };

            const cleanup = () => {
                image.removeEventListener('load', onLoad);
                image.removeEventListener('error', onError);
            };

            image.addEventListener('load', onLoad, { once: true });
            image.addEventListener('error', onError, { once: true });

        });

        if (!image.naturalWidth || !image.naturalHeight) {
            throw new Error('The QR image dimensions are invalid.');
        }

        return image;

    };

    /* =================================================
       GPAY SHARE IMAGE: COMPACT 640 x 640

       This file is separate from the portrait download.
       The native Android Share Sheet decides its own
       thumbnail and expanded preview layout.
    ================================================== */

    const createQrShareFile = async () => {

        if (!window.isSecureContext) {
            throw new Error('Image sharing requires HTTPS.');
        }

        const image = await waitForVisibleQr(visibleQrImage);

        const outputSize = 640;
        const padding = 32;

        const canvas = document.createElement('canvas');

        canvas.width = outputSize;
        canvas.height = outputSize;

        const ctx = canvas.getContext('2d');

        if (!ctx) {
            throw new Error('Canvas is not supported by this browser.');
        }

        ctx.fillStyle = '#ffffff';

        ctx.fillRect(
            0,
            0,
            outputSize,
            outputSize
        );

        const availableSize = outputSize - padding * 2;

        const scale = Math.min(
            availableSize / image.naturalWidth,
            availableSize / image.naturalHeight
        );

        const drawWidth = Math.round(
            image.naturalWidth * scale
        );

        const drawHeight = Math.round(
            image.naturalHeight * scale
        );

        const drawX = Math.round(
            (outputSize - drawWidth) / 2
        );

        const drawY = Math.round(
            (outputSize - drawHeight) / 2
        );

        ctx.imageSmoothingEnabled = false;

        ctx.drawImage(
            image,
            drawX,
            drawY,
            drawWidth,
            drawHeight
        );

        const blob = await new Promise((resolve, reject) => {

            canvas.toBlob((result) => {

                if (result && result.size > 0) {
                    resolve(result);
                } else {
                    reject(new Error('QR share image creation failed.'));
                }

            }, 'image/png');

        });

        if (typeof File !== 'function') {
            throw new Error('This browser does not support image files.');
        }

        const safeOrderNumber = String(orderNumber)
            .replace(/[^a-zA-Z0-9_-]/g, '_');

        return new File(
            [blob],
            'Grow97-QR-' + safeOrderNumber + '.png',
            {
                type: 'image/png',
                lastModified: Date.now()
            }
        );

    };

    /* =================================================
       PORTRAIT PAYMENT CARD: 1440 x 2100

       Large, clean, professional PNG:
       - Grow97
       - Merchant name
       - Amount
       - Large QR code
       - Minimal scan instruction
    ================================================== */

    const createPortraitPaymentCardFile = async () => {

        const image = await waitForVisibleQr(visibleQrImage);

        if (document.fonts && document.fonts.ready) {
            await document.fonts.ready;
        }

        const W = 1440;
        const H = 2100;

        const canvas = document.createElement('canvas');

        canvas.width = W;
        canvas.height = H;

        const ctx = canvas.getContext('2d');

        if (!ctx) {
            throw new Error('Canvas is not supported by this browser.');
        }

        /* -----------------------------------------------
           DRAW HELPERS
        ----------------------------------------------- */

        const roundedPath = (x, y, width, height, radius) => {

            const r = Math.min(
                radius,
                width / 2,
                height / 2
            );

            ctx.beginPath();

            ctx.moveTo(x + r, y);

            ctx.lineTo(x + width - r, y);

            ctx.quadraticCurveTo(
                x + width,
                y,
                x + width,
                y + r
            );

            ctx.lineTo(x + width, y + height - r);

            ctx.quadraticCurveTo(
                x + width,
                y + height,
                x + width - r,
                y + height
            );

            ctx.lineTo(x + r, y + height);

            ctx.quadraticCurveTo(
                x,
                y + height,
                x,
                y + height - r
            );

            ctx.lineTo(x, y + r);

            ctx.quadraticCurveTo(
                x,
                y,
                x + r,
                y
            );

            ctx.closePath();

        };

        const drawTextFit = (
            text,
            centerX,
            y,
            maxWidth,
            maxFontSize,
            minFontSize,
            color,
            weight = 700
        ) => {

            let fontSize = maxFontSize;

            for (
                let size = maxFontSize;
                size >= minFontSize;
                size -= 2
            ) {

                ctx.font =
                    `${weight} ${size}px Poppins, Arial, sans-serif`;

                if (
                    ctx.measureText(String(text)).width <=
                    maxWidth
                ) {
                    fontSize = size;
                    break;
                }

            }

            ctx.font =
                `${weight} ${fontSize}px Poppins, Arial, sans-serif`;

            ctx.fillStyle = color;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            ctx.fillText(
                String(text),
                centerX,
                y,
                maxWidth
            );

        };

        /* -----------------------------------------------
           BACKGROUND
        ----------------------------------------------- */

        const backgroundGradient = ctx.createLinearGradient(
            0,
            0,
            W,
            H
        );

        backgroundGradient.addColorStop(0, '#f2f4ff');
        backgroundGradient.addColorStop(1, '#edf8f5');

        ctx.fillStyle = backgroundGradient;
        ctx.fillRect(0, 0, W, H);

        /* -----------------------------------------------
           MAIN CARD
        ----------------------------------------------- */

        const cardX = 55;
        const cardY = 55;
        const cardW = 1330;
        const cardH = 1990;
        const cardRadius = 48;

        ctx.save();

        ctx.shadowColor = 'rgba(32, 42, 90, .12)';
        ctx.shadowBlur = 34;
        ctx.shadowOffsetY = 12;

        roundedPath(
            cardX,
            cardY,
            cardW,
            cardH,
            cardRadius
        );

        ctx.fillStyle = '#ffffff';
        ctx.fill();

        ctx.restore();

        /* -----------------------------------------------
           HEADER BACKGROUND
        ----------------------------------------------- */

        ctx.save();

        roundedPath(
            cardX,
            cardY,
            cardW,
            510,
            cardRadius
        );

        ctx.clip();

        const headerGradient = ctx.createLinearGradient(
            cardX,
            cardY,
            cardX + cardW,
            cardY + 510
        );

        headerGradient.addColorStop(0, '#4e54c8');
        headerGradient.addColorStop(1, '#363795');

        ctx.fillStyle = headerGradient;

        ctx.fillRect(
            cardX,
            cardY,
            cardW,
            510
        );

        ctx.restore();

        /* -----------------------------------------------
           HEADER DETAILS
        ----------------------------------------------- */

        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        ctx.fillStyle = '#ffffff';

        ctx.font = '800 46px Poppins, Arial, sans-serif';

        ctx.fillText(
            'GROW97',
            W / 2,
            150
        );

        ctx.fillStyle = 'rgba(255,255,255,.78)';

        ctx.font = '600 23px Poppins, Arial, sans-serif';

        ctx.fillText(
            'PAYMENT REQUEST',
            W / 2,
            218
        );

        drawTextFit(
            merchantName || 'Merchant',
            W / 2,
            318,
            1120,
            53,
            28,
            '#ffffff',
            700
        );

        ctx.fillStyle = 'rgba(255,255,255,.78)';
        ctx.font = '600 22px Poppins, Arial, sans-serif';

        ctx.fillText(
            'AMOUNT',
            W / 2,
            393
        );

        ctx.fillStyle = '#ffffff';
        ctx.font = '800 82px Poppins, Arial, sans-serif';

        ctx.fillText(
            '₹' + Number(paymentAmount).toFixed(2),
            W / 2,
            465
        );

        /* -----------------------------------------------
           QR WHITE CARD
        ----------------------------------------------- */

        const qrCardX = 140;
        const qrCardY = 590;
        const qrCardW = 1160;
        const qrCardH = 1120;

        ctx.save();

        ctx.shadowColor = 'rgba(30, 40, 80, .10)';
        ctx.shadowBlur = 27;
        ctx.shadowOffsetY = 8;

        roundedPath(
            qrCardX,
            qrCardY,
            qrCardW,
            qrCardH,
            34
        );

        ctx.fillStyle = '#ffffff';
        ctx.fill();

        ctx.restore();

        /* -----------------------------------------------
           ACTUAL QR IMAGE
        ----------------------------------------------- */

        const qrPadding = 85;

        const qrAvailable = qrCardW - qrPadding * 2;

        const scale = Math.min(
            qrAvailable / image.naturalWidth,
            qrAvailable / image.naturalHeight
        );

        const qrWidth = Math.round(
            image.naturalWidth * scale
        );

        const qrHeight = Math.round(
            image.naturalHeight * scale
        );

        const qrX = Math.round(
            W / 2 - qrWidth / 2
        );

        const qrY = qrCardY + Math.round(
            (qrCardH - qrHeight) / 2
        );

        ctx.imageSmoothingEnabled = false;

        ctx.drawImage(
            image,
            qrX,
            qrY,
            qrWidth,
            qrHeight
        );

        /* -----------------------------------------------
           BOTTOM INSTRUCTIONS
        ----------------------------------------------- */

        ctx.fillStyle = '#303782';
        ctx.font = '800 37px Poppins, Arial, sans-serif';

        ctx.fillText(
            'SCAN & PAY',
            W / 2,
            1810
        );

        ctx.fillStyle = '#667085';
        ctx.font = '500 27px Poppins, Arial, sans-serif';

        ctx.fillText(
            'Scan with any UPI app',
            W / 2,
            1880
        );

        ctx.fillStyle = '#98a2b3';
        ctx.font = '500 19px Poppins, Arial, sans-serif';

        ctx.fillText(
            'Verify the merchant name and amount before paying',
            W / 2,
            1965
        );

        /* -----------------------------------------------
           EXPORT PORTRAIT PNG
        ----------------------------------------------- */

        const blob = await new Promise((resolve, reject) => {

            canvas.toBlob((result) => {

                if (result && result.size > 0) {
                    resolve(result);
                } else {
                    reject(new Error('Portrait payment card could not be created.'));
                }

            }, 'image/png');

        });

        if (typeof File !== 'function') {
            throw new Error('This browser does not support PNG files.');
        }

        const safeOrderNumber = String(orderNumber)
            .replace(/[^a-zA-Z0-9_-]/g, '_');

        return new File(
            [blob],
            'Grow97-Payment-' + safeOrderNumber + '.png',
            {
                type: 'image/png',
                lastModified: Date.now()
            }
        );

    };

    /* =================================================
       GOOGLE PAY IMAGE SHARING
       COMPACT IMAGE + INSTRUCTION TEXT
    ================================================== */

    const gpayButton = document.getElementById(
        'gpay-share-button'
    );

    const gpayButtonLabel = document.getElementById(
        'gpay-button-label'
    );

    const gpayShareStatus = document.getElementById(
        'gpay-share-status'
    );

    let qrShareFile = null;

    const setGpayStatus = (message, isError = false) => {

        if (gpayShareStatus) {

            gpayShareStatus.textContent = message;

            gpayShareStatus.style.color = isError
                ? '#c93651'
                : '#718096';

        }

    };

    const prepareGpayQr = async () => {

        if (!gpayButton) {
            return;
        }

        gpayButton.disabled = true;

        if (gpayButtonLabel) {
            gpayButtonLabel.textContent = 'Preparing QR...';
        }

        setGpayStatus('Preparing QR image for sharing...');

        try {

            qrShareFile = await createQrShareFile();

            if (
                !navigator.share ||
                !navigator.canShare ||
                !navigator.canShare({
                    files: [qrShareFile]
                })
            ) {

                gpayButton.disabled = true;

                if (gpayButtonLabel) {
                    gpayButtonLabel.textContent = 'Google Pay';
                }

                setGpayStatus(
                    'This browser does not support image sharing. Use Download QR Code.',
                    true
                );

                return;

            }

            gpayButton.disabled = false;

            if (gpayButtonLabel) {
                gpayButtonLabel.textContent = 'Google Pay';
            }

            setGpayStatus(
                'QR image ready. Select Google Pay from the share window.'
            );

        } catch (error) {

            console.error(
                'Grow97 QR share preparation failed:',
                error
            );

            qrShareFile = null;

            gpayButton.disabled = true;

            if (gpayButtonLabel) {
                gpayButtonLabel.textContent = 'Google Pay';
            }

            setGpayStatus(
                error.message || 'Could not prepare QR image.',
                true
            );

        }

    };

    if (gpayButton) {

        gpayButton.addEventListener('click', () => {

            if (!qrShareFile) {

                setGpayStatus(
                    'QR image is not ready. Please refresh the page.',
                    true
                );

                return;

            }

            if (
                !navigator.share ||
                !navigator.canShare ||
                !navigator.canShare({
                    files: [qrShareFile]
                })
            ) {

                setGpayStatus(
                    'Image sharing is not supported on this device.',
                    true
                );

                return;

            }

            try {

                /*
                 * The share call is made directly inside
                 * the real user click event.
                 */

                const sharePromise = navigator.share({

                    files: [qrShareFile],

                    title: 'Grow97 Payment QR',

                    text: 'Scan this QR code to pay via Google Pay.'

                });

                setGpayStatus(
                    'Share window opened. Select Google Pay to continue.'
                );

                sharePromise
                    .then(() => {

                        setGpayStatus(
                            'Share action completed. Verify payment status on this page.'
                        );

                    })
                    .catch((error) => {

                        if (error && error.name === 'AbortError') {

                            setGpayStatus(
                                'Sharing cancelled. You can try again.'
                            );

                            return;

                        }

                        console.error(
                            'Grow97 image share failed:',
                            error
                        );

                        setGpayStatus(
                            error.message || 'Image sharing failed.',
                            true
                        );

                    });

            } catch (error) {

                console.error(
                    'Grow97 share error:',
                    error
                );

                setGpayStatus(
                    error.message || 'Could not open the share sheet.',
                    true
                );

            }

        });

    }

    // Prepare image before the customer taps GPay.
    prepareGpayQr();

    /* =================================================
       PAYMENT SUCCESS ANIMATION BEFORE REDIRECT
       SERVER CONFIRMATION REQUIRED
    ================================================== */

    let redirectingAfterPayment = false;

    const showPaymentSuccess = (redirectUrl = null) => {

        if (redirectingAfterPayment) {
            return;
        }

        redirectingAfterPayment = true;

        const successOverlay = document.getElementById(
            'pp-payment-success'
        );

        if (successOverlay) {

            successOverlay.classList.add('show');

            successOverlay.setAttribute(
                'aria-hidden',
                'false'
            );

        }

        window.setTimeout(() => {

            if (
                redirectUrl &&
                typeof redirectUrl === 'string' &&
                redirectUrl.trim() !== ''
            ) {

                window.location.assign(redirectUrl);

            } else {

                window.location.reload();

            }

        }, 1500);

    };

    /* =================================================
       PAYMENT STATUS POLLING
    ================================================== */

    let pollingTimer = null;
    let pollingInProgress = false;

    const scheduleNextPoll = () => {

        if (redirectingAfterPayment) {
            return;
        }

        if (pollingTimer !== null) {
            window.clearTimeout(pollingTimer);
        }

        pollingTimer = window.setTimeout(
            checkPaymentStatus,
            pollDelay
        );

    };

    const checkPaymentStatus = async () => {

        if (redirectingAfterPayment) {
            return;
        }

        if (pollingInProgress) {
            scheduleNextPoll();
            return;
        }

        if (
            initialStatus === 'expired' &&
            recoveryEndsAt > 0 &&
            Date.now() > recoveryEndsAt
        ) {
            return;
        }

        pollingInProgress = true;

        try {

            const response = await fetch(statusUrl, {
                method: 'GET',
                headers: {
                    Accept: 'application/json',
                    'Cache-Control': 'no-cache',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store',
                credentials: 'same-origin'
            });

            if (response.ok) {

                const data = await response.json();

                // Success animation only after server says paid.
                if (data.status === 'paid') {

                    showPaymentSuccess(
                        data.redirect || null
                    );

                    return;

                }

                if (
                    data.status &&
                    data.status !== initialStatus
                ) {

                    window.location.href =
                        data.redirect || window.location.href;

                    return;

                }

            }

        } catch (error) {

            console.error(
                'Payment status check failed:',
                error
            );

        } finally {

            pollingInProgress = false;

        }

        scheduleNextPoll();

    };

    scheduleNextPoll();

    /* =================================================
       DOWNLOAD LARGE PORTRAIT PAYMENT CARD
    ================================================== */

    const downloadButton = document.getElementById('download-qr');

    if (downloadButton) {

        const downloadPortraitCard = async () => {

            const portraitFile =
                await createPortraitPaymentCardFile();

            const objectUrl = URL.createObjectURL(
                portraitFile
            );

            try {

                const link = document.createElement('a');

                link.href = objectUrl;
                link.download = portraitFile.name;

                document.body.appendChild(link);

                link.click();

                link.remove();

            } finally {

                window.setTimeout(() => {
                    URL.revokeObjectURL(objectUrl);
                }, 5000);

            }

        };

        downloadButton.addEventListener('click', async () => {

            if (downloadButton.disabled) {
                return;
            }

            const label = downloadButton.querySelector('span');

            const originalText = label
                ? label.textContent
                : 'Download QR Code';

            downloadButton.disabled = true;

            if (label) {
                label.textContent = 'Creating Payment Card...';
            }

            try {

                await downloadPortraitCard();

            } catch (error) {

                console.error(
                    'Portrait QR download error:',
                    error
                );

                alert(
                    error.message || 'QR payment card download failed. Please try again.'
                );

            } finally {

                downloadButton.disabled = false;

                if (label) {
                    label.textContent = originalText;
                }

            }

        });

    }

})();
</script>

@endpush

@endif

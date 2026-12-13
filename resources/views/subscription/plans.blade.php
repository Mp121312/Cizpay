
@extends('layouts.app')

@section('title', '')
@section('subtitle', '')
@section('actions')

@endsection

@section('content')

@php
    $hasSubscription = !empty($subscription);
    $isActive = (bool) $isActive && $hasSubscription;
    $isTrial = $hasSubscription && $subscription->plan_key === 'trial';

    $startsInFuture = $isActive
        && $subscription->starts_at
        && $subscription->starts_at->isFuture();

    $isExpired = $hasSubscription && !$isActive;

    $daysRemaining = 0;
    $progress = 0;

    if ($isActive && $subscription->ends_at) {
        $remaining = max(
            0,
            $subscription->ends_at->getTimestamp() - now()->getTimestamp()
        );

        $daysRemaining = (int) ceil($remaining / 86400);

        $start = $subscription->starts_at
            ? $subscription->starts_at->getTimestamp()
            : now()->getTimestamp();

        $end = $subscription->ends_at->getTimestamp();
        $duration = max(1, $end - $start);

        $elapsed = max(0, now()->getTimestamp() - $start);

        $progress = min(100, max(0, round(($elapsed / $duration) * 100)));
    }
@endphp

<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* =====================================================
   GROW97 BILLING — FULL WIDTH REDESIGN
   Exact app layout spacing correction
===================================================== */

/* Remove the empty title/subtitle block from layouts.app */

body:has(.gb-full-page) main:has(.gb-full-page) {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

body:has(.gb-full-page) main > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Also prevent any empty header space */

body:has(.gb-full-page) main:has(.gb-full-page) > div.mb-6 {
    margin-top: 0 !important;
}

/* =====================================================
   FULL PAGE BACKGROUND
===================================================== */

.gb-full-page {
    --gb-purple: #0f9f86;
    --gb-dark: #202943;
    --gb-muted: #818da4;
    --gb-line: #e7e8f1;

    position: relative;
    width: 100%;
    min-height: calc(100vh - 56px);
    overflow: hidden;
    color: var(--gb-dark);

    background:
        radial-gradient(ellipse at 0% 12%, rgba(146,119,255,.16), transparent 36%),
        radial-gradient(ellipse at 100% 48%, rgba(111,163,255,.14), transparent 36%),
        linear-gradient(145deg, #eaf9f5 0%, #f3fbf8 48%, #edf3ff 100%);
}

.gb-full-page * {
    box-sizing: border-box;
}

/* =====================================================
   PURPLE HERO — FULL WIDTH
===================================================== */

.gb-hero {
    position: relative;
    overflow: hidden;
    width: 100%;
    padding: 25px 22px 27px;

    background:
        radial-gradient(circle at 90% 0%, rgba(255,255,255,.20), transparent 36%),
        linear-gradient(110deg, #087865, #12a98e 60%, #65d8bd);
}

.gb-hero::before {
    content: "";
    position: absolute;
    width: 270px;
    height: 270px;
    right: -65px;
    top: -190px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 50%;
    box-shadow:
        0 0 0 30px rgba(255,255,255,.04),
        0 0 0 65px rgba(255,255,255,.025);
}

.gb-hero::after {
    content: "";
    position: absolute;
    width: 320px;
    height: 100px;
    right: 14%;
    bottom: -84px;
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 50%;
    transform: rotate(-12deg);
}

.gb-hero-inner {
    position: relative;
    z-index: 1;
    max-width: 1250px;
    margin: 0 auto;
}

.gb-hero-title {
    margin: 0;
    color: #fff;
    font-size: 30px;
    font-weight: 950;
    line-height: 1.15;
    letter-spacing: -1px;
}

.gb-hero-subtitle {
    max-width: 470px;
    margin-top: 9px;
    color: rgba(255,255,255,.85);
    font-size: 12px;
    line-height: 1.7;
}

/* =====================================================
   CONTENT WIDTH
===================================================== */

.gb-content {
    width: 100%;
    max-width: 1250px;
    padding: 21px 18px 35px;
    margin: 0 auto;
}

/* =====================================================
   ERROR MESSAGE
===================================================== */

.gb-error {
    padding: 12px 14px;
    margin-bottom: 17px;
    border: 1px solid #f1c7cf;
    border-radius: 11px;
    background: #fff0f3;
    color: #a42c47;
    font-size: 11px;
    line-height: 1.7;
}

/* =====================================================
   EXPIRED BANNER
===================================================== */

.gb-expired-card {
    overflow: hidden;
    margin-bottom: 27px;
    border: 1px solid #efc7d4;
    border-radius: 19px;
    background: #fff8fb;
    box-shadow: 0 11px 26px rgba(151,35,76,.13);
}

.gb-expired-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 175px;
    padding: 18px 20px 24px;
    overflow: hidden;

    background:
        radial-gradient(circle at 85% 12%, rgba(255,255,255,.18), transparent 35%),
        linear-gradient(112deg, #971d40, #bd294c 58%, #d63c60);
}

.gb-expired-top::before {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    top: -150px;
    right: 35px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
    box-shadow: 0 0 0 27px rgba(255,255,255,.04);
}

.gb-expired-main {
    position: relative;
    z-index: 2;
    flex: 1;
    min-width: 0;
}

.gb-expired-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    margin-bottom: 13px;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 30px;
    background: rgba(255,255,255,.14);
    color: white;
    font-size: 9px;
    font-weight: 900;
    letter-spacing: .6px;
}

.gb-expired-title {
    margin: 0;
    color: #fff;
    font-size: 23px;
    font-weight: 950;
    line-height: 1.25;
    letter-spacing: -.65px;
}

.gb-expired-copy {
    max-width: 440px;
    margin-top: 9px;
    color: rgba(255,255,255,.9);
    font-size: 11px;
    line-height: 1.7;
}

.gb-calendar {
    position: relative;
    z-index: 2;
    display: grid;
    place-items: center;
    flex: 0 0 95px;
    width: 95px;
    height: 90px;
    border: 2px solid rgba(255,255,255,.7);
    border-radius: 18px;
    background: linear-gradient(145deg, #fff, #ffdae4);
    box-shadow: 0 9px 20px rgba(68,8,29,.2);
    transform: rotate(5deg);
}

.gb-calendar svg {
    width: 58px;
    height: 58px;
}

.gb-expired-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 16px 20px;
    background: linear-gradient(110deg, #fff2f6, #fff9fc);
}

.gb-benefits {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.gb-benefit {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #503a4c;
    font-size: 10px;
    font-weight: 750;
}

.gb-benefit svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: #aa294d;
}

.gb-renew-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 46px;
    flex-shrink: 0;
    padding: 12px 18px;
    border: 0;
    border-radius: 10px;
    background: linear-gradient(110deg, #b71f43, #d63b5d);
    color: #fff;
    font-size: 11px;
    font-weight: 950;
    text-decoration: none;
    box-shadow: 0 5px 14px rgba(175,31,68,.23);
    transition: .2s ease;
}

.gb-renew-button:hover {
    color: white;
    transform: translateY(-2px);
}

/* =====================================================
   ACTIVE / TRIAL BANNER
===================================================== */

.gb-active-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 19px;
    margin-bottom: 27px;
    border: 1px solid #40358b;
    border-radius: 16px;
    background: linear-gradient(112deg, #211d56, #40358e 65%, #5a48bf);
    color: #fff;
    box-shadow: 0 8px 20px rgba(58,46,129,.16);
}

.gb-active-card.trial {
    border-color: #176b56;
    background: linear-gradient(112deg, #10463d, #176958 65%, #25866e);
}

.gb-active-main {
    min-width: 0;
    flex: 1;
}

.gb-active-label {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 9px;
    color: rgba(255,255,255,.68);
    font-size: 8px;
    font-weight: 900;
    letter-spacing: 1px;
}

.gb-active-badge {
    padding: 5px 9px;
    border-radius: 30px;
    background: rgba(115,236,187,.17);
    color: #a2f1ce;
    letter-spacing: .45px;
}

.gb-active-title {
    margin: 0;
    color: white;
    font-size: 21px;
    font-weight: 950;
    letter-spacing: -.55px;
}

.gb-active-copy {
    margin-top: 6px;
    color: rgba(255,255,255,.77);
    font-size: 10px;
    line-height: 1.65;
}

.gb-active-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 7px 15px;
    margin-top: 10px;
}

.gb-active-meta span {
    color: rgba(255,255,255,.91);
    font-size: 9px;
    font-weight: 700;
}

.gb-active-progress {
    height: 4px;
    max-width: 400px;
    overflow: hidden;
    margin-top: 11px;
    border-radius: 10px;
    background: rgba(255,255,255,.18);
}

.gb-active-progress span {
    display: block;
    height: 100%;
    border-radius: 10px;
    background: #8be8bd;
}

.gb-active-side {
    min-width: 105px;
    flex-shrink: 0;
    padding-left: 14px;
    border-left: 1px solid rgba(255,255,255,.2);
    text-align: center;
}

.gb-days {
    display: block;
    color: white;
    font-size: 33px;
    font-weight: 950;
    line-height: 1;
}

.gb-days-label {
    display: block;
    margin-top: 6px;
    color: rgba(255,255,255,.7);
    font-size: 8px;
    font-weight: 900;
    letter-spacing: .8px;
}

.gb-active-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 9px 11px;
    margin-top: 10px;
    border-radius: 9px;
    background: #fff;
    color: #0b6f60;
    font-size: 9px;
    font-weight: 900;
    text-decoration: none;
    white-space: nowrap;
}

.gb-active-card.trial .gb-active-button {
    color: #12634d;
}

.gb-active-button:hover {
    color: #0b6f60;
    background: #f1edff;
}

/* =====================================================
   NEW ACCOUNT
===================================================== */

.gb-welcome {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 19px;
    margin-bottom: 27px;
    border: 1px solid #dcd7ff;
    border-radius: 15px;
    background: linear-gradient(110deg, #e7f8f3, #e7f0ff);
}

.gb-welcome-title {
    color: #30366d;
    font-size: 17px;
    font-weight: 950;
}

.gb-welcome-copy {
    margin-top: 5px;
    color: #737e9c;
    font-size: 10px;
    line-height: 1.65;
}

.gb-free-days {
    flex-shrink: 0;
    text-align: center;
}

.gb-free-days strong {
    display: block;
    color: #6647d1;
    font-size: 29px;
    font-weight: 950;
}

.gb-free-days span {
    color: #777fa2;
    font-size: 8px;
    font-weight: 900;
}

/* =====================================================
   PLAN HEADING
===================================================== */

.gb-plan-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 15px;
}

.gb-plan-heading h2 {
    margin: 0;
    color: #182440;
    font-size: 21px;
    font-weight: 950;
    letter-spacing: -.65px;
}

.gb-plan-heading p {
    margin-top: 5px;
    color: #78849d;
    font-size: 10px;
    line-height: 1.6;
}

.gb-same-features {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
    padding: 8px 10px;
    border: 1px solid #ccefe6;
    border-radius: 30px;
    background: #f3efff;
    color: #5540bd;
    font-size: 8px;
    font-weight: 900;
}

/* =====================================================
   PLAN CARDS
===================================================== */

.gb-plans {
    display: grid;
    grid-template-columns: 1fr;
    gap: 14px;
}

.gb-plan {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    padding: 18px;
    border: 1px solid #e2e1f1;
    border-radius: 17px;
    background: rgba(255,255,255,.97);
    box-shadow: 0 6px 18px rgba(52,43,111,.055);
    transition: .2s ease;
}

.gb-plan:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(52,43,111,.09);
}

.gb-plan.featured {
    border: 1.5px solid #7955e3;
    background: linear-gradient(180deg, #fcfbff, #fff);
    box-shadow: 0 8px 22px rgba(100,70,201,.10);
}

.gb-plan.featured::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #7048d5, #a17bf3);
}

.gb-plan-layout {
    display: grid;
    grid-template-columns: minmax(0,1fr) minmax(0,1fr);
    gap: 15px;
    flex: 1;
}

.gb-plan-info {
    min-width: 0;
}

.gb-plan-badge {
    display: inline-block;
    padding: 5px 8px;
    margin-bottom: 9px;
    border-radius: 6px;
    background: #e7f8f3;
    color: #6148c4;
    font-size: 8px;
    font-weight: 950;
    letter-spacing: .55px;
}

.gb-plan-name {
    color: #1d2945;
    font-size: 17px;
    font-weight: 950;
}

.gb-plan-description {
    min-height: 31px;
    margin-top: 5px;
    color: #7d89a0;
    font-size: 10px;
    line-height: 1.55;
}

.gb-price {
    margin-top: 13px;
    color: #182440;
    font-size: 37px;
    font-weight: 950;
    line-height: 1.1;
    letter-spacing: -1.8px;
    white-space: nowrap;
}

.gb-price small {
    color: #4e5d78;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: 0;
}

.gb-monthly {
    display: inline-block;
    padding: 5px 8px;
    margin-top: 7px;
    border-radius: 20px;
    background: #e7f8f3;
    color: #5e4e9d;
    font-size: 9px;
    font-weight: 750;
}

.gb-features {
    min-width: 0;
    padding-left: 14px;
    border-left: 1px solid #e7e3f4;
}

.gb-feature {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 10px;
    color: #35425d;
    font-size: 10px;
    font-weight: 650;
    line-height: 1.5;
}

.gb-check {
    display: grid;
    place-items: center;
    width: 19px;
    height: 19px;
    flex: 0 0 19px;
    border-radius: 50%;
    background: #e6f7ed;
    color: #14935f;
    font-size: 10px;
    font-weight: 950;
}

.gb-purchase {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 45px;
    padding: 11px;
    margin-top: 17px;
    border: 1px solid #ccefe6;
    border-radius: 10px;
    background: linear-gradient(110deg, #e7f8f3, #e6e0ff);
    color: #543bc0;
    font-size: 11px;
    font-weight: 950;
    cursor: pointer;
    transition: .2s ease;
}

.gb-purchase:hover {
    background: #dfd7ff;
}

.gb-plan.featured .gb-purchase {
    border-color: #6747d2;
    background: linear-gradient(110deg, #6642d2, #8055e9);
    color: white;
    box-shadow: 0 5px 13px rgba(100,65,210,.18);
}

.gb-plan.featured .gb-purchase:hover {
    background: #5636bd;
}

/* =====================================================
   PAYMENT HISTORY
===================================================== */

.gb-history {
    overflow: hidden;
    margin-top: 26px;
    border: 1px solid #e2e3f0;
    border-radius: 14px;
    background: white;
    box-shadow: 0 5px 15px rgba(43,45,92,.04);
}

.gb-history-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 14px 16px;
    border-bottom: 1px solid #eeeef5;
}

.gb-history-title {
    color: #24304b;
    font-size: 13px;
    font-weight: 900;
}

.gb-history-count {
    padding: 5px 9px;
    border-radius: 20px;
    background: #e7f8f3;
    color: #5b46bd;
    font-size: 8px;
    font-weight: 900;
}

.gb-history-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 16px;
    border-bottom: 1px solid #f0f0f6;
}

.gb-history-row:last-child {
    border-bottom: 0;
}

.gb-history-name {
    color: #2b3854;
    font-size: 10px;
    font-weight: 850;
}

.gb-history-meta {
    margin-top: 4px;
    color: #909bb0;
    font-size: 8px;
}

.gb-history-right {
    flex-shrink: 0;
    text-align: right;
}

.gb-history-amount {
    color: #26324d;
    font-size: 11px;
    font-weight: 900;
}

.gb-history-status {
    display: inline-block;
    padding: 4px 7px;
    margin-top: 4px;
    border-radius: 5px;
    background: #e9f8ef;
    color: #16845b;
    font-size: 8px;
    font-weight: 900;
    text-transform: uppercase;
}

.gb-history-status.pending {
    background: #fff5e1;
    color: #a67520;
}

.gb-history-status.expired,
.gb-history-status.failed {
    background: #fff0f1;
    color: #b63c51;
}

.gb-continue {
    display: inline-block;
    margin-top: 5px;
    color: #6046c6;
    font-size: 9px;
    font-weight: 850;
    text-decoration: none;
}

.gb-footnote {
    margin-top: 17px;
    color: #909bb0;
    font-size: 9px;
    line-height: 1.65;
    text-align: center;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (min-width: 1024px) {
    .gb-content {
        padding: 25px 28px 40px;
    }

    .gb-plans {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }
}

@media (max-width: 650px) {
    .gb-hero {
        padding: 22px 17px 24px;
    }

    .gb-hero-title {
        font-size: 27px;
    }

    .gb-hero-subtitle {
        font-size: 11px;
    }

    .gb-content {
        padding: 15px 13px 28px;
    }

    .gb-expired {
        margin-bottom: 22px;
    }

    .gb-expired-top {
        min-height: 155px;
        padding: 15px 13px 21px;
        gap: 6px;
    }

    .gb-expired-title {
        font-size: 19px;
    }

    .gb-expired-copy {
        font-size: 10px;
    }

    .gb-calendar {
        width: 70px;
        height: 68px;
        flex-basis: 70px;
        border-radius: 13px;
    }

    .gb-calendar svg {
        width: 44px;
        height: 44px;
    }

    .gb-expired-bottom {
        padding: 13px;
        gap: 8px;
    }

    .gb-benefit {
        gap: 6px;
        font-size: 9px;
    }

    .gb-renew-button {
        min-height: 41px;
        padding: 9px 11px;
        font-size: 9px;
    }

    .gb-active-card {
        padding: 15px;
    }

    .gb-active-title {
        font-size: 18px;
    }

    .gb-active-side {
        min-width: 82px;
        padding-left: 9px;
    }

    .gb-days {
        font-size: 27px;
    }

    .gb-plan-heading h2 {
        font-size: 18px;
    }

    .gb-same-features {
        padding: 7px;
        font-size: 7px;
    }

    .gb-plan {
        padding: 14px;
        border-radius: 14px;
    }

    .gb-plan-layout {
        gap: 10px;
    }

    .gb-features {
        padding-left: 10px;
    }

    .gb-plan-name {
        font-size: 15px;
    }

    .gb-price {
        font-size: 31px;
    }

    .gb-feature {
        gap: 5px;
        font-size: 9px;
    }

    .gb-check {
        width: 17px;
        height: 17px;
        flex-basis: 17px;
    }

    .gb-purchase {
        min-height: 42px;
        margin-top: 13px;
    }
}

@media (max-width: 370px) {
    .gb-calendar {
        display: none;
    }

    .gb-expired-bottom {
        align-items: stretch;
        flex-direction: column;
    }

    .gb-renew-button {
        width: 100%;
    }

    .gb-plan-layout {
        grid-template-columns: 1fr;
    }

    .gb-features {
        padding-top: 12px;
        padding-left: 0;
        border-top: 1px solid #e7e3f4;
        border-left: 0;
    }
}
</style>


<div class="gb-full-page">

    {{-- FULL WIDTH HERO --}}

    <header class="gb-hero">
        <div class="gb-hero-inner">

            <h1 class="gb-hero-title">
                Plans & Billing
            </h1>

            <p class="gb-hero-subtitle">
                Manage your Grow97 subscription and keep your payment gateway active.
            </p>

        </div>
    </header>


    <div class="gb-content">

        {{-- ERROR MESSAGES --}}

        @if (
            $errors->has('subscription')
            || $errors->has('payment_account_id')
            || $errors->has('amount')
        )

            <div class="gb-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>

        @endif


        {{-- EXPIRED SUBSCRIPTION --}}

        @if ($isExpired)

            <div class="gb-expired-card">

                <div class="gb-expired-top">

                    <div class="gb-expired-main">

                        <div class="gb-expired-badge">

                            <svg width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2.5">
                                <path d="M12 3 2.5 20h19L12 3Z"/>
                                <path d="M12 9v4M12 16.5h.01"/>
                            </svg>

                            SUBSCRIPTION EXPIRED

                        </div>

                        <h2 class="gb-expired-title">
                            Your plan has expired!
                        </h2>

                        <p class="gb-expired-copy">
                            Your previous {{ $subscription->plan_name }} plan
                            ended on {{ $subscription->ends_at->format('d M Y') }}.
                            Renew now to continue using Grow97 gateway.
                        </p>

                    </div>


                    <div class="gb-calendar">

                        <svg viewBox="0 0 64 64" fill="none">
                            <rect x="9" y="14" width="46" height="40"
                                  rx="8" fill="#F3A5B6"
                                  stroke="#C83455" stroke-width="2"/>

                            <path d="M9 24h46"
                                  stroke="#C83455" stroke-width="3"/>

                            <path d="M20 8v12M44 8v12"
                                  stroke="#fff" stroke-width="5"
                                  stroke-linecap="round"/>

                            <path d="m24 33 16 15M40 33 24 48"
                                  stroke="#C83455" stroke-width="6"
                                  stroke-linecap="round"/>
                        </svg>

                    </div>

                </div>


                <div class="gb-expired-bottom">

                    <div class="gb-benefits">

                        <div class="gb-benefit">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <ellipse cx="12" cy="5" rx="8" ry="3"/>
                                <path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/>
                                <path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>
                            </svg>

                            Account data is safe

                        </div>

                        <div class="gb-benefit">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>

                            No automatic charges

                        </div>

                        <div class="gb-benefit">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path d="m13 2-10 12h8l-1 8 11-13h-8l1-7Z"/>
                            </svg>

                            Renew anytime

                        </div>

                    </div>


                    <a href="#gb-plans" class="gb-renew-button">

                        Renew Now

                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2.5">
                            <path d="M5 12h14M13 5l7 7-7 7"/>
                        </svg>

                    </a>

                </div>

            </div>


        {{-- ACTIVE PAID PLAN / TRIAL --}}

        @elseif ($isActive && $subscription)

            <div class="gb-active-card {{ $isTrial ? 'trial' : '' }}">

                <div class="gb-active-main">

                    <div class="gb-active-label">

                        GROW97 SUBSCRIPTION

                        <span class="gb-active-badge">

                            @if ($startsInFuture)
                                UPCOMING
                            @elseif ($isTrial)
                                TRIAL ACTIVE
                            @else
                                ACTIVE
                            @endif

                        </span>

                    </div>


                    <h2 class="gb-active-title">
                        {{ $subscription->plan_name }}
                    </h2>


                    <div class="gb-active-copy">

                        @if ($startsInFuture)

                            Your plan starts
                            {{ $subscription->starts_at->format('d M Y, h:i A') }}.

                        @elseif ($isTrial)

                            Your free trial is active. Upgrade whenever you are ready.

                        @else

                            Your Grow97 payment gateway is active and ready.

                        @endif

                    </div>


                    <div class="gb-active-meta">

                        @if (!$isTrial)
                            <span>
                                ₹{{ number_format((float)$subscription->amount, 0) }}
                            </span>
                        @endif

                        <span>
                            Valid until
                            {{ $subscription->ends_at->format('d M Y, h:i A') }}
                        </span>

                    </div>


                    @if (!$startsInFuture)

                        <div class="gb-active-progress">
                            <span style="width:{{ $progress }}%"></span>
                        </div>

                    @endif

                </div>


                <div class="gb-active-side">

                    <span class="gb-days">
                        {{ $startsInFuture ? '—' : $daysRemaining }}
                    </span>

                    <span class="gb-days-label">
                        {{ $startsInFuture ? 'UPCOMING' : 'DAYS LEFT' }}
                    </span>

                    <a href="#gb-plans" class="gb-active-button">
                        {{ $isTrial ? 'Upgrade Plan' : 'Extend Plan' }} →
                    </a>

                </div>

            </div>


        {{-- NEW MERCHANT --}}

        @else

            <div class="gb-welcome">

                <div>
                    <div class="gb-welcome-title">
                        Welcome to Grow97!
                    </div>

                    <div class="gb-welcome-copy">
                        Choose a plan to activate your payment gateway.
                        New merchants get a one-time 3-day free trial.
                    </div>
                </div>

                <div class="gb-free-days">
                    <strong>3</strong>
                    <span>FREE DAYS</span>
                </div>

            </div>

        @endif



        {{-- PLAN SECTION --}}

        <section id="gb-plans">

            <div class="gb-plan-heading">

                <div>
                    <h2>Choose Your Plan</h2>

                    <p>
                        All plans include complete Grow97 gateway features.
                    </p>
                </div>

                <div class="gb-same-features">

                    <svg width="15" height="15" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m12 3 9 4v5c0 5-3.5 8-9 10-5.5-2-9-5-9-10V7l9-4Z"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>

                    Same Features

                </div>

            </div>


            <div class="gb-plans">

                @foreach ($plans as $key => $plan)

                    @php
                        $monthlyEquivalent = $plan['price']
                            / max(1, $plan['months']);

                        $featured = in_array(
                            $key,
                            ['yearly', 'quarterly'],
                            true
                        );
                    @endphp


                    <article class="gb-plan {{ $featured ? 'featured' : '' }}">

                        <div class="gb-plan-layout">

                            {{-- PRICE --}}

                            <div class="gb-plan-info">

                                @if (!empty($plan['badge']))

                                    <div class="gb-plan-badge">
                                        {{ $plan['badge'] }}
                                    </div>

                                @elseif ($featured)

                                    <div class="gb-plan-badge">
                                        ★ MOST POPULAR
                                    </div>

                                @endif


                                <div class="gb-plan-name">
                                    {{ $plan['name'] }}
                                </div>


                                <div class="gb-plan-description">
                                    {{ $plan['description'] }}
                                </div>


                                <div class="gb-price">

                                    ₹{{ number_format((float)$plan['price']) }}

                                    <small>
                                        / {{ $plan['months'] }}
                                        {{ Str::plural('month', $plan['months']) }}
                                    </small>

                                </div>


                                <div class="gb-monthly">
                                    ≈ ₹{{ number_format($monthlyEquivalent, 2) }}
                                    per month
                                </div>

                            </div>


                            {{-- FEATURES --}}

                            <div class="gb-features">

                                @foreach ([
                                    'Live API access',
                                    'Sandbox testing access',
                                    'UPI accounts & payment links',
                                    'Webhooks & payment reports',
                                    'Full dashboard access',
                                ] as $feature)

                                    <div class="gb-feature">

                                        <span class="gb-check">✓</span>

                                        <span>{{ $feature }}</span>

                                    </div>

                                @endforeach

                            </div>

                        </div>


                        {{-- CHECKOUT FORM --}}

                        <form method="POST"
                              action="{{ route('subscription.checkout', $key) }}">

                            @csrf

                            <button type="submit" class="gb-purchase">

                                {{ $isActive ? 'Buy / Extend Plan' : 'Purchase Plan' }}

                                <svg width="16" height="16" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor"
                                     stroke-width="2.5">
                                    <path d="M5 12h14M13 5l7 7-7 7"/>
                                </svg>

                            </button>

                        </form>

                    </article>

                @endforeach

            </div>

        </section>



        {{-- PAYMENT HISTORY --}}

        @if ($history->isNotEmpty())

            <div class="gb-history">

                <div class="gb-history-header">

                    <div class="gb-history-title">
                        Subscription Payment History
                    </div>

                    <span class="gb-history-count">
                        {{ $history->count() }} Records
                    </span>

                </div>


                @foreach ($history as $payment)

                    @php
                        $orderStatus = $payment->order?->status;

                        if ($payment->status === 'paid') {
                            $displayStatus = 'Paid';
                        } elseif ($payment->status === 'failed') {
                            $displayStatus = 'Failed';
                        } elseif (
                            $orderStatus === 'expired'
                            || (
                                $payment->order
                                && $payment->order->isPastExpiry()
                            )
                        ) {
                            $displayStatus = 'Expired';
                        } else {
                            $displayStatus = 'Pending';
                        }

                        $statusClass = strtolower($displayStatus);
                    @endphp


                    <div class="gb-history-row">

                        <div class="min-w-0">

                            <div class="gb-history-name">
                                {{ $payment->plan_name }} Plan
                            </div>

                            <div class="gb-history-meta">

                                @if ($payment->created_at)
                                    {{ $payment->created_at->format('d M Y, h:i A') }}
                                @endif

                                @if ($payment->order?->order_no)
                                    · Order {{ $payment->order->order_no }}
                                @endif

                            </div>

                        </div>


                        <div class="gb-history-right">

                            <div class="gb-history-amount">
                                ₹{{ number_format((float)$payment->amount, 2) }}
                            </div>

                            <span class="gb-history-status {{ $statusClass }}">
                                {{ $displayStatus }}
                            </span>


                            @if (
                                $payment->status !== 'paid'
                                && $payment->order
                                && $payment->order->isPending()
                                && !$payment->order->isPastExpiry()
                            )

                                <div>
                                    <a href="{{ route('pay.show', $payment->order) }}"
                                       class="gb-continue">
                                        Continue Payment →
                                    </a>
                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @endif


        <div class="gb-footnote">
            Secure payment activation · No automatic debit · Renewals are added to remaining validity.
        </div>

    </div>

</div>

@endsection

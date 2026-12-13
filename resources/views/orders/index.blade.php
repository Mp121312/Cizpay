
@extends('layouts.app')

@section('title', '')
@section('subtitle', '')

@section('actions')
@endsection

@push('head')
<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* =========================================================
   GROW97 — PREMIUM COMPACT ORDERS PAGE
   Dashboard theme | Mobile-first | Spacious layout
========================================================= */

.orders-page {
    --purple: #0f8f7a;
    --purple-dark: #087865;
    --text: #273249;
    --muted: #828b9b;
    --border: #e9e8ef;

    width: 100%;
    max-width: 1550px;
    margin: 0 auto;
    padding: 10px;
    border-radius: 18px;
    color: var(--text);

    background:
        radial-gradient(
            ellipse at 0% 0%,
            rgba(169,145,235,.12),
            transparent 34%
        ),
        radial-gradient(
            ellipse at 100% 20%,
            rgba(248,185,154,.10),
            transparent 32%
        ),
        radial-gradient(
            ellipse at 55% 100%,
            rgba(112,204,165,.09),
            transparent 34%
        ),
        linear-gradient(
            180deg,
            #fcfaff 0%,
            #fffdfb 52%,
            #f8fcf9 100%
        );
}

.orders-page,
.orders-page * {
    box-sizing: border-box;
}

main:has(.orders-page) {
    padding-top: 25px !important;
    padding-left: 12px !important;
    padding-right: 12px !important;
}

main:has(.orders-page) > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
}

.orders-page svg {
    display: block;
    flex-shrink: 0;
}

/* =========================================================
   OVERVIEW CARD
========================================================= */

.orders-overview {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    margin-bottom: 19px;
    padding: 16px 18px 15px;
    border: 1px solid rgba(101,75,210,.16);
    border-radius: 16px;

    background:
        radial-gradient(
            circle at 95% 0%,
            rgba(255,255,255,.22),
            transparent 32%
        ),
        linear-gradient(
            112deg,
            #5140b8 0%,
            #674dc9 55%,
            #795fd4 100%
        );

    box-shadow: 0 6px 18px rgba(91,66,184,.12);
    animation: g97FadeUp .45s ease both;
}

.orders-overview::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: -115px;
    right: -45px;
    width: 170px;
    height: 170px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
    box-shadow:
        0 0 0 18px rgba(255,255,255,.035),
        0 0 0 37px rgba(255,255,255,.025);
    pointer-events: none;
}

.orders-overview-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.orders-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.orders-heading-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 12px;
    color: #fff;
    background: rgba(255,255,255,.16);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.12);
}

.orders-heading-icon svg {
    width: 22px;
    height: 22px;
}

.orders-heading-title {
    color: #fff;
    font-size: 25px;
    font-weight: 850;
    line-height: 1.2;
    letter-spacing: -.6px;
}

.orders-heading-subtitle {
    margin-top: 4px;
    color: rgba(255,255,255,.86);
    font-size: 13px;
    line-height: 1.5;
}

/* =========================================================
   LIVE / TEST SWITCH + SEARCH ICON
========================================================= */

.orders-overview-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 9px;
    flex-shrink: 0;
}

.orders-env-switch {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    width: 182px;
    padding: 3px;
    border: 1px solid rgba(255,255,255,.32);
    border-radius: 10px;
    background: rgba(38,26,100,.24);
}

.orders-env-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    flex: 1;
    min-width: 0;
    min-height: 32px;
    padding: 6px 5px;
    border-radius: 7px;
    color: rgba(255,255,255,.84);
    font-size: 11px;
    font-weight: 850;
    text-decoration: none;
    white-space: nowrap;
    transition: color .2s ease, background .2s ease;
}

.orders-env-link svg {
    width: 14px;
    height: 14px;
}

.orders-env-link.live-active {
    color: #117d58;
    background: #e4f8ec;
    box-shadow: 0 2px 6px rgba(25,20,80,.12);
}

.orders-env-link.sandbox-active {
    color: #98600d;
    background: #fff0cf;
    box-shadow: 0 2px 6px rgba(25,20,80,.12);
}

/* Search toggle label */

.orders-search-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 10px;
    color: #fff;
    background: rgba(255,255,255,.16);
    cursor: pointer;
    transition: background .2s ease, color .2s ease, transform .2s ease;
}

.orders-search-toggle svg {
    width: 20px;
    height: 20px;
}

.orders-search-toggle:hover {
    color: #5941bd;
    background: #fff;
}

.orders-search-toggle:active {
    transform: scale(.94);
}

/* Accessible checkbox */

.orders-search-toggle-state {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
}

.orders-search-toggle-state:focus-visible
+ .orders-search-panel {
    outline: 2px solid #fff;
}

/* Search icon active state */

.orders-search-toggle-state:checked
~ .orders-overview-top .orders-search-toggle {
    color: #5941bd;
    background: #fff;
}

/* =========================================================
   COLLAPSIBLE SEARCH PANEL
========================================================= */

.orders-search-panel {
    display: none;
    margin-top: 14px;
    padding: 13px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 12px;
    background: rgba(37,27,91,.20);
    animation: g97SearchOpen .25s ease both;
}

.orders-search-toggle-state:checked
+ .orders-search-panel {
    display: block;
}

.orders-search-panel-title {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 10px;
    color: #fff;
    font-size: 13px;
    font-weight: 800;
}

.orders-search-panel-title svg {
    width: 16px;
    height: 16px;
}

.orders-search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}

.orders-search-input-wrap {
    position: relative;
    flex: 1;
    min-width: 0;
}

.orders-search-input-icon {
    position: absolute;
    top: 50%;
    left: 12px;
    color: #8981a9;
    transform: translateY(-50%);
    pointer-events: none;
}

.orders-search-input-icon svg {
    width: 17px;
    height: 17px;
}

.orders-search-input {
    display: block;
    width: 100%;
    min-height: 43px;
    padding: 9px 12px 9px 38px;
    border: 1px solid #e7e3f1;
    border-radius: 9px;
    outline: none;
    color: #30384b;
    background: #fff;
    font-size: 13px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.orders-search-input:focus {
    border-color: #b6a6f1;
    box-shadow: 0 0 0 3px rgba(255,255,255,.15);
}

.orders-search-input::placeholder {
    color: #9a9cab;
}

.orders-search-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 43px;
    padding: 8px 14px;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 9px;
    color: #5941bd;
    background: #fff;
    font-size: 12px;
    font-weight: 850;
    cursor: pointer;
    transition: transform .2s ease;
}

.orders-search-submit:hover {
    transform: translateY(-1px);
}

.orders-search-submit svg {
    width: 15px;
    height: 15px;
}

.orders-status-heading {
    margin-bottom: 8px;
    color: rgba(255,255,255,.92);
    font-size: 12px;
    font-weight: 800;
}

.orders-status-tabs {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.orders-status-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 34px;
    padding: 7px 10px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 8px;
    color: #fff;
    background: rgba(255,255,255,.11);
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
    transition: background .2s ease, transform .2s ease;
}

.orders-status-tab:hover {
    background: rgba(255,255,255,.23);
}

.orders-status-tab:active {
    transform: scale(.96);
}

.orders-status-tab.is-current {
    color: #5941bd;
    background: #fff;
    border-color: #fff;
}

.orders-status-icon svg {
    width: 15px;
    height: 15px;
}

.orders-status-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    border-radius: 5px;
    color: #6752bd;
    background: #e7f8f3;
    font-size: 10px;
    font-weight: 850;
}

/* =========================================================
   OVERVIEW STATISTICS
========================================================= */

.orders-overview-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin-top: 14px;
}

.orders-stat {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    min-height: 55px;
    padding: 8px 10px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 11px;
    background: rgba(255,255,255,.12);
    animation: g97StatIn .5s ease both;
}

.orders-stat:nth-child(1) { animation-delay: .04s; }
.orders-stat:nth-child(2) { animation-delay: .10s; }
.orders-stat:nth-child(3) { animation-delay: .16s; }
.orders-stat:nth-child(4) { animation-delay: .22s; }

.orders-stat-icon {
    display: grid;
    place-items: center;
    width: 33px;
    height: 33px;
    flex-shrink: 0;
    border-radius: 9px;
    color: #6049c8;
    background: #e7f8f3;
}

.orders-stat:nth-child(2) .orders-stat-icon {
    color: #12845a;
    background: #ddf7e9;
}

.orders-stat:nth-child(3) .orders-stat-icon {
    color: #a36a16;
    background: #fff0d2;
}

.orders-stat:nth-child(4) .orders-stat-icon {
    color: #bd5945;
    background: #ffe8e1;
}

.orders-stat-icon svg {
    width: 17px;
    height: 17px;
}

.orders-stat-content {
    min-width: 0;
}

.orders-stat-value {
    color: #fff;
    font-size: 20px;
    font-weight: 850;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.orders-stat-label {
    margin-top: 4px;
    color: rgba(255,255,255,.89);
    font-size: 10px;
    font-weight: 700;
    line-height: 1.2;
}

/* =========================================================
   THIN MARKETING BANNER
========================================================= */

.orders-marketing {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 37px;
    margin: 0 2px 20px;
    padding: 6px 11px;
    overflow: hidden;
    border: 1px solid #e9e0fa;
    border-radius: 9px;
    color: #6450a7;
    background: linear-gradient(
        90deg,
        #f3efff 0%,
        #fff8f2 50%,
        #f0faf5 100%
    );
    font-size: 12px;
    font-weight: 750;
}

.orders-marketing-icon {
    display: grid;
    place-items: center;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    border-radius: 7px;
    color: #7657c8;
    background: #fff;
}

.orders-marketing-icon svg {
    width: 14px;
    height: 14px;
}

.orders-marketing-text {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.orders-marketing-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    margin-left: auto;
    border-radius: 50%;
    background: #2aa779;
    box-shadow: 0 0 0 3px rgba(42,167,121,.10);
    animation: g97Pulse 2s ease-in-out infinite;
}

/* =========================================================
   SANDBOX NOTICE
========================================================= */

.orders-sandbox-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 0 0 17px;
    padding: 12px 14px;
    border: 1px solid #f0dfba;
    border-radius: 11px;
    color: #79521a;
    background: #fffaf0;
}

.orders-sandbox-notice > svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    color: #c18826;
}

.orders-sandbox-notice strong {
    display: block;
    color: #82530e;
    font-size: 13px;
    font-weight: 850;
}

.orders-sandbox-notice p {
    margin-top: 3px;
    color: #8b7045;
    font-size: 12px;
    line-height: 1.5;
}

/* =========================================================
   ORDER TRANSACTIONS
========================================================= */

.orders-results-card {
    overflow: hidden;
    margin-top: 0;
    border: 1px solid #e9e7ef;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(45,40,75,.045);
    animation: g97FadeUp .55s ease both;
}

.orders-results-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 17px;
    border-bottom: 1px solid #efedf3;
    background: linear-gradient(100deg, #fff, #fcfaff);
}

.orders-results-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #29344a;
    font-size: 16px;
    font-weight: 850;
}

.orders-results-title svg {
    width: 20px;
    height: 20px;
    color: #7055ca;
}

.orders-results-environment {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    border: 1px solid #e9e9ed;
    border-radius: 20px;
    color: #697386;
    background: #f8f8fa;
    font-size: 10px;
    font-weight: 850;
}

.orders-results-environment.live {
    border-color: #c8ead8;
    color: #16845c;
    background: #effaf3;
}

.orders-results-environment.sandbox {
    border-color: #f0dfba;
    color: #93620f;
    background: #fff8e8;
}

/* Existing table content */

.orders-pagination {
    padding: 14px 16px;
    border-top: 1px solid #efedf3;
    background: #fff;
}

.orders-pagination nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.orders-pagination a,
.orders-pagination span {
    font-size: 12px;
}

/* =========================================================
   MOBILE CREATE BUTTON
========================================================= */

.orders-add-mobile {
    display: none;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes g97FadeUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes g97StatIn {
    from {
        opacity: 0;
        transform: translateY(7px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes g97SearchOpen {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes g97Pulse {
    0%, 100% {
        box-shadow: 0 0 0 3px rgba(42,167,121,.10);
    }
    50% {
        box-shadow: 0 0 0 5px rgba(42,167,121,.04);
    }
}

/* =========================================================
   TABLET
========================================================= */

@media (min-width: 768px) and (max-width: 1100px) {
    .orders-overview-top {
        align-items: flex-start;
    }

    .orders-overview-actions {
        flex-wrap: wrap;
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    main:has(.orders-page) {
        padding-top: 21px !important;
        padding-left: 9px !important;
        padding-right: 9px !important;
    }

    .orders-page {
        padding: 5px;
        border-radius: 14px;
    }

    /* Overview spacing */

    .orders-overview {
        margin-bottom: 16px;
        padding: 12px 12px 11px;
        border-radius: 13px;
    }

    .orders-overview-top {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
    }

    .orders-heading {
        gap: 9px;
    }

    .orders-heading-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
    }

    .orders-heading-icon svg {
        width: 19px;
        height: 19px;
    }

    .orders-heading-title {
        font-size: 20px;
    }

    .orders-heading-subtitle {
        margin-top: 3px;
        font-size: 11px;
    }

    /* Controls row */

    .orders-overview-actions {
        justify-content: space-between;
        width: 100%;
        gap: 8px;
    }

    .orders-env-switch {
        width: 178px;
        padding: 3px;
    }

    .orders-env-link {
        min-height: 30px;
        font-size: 11px;
    }

    .orders-search-toggle {
        width: 36px;
        height: 36px;
        border-radius: 9px;
    }

    .orders-search-toggle svg {
        width: 18px;
        height: 18px;
    }

    /* Search */

    .orders-search-panel {
        margin-top: 11px;
        padding: 10px;
        border-radius: 10px;
    }

    .orders-search-panel-title {
        font-size: 11px;
    }

    .orders-search-form {
        gap: 6px;
        margin-bottom: 10px;
    }

    .orders-search-input {
        min-height: 40px;
        padding-left: 35px;
        font-size: 12px;
    }

    .orders-search-submit {
        min-height: 40px;
        padding: 7px 10px;
        font-size: 11px;
    }

    .orders-status-tabs {
        gap: 5px;
    }

    .orders-status-tab {
        min-height: 31px;
        padding: 5px 8px;
        font-size: 10px;
    }

    /* Statistics */

    .orders-overview-stats {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 6px;
        margin-top: 12px;
    }

    .orders-stat {
        min-height: 50px;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 3px;
        padding: 5px 2px;
        border-radius: 8px;
        text-align: center;
    }

    .orders-stat-icon {
        width: 25px;
        height: 25px;
        border-radius: 7px;
    }

    .orders-stat-icon svg {
        width: 13px;
        height: 13px;
    }

    .orders-stat-value {
        font-size: 15px;
    }

    .orders-stat-label {
        margin-top: 1px;
        font-size: 8px;
    }

    /* Marketing banner spacing */

    .orders-marketing {
        min-height: 34px;
        margin: 0 1px 17px;
        padding: 6px 9px;
        border-radius: 8px;
        font-size: 10px;
    }

    /* Sandbox notice */

    .orders-sandbox-notice {
        margin-bottom: 16px;
        padding: 11px;
    }

    /* Transactions */

    .orders-results-card {
        margin-top: 0;
        border-radius: 13px;
    }

    .orders-results-top {
        padding: 13px 12px;
    }

    .orders-results-title {
        font-size: 14px;
    }

    .orders-results-title svg {
        width: 18px;
        height: 18px;
    }

    .orders-results-environment {
        padding: 6px 8px;
        font-size: 9px;
    }

    .orders-pagination {
        padding: 12px;
    }

    /* Create button */

    .orders-add-mobile {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 46px;
        margin-top: 17px;
        border: 1px solid #6046c5;
        border-radius: 10px;
        color: #fff;
        background: linear-gradient(110deg, #5941bd, #7656d3);
        box-shadow: 0 4px 12px rgba(91,66,184,.12);
        font-size: 13px;
        font-weight: 850;
        text-decoration: none;
    }

    .orders-add-mobile svg {
        width: 17px;
        height: 17px;
    }
}

/* =========================================================
   VERY SMALL PHONES
========================================================= */

@media (max-width: 360px) {

    .orders-heading-title {
        font-size: 18px;
    }

    .orders-heading-subtitle {
        font-size: 10px;
    }

    .orders-stat-value {
        font-size: 13px;
    }

    .orders-stat-label {
        font-size: 7px;
    }

    .orders-env-switch {
        width: 165px;
    }

    .orders-env-link {
        font-size: 10px;
    }

    .orders-marketing {
        font-size: 9px;
    }
}

/* =========================================================
   ACCESSIBILITY
========================================================= */

@media (prefers-reduced-motion: reduce) {
    .orders-overview,
    .orders-stat,
    .orders-results-card,
    .orders-marketing-dot {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush

@section('content')

<div class="orders-page">

    @php
        $current = request('status', '');

        $totalCount = $counts->sum();
        $reviewCount = $counts['review'] ?? 0;
        $paidCount = $counts['paid'] ?? 0;
        $pendingCount = $counts['pending'] ?? 0;

        $tabs = [
            '' => ['All', $totalCount],
            'review' => ['Needs review', $reviewCount],
            'paid' => ['Paid', $paidCount],
            'pending' => ['Pending', $pendingCount],
            'failed' => ['Failed', $counts['failed'] ?? 0],
            'expired' => ['Expired', $counts['expired'] ?? 0],
        ];
    @endphp

    {{-- =====================================================
         OVERVIEW: TITLE + LIVE/TEST + SEARCH + STATISTICS
    ====================================================== --}}

    <section class="orders-overview">

        <div class="orders-overview-top">

            <div class="orders-heading">

                <div class="orders-heading-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 3.5h14v17l-3.5-2-3.5 2-3.5-2-3.5 2z"/>
                        <path d="M8.5 8h7M8.5 12h7"/>
                    </svg>
                </div>

                <div class="orders-heading-text">

                    <h1 class="orders-heading-title">
                        Payment Orders
                    </h1>

                    <p class="orders-heading-subtitle">
                        @if ($environment === 'sandbox')
                            Manage your simulated TEST payments.
                        @else
                            Manage and monitor your Live payment transactions.
                        @endif
                    </p>

                </div>

            </div>

            <div class="orders-overview-actions">

                {{-- LIVE / TEST SWITCH --}}

                <div class="orders-env-switch">

                    <a
                        href="{{ route('orders.index', array_filter([
                            'environment' => 'live',
                            'status' => $current,
                            'q' => request('q'),
                        ])) }}"
                        class="orders-env-link {{ $environment === 'live' ? 'live-active' : '' }}"
                        @if ($environment === 'live') aria-current="page" @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                        LIVE
                    </a>

                    <a
                        href="{{ route('orders.index', array_filter([
                            'environment' => 'sandbox',
                            'status' => $current,
                            'q' => request('q'),
                        ])) }}"
                        class="orders-env-link {{ $environment === 'sandbox' ? 'sandbox-active' : '' }}"
                        @if ($environment === 'sandbox') aria-current="page" @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M9 3h6M10 3v6l-5 9.2A2 2 0 0 0 6.8 21h10.4a2 2 0 0 0 1.8-2.8L14 9V3"/>
                            <path d="M8 15h8"/>
                        </svg>
                        TEST
                    </a>

                </div>

                {{-- SEARCH ICON --}}

                <label
                    for="ordersSearchToggle"
                    class="orders-search-toggle"
                    title="Search and filters"
                    aria-label="Open search and filters"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path d="m16 16 4.5 4.5"/>
                    </svg>
                </label>

            </div>

        </div>


        {{-- SEARCH CHECKBOX --}}

        <input
            type="checkbox"
            id="ordersSearchToggle"
            class="orders-search-toggle-state"
            @if ($current || request()->filled('q')) checked @endif
        >

        {{-- SEARCH PANEL --}}

        <div class="orders-search-panel">

            <div class="orders-search-panel-title">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="10.8" cy="10.8" r="6.8"/>
                    <path d="m16 16 4.5 4.5"/>
                </svg>

                Search and filter orders

            </div>

            <form
                method="GET"
                action="{{ route('orders.index') }}"
                class="orders-search-form"
            >

                <input
                    type="hidden"
                    name="environment"
                    value="{{ $environment }}"
                >

                @if ($current)
                    <input
                        type="hidden"
                        name="status"
                        value="{{ $current }}"
                    >
                @endif

                <div class="orders-search-input-wrap">

                    <span class="orders-search-input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="10.8" cy="10.8" r="6.8"/>
                            <path d="m16 16 4.5 4.5"/>
                        </svg>
                    </span>

                    <input
                        type="search"
                        name="q"
                        class="orders-search-input"
                        value="{{ request('q') }}"
                        placeholder="Order ID, reference or UTR"
                        aria-label="Search order ID, reference or UTR"
                    >

                </div>

                <button type="submit" class="orders-search-submit">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>

                    Search

                </button>

            </form>


            {{-- ALL STATUS FILTERS --}}

            <div class="orders-status-heading">
                Filter by status
            </div>

            <nav class="orders-status-tabs" aria-label="Order status filters">

                @foreach ($tabs as $value => [$label, $count])

                    <a
                        href="{{ route('orders.index', array_filter([
                            'environment' => $environment,
                            'status' => $value,
                            'q' => request('q'),
                        ])) }}"
                        class="orders-status-tab {{ $current === $value ? 'is-current' : '' }}"
                        @if ($current === $value) aria-current="page" @endif
                    >

                        <span class="orders-status-icon">

                            @if ($value === '')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="4" y="4" width="7" height="7" rx="1"/>
                                    <rect x="13" y="4" width="7" height="7" rx="1"/>
                                    <rect x="4" y="13" width="7" height="7" rx="1"/>
                                    <rect x="13" y="13" width="7" height="7" rx="1"/>
                                </svg>
                            @elseif ($value === 'review')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M12 3 21 19H3z"/>
                                    <path d="M12 9v4M12 16.5h.01"/>
                                </svg>
                            @elseif ($value === 'paid')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="m8 12 2.5 2.5L16 9"/>
                                </svg>
                            @elseif ($value === 'pending')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                            @elseif ($value === 'failed')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="m9 9 6 6m0-6-6 6"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                            @endif

                        </span>

                        {{ $label }}

                        <span class="orders-status-count">
                            {{ $count }}
                        </span>

                    </a>

                @endforeach

            </nav>

        </div>


        {{-- OVERVIEW STATISTICS --}}

        <div class="orders-overview-stats">

            <div class="orders-stat">

                <div class="orders-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="7" height="7" rx="1.5"/>
                        <rect x="13" y="4" width="7" height="7" rx="1.5"/>
                        <rect x="4" y="13" width="7" height="7" rx="1.5"/>
                        <rect x="13" y="13" width="7" height="7" rx="1.5"/>
                    </svg>
                </div>

                <div class="orders-stat-content">
                    <div class="orders-stat-value">
                        {{ number_format($totalCount) }}
                    </div>
                    <div class="orders-stat-label">Total</div>
                </div>

            </div>

            <div class="orders-stat">

                <div class="orders-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </div>

                <div class="orders-stat-content">
                    <div class="orders-stat-value">
                        {{ number_format($paidCount) }}
                    </div>
                    <div class="orders-stat-label">Paid</div>
                </div>

            </div>

            <div class="orders-stat">

                <div class="orders-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </div>

                <div class="orders-stat-content">
                    <div class="orders-stat-value">
                        {{ number_format($pendingCount) }}
                    </div>
                    <div class="orders-stat-label">Pending</div>
                </div>

            </div>

            <div class="orders-stat">

                <div class="orders-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M12 3 21 19H3z"/>
                        <path d="M12 9v4M12 16.5h.01"/>
                    </svg>
                </div>

                <div class="orders-stat-content">
                    <div class="orders-stat-value">
                        {{ number_format($reviewCount) }}
                    </div>
                    <div class="orders-stat-label">Review</div>
                </div>

            </div>

        </div>

        {{-- SANDBOX INFORMATION --}}

        @if ($environment === 'sandbox')

            <div class="orders-sandbox-notice">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5m0-8h.01"/>
                </svg>

                <div>
                    <strong>Sandbox environment</strong>
                    <p>
                        Sandbox orders never affect Live balances, limits, or provider accounts.
                    </p>
                </div>

            </div>

        @endif

    </section>


    {{-- =====================================================
         THIN MARKETING BANNER
    ====================================================== --}}

    <div class="orders-marketing">

        <span class="orders-marketing-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>
                <path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>
            </svg>
        </span>

        <span class="orders-marketing-text">
            Grow97 — Simplify your payment collection
        </span>

        <span class="orders-marketing-dot"></span>

    </div>


    {{-- =====================================================
         ORDER TRANSACTIONS
    ====================================================== --}}

    <section class="orders-results-card">

        <div class="orders-results-top">

            <div class="orders-results-title">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 3h10l3 3v15H4V6z"/>
                    <path d="M7 3v5h10V3M8 13h8M8 17h5"/>
                </svg>

                Order transactions

            </div>

            <span class="orders-results-environment {{ $environment }}">
                <span>●</span>
                {{ $environment === 'sandbox' ? 'TEST DATA' : 'LIVE DATA' }}
            </span>

        </div>

        {{-- Original transaction table; unchanged --}}

        @include('orders._table')

        @if ($orders->hasPages())

            <div class="orders-pagination">
                {{ $orders->links() }}
            </div>

        @endif

    </section>


    {{-- MOBILE CREATE BUTTON --}}

    <a
        href="{{ route('orders.create') }}"
        class="orders-add-mobile"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <path d="M12 5v14M5 12h14"/>
        </svg>

        Create payment link
    </a>

</div>

@endsection

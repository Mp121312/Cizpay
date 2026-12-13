
@extends('layouts.app')

@section('title', '')
@section('subtitle', '')
@section('back', '')

@section('actions')
@endsection

@php
    /*
    |--------------------------------------------------------------------------
    | Payment details
    |--------------------------------------------------------------------------
    */

    $details = [
        'Order ID' => [$order->order_no, true],
        'Your reference' => [$order->client_order_id, true],
        'Environment' => [
            strtoupper($order->environment).($order->environment === 'sandbox' ? ' · TEST ONLY' : ''),
            false
        ],
        'Payment account' => [
            $order->paymentAccount
                ? $order->paymentAccount->label.' · '.($order->paymentAccount->upi_id ?? $order->paymentAccount->providerLabel())
                : 'Internal TEST simulator',
            false
        ],
        'Verification' => [
            $order->verified_by === 'admin_override'
                ? 'Administrator override'
                : ($order->paymentAccount?->providerLabel() ?? 'Sandbox simulation'),
            false
        ],
    ];

    if ($order->verified_by === 'admin_override') {
        $details['Admin reference'] = [$order->utr, true];
        $details['Provider txn ID'] = [null, true];
    } else {
        $details['UTR'] = [$order->utr, true];
        $details['Provider txn ID'] = [$order->provider_txn_id, true];
    }

    $details['Customer-submitted UTR'] = [
        $order->customer_utr
            ? (
                $order->status === 'review'
                    ? '••••••••'.substr($order->customer_utr, -4)
                    : $order->customer_utr
            ).($order->utr_attempts > 1 ? " (attempt {$order->utr_attempts})" : '')
            : null,
        true
    ];

    $details['Customer name'] = [$order->customer_name, false];
    $details['Customer mobile'] = [$order->customer_mobile, false];
    $details['Customer email'] = [$order->customer_email, false];
    $details['Note'] = [$order->note, false];

    /*
    |--------------------------------------------------------------------------
    | Timeline
    |--------------------------------------------------------------------------
    */

    $timeline = [
        ['Order created', $order->created_at, 'plus', 'slate']
    ];

    if ($order->utr_submitted_at) {
        $submittedUtrLabel = $order->status === 'review'
            ? '••••••••'.substr($order->customer_utr, -4)
            : $order->customer_utr;

        $timeline[] = [
            'Customer submitted UTR '.$submittedUtrLabel,
            $order->utr_submitted_at,
            'receipt',
            'sky'
        ];
    }

    if ($order->review_note && $order->status !== 'paid') {
        $timeline[] = [
            'UTR rejected: '.$order->review_note,
            null,
            'x',
            'red'
        ];
    }

    if ($order->status === 'review') {
        $timeline[] = [
            'Waiting for your review',
            null,
            'shield',
            'sky'
        ];
    } elseif ($order->status === 'paid') {
        $timeline[] = [
            'Payment received'.match ($order->verified_by) {
                'admin_override' => ' (admin override)',
                'manual' => ' (marked manually)',
                'utr_review' => ' (UTR matched)',
                'sandbox' => ' (TEST simulation)',
                default => ' (auto verified)'
            },
            $order->paid_at,
            'check',
            'emerald'
        ];
    } elseif ($order->status === 'failed') {
        $timeline[] = [
            'TEST payment failed',
            $order->sandbox_simulated_at,
            'x',
            'red'
        ];
    } elseif ($order->status === 'expired') {
        $timeline[] = [
            'Link expired without payment',
            $order->expires_at,
            'clock',
            'slate'
        ];
    } else {
        $timeline[] = [
            'Waiting for payment · '.(
                $order->expires_at
                    ? 'expires '.$order->expires_at->diffForHumans()
                    : 'expiry not recorded'
            ),
            null,
            'clock',
            'amber'
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Possible duplicate UTR submissions
    |--------------------------------------------------------------------------
    */

    $competingReviewOrders = collect();

    if ($order->status === 'review' && $order->customer_utr) {
        $competingReviewOrders = \App\Models\Order::where('user_id', $order->user_id)
            ->whereKeyNot($order->id)
            ->where('status', 'review')
            ->where('customer_utr', $order->customer_utr)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Status presentation
    |--------------------------------------------------------------------------
    */

    $statusTone = match ($order->status) {
        'paid' => 'paid',
        'pending' => 'pending',
        'review' => 'review',
        'failed' => 'failed',
        'expired' => 'expired',
        default => 'pending',
    };

    $statusLabel = match ($order->status) {
        'paid' => 'Payment received',
        'pending' => 'Awaiting payment',
        'review' => 'Needs review',
        'failed' => 'Payment failed',
        'expired' => 'Payment expired',
        default => ucfirst($order->status),
    };

    $environmentLabel = $order->environment === 'sandbox'
        ? 'SANDBOX · TEST'
        : 'LIVE PAYMENT';

    $webhookUrl = $order->environment === 'sandbox'
        ? $order->user->sandbox_webhook_url
        : $order->user->webhook_url;

    $backUrl = auth()->user()->isAdmin() && $order->user_id !== auth()->id()
        ? route('admin.orders')
        : route('orders.index');
@endphp

@push('head')
<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* =========================================================
   GROW97 — ORDER DETAILS DESIGN
   Desktop + Mobile responsive
========================================================= */

.od-page {
    --od-purple: #0f9f86;
    --od-purple-dark: #087865;
    --od-ink: #1b2740;
    --od-muted: #7b879b;
    --od-border: #dce3ed;

    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    color: var(--od-ink);
}

.od-page * {
    box-sizing: border-box;
}

.od-page .od-icon {
    display: block;
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

/* Hide old layout heading on this page */

main:has(.od-page) > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
}

main:has(.od-page) {
    padding-top: 7px !important;
}

/* =========================================================
   TOP BAR — BACK + ACTIONS
========================================================= */

.od-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 3px 0 14px;
}

.od-back-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    min-height: 42px;
    padding: 6px 13px 6px 7px;
    border: 1px solid #d9d5fa;
    border-radius: 10px;
    color: #4940bb;
    background: linear-gradient(110deg,#f2f0ff,#fff);
    box-shadow: 0 3px 9px rgba(65,55,165,.07);
    font-size: 12px;
    font-weight: 850;
    text-decoration: none;
    white-space: nowrap;
    transition: all .2s ease;
}

.od-back-link:hover {
    color: #087865;
    border-color: #a9a0ee;
    background: #efedff;
    box-shadow: 0 4px 12px rgba(65,55,165,.12);
    transform: translateX(-2px);
}

.od-back-link .od-icon {
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    padding: 6px;
    border-radius: 8px;
    color: #fff;
    background: #0f9f86;
}

.od-top-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.od-top-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 40px;
    padding: 8px 13px;
    border: 1px solid #dce3ed;
    border-radius: 9px;
    color: #45536b;
    background: #fff;
    font-size: 11px;
    font-weight: 850;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: border-color .18s ease, color .18s ease, background .18s ease;
}

.od-top-button:hover {
    color: var(--od-purple);
    border-color: #bcb5f2;
    background: #f8f7ff;
}

.od-top-button.primary {
    border-color: #493dc9;
    color: #fff;
    background: var(--od-purple);
}

.od-top-button.primary:hover {
    border-color: var(--od-purple-dark);
    color: #fff;
    background: var(--od-purple-dark);
}

.od-top-button .od-icon {
    width: 16px;
    height: 16px;
}

/* =========================================================
   ORDER SUMMARY
========================================================= */

.od-hero {
    display: block;
    overflow: hidden;
    margin-bottom: 16px;
    padding: 17px 19px;
    border: 1px solid #dce2ed;
    border-radius: 13px;
    background: linear-gradient(110deg,#fff 0%,#faf9ff 100%);
    box-shadow: 0 3px 12px rgba(26,40,66,.04);
    animation: odFadeIn .35s ease both;
}

.od-hero-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 9px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9edf4;
}

.od-hero-eyebrow {
    color: #8280af;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .7px;
    text-transform: uppercase;
}

.od-hero-environment {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border: 1px solid #d9d4ff;
    border-radius: 20px;
    color: #5749c6;
    background: #f1efff;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: .3px;
    white-space: nowrap;
}

.od-hero-environment.live {
    border-color: #b9e6cf;
    color: #078653;
    background: #eaf8f0;
}

.od-hero-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 12px;
}

.od-hero-content {
    min-width: 0;
}

.od-hero-amount-label {
    color: #8793a7;
    font-size: 11px;
    font-weight: 750;
}

.od-hero-amount {
    margin-top: 3px;
    color: #1c2942;
    font-size: 31px;
    font-weight: 950;
    line-height: 1.15;
    letter-spacing: -.7px;
    font-variant-numeric: tabular-nums;
}

.od-hero-order {
    margin-top: 5px;
    overflow-wrap: anywhere;
    color: #8994a6;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 10px;
}

.od-hero-status-area {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 6px;
    flex-shrink: 0;
}

.od-hero-status-area small {
    color: #8994a7;
    font-size: 9px;
    text-align: right;
}

/* =========================================================
   STATUS PILL
========================================================= */

.od-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border: 1px solid transparent;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 850;
    white-space: nowrap;
}

.od-status-pill::before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    content: "";
    background: currentColor;
}

.od-status-pill.paid {
    border-color: #bce9d1;
    color: #078653;
    background: #eaf8f0;
}

.od-status-pill.pending {
    border-color: #dbd4ff;
    color: #5b49cc;
    background: #eaf9f5;
}

.od-status-pill.review {
    border-color: #bde5f1;
    color: #18769a;
    background: #eaf7fc;
}

.od-status-pill.failed,
.od-status-pill.expired {
    border-color: #f1c5cd;
    color: #b42c43;
    background: #fff0f2;
}

/* =========================================================
   ALERTS
========================================================= */

.od-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 13px;
    padding: 14px 16px;
    border: 1px solid;
    border-radius: 11px;
    font-size: 12px;
    line-height: 1.6;
}

.od-alert-icon {
    display: grid;
    place-items: center;
    width: 33px;
    height: 33px;
    flex-shrink: 0;
    border-radius: 9px;
}

.od-alert-icon .od-icon {
    width: 18px;
    height: 18px;
}

.od-alert-title {
    font-size: 13px;
    font-weight: 900;
}

.od-alert-text {
    margin-top: 3px;
}

.od-alert.sandbox,
.od-alert.override {
    border-color: #f1d48b;
    color: #895b0d;
    background: #fff9e8;
}

.od-alert.sandbox .od-alert-icon,
.od-alert.override .od-alert-icon {
    color: #a87512;
    background: #ffedbd;
}

.od-alert.collision {
    border-color: #f1bfc8;
    color: #9e263e;
    background: #fff2f4;
}

.od-alert.collision .od-alert-icon {
    color: #bf304a;
    background: #ffe0e6;
}

/* =========================================================
   MAIN LAYOUT
========================================================= */

.od-layout {
    display: grid;
    grid-template-columns: minmax(0,1.55fr) minmax(290px,.8fr);
    align-items: start;
    gap: 16px;
}

.od-main-column,
.od-side-column {
    display: grid;
    gap: 15px;
    min-width: 0;
}

/* =========================================================
   COMMON CARDS
========================================================= */

.od-card {
    overflow: hidden;
    border: 1px solid #dce3ed;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 3px 13px rgba(26,40,66,.04);
    animation: odFadeIn .4s ease both;
}

.od-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 57px;
    padding: 13px 16px;
    border-bottom: 1px solid #e9edf3;
    background: #fcfcfe;
}

.od-card-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.od-card-heading-icon {
    display: grid;
    place-items: center;
    width: 33px;
    height: 33px;
    flex-shrink: 0;
    border-radius: 8px;
    color: #0f9f86;
    background: #efedff;
}

.od-card-heading-icon .od-icon {
    width: 17px;
    height: 17px;
}

.od-card-title {
    color: #2c3953;
    font-size: 13px;
    font-weight: 900;
}

.od-card-subtitle {
    margin-top: 3px;
    color: #919cad;
    font-size: 10px;
}

.od-card-body {
    padding: 15px;
}

/* =========================================================
   PAYMENT DETAILS GRID
========================================================= */

.od-details-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
}

.od-detail-cell {
    min-width: 0;
    padding: 14px 16px;
    border-bottom: 1px solid #edf0f5;
}

.od-detail-cell:nth-child(odd) {
    border-right: 1px solid #edf0f5;
}

.od-detail-cell:nth-last-child(-n+2) {
    border-bottom: 0;
}

.od-detail-label {
    color: #8994a7;
    font-size: 10px;
    font-weight: 750;
}

.od-detail-value {
    margin-top: 5px;
    overflow-wrap: anywhere;
    color: #293650;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.55;
}

.od-detail-value.mono {
    color: #47546d;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 11px;
    font-weight: 650;
}

/* =========================================================
   WEBHOOK DELIVERIES
========================================================= */

.od-webhook-url {
    display: block;
    max-width: 260px;
    overflow: hidden;
    color: #78859a;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 9px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.od-webhook-table-wrap {
    overflow-x: auto;
}

.od-webhook-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.od-webhook-table thead {
    background: #f8f9fc;
}

.od-webhook-table th {
    padding: 10px 12px;
    color: #8792a5;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: .4px;
    text-transform: uppercase;
    white-space: nowrap;
}

.od-webhook-table td {
    padding: 11px 12px;
    border-top: 1px solid #edf0f5;
    color: #47546d;
    font-size: 11px;
    vertical-align: middle;
}

.od-webhook-event {
    color: #46536c;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 10px;
    font-weight: 750;
}

.od-webhook-result {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    font-weight: 800;
}

.od-webhook-result.success {
    color: #098557;
}

.od-webhook-result.failed {
    color: #bb3049;
}

.od-webhook-result-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.od-webhook-error {
    margin-top: 4px;
    color: #9aa4b3;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 9px;
}

.od-webhook-time {
    color: #8792a5 !important;
    white-space: nowrap;
}

.od-webhook-empty {
    padding: 20px 15px;
}

/* =========================================================
   TIMELINE
========================================================= */

.od-timeline {
    padding: 19px;
}

.od-timeline-list {
    display: grid;
    gap: 0;
}

.od-timeline-item {
    position: relative;
    display: flex;
    gap: 12px;
    min-height: 61px;
    padding-bottom: 16px;
}

.od-timeline-item:last-child {
    min-height: 38px;
    padding-bottom: 0;
}

.od-timeline-track {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 31px;
    flex-shrink: 0;
}

.od-timeline-dot {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    width: 31px;
    height: 31px;
    border: 1px solid transparent;
    border-radius: 9px;
}

.od-timeline-dot .od-icon {
    width: 16px;
    height: 16px;
}

.od-timeline-dot.slate {
    border-color: #e1e6ee;
    color: #69758b;
    background: #f1f3f7;
}

.od-timeline-dot.sky {
    border-color: #c7e8f5;
    color: #18779b;
    background: #e9f7fc;
}

.od-timeline-dot.red {
    border-color: #f0c5cd;
    color: #bd3049;
    background: #fff0f2;
}

.od-timeline-dot.emerald {
    border-color: #bae8ce;
    color: #078654;
    background: #e9f8ef;
}

.od-timeline-dot.amber {
    border-color: #f3dfaf;
    color: #a87315;
    background: #fff8e7;
}

.od-timeline-line {
    position: absolute;
    top: 31px;
    bottom: 0;
    width: 1px;
    background: #e2e7ef;
}

.od-timeline-content {
    min-width: 0;
    padding-top: 4px;
}

.od-timeline-label {
    color: #35425b;
    font-size: 11px;
    font-weight: 800;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.od-timeline-time {
    margin-top: 4px;
    color: #919cad;
    font-size: 10px;
}

/* =========================================================
   ORDER ACTIONS
========================================================= */

.od-action-stack {
    display: grid;
    gap: 9px;
}

.od-action-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 45px;
    padding: 9px 12px;
    border: 1px solid #d7deea;
    border-radius: 9px;
    color: #4b5972;
    background: #fff;
    font-size: 11px;
    font-weight: 850;
    cursor: pointer;
    transition: .17s ease;
}

.od-action-button:hover {
    border-color: #bcb4f4;
    color: #0f9f86;
    background: #f8f7ff;
}

.od-action-button .od-icon {
    width: 17px;
    height: 17px;
}

.od-action-description {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e9edf3;
    color: #8390a4;
    font-size: 11px;
    line-height: 1.6;
}

/* =========================================================
   UTR REVIEW / APPROVAL CARD
========================================================= */

.od-review-card {
    overflow: hidden;
    border: 1px solid #8dd2ef;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(28,128,166,.07);
}

.od-review-header {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 13px 14px;
    border-bottom: 1px solid #d5edf7;
    color: #176c8c;
    background: #effaff;
}

.od-review-header-icon {
    display: grid;
    place-items: center;
    width: 32px;
    height: 32px;
    flex-shrink: 0;
    border-radius: 9px;
    color: #147ba1;
    background: #d9f2fc;
}

.od-review-header-icon .od-icon {
    width: 18px;
    height: 18px;
}

.od-review-title {
    color: #1c607e;
    font-size: 13px;
    font-weight: 900;
}

.od-review-subtitle {
    margin-top: 3px;
    color: #6d9caf;
    font-size: 10px;
}

.od-review-body {
    display: grid;
    gap: 13px;
    padding: 14px;
}

.od-customer-claim {
    padding: 13px;
    border: 1px solid #e0e6ee;
    border-radius: 10px;
    background: #f8faff;
}

.od-claim-label {
    color: #8792a5;
    font-size: 10px;
    font-weight: 750;
}

.od-claim-amount {
    margin-top: 4px;
    color: #1f2b44;
    font-size: 26px;
    font-weight: 950;
    font-variant-numeric: tabular-nums;
}

.od-claim-utr {
    margin-top: 8px;
    color: #48556e;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
}

.od-claim-destination {
    margin-top: 9px;
    overflow-wrap: anywhere;
    color: #78849a;
    font-size: 9px;
}

.od-fraud-warning {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 11px;
    border: 1px solid #efcf86;
    border-radius: 9px;
    color: #8d5e0f;
    background: #fff9e9;
    font-size: 10px;
    line-height: 1.6;
}

.od-fraud-warning .od-icon {
    width: 18px;
    height: 18px;
    margin-top: 1px;
    flex-shrink: 0;
    color: #b27a14;
}

.od-fraud-warning strong {
    display: block;
    margin-bottom: 3px;
    color: #82560c;
    font-size: 10px;
    font-weight: 900;
}

.od-review-field label {
    display: block;
    margin-bottom: 6px;
    color: #48566f;
    font-size: 11px;
    font-weight: 850;
}

.od-review-field input {
    display: block;
    width: 100%;
    min-height: 45px;
    padding: 9px 11px;
    border: 1px solid #ccd6e5;
    border-radius: 8px;
    color: #28364e;
    background: #fff;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 12px;
    outline: none;
    transition: border-color .17s ease, box-shadow .17s ease;
}

.od-review-field input:focus {
    border-color: #5b9fc2;
    box-shadow: 0 0 0 3px rgba(27,137,180,.08);
}

.od-review-field-error {
    margin-top: 5px;
    color: #bd3048;
    font-size: 9px;
}

.od-approve-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 45px;
    padding: 10px 12px;
    border: 1px solid #078353;
    border-radius: 9px;
    color: #fff;
    background: #0b9862;
    font-size: 11px;
    font-weight: 900;
    cursor: pointer;
    transition: .17s ease;
}

.od-approve-button:hover {
    background: #087b51;
}

.od-approve-button .od-icon {
    width: 17px;
    height: 17px;
}

.od-reject-section {
    padding-top: 13px;
    border-top: 1px solid #e9edf3;
}

.od-reject-title {
    color: #47546e;
    font-size: 11px;
    font-weight: 900;
}

.od-reject-description {
    margin-top: 4px;
    margin-bottom: 10px;
    color: #8994a6;
    font-size: 9px;
    line-height: 1.55;
}

.od-reject-input {
    display: block;
    width: 100%;
    min-height: 41px;
    margin-bottom: 9px;
    padding: 8px 10px;
    border: 1px solid #d1d9e5;
    border-radius: 8px;
    color: #29364f;
    background: #fff;
    font-size: 10px;
    outline: none;
}

.od-reject-input:focus {
    border-color: #dc8290;
    box-shadow: 0 0 0 3px rgba(190,48,73,.07);
}

.od-reject-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    min-height: 43px;
    padding: 9px 11px;
    border: 1px solid #e6b7c0;
    border-radius: 8px;
    color: #b52e47;
    background: #fff4f5;
    font-size: 10px;
    font-weight: 850;
    cursor: pointer;
    transition: .17s ease;
}

.od-reject-button:hover {
    border-color: #d88e9b;
    background: #ffeaed;
}

.od-reject-button .od-icon {
    width: 16px;
    height: 16px;
}

/* =========================================================
   UTR COLLISION LIST
========================================================= */

.od-collision-list {
    margin-top: 10px;
    overflow: hidden;
    border: 1px solid #f0cbd1;
    border-radius: 9px;
    background: rgba(255,255,255,.8);
}

.od-collision-heading {
    padding: 9px 10px;
    color: #962a40;
    font-size: 10px;
    font-weight: 900;
}

.od-collision-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 10px;
    border-top: 1px solid #f3d9de;
    font-size: 9px;
}

.od-collision-order {
    color: #0f9f86;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-weight: 850;
    text-decoration: none;
}

.od-collision-order:hover {
    text-decoration: underline;
}

.od-collision-meta {
    margin-top: 3px;
    color: #8590a3;
    font-size: 8px;
}

.od-collision-time {
    color: #8792a4;
    font-size: 8px;
    text-align: right;
    white-space: nowrap;
}

/* =========================================================
   TABLET
========================================================= */

@media (min-width: 768px) and (max-width: 1000px) {
    .od-layout {
        grid-template-columns: minmax(0,1fr) 270px;
        gap: 12px;
    }

    .od-card-body {
        padding: 12px;
    }
}

/* =========================================================
   MOBILE DESIGN
========================================================= */

@media (max-width: 767px) {

    main:has(.od-page) {
        padding-top: 5px !important;
    }

    .od-page {
        width: 100%;
    }

    /* Top navigation */

    .od-topbar {
        gap: 7px;
        margin: 4px 0 12px;
    }

    .od-back-link {
        min-height: 39px;
        padding: 5px 9px 5px 5px;
        gap: 7px;
        border-radius: 9px;
        font-size: 10px;
    }

    .od-back-link .od-icon {
        width: 27px;
        height: 27px;
        padding: 5px;
    }

    .od-top-actions {
        gap: 6px;
    }

    .od-top-button {
        min-height: 37px;
        padding: 7px 9px;
        border-radius: 8px;
        font-size: 9px;
    }

    .od-top-button .od-icon {
        width: 14px;
        height: 14px;
    }

    /* Summary */

    .od-hero {
        padding: 14px;
        margin-bottom: 13px;
        border-radius: 11px;
    }

    .od-hero-top {
        padding-bottom: 8px;
    }

    .od-hero-eyebrow {
        font-size: 9px;
    }

    .od-hero-environment {
        padding: 4px 8px;
        font-size: 8px;
    }

    .od-hero-main {
        gap: 8px;
        padding-top: 10px;
    }

    .od-hero-amount-label {
        font-size: 10px;
    }

    .od-hero-amount {
        font-size: 27px;
    }

    .od-hero-order {
        font-size: 9px;
    }

    .od-hero-status-area {
        gap: 5px;
    }

    .od-hero-status-area small {
        font-size: 8px;
    }

    .od-status-pill {
        gap: 5px;
        padding: 6px 9px;
        font-size: 9px;
    }

    .od-status-pill::before {
        width: 6px;
        height: 6px;
    }

    /* Alerts */

    .od-alert {
        gap: 8px;
        margin-bottom: 10px;
        padding: 11px 12px;
        border-radius: 9px;
        font-size: 10px;
    }

    .od-alert-icon {
        width: 29px;
        height: 29px;
        border-radius: 8px;
    }

    .od-alert-icon .od-icon {
        width: 16px;
        height: 16px;
    }

    .od-alert-title {
        font-size: 11px;
    }

    /* Main columns */

    .od-layout {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .od-main-column,
    .od-side-column {
        display: grid;
        width: 100%;
        gap: 11px;
    }

    .od-main-column {
        order: 1;
    }

    .od-side-column {
        order: 2;
    }

    /* Cards */

    .od-card {
        border-radius: 10px;
    }

    .od-card-header {
        min-height: 50px;
        gap: 7px;
        padding: 10px 12px;
    }

    .od-card-heading {
        gap: 7px;
    }

    .od-card-heading-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
    }

    .od-card-heading-icon .od-icon {
        width: 15px;
        height: 15px;
    }

    .od-card-title {
        font-size: 12px;
    }

    .od-card-subtitle {
        font-size: 9px;
    }

    .od-card-body {
        padding: 10px;
    }

    /* Payment details */

    .od-detail-cell {
        padding: 12px 11px;
    }

    .od-detail-label {
        font-size: 9px;
    }

    .od-detail-value {
        margin-top: 5px;
        font-size: 11px;
        line-height: 1.55;
    }

    .od-detail-value.mono {
        font-size: 10px;
    }

    /* Webhooks: mobile card layout */

    .od-webhook-url {
        max-width: 145px;
        font-size: 8px;
    }

    .od-webhook-table-wrap {
        overflow: visible;
        padding: 8px;
    }

    .od-webhook-table,
    .od-webhook-table tbody {
        display: block;
        width: 100%;
    }

    .od-webhook-table thead {
        display: none;
    }

    .od-webhook-table tr {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 0;
        margin-bottom: 8px;
        overflow: hidden;
        border: 1px solid #e0e5ee;
        border-radius: 9px;
        background: #fff;
    }

    .od-webhook-table tr:last-child {
        margin-bottom: 0;
    }

    .od-webhook-table td {
        display: block;
        min-width: 0;
        padding: 10px;
        border-top: 1px solid #edf0f5;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .od-webhook-table td:first-child {
        grid-column: 1 / -1;
        border-top: 0;
        background: #fafbfe;
    }

    .od-webhook-table td::before {
        display: block;
        margin-bottom: 4px;
        color: #929dae;
        content: attr(data-label);
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    .od-webhook-event {
        font-size: 10px;
    }

    .od-webhook-result {
        font-size: 9px;
    }

    .od-webhook-time {
        white-space: normal;
    }

    .od-webhook-error {
        font-size: 8px;
    }

    /* Timeline */

    .od-timeline {
        padding: 14px;
    }

    .od-timeline-item {
        gap: 10px;
        min-height: 56px;
        padding-bottom: 13px;
    }

    .od-timeline-track {
        width: 28px;
    }

    .od-timeline-dot {
        width: 28px;
        height: 28px;
        border-radius: 8px;
    }

    .od-timeline-dot .od-icon {
        width: 14px;
        height: 14px;
    }

    .od-timeline-line {
        top: 28px;
    }

    .od-timeline-content {
        padding-top: 3px;
    }

    .od-timeline-label {
        font-size: 10px;
    }

    .od-timeline-time {
        font-size: 9px;
    }

    /* Actions */

    .od-action-button {
        min-height: 43px;
        font-size: 10px;
    }

    .od-action-description {
        font-size: 10px;
    }

    /* Review card */

    .od-review-header {
        padding: 10px;
    }

    .od-review-header-icon {
        width: 29px;
        height: 29px;
        border-radius: 8px;
    }

    .od-review-header-icon .od-icon {
        width: 16px;
        height: 16px;
    }

    .od-review-title {
        font-size: 11px;
    }

    .od-review-subtitle {
        font-size: 9px;
    }

    .od-review-body {
        gap: 10px;
        padding: 10px;
    }

    .od-customer-claim {
        padding: 10px;
    }

    .od-claim-label {
        font-size: 9px;
    }

    .od-claim-amount {
        font-size: 23px;
    }

    .od-claim-utr {
        font-size: 12px;
    }

    .od-claim-destination {
        font-size: 8px;
    }

    .od-fraud-warning {
        gap: 7px;
        padding: 9px;
        font-size: 9px;
    }

    .od-fraud-warning strong {
        font-size: 9px;
    }

    .od-review-field label {
        font-size: 10px;
    }

    .od-review-field input {
        min-height: 43px;
        font-size: 11px;
    }

    .od-approve-button {
        min-height: 43px;
        font-size: 10px;
    }

    .od-reject-title {
        font-size: 10px;
    }

    .od-reject-description {
        font-size: 8px;
    }

    .od-reject-button {
        min-height: 42px;
        font-size: 9px;
    }

    /* Collision list */

    .od-collision-row {
        align-items: flex-start;
        gap: 6px;
        padding: 8px;
        font-size: 8px;
    }

    .od-collision-time {
        font-size: 7px;
    }
}

/* =========================================================
   SMALL PHONES
========================================================= */

@media (max-width: 360px) {

    .od-topbar {
        gap: 4px;
    }

    .od-back-link {
        gap: 5px;
        min-height: 36px;
        padding-right: 7px;
        font-size: 9px;
    }

    .od-back-link .od-icon {
        width: 25px;
        height: 25px;
    }

    .od-top-button {
        gap: 4px;
        min-height: 34px;
        padding: 6px 7px;
        font-size: 8px;
    }

    .od-hero {
        padding: 11px;
    }

    .od-hero-amount {
        font-size: 25px;
    }

    .od-status-pill {
        padding: 4px 6px;
        font-size: 7px;
    }

    .od-detail-cell {
        padding: 10px 8px;
    }
}

/* =========================================================
   ANIMATION + ACCESSIBILITY
========================================================= */

@keyframes odFadeIn {
    from {
        opacity: 0;
        transform: translateY(5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .od-hero,
    .od-card,
    .od-alert,
    .od-action-button,
    .od-top-button,
    .od-back-link {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush

@section('content')

<div class="od-page">

    {{-- =====================================================
         TOP BAR — BACK + ACTIONS
    ====================================================== --}}

    <div class="od-topbar">

        <a href="{{ $backUrl }}" class="od-back-link">
            <x-icon name="arrow-left" class="od-icon" />
            Back to orders
        </a>

        <div class="od-top-actions">

            <button
                type="button"
                data-copy="{{ $order->paymentUrl() }}"
                class="od-top-button"
            >
                <x-icon name="copy" class="od-icon" />
                <span data-copy-label>Copy link</span>
            </button>

            <a
                href="{{ $order->paymentUrl() }}"
                target="_blank"
                rel="noopener"
                class="od-top-button primary"
            >
                <x-icon name="external" class="od-icon" />
                Open checkout
            </a>

        </div>

    </div>

    {{-- =====================================================
         SINGLE ORDER SUMMARY CARD
    ====================================================== --}}

    <section class="od-hero">

        <div class="od-hero-top">

            <span class="od-hero-eyebrow">
                Payment summary
            </span>

            <span class="od-hero-environment {{ $order->environment === 'live' ? 'live' : '' }}">
                {{ $environmentLabel }}
            </span>

        </div>

        <div class="od-hero-main">

            <div class="od-hero-content">

                <div class="od-hero-amount-label">
                    Amount to collect
                </div>

                <div class="od-hero-amount">
                    ₹{{ number_format((float) $order->amount, 2) }}
                </div>

                <div class="od-hero-order">
                    {{ $order->order_no }}
                </div>

            </div>

            <div class="od-hero-status-area">

                <span class="od-status-pill {{ $statusTone }}">
                    {{ $statusLabel }}
                </span>

                <small>
                    @if ($order->status === 'paid')
                        Payment completed
                    @elseif ($order->status === 'pending')
                        Awaiting customer payment
                    @elseif ($order->status === 'review')
                        Verification required
                    @elseif ($order->status === 'expired')
                        Payment link expired
                    @elseif ($order->status === 'failed')
                        Payment unsuccessful
                    @endif
                </small>

            </div>

        </div>

    </section>

    {{-- =====================================================
         SANDBOX WARNING
    ====================================================== --}}

    @if ($order->environment === 'sandbox')

        <div class="od-alert sandbox">

            <span class="od-alert-icon">
                <x-icon name="alert" class="od-icon" />
            </span>

            <div>

                <div class="od-alert-title">
                    Sandbox · Test transaction
                </div>

                <div class="od-alert-text">
                    This order never contacts a real payment provider.
                    It is isolated from your Live transactions.
                </div>

            </div>

        </div>

    @endif

    {{-- =====================================================
         ADMIN OVERRIDE WARNING
    ====================================================== --}}

    @if ($order->verified_by === 'admin_override')

        <div class="od-alert override">

            <span class="od-alert-icon">
                <x-icon name="alert" class="od-icon" />
            </span>

            <div>

                <div class="od-alert-title">
                    Administrator Override Notice
                </div>

                <div class="od-alert-text">
                    This payment was marked as paid through a platform administrator override.
                    Please review your records before fulfilling the order.
                </div>

            </div>

        </div>

    @endif

    {{-- =====================================================
         UTR COLLISION WARNING
    ====================================================== --}}

    @if ($competingReviewOrders->isNotEmpty())

        <div class="od-alert collision">

            <span class="od-alert-icon">
                <x-icon name="alert" class="od-icon" />
            </span>

            <div class="flex-1 min-w-0">

                <div class="od-alert-title">
                    Potential UTR collision detected
                </div>

                <div class="od-alert-text">
                    Multiple orders are currently in review claiming this same UTR
                    (<span class="font-mono font-bold">••••••••{{ substr($order->customer_utr, -4) }}</span>).
                    Verify customer identity and check official bank records carefully before approving.
                </div>

                <div class="od-collision-list">

                    <div class="od-collision-heading">
                        Competing orders claiming same UTR
                    </div>

                    @foreach ($competingReviewOrders as $competing)

                        <div class="od-collision-row">

                            <div class="min-w-0">

                                <a
                                    href="{{ route('orders.show', $competing) }}"
                                    class="od-collision-order"
                                >
                                    {{ $competing->order_no }}
                                </a>

                                @if ($competing->client_order_id && $competing->client_order_id !== $competing->order_no)
                                    <div class="od-collision-meta">
                                        Ref: {{ $competing->client_order_id }}
                                    </div>
                                @endif

                                <div class="od-collision-meta">
                                    ₹{{ number_format($competing->amount, 2) }}

                                    @if ($competing->customer_name)
                                        · {{ $competing->customer_name }}
                                    @endif
                                </div>

                            </div>

                            <div class="od-collision-time">
                                Submitted
                                <br>
                                {{ $competing->utr_submitted_at ? $competing->utr_submitted_at->format('d M Y, h:i A') : 'Time not recorded' }}
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    @endif

    {{-- =====================================================
         MAIN PAGE GRID
    ====================================================== --}}

    <div class="od-layout">

        {{-- LEFT COLUMN --}}

        <div class="od-main-column">

            {{-- =================================================
                 PAYMENT DETAILS
            ================================================== --}}

            <section class="od-card">

                <div class="od-card-header">

                    <div class="od-card-heading">

                        <span class="od-card-heading-icon">
                            <x-icon name="receipt" class="od-icon" />
                        </span>

                        <div>

                            <div class="od-card-title">
                                Payment details
                            </div>

                            <div class="od-card-subtitle">
                                Order, payment and customer information
                            </div>

                        </div>

                    </div>

                    <span class="text-xs text-slate-400 font-semibold">
                        {{ count($details) }} fields
                    </span>

                </div>

                <dl class="od-details-grid">

                    @foreach ($details as $label => [$value, $mono])

                        <div class="od-detail-cell">

                            <dt class="od-detail-label">
                                {{ $label }}
                            </dt>

                            <dd class="od-detail-value {{ $mono && $value ? 'mono' : '' }}">
                                {{ $value ?: '—' }}
                            </dd>

                        </div>

                    @endforeach

                </dl>

            </section>

            {{-- =================================================
                 WEBHOOK DELIVERIES
            ================================================== --}}

            <section class="od-card">

                <div class="od-card-header">

                    <div class="od-card-heading">

                        <span class="od-card-heading-icon">
                            <x-icon name="link" class="od-icon" />
                        </span>

                        <div>

                            <div class="od-card-title">
                                Webhook deliveries
                            </div>

                            <div class="od-card-subtitle">
                                Delivery attempts and provider responses
                            </div>

                        </div>

                    </div>

                    @if ($webhookUrl)

                        <span class="od-webhook-url" title="{{ $webhookUrl }}">
                            {{ $webhookUrl }}
                        </span>

                    @endif

                </div>

                @if ($order->webhookLogs->isEmpty())

                    <div class="od-webhook-empty">

                        <x-empty
                            icon="link"
                            :title="$webhookUrl ? 'No webhooks sent yet' : 'No webhook URL set'"
                            :text="$webhookUrl ? 'Events are sent when the order status changes.' : 'Add the matching environment webhook URL to receive events.'"
                        >
                            @unless ($webhookUrl)

                                <a href="{{ route('settings') }}" class="btn btn-secondary">
                                    Set webhook URL
                                </a>

                            @endunless
                        </x-empty>

                    </div>

                @else

                    <div class="od-webhook-table-wrap">

                        <table class="od-webhook-table">

                            <thead>

                                <tr>
                                    <th>Event</th>
                                    <th>Attempt</th>
                                    <th>Response</th>
                                    <th>Time</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($order->webhookLogs->sortByDesc('id') as $log)

                                    <tr>

                                        <td data-label="Event">

                                            <span class="od-webhook-event">
                                                {{ $log->event }}
                                            </span>

                                        </td>

                                        <td data-label="Attempt">
                                            #{{ $log->attempt }}
                                        </td>

                                        <td data-label="Response">

                                            <span class="od-webhook-result {{ $log->success ? 'success' : 'failed' }}">

                                                <span class="od-webhook-result-dot"></span>

                                                {{ $log->response_code ?? 'No response' }}

                                            </span>

                                            @if ($log->error_label)

                                                <div class="od-webhook-error">
                                                    {{ $log->error_label }}
                                                </div>

                                            @endif

                                        </td>

                                        <td data-label="Time" class="od-webhook-time">
                                            {{ $log->created_at->format('d M, h:i:s A') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </section>

        </div>

        {{-- RIGHT COLUMN --}}

        <div class="od-side-column">

            {{-- =================================================
                 ORDER TIMELINE
            ================================================== --}}

            <section class="od-card">

                <div class="od-card-header">

                    <div class="od-card-heading">

                        <span class="od-card-heading-icon">
                            <x-icon name="clock" class="od-icon" />
                        </span>

                        <div>

                            <div class="od-card-title">
                                Order timeline
                            </div>

                            <div class="od-card-subtitle">
                                Payment activity history
                            </div>

                        </div>

                    </div>

                </div>

                <div class="od-timeline">

                    <ol class="od-timeline-list">

                        @foreach ($timeline as [$label, $time, $icon, $tone])

                            <li class="od-timeline-item">

                                <span class="od-timeline-track">

                                    <span class="od-timeline-dot {{ $tone }}">

                                        @if ($icon === 'plus')

                                            <x-icon name="plus" class="od-icon" />

                                        @elseif ($icon === 'receipt')

                                            <x-icon name="receipt" class="od-icon" />

                                        @elseif ($icon === 'x')

                                            <x-icon name="x" class="od-icon" />

                                        @elseif ($icon === 'shield')

                                            <x-icon name="shield" class="od-icon" />

                                        @elseif ($icon === 'check')

                                            <x-icon name="check" class="od-icon" />

                                        @else

                                            <x-icon name="clock" class="od-icon" />

                                        @endif

                                    </span>

                                    @unless ($loop->last)
                                        <span class="od-timeline-line"></span>
                                    @endunless

                                </span>

                                <span class="od-timeline-content">

                                    <span class="od-timeline-label">
                                        {{ $label }}
                                    </span>

                                    @if ($time)

                                        <span class="od-timeline-time">
                                            {{ $time->format('d M Y, h:i:s A') }}
                                        </span>

                                    @endif

                                </span>

                            </li>

                        @endforeach

                    </ol>

                </div>

            </section>

            {{-- =================================================
                 UTR REVIEW / APPROVAL
            ================================================== --}}

            @if (! $readOnly && $order->status === 'review')

                <section class="od-review-card">

                    <div class="od-review-header">

                        <span class="od-review-header-icon">
                            <x-icon name="shield" class="od-icon" />
                        </span>

                        <div>

                            <div class="od-review-title">
                                Verify customer payment
                            </div>

                            <div class="od-review-subtitle">
                                Independent bank verification required
                            </div>

                        </div>

                    </div>

                    <div class="od-review-body">

                        {{-- CUSTOMER CLAIM --}}

                        <div class="od-customer-claim">

                            <div class="od-claim-label">
                                Customer says they paid
                            </div>

                            <div class="od-claim-amount">
                                ₹{{ number_format($order->amount, 2) }}
                            </div>

                            <div class="od-claim-label mt-3">
                                Customer submitted UTR
                            </div>

                            <div class="od-claim-utr">
                                ••••••••{{ substr($order->customer_utr, -4) }}
                            </div>

                            <div class="od-claim-destination">
                                To {{ $order->paymentAccount->upi_id }}
                                ·
                                {{ $order->utr_submitted_at?->diffForHumans() }}
                            </div>

                        </div>

                        {{-- FRAUD WARNING --}}

                        <div class="od-fraud-warning">

                            <x-icon name="alert" class="od-icon" />

                            <div>

                                <strong>
                                    Fraud warning: verify with your bank
                                </strong>

                                Never treat customer-submitted references as proof of payment.
                                Fraudulent customers may submit fake, guessed or duplicate UTRs.
                                Independently verify that the amount was actually credited in
                                your official bank or UPI app before approving.

                            </div>

                        </div>

                        {{-- APPROVE FORM --}}

                        <form
                            method="POST"
                            action="{{ route('orders.approve-utr', $order) }}"
                            class="grid gap-3"
                        >

                            @csrf

                            <div class="od-review-field">

                                <label for="bank_utr">
                                    Bank-verified 12-digit UTR
                                </label>

                                <input
                                    type="text"
                                    id="bank_utr"
                                    name="bank_utr"
                                    maxlength="14"
                                    inputmode="numeric"
                                    required
                                    placeholder="Full UTR from bank statement"
                                    value="{{ old('bank_utr') }}"
                                >

                                @error('bank_utr')

                                    <p class="od-review-field-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>

                            <div class="od-review-field">

                                <label for="received_amount">
                                    Actual amount credited (₹)
                                </label>

                                <input
                                    type="number"
                                    id="received_amount"
                                    name="received_amount"
                                    step="0.01"
                                    min="0.01"
                                    required
                                    placeholder="Exact amount from bank statement"
                                    value="{{ old('received_amount') }}"
                                >

                                @error('received_amount')

                                    <p class="od-review-field-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>

                            <button
                                class="od-approve-button"
                                data-confirm="Confirm that you independently verified this payment in your bank statement?"
                            >

                                <x-icon name="check" class="od-icon" />
                                Verify and approve payment

                            </button>

                        </form>

                        {{-- REJECT FORM --}}

                        <div class="od-reject-section">

                            <div class="od-reject-title">
                                Payment not found in bank?
                            </div>

                            <p class="od-reject-description">

                                @if ($order->utr_attempts < \App\Models\Order::MAX_UTR_ATTEMPTS)

                                    The customer will be asked to check and resubmit
                                    ({{ \App\Models\Order::MAX_UTR_ATTEMPTS - $order->utr_attempts }}
                                    {{ Str::plural('attempt', \App\Models\Order::MAX_UTR_ATTEMPTS - $order->utr_attempts) }} left).

                                @else

                                    This was the customer's last attempt; rejecting will expire the order.

                                @endif

                            </p>

                            <form
                                method="POST"
                                action="{{ route('orders.reject-utr', $order) }}"
                            >

                                @csrf

                                <input
                                    name="reason"
                                    maxlength="150"
                                    placeholder="Reason shown to customer (optional)"
                                    class="od-reject-input"
                                >

                                <button
                                    data-confirm="Reject this UTR?"
                                    class="od-reject-button"
                                >

                                    <x-icon name="x" class="od-icon" />
                                    Reject UTR

                                </button>

                            </form>

                        </div>

                    </div>

                </section>

            @elseif (! $readOnly && $order->status !== 'paid')

                {{-- =================================================
                     NORMAL ORDER ACTIONS
                ================================================== --}}

                <section class="od-card">

                    <div class="od-card-header">

                        <div class="od-card-heading">

                            <span class="od-card-heading-icon">
                                <x-icon name="refresh" class="od-icon" />
                            </span>

                            <div>

                                <div class="od-card-title">
                                    Order actions
                                </div>

                                <div class="od-card-subtitle">
                                    Check current provider status
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="od-card-body">

                        <div class="od-action-stack">

                            <form
                                method="POST"
                                action="{{ route('orders.recheck', $order) }}"
                            >

                                @csrf

                                <button class="od-action-button">

                                    <x-icon name="refresh" class="od-icon" />
                                    Re-check with provider

                                </button>

                            </form>

                        </div>

                        <div class="od-action-description">
                            Manual payment confirmation is disabled for merchants.
                            Use the provider re-check above; administrator overrides
                            require separate audited authorization.
                        </div>

                    </div>

                </section>

            @endif

        </div>

    </div>

</div>

@endsection

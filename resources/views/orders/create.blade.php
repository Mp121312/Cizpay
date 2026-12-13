
@extends('layouts.app')

@section('title', '')
@section('subtitle', '')
@section('back', route('orders.index'))

@section('actions')
@endsection

@php
    $recentOrders = $recentOrders ?? collect();

    $rotationLabel = \App\Models\User::ROTATION_MODES[
        auth()->user()->rotation_mode
    ] ?? 'rotation';

    $initialOption = (
        $errors->has('note')
        || $errors->has('customer_name')
        || $errors->has('customer_mobile')
        || old('customer_name')
        || old('customer_mobile')
        || old('note')
    ) ? 'customer' : (
        $errors->has('payment_account_id') || old('payment_account_id')
            ? 'account'
            : null
    );
@endphp

@push('head')
<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* =========================================================
   GROW97 — PAYMENT LINK PAGE
========================================================= */

.g97-page {
    --purple: #0f9f86;
    --purple-dark: #087865;
    --purple-soft: #efedff;
    --ink: #1c2942;
    --muted: #77849a;
    --border: #dce3ed;

    width: 100%;
    max-width: 1080px;
    margin: 0 auto;
    padding-top: 10px;
    color: var(--ink);
}

.g97-page * {
    box-sizing: border-box;
}

.g97-page .g97-ico {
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

.g97-page .g97-icon-sprite {
    position: absolute;
    width: 0;
    height: 0;
    overflow: hidden;
}

main:has(.g97-page) {
    padding-top: 0 !important;
}

main:has(.g97-page) > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
}

/* =========================================================
   TOP BANNER
========================================================= */

.g97-banner {
    position: relative;
    isolation: isolate;
    display: grid;
    grid-template-columns: minmax(0,1fr) 100px;
    align-items: center;
    gap: 13px;
    min-height: 132px;
    overflow: hidden;
    margin-bottom: 17px;
    padding: 18px 21px;
    border: 1px solid #4437c4;
    border-radius: 15px;
    color: #fff;
    background: linear-gradient(112deg,#3023ae 0%,#0f9f86 60%,#7258e7 100%);
    box-shadow: 0 7px 18px rgba(72,60,190,.14);
    animation: g97FadeIn .4s ease both;
}

.g97-banner::before {
    position: absolute;
    z-index: -1;
    content: "";
    width: 260px;
    height: 260px;
    top: -210px;
    right: 90px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
}

.g97-banner::after {
    position: absolute;
    z-index: -1;
    content: "";
    width: 170px;
    height: 170px;
    right: -95px;
    bottom: -115px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
}

.g97-banner-content {
    min-width: 0;
}

.g97-banner-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #e9e6ff;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: .6px;
}

.g97-banner-tag .g97-ico {
    width: 13px;
    height: 13px;
}

.g97-banner-title {
    margin-top: 8px;
    color: #fff;
    font-size: 23px;
    font-weight: 900;
    line-height: 1.15;
    letter-spacing: -.5px;
}

.g97-banner-title span {
    color: #ffe47b;
}

.g97-banner-text {
    max-width: 510px;
    margin-top: 6px;
    color: rgba(255,255,255,.89);
    font-size: 11px;
    line-height: 1.55;
}

.g97-banner-points {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 10px;
}

.g97-banner-point {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #f2f0ff;
    font-size: 9px;
    font-weight: 700;
}

.g97-banner-point .g97-ico {
    width: 13px;
    height: 13px;
    color: #d5ffea;
}

.g97-banner-art {
    display: grid;
    place-items: center;
    width: 78px;
    height: 78px;
    justify-self: center;
    border: 1px solid rgba(255,255,255,.32);
    border-radius: 19px;
    color: #fff;
    background: rgba(255,255,255,.14);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.2);
    transform: rotate(4deg);
    animation: g97Float 4s ease-in-out infinite;
}

.g97-banner-art .g97-ico {
    width: 38px;
    height: 38px;
    stroke-width: 1.5;
}

@keyframes g97Float {
    0%,100% { transform: translateY(0) rotate(4deg); }
    50% { transform: translateY(-5px) rotate(1deg); }
}

/* =========================================================
   MAIN LAYOUT
========================================================= */

.g97-layout {
    display: grid;
    grid-template-columns: minmax(0,1fr) 260px;
    align-items: start;
    gap: 17px;
}

.g97-main {
    min-width: 0;
}

/* =========================================================
   FORM CARD
========================================================= */

.g97-form-card {
    overflow: hidden;
    border: 1px solid #dce3ed;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(26,40,66,.045);
    animation: g97FadeIn .45s ease both;
}

.g97-form-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    border-bottom: 1px solid #e9edf3;
    background: #fcfcff;
}

.g97-form-heading-icon {
    display: grid;
    place-items: center;
    width: 33px;
    height: 33px;
    flex-shrink: 0;
    border-radius: 9px;
    color: var(--purple);
    background: var(--purple-soft);
}

.g97-form-heading-icon .g97-ico {
    width: 17px;
    height: 17px;
}

.g97-form-heading-title {
    color: #27344e;
    font-size: 13px;
    font-weight: 850;
}

.g97-form-heading-subtitle {
    margin-top: 3px;
    color: #8994a6;
    font-size: 9px;
}

.g97-form-body {
    padding: 17px;
}

/* =========================================================
   AMOUNT FIELD
========================================================= */

.g97-amount-section {
    margin-bottom: 16px;
}

.g97-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
}

.g97-label {
    color: #34425d;
    font-size: 12px;
    font-weight: 850;
}

.g97-required {
    color: #929cad;
    font-size: 9px;
    font-weight: 650;
}

.g97-amount-box {
    display: flex;
    align-items: center;
    min-height: 60px;
    overflow: hidden;
    border: 1px solid #cdd6e4;
    border-radius: 10px;
    background: #fbfcff;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
}

.g97-amount-box:focus-within {
    border-color: #7468e5;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(81,69,220,.075);
}

.g97-currency {
    display: grid;
    place-items: center;
    width: 47px;
    flex-shrink: 0;
    color: #574bd9;
    font-size: 23px;
    font-weight: 800;
}

.g97-amount-input {
    width: 100%;
    min-width: 0;
    height: 56px;
    padding: 9px 12px 9px 0;
    border: 0 !important;
    outline: 0 !important;
    color: #27344d;
    background: transparent !important;
    box-shadow: none !important;
    font-size: 24px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.g97-amount-input::placeholder {
    color: #bac3d0;
    opacity: 1;
}

.g97-amount-help {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin-top: 7px;
    color: #8994a6;
    font-size: 9px;
}

.g97-amount-help strong {
    color: #65728a;
    font-weight: 750;
}

/* =========================================================
   RECEIVE IN + CUSTOMER DETAILS
========================================================= */

.g97-option-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 9px;
    margin-top: 13px;
}

.g97-option-button {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    width: 100%;
    min-width: 0;
    min-height: 51px;
    padding: 8px 10px;
    border: 1px solid #d8e0eb;
    border-radius: 9px;
    color: #394761;
    background: #fff;
    text-align: left;
    cursor: pointer;
    transition: border-color .18s ease, background .18s ease;
}

.g97-option-button:hover {
    border-color: #bcb4f3;
    background: #faf9ff;
}

.g97-option-button[aria-expanded="true"] {
    border-color: #8277e8;
    background: #f4f2ff;
}

.g97-option-main {
    display: flex;
    align-items: center;
    gap: 7px;
    min-width: 0;
}

.g97-option-icon {
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    border-radius: 8px;
    color: #0f9f86;
    background: #efedff;
}

.g97-option-icon .g97-ico {
    width: 15px;
    height: 15px;
}

.g97-option-text {
    display: block;
    min-width: 0;
}

.g97-option-title {
    display: block;
    overflow: hidden;
    color: #3a4862;
    font-size: 10px;
    font-weight: 850;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.g97-option-subtitle {
    display: block;
    overflow: hidden;
    margin-top: 3px;
    color: #929daf;
    font-size: 8px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.g97-option-arrow {
    display: grid;
    place-items: center;
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    color: #78849a;
    transition: transform .18s ease, color .18s ease;
}

.g97-option-arrow .g97-ico {
    width: 15px;
    height: 15px;
}

.g97-option-button[aria-expanded="true"] .g97-option-arrow {
    color: #0f9f86;
    transform: rotate(180deg);
}

/* =========================================================
   FULL-WIDTH ACCORDION PANELS
========================================================= */

.g97-option-panel {
    grid-column: 1 / -1;
    min-width: 0;
    padding: 14px;
    border: 1px solid #dce2ed;
    border-radius: 10px;
    background: #f8f9fd;
    animation: g97PanelIn .2s ease;
}

.g97-option-panel[hidden] {
    display: none !important;
}

.g97-panel-label {
    display: block;
    margin-bottom: 7px;
    color: #394761;
    font-size: 11px;
    font-weight: 850;
}

.g97-panel-input,
.g97-panel-select {
    display: block;
    width: 100%;
    min-height: 44px;
    padding: 9px 11px;
    border: 1px solid #ced7e5;
    border-radius: 9px;
    color: #2d3a53;
    background: #fff;
    font-size: 11px;
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
}

.g97-panel-input:focus,
.g97-panel-select:focus {
    border-color: #7165e5;
    box-shadow: 0 0 0 3px rgba(81,69,220,.08);
}

.g97-panel-input::placeholder {
    color: #a2adbc;
}

.g97-panel-select-wrap {
    position: relative;
}

.g97-panel-select {
    padding-right: 38px;
    appearance: none;
}

.g97-panel-select-wrap > svg {
    position: absolute;
    top: 50%;
    right: 12px;
    width: 16px;
    height: 16px;
    color: #78849a;
    transform: translateY(-50%);
    pointer-events: none;
}

.g97-panel-help {
    margin-top: 6px;
    color: #8994a6;
    font-size: 9px;
    line-height: 1.5;
}

.g97-field-error {
    margin-top: 5px;
    color: #bd3048;
    font-size: 10px;
}

/* =========================================================
   CUSTOMER FIELDS
========================================================= */

.g97-customer-fields {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 13px;
}

.g97-customer-field {
    min-width: 0;
}

.g97-customer-field.note-field {
    grid-column: 1 / -1;
}

.g97-customer-field label {
    display: block;
    margin-bottom: 6px;
    color: #53617a;
    font-size: 10px;
    font-weight: 800;
}

.g97-customer-field input {
    display: block;
    width: 100%;
    min-height: 43px;
    padding: 9px 11px;
    border: 1px solid #ced7e5;
    border-radius: 9px;
    color: #29364f;
    background: #fff;
    font-size: 11px;
    outline: none;
    transition: border-color .17s ease, box-shadow .17s ease;
}

.g97-customer-field input:focus {
    border-color: #7165e5;
    box-shadow: 0 0 0 3px rgba(81,69,220,.08);
}

.g97-customer-field input::placeholder {
    color: #a1aabb;
}

.g97-customer-help {
    margin-top: 5px;
    color: #8994a6;
    font-size: 9px;
}

.g97-customer-field-error {
    margin-top: 5px;
    color: #bd3048;
    font-size: 9px;
}

/* =========================================================
   SUBMIT BUTTON
========================================================= */

.g97-submit-area {
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #e9edf3;
}

.g97-submit-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    min-height: 49px;
    padding: 11px 15px;
    border: 1px solid #4437c4;
    border-radius: 10px;
    color: #fff;
    background: linear-gradient(105deg,#5043d8,#6148df);
    box-shadow: 0 5px 13px rgba(81,69,220,.16);
    font-size: 13px;
    font-weight: 850;
    cursor: pointer;
    transition: transform .17s ease, box-shadow .17s ease;
}

.g97-submit-button:hover {
    color: #fff;
    box-shadow: 0 7px 16px rgba(81,69,220,.22);
    transform: translateY(-1px);
}

.g97-submit-button:active {
    transform: scale(.99);
}

.g97-submit-button .g97-ico {
    width: 17px;
    height: 17px;
}

.g97-submit-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    margin-top: 8px;
    color: #8994a6;
    font-size: 9px;
    text-align: center;
}

.g97-submit-note .g97-ico {
    width: 13px;
    height: 13px;
    color: #149468;
}

/* =========================================================
   DESKTOP SUMMARY
========================================================= */

.g97-side {
    position: sticky;
    top: 18px;
    min-width: 0;
}

.g97-summary {
    overflow: hidden;
    border: 1px solid #dce3ed;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(26,40,66,.035);
}

.g97-summary-heading {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px;
    border-bottom: 1px solid #e9edf3;
    color: #3a4862;
    background: #fafaff;
    font-size: 11px;
    font-weight: 850;
}

.g97-summary-heading .g97-ico {
    width: 16px;
    height: 16px;
    color: #0f9f86;
}

.g97-summary-body {
    padding: 13px;
}

.g97-summary-label {
    color: #8994a6;
    font-size: 9px;
}

.g97-summary-amount {
    margin-top: 4px;
    color: #1c2942;
    font-size: 26px;
    font-weight: 900;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.g97-summary-note {
    margin-top: 8px;
    padding: 8px;
    border-radius: 8px;
    color: #6e7a90;
    background: #f5f6fa;
    font-size: 9px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.g97-summary-destination {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 11px;
    padding-top: 10px;
    border-top: 1px solid #edf0f5;
}

.g97-summary-destination-icon {
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    border-radius: 8px;
    color: #0f9f86;
    background: #efedff;
}

.g97-summary-destination-icon .g97-ico {
    width: 15px;
    height: 15px;
}

.g97-summary-destination-info {
    min-width: 0;
}

.g97-summary-destination-label {
    color: #8c97a8;
    font-size: 8px;
}

.g97-summary-destination-value {
    margin-top: 3px;
    color: #3c4962;
    font-size: 10px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.g97-summary-steps {
    display: grid;
    gap: 11px;
    padding: 12px;
    border-top: 1px solid #e9edf3;
}

.g97-summary-step {
    display: flex;
    align-items: center;
    gap: 8px;
}

.g97-summary-number {
    display: grid;
    place-items: center;
    width: 24px;
    height: 24px;
    flex-shrink: 0;
    border: 1px solid #ddd8ff;
    border-radius: 7px;
    color: #0f9f86;
    background: #f1efff;
    font-size: 9px;
    font-weight: 900;
}

.g97-summary-step-text {
    color: #526079;
    font-size: 9px;
    font-weight: 750;
}

.g97-summary-step-text small {
    display: block;
    margin-top: 2px;
    color: #96a0af;
    font-size: 8px;
    font-weight: 500;
}

/* =========================================================
   RECENT LINKS
========================================================= */

.g97-recent {
    margin-top: 22px;
    animation: g97FadeIn .45s ease both;
}

.g97-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}

.g97-section-title {
    color: #1e2a43;
    font-size: 16px;
    font-weight: 900;
}

.g97-section-caption {
    margin-top: 3px;
    color: #8994a6;
    font-size: 9px;
}

.g97-view-all {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #0f9f86;
    font-size: 10px;
    font-weight: 850;
    text-decoration: none;
    white-space: nowrap;
}

.g97-view-all .g97-ico {
    width: 14px;
    height: 14px;
}

.g97-recent-list {
    display: grid;
    gap: 8px;
}

.g97-recent-row {
    display: grid;
    grid-template-columns: 35px minmax(0,1fr) auto auto;
    align-items: center;
    gap: 9px;
    min-width: 0;
    min-height: 59px;
    padding: 9px 11px;
    border: 1px solid #dce3ed;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(26,40,66,.025);
    transition: border-color .17s ease, transform .17s ease;
}

.g97-recent-row:hover {
    border-color: #bcb4f5;
    transform: translateY(-1px);
}

.g97-recent-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    color: #0f9f86;
    background: #efedff;
}

.g97-recent-icon .g97-ico {
    width: 17px;
    height: 17px;
}

.g97-recent-info {
    min-width: 0;
}

.g97-recent-amount {
    color: #23304a;
    font-size: 12px;
    font-weight: 900;
    font-variant-numeric: tabular-nums;
}

.g97-recent-note {
    margin-top: 3px;
    overflow: hidden;
    color: #8994a6;
    font-size: 9px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.g97-status {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 7px;
    border: 1px solid transparent;
    border-radius: 20px;
    font-size: 8px;
    font-weight: 850;
    white-space: nowrap;
}

.g97-status .g97-ico {
    width: 11px;
    height: 11px;
}

.g97-status.paid {
    border-color: #b9e6cf;
    color: #078653;
    background: #eaf8f0;
}

.g97-status.pending {
    border-color: #d9d1ff;
    color: #5945c8;
    background: #eaf9f5;
}

.g97-status.review {
    border-color: #bde4f1;
    color: #18769a;
    background: #eaf7fc;
}

.g97-status.failed,
.g97-status.expired {
    border-color: #f0c5cd;
    color: #b42c43;
    background: #fff0f2;
}

.g97-recent-time {
    color: #929cad;
    font-size: 8px;
    text-align: right;
    white-space: nowrap;
}

.g97-recent-actions {
    display: flex;
    justify-content: flex-end;
    gap: 4px;
}

.g97-recent-action {
    display: grid;
    place-items: center;
    width: 27px;
    height: 27px;
    border: 1px solid #e0e5ed;
    border-radius: 7px;
    color: #68758a;
    background: #fafbfe;
    text-decoration: none;
    cursor: pointer;
    transition: .17s ease;
}

.g97-recent-action:hover {
    color: #0f9f86;
    border-color: #c7c0f6;
    background: #f2f0ff;
}

.g97-recent-action .g97-ico {
    width: 14px;
    height: 14px;
}

.g97-recent-empty {
    padding: 18px 12px;
    border: 1px dashed #d2dbe8;
    border-radius: 10px;
    color: #8490a3;
    background: #fff;
    text-align: center;
}

.g97-recent-empty .g97-ico {
    width: 23px;
    height: 23px;
    margin: 0 auto 6px;
    color: #0f9f86;
}

.g97-recent-empty strong {
    display: block;
    color: #4c5972;
    font-size: 11px;
}

.g97-recent-empty span {
    display: block;
    margin-top: 3px;
    font-size: 9px;
}

/* =========================================================
   MARKETING SECTION
========================================================= */

.g97-marketing {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 15px;
    padding: 13px 15px;
    border: 1px solid #ded9ff;
    border-radius: 11px;
    background: linear-gradient(100deg,#eaf9f5,#faf9ff);
}

.g97-marketing-icon {
    display: grid;
    place-items: center;
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 10px;
    color: #0f9f86;
    background: #e5e1ff;
}

.g97-marketing-icon .g97-ico {
    width: 21px;
    height: 21px;
}

.g97-marketing-content {
    min-width: 0;
}

.g97-marketing-title {
    color: #293650;
    font-size: 11px;
    font-weight: 900;
}

.g97-marketing-text {
    margin-top: 3px;
    color: #7f8ba0;
    font-size: 9px;
    line-height: 1.5;
}

.g97-marketing-features {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 7px;
}

.g97-marketing-feature {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #56637c;
    font-size: 8px;
    font-weight: 750;
}

.g97-marketing-feature .g97-ico {
    width: 12px;
    height: 12px;
    color: #159469;
}

/* =========================================================
   EMPTY ACCOUNT STATE
========================================================= */

.g97-empty-card {
    overflow: hidden;
    border: 1px solid #dce3ed;
    border-radius: 13px;
    background: #fff;
}

.g97-empty-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px;
    color: #fff;
    background: #0f9f86;
}

.g97-empty-icon {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 9px;
    color: #fff;
    background: rgba(255,255,255,.17);
}

.g97-empty-icon .g97-ico {
    width: 19px;
    height: 19px;
}

.g97-empty-title {
    color: #fff;
    font-size: 13px;
    font-weight: 850;
}

.g97-empty-description {
    margin-top: 3px;
    color: rgba(255,255,255,.85);
    font-size: 9px;
}

/* =========================================================
   VALIDATION ERRORS
========================================================= */

.g97-errors {
    margin-bottom: 14px;
    padding: 10px 12px;
    border: 1px solid #f0c3ca;
    border-radius: 9px;
    color: #a82e43;
    background: #fff3f5;
    font-size: 10px;
}

.g97-errors-title {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 5px;
    font-weight: 850;
}

.g97-errors-title .g97-ico {
    width: 15px;
    height: 15px;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes g97FadeIn {
    from {
        opacity: 0;
        transform: translateY(5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes g97PanelIn {
    from {
        opacity: .35;
        transform: translateY(-3px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================================
   TABLET
========================================================= */

@media (min-width: 768px) and (max-width: 980px) {
    .g97-layout {
        grid-template-columns: minmax(0,1fr) 230px;
        gap: 12px;
    }

    .g97-form-body {
        padding: 14px;
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .g97-page {
        padding-top: 9px;
    }

    .g97-banner {
        grid-template-columns: minmax(0,1fr) 67px;
        min-height: 116px;
        gap: 8px;
        margin-top: 2px;
        margin-bottom: 13px;
        padding: 13px 14px;
        border-radius: 12px;
    }

    .g97-banner-tag {
        gap: 4px;
        font-size: 7px;
    }

    .g97-banner-tag .g97-ico {
        width: 11px;
        height: 11px;
    }

    .g97-banner-title {
        margin-top: 6px;
        font-size: 19px;
        line-height: 1.13;
    }

    .g97-banner-text {
        margin-top: 4px;
        font-size: 9px;
    }

    .g97-banner-points {
        gap: 8px;
        margin-top: 8px;
    }

    .g97-banner-point {
        gap: 3px;
        font-size: 7px;
    }

    .g97-banner-point .g97-ico {
        width: 10px;
        height: 10px;
    }

    .g97-banner-art {
        width: 55px;
        height: 55px;
        border-radius: 13px;
    }

    .g97-banner-art .g97-ico {
        width: 29px;
        height: 29px;
    }

    .g97-layout {
        display: block;
    }

    .g97-side {
        display: none;
    }

    .g97-form-card {
        border-radius: 11px;
    }

    .g97-form-heading {
        padding: 10px 12px;
    }

    .g97-form-heading-icon {
        width: 29px;
        height: 29px;
        border-radius: 8px;
    }

    .g97-form-heading-icon .g97-ico {
        width: 15px;
        height: 15px;
    }

    .g97-form-heading-title {
        font-size: 11px;
    }

    .g97-form-heading-subtitle {
        font-size: 8px;
    }

    .g97-form-body {
        padding: 12px;
    }

    .g97-amount-section {
        margin-bottom: 12px;
    }

    .g97-label {
        font-size: 11px;
    }

    .g97-amount-box {
        min-height: 56px;
        border-radius: 8px;
    }

    .g97-currency {
        width: 40px;
        font-size: 21px;
    }

    .g97-amount-input {
        height: 52px;
        font-size: 22px;
    }

    .g97-amount-help {
        font-size: 8px;
    }

    .g97-option-grid {
        gap: 7px;
        margin-top: 11px;
    }

    .g97-option-button {
        min-height: 45px;
        gap: 4px;
        padding: 6px 7px;
        border-radius: 8px;
    }

    .g97-option-main {
        gap: 6px;
    }

    .g97-option-icon {
        width: 24px;
        height: 24px;
        border-radius: 7px;
    }

    .g97-option-icon .g97-ico {
        width: 13px;
        height: 13px;
    }

    .g97-option-title {
        font-size: 8px;
    }

    .g97-option-subtitle {
        font-size: 7px;
    }

    .g97-option-arrow {
        width: 14px;
        height: 14px;
    }

    .g97-option-arrow .g97-ico {
        width: 13px;
        height: 13px;
    }

    .g97-option-panel {
        padding: 11px;
        border-radius: 8px;
    }

    .g97-panel-label {
        font-size: 10px;
    }

    .g97-panel-input,
    .g97-panel-select {
        min-height: 41px;
        font-size: 10px;
    }

    .g97-panel-help {
        font-size: 8px;
    }

    .g97-customer-fields {
        grid-template-columns: minmax(0,1fr);
        gap: 9px;
        padding: 0;
    }

    .g97-customer-field label {
        font-size: 9px;
    }

    .g97-customer-field input {
        min-height: 39px;
        font-size: 10px;
    }

    .g97-submit-area {
        margin-top: 12px;
        padding-top: 11px;
    }

    .g97-submit-button {
        min-height: 46px;
        border-radius: 9px;
        font-size: 12px;
    }

    .g97-submit-note {
        margin-top: 7px;
        font-size: 8px;
    }

    /* Recent links */

    .g97-recent {
        margin-top: 17px;
    }

    .g97-section-title {
        font-size: 14px;
    }

    .g97-section-caption {
        font-size: 8px;
    }

    .g97-view-all {
        font-size: 9px;
    }

    .g97-recent-row {
        grid-template-columns: 28px minmax(0,1fr) auto auto;
        gap: 5px;
        min-height: 53px;
        padding: 6px;
        border-radius: 8px;
    }

    .g97-recent-icon {
        width: 27px;
        height: 27px;
        border-radius: 7px;
    }

    .g97-recent-icon .g97-ico {
        width: 14px;
        height: 14px;
    }

    .g97-recent-amount {
        font-size: 10px;
    }

    .g97-recent-note {
        font-size: 8px;
    }

    .g97-status {
        gap: 3px;
        padding: 4px 5px;
        font-size: 7px;
    }

    .g97-status .g97-ico {
        width: 9px;
        height: 9px;
    }

    .g97-recent-time {
        font-size: 7px;
    }

    .g97-recent-actions {
        gap: 3px;
    }

    .g97-recent-action {
        width: 24px;
        height: 25px;
        border-radius: 6px;
    }

    .g97-recent-action .g97-ico {
        width: 12px;
        height: 12px;
    }

    .g97-marketing {
        gap: 8px;
        margin-top: 12px;
        padding: 10px;
        border-radius: 9px;
    }

    .g97-marketing-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
    }

    .g97-marketing-icon .g97-ico {
        width: 17px;
        height: 17px;
    }

    .g97-marketing-title {
        font-size: 10px;
    }

    .g97-marketing-text {
        font-size: 8px;
    }

    .g97-marketing-features {
        gap: 6px 8px;
        margin-top: 5px;
    }

    .g97-marketing-feature {
        font-size: 7px;
    }

    .g97-marketing-feature .g97-ico {
        width: 10px;
        height: 10px;
    }
}

/* =========================================================
   SMALL PHONES
========================================================= */

@media (max-width: 360px) {

    .g97-banner {
        grid-template-columns: minmax(0,1fr) 48px;
        padding: 11px;
    }

    .g97-banner-title {
        font-size: 17px;
    }

    .g97-banner-art {
        width: 43px;
        height: 43px;
    }

    .g97-banner-art .g97-ico {
        width: 23px;
        height: 23px;
    }

    .g97-form-body {
        padding: 10px;
    }

    .g97-option-button {
        padding: 5px;
    }

    .g97-option-title {
        font-size: 7px;
    }

    .g97-recent-row {
        grid-template-columns: 25px minmax(0,1fr) auto 48px;
        gap: 4px;
        padding: 5px;
    }

    .g97-recent-time {
        display: none;
    }
}

/* =========================================================
   ACCESSIBILITY
========================================================= */

@media (prefers-reduced-motion: reduce) {
    .g97-banner,
    .g97-banner-art,
    .g97-form-card,
    .g97-option-panel,
    .g97-recent,
    .g97-submit-button {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush

@section('content')

<div class="g97-page">

    {{-- =====================================================
         INLINE SVG ICONS
    ====================================================== --}}

    <svg class="g97-icon-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

        <symbol id="g97-i-link" viewBox="0 0 24 24">
            <path d="M10 13.5a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
            <path d="M14 10.5a5 5 0 0 0-7.07 0l-3 3A5 5 0 0 0 11 20.57l1.71-1.71"/>
        </symbol>

        <symbol id="g97-i-bolt" viewBox="0 0 24 24">
            <path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z"/>
        </symbol>

        <symbol id="g97-i-check" viewBox="0 0 24 24">
            <path d="m5 12 4 4L19 6"/>
        </symbol>

        <symbol id="g97-i-check-circle" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="m8 12 2.5 2.5L16 9"/>
        </symbol>

        <symbol id="g97-i-shield" viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
            <path d="m9 12 2 2 4-4"/>
        </symbol>

        <symbol id="g97-i-note" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
            <path d="M14 2v6h6M8 13h8M8 17h8"/>
        </symbol>

        <symbol id="g97-i-wallet" viewBox="0 0 24 24">
            <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20"/>
            <path d="M4 6v13a2 2 0 0 0 2 2h14V8H6a2 2 0 0 1-2-2Z"/>
            <path d="M20 12h-4a2 2 0 0 0 0 4h4"/>
            <path d="M16 14h.01"/>
        </symbol>

        <symbol id="g97-i-user" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21a8 8 0 0 1 16 0"/>
        </symbol>

        <symbol id="g97-i-down" viewBox="0 0 24 24">
            <path d="m6 9 6 6 6-6"/>
        </symbol>

        <symbol id="g97-i-up-right" viewBox="0 0 24 24">
            <path d="M7 17 17 7M7 7h10v10"/>
        </symbol>

        <symbol id="g97-i-clock" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
        </symbol>

        <symbol id="g97-i-copy" viewBox="0 0 24 24">
            <rect x="8" y="8" width="13" height="13" rx="2"/>
            <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/>
        </symbol>

        <symbol id="g97-i-alert" viewBox="0 0 24 24">
            <path d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            <path d="M12 9v4m0 4h.01"/>
        </symbol>

        <symbol id="g97-i-x" viewBox="0 0 24 24">
            <path d="m18 6-12 12M6 6l12 12"/>
        </symbol>

        <symbol id="g97-i-file-check" viewBox="0 0 24 24">
            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Z"/>
            <path d="M13 2v7h7m-12 5 2 2 5-5"/>
        </symbol>

        <symbol id="g97-i-megaphone" viewBox="0 0 24 24">
            <path d="m3 11 18-5v12l-18-5v-2Z"/>
            <path d="m8 14 2 7h4l-2-6"/>
            <path d="M21 10v4"/>
        </symbol>

    </svg>

    {{-- =====================================================
         TOP BANNER
    ====================================================== --}}

    <section class="g97-banner">

        <div class="g97-banner-content">

            <div class="g97-banner-tag">
                <svg class="g97-ico"><use href="#g97-i-bolt"/></svg>
                GROW97 PAYMENT LINKS
            </div>

            <h1 class="g97-banner-title">
                Collect Payments<br>
                with <span>UPI Links</span>
            </h1>

            <p class="g97-banner-text">
                Create, share and track customer payments from one place.
            </p>

            <div class="g97-banner-points">

                <span class="g97-banner-point">
                    <svg class="g97-ico"><use href="#g97-i-check-circle"/></svg>
                    Easy collection
                </span>

                <span class="g97-banner-point">
                    <svg class="g97-ico"><use href="#g97-i-shield"/></svg>
                    Secure checkout
                </span>

                <span class="g97-banner-point">
                    <svg class="g97-ico"><use href="#g97-i-link"/></svg>
                    Share anywhere
                </span>

            </div>

        </div>

        <div class="g97-banner-art" aria-hidden="true">
            <svg class="g97-ico"><use href="#g97-i-wallet"/></svg>
        </div>

    </section>

    {{-- =====================================================
         ACCOUNT CHECK + PAYMENT FORM
    ====================================================== --}}

    @if ($accounts->isEmpty())

        <div class="g97-empty-card">

            <div class="g97-empty-header">

                <span class="g97-empty-icon">
                    <svg class="g97-ico"><use href="#g97-i-wallet"/></svg>
                </span>

                <div>
                    <div class="g97-empty-title">
                        Payment account required
                    </div>

                    <div class="g97-empty-description">
                        Connect a UPI account before creating payment links.
                    </div>
                </div>

            </div>

            <div class="p-5">

                <x-empty
                    icon="qr"
                    title="No payment account connected"
                    text="Payments are received directly in your own configured account."
                >
                    <a href="{{ route('accounts.create') }}" class="btn btn-primary">
                        <x-icon name="plus" class="w-4 h-4" />
                        Add UPI account
                    </a>
                </x-empty>

            </div>

        </div>

    @else

        {{-- =================================================
             MAIN FORM + DESKTOP SUMMARY
        ================================================== --}}

        <div class="g97-layout">

            <div class="g97-main">

                <form
                    method="POST"
                    action="{{ route('orders.store') }}"
                    class="g97-form-card"
                >

                    @csrf

                    {{-- FORM HEADING --}}

                    <div class="g97-form-heading">

                        <span class="g97-form-heading-icon">
                            <svg class="g97-ico"><use href="#g97-i-link"/></svg>
                        </span>

                        <div>
                            <div class="g97-form-heading-title">
                                Create Payment Link
                            </div>

                            <div class="g97-form-heading-subtitle">
                                Enter amount and payment details.
                            </div>
                        </div>

                    </div>

                    <div class="g97-form-body">

                        {{-- VALIDATION ERRORS --}}

                        @if ($errors->any())

                            <div class="g97-errors">

                                <div class="g97-errors-title">
                                    <svg class="g97-ico"><use href="#g97-i-alert"/></svg>
                                    Please check the entered details.
                                </div>

                                {{ $errors->first() }}

                            </div>

                        @endif

                        {{-- AMOUNT --}}

                        <div class="g97-amount-section">

                            <div class="g97-label-row">

                                <label for="f-amount" class="g97-label">
                                    Amount to collect
                                </label>

                                <span class="g97-required">
                                    Required
                                </span>

                            </div>

                            <div class="g97-amount-box">

                                <span class="g97-currency">₹</span>

                                <input
                                    id="f-amount"
                                    type="number"
                                    name="amount"
                                    step="0.01"
                                    min="1"
                                    max="100000"
                                    value="{{ old('amount') }}"
                                    required
                                    autofocus
                                    inputmode="decimal"
                                    data-amount-preview
                                    class="g97-amount-input"
                                    placeholder="0.00"
                                >

                            </div>

                            <div class="g97-amount-help">
                                <span>Minimum ₹1</span>
                                <strong>Maximum ₹1,00,000</strong>
                            </div>

                            @error('amount')
                                <div class="g97-field-error">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- RECEIVE IN + CUSTOMER DETAILS --}}

                        <div class="g97-option-grid">

                            {{-- RECEIVE IN BUTTON --}}

                            <button
                                type="button"
                                class="g97-option-button"
                                data-g97-trigger="account"
                                aria-expanded="{{ $initialOption === 'account' ? 'true' : 'false' }}"
                                aria-controls="g97-account-panel"
                            >

                                <span class="g97-option-main">

                                    <span class="g97-option-icon">
                                        <svg class="g97-ico"><use href="#g97-i-wallet"/></svg>
                                    </span>

                                    <span class="g97-option-text">
                                        <span class="g97-option-title">Receive in</span>
                                        <span class="g97-option-subtitle">Automatic</span>
                                    </span>

                                </span>

                                <span class="g97-option-arrow">
                                    <svg class="g97-ico"><use href="#g97-i-down"/></svg>
                                </span>

                            </button>

                            {{-- CUSTOMER DETAILS BUTTON --}}

                            <button
                                type="button"
                                class="g97-option-button"
                                data-g97-trigger="customer"
                                aria-expanded="{{ $initialOption === 'customer' ? 'true' : 'false' }}"
                                aria-controls="g97-customer-panel"
                            >

                                <span class="g97-option-main">

                                    <span class="g97-option-icon">
                                        <svg class="g97-ico"><use href="#g97-i-user"/></svg>
                                    </span>

                                    <span class="g97-option-text">
                                        <span class="g97-option-title">Customer details</span>
                                        <span class="g97-option-subtitle">Optional information</span>
                                    </span>

                                </span>

                                <span class="g97-option-arrow">
                                    <svg class="g97-ico"><use href="#g97-i-down"/></svg>
                                </span>

                            </button>

                            {{-- RECEIVE IN PANEL --}}

                            <div
                                id="g97-account-panel"
                                class="g97-option-panel"
                                data-g97-panel="account"
                                @if ($initialOption !== 'account') hidden @endif
                            >

                                <label for="f-account" class="g97-panel-label">
                                    Select payment account
                                </label>

                                <div class="g97-panel-select-wrap">

                                    <select
                                        id="f-account"
                                        name="payment_account_id"
                                        class="g97-panel-select"
                                    >

                                        <option value="">
                                            Automatic — {{ $rotationLabel }}
                                        </option>

                                        @foreach ($accounts as $account)

                                            <option
                                                value="{{ $account->id }}"
                                                @selected(old('payment_account_id') == $account->id)
                                            >
                                                {{ $account->label }}
                                                —
                                                {{ $account->upi_id ?: $account->providerLabel() }}
                                            </option>

                                        @endforeach

                                    </select>

                                    <svg class="g97-ico"><use href="#g97-i-down"/></svg>

                                </div>

                                <p class="g97-panel-help">
                                    Automatic selection follows your configured account rotation and daily limits.
                                </p>

                                @error('payment_account_id')
                                    <div class="g97-field-error">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- CUSTOMER DETAILS PANEL --}}

                            <div
                                id="g97-customer-panel"
                                class="g97-option-panel"
                                data-g97-panel="customer"
                                @if ($initialOption !== 'customer') hidden @endif
                            >

                                <div class="g97-customer-fields">

                                    <div class="g97-customer-field">

                                        <label for="f-customer-name">
                                            Customer name
                                        </label>

                                        <input
                                            id="f-customer-name"
                                            type="text"
                                            name="customer_name"
                                            maxlength="100"
                                            value="{{ old('customer_name') }}"
                                            placeholder="Customer name"
                                            autocomplete="name"
                                        >

                                        @error('customer_name')
                                            <div class="g97-customer-field-error">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    <div class="g97-customer-field">

                                        <label for="f-customer-mobile">
                                            Customer mobile
                                        </label>

                                        <input
                                            id="f-customer-mobile"
                                            type="tel"
                                            name="customer_mobile"
                                            maxlength="20"
                                            value="{{ old('customer_mobile') }}"
                                            placeholder="Mobile number"
                                            autocomplete="tel"
                                            inputmode="tel"
                                        >

                                        @error('customer_mobile')
                                            <div class="g97-customer-field-error">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    {{-- PAYMENT NOTE --}}

                                    <div class="g97-customer-field note-field">

                                        <label for="f-note">
                                            Payment note
                                        </label>

                                        <input
                                            id="f-note"
                                            type="text"
                                            name="note"
                                            maxlength="50"
                                            value="{{ old('note') }}"
                                            placeholder="e.g. Invoice #1024"
                                        >

                                        <p class="g97-customer-help">
                                            This note is shown to the customer in their UPI app.
                                        </p>

                                        @error('note')
                                            <div class="g97-customer-field-error">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- SUBMIT BUTTON --}}

                        <div class="g97-submit-area">

                            <button type="submit" class="g97-submit-button">

                                <svg class="g97-ico"><use href="#g97-i-link"/></svg>
                                Create Payment Link

                            </button>

                        </div>

                        <div class="g97-submit-note">
                            <svg class="g97-ico"><use href="#g97-i-shield"/></svg>
                            Payments go directly to your configured account.
                        </div>

                    </div>

                </form>

            </div>

            {{-- DESKTOP SUMMARY --}}

            <aside class="g97-side">

                <div class="g97-summary">

                    <div class="g97-summary-heading">
                        <svg class="g97-ico"><use href="#g97-i-file-check"/></svg>
                        Payment summary
                    </div>

                    <div class="g97-summary-body">

                        <div class="g97-summary-label">
                            Amount to collect
                        </div>

                        <div class="g97-summary-amount" id="g97-summary-amount">
                            ₹0.00
                        </div>

                        <div class="g97-summary-note" id="g97-summary-note">
                            Payment note is optional.
                        </div>

                        <div class="g97-summary-destination">

                            <span class="g97-summary-destination-icon">
                                <svg class="g97-ico"><use href="#g97-i-wallet"/></svg>
                            </span>

                            <span class="g97-summary-destination-info">

                                <span class="g97-summary-destination-label">
                                    Receiving account
                                </span>

                                <span
                                    class="g97-summary-destination-value"
                                    id="g97-summary-account"
                                >
                                    Automatic — {{ $rotationLabel }}
                                </span>

                            </span>

                        </div>

                    </div>

                    <div class="g97-summary-steps">

                        <div class="g97-summary-step">
                            <span class="g97-summary-number">1</span>
                            <span class="g97-summary-step-text">
                                Create a link
                                <small>Enter payment details</small>
                            </span>
                        </div>

                        <div class="g97-summary-step">
                            <span class="g97-summary-number">2</span>
                            <span class="g97-summary-step-text">
                                Share with customer
                                <small>WhatsApp, SMS or email</small>
                            </span>
                        </div>

                        <div class="g97-summary-step">
                            <span class="g97-summary-number">3</span>
                            <span class="g97-summary-step-text">
                                Track the payment
                                <small>View it in your Orders</small>
                            </span>
                        </div>

                    </div>

                </div>

            </aside>

        </div>

    @endif

    {{-- =====================================================
         RECENTLY CREATED LINKS
         Outside account condition so old links remain visible
         even when no active payment account is available.
    ====================================================== --}}

    <section class="g97-recent">

        <div class="g97-section-heading">

            <div>
                <h2 class="g97-section-title">
                    Recently Created Links
                </h2>

                <p class="g97-section-caption">
                    Your latest payment requests.
                </p>
            </div>

            <a href="{{ route('orders.index') }}" class="g97-view-all">
                View all
                <svg class="g97-ico"><use href="#g97-i-up-right"/></svg>
            </a>

        </div>

        @if ($recentOrders->isNotEmpty())

            <div class="g97-recent-list">

                @foreach ($recentOrders as $recentOrder)

                    @php
                        $recentStatus = match ($recentOrder->status) {
                            'paid' => 'paid',
                            'pending' => 'pending',
                            'review' => 'review',
                            'failed' => 'failed',
                            'expired' => 'expired',
                            default => 'pending',
                        };

                        $recentStatusLabel = match ($recentOrder->status) {
                            'paid' => 'Paid',
                            'pending' => 'Pending',
                            'review' => 'Review',
                            'failed' => 'Failed',
                            'expired' => 'Expired',
                            default => ucfirst($recentOrder->status),
                        };

                        $recentStatusIcon = match ($recentOrder->status) {
                            'paid' => 'check',
                            'review' => 'alert',
                            'failed' => 'x',
                            default => 'clock',
                        };
                    @endphp

                    <div class="g97-recent-row">

                        <span class="g97-recent-icon">
                            <svg class="g97-ico"><use href="#g97-i-link"/></svg>
                        </span>

                        <div class="g97-recent-info">

                            <div class="g97-recent-amount">
                                ₹{{ number_format((float) $recentOrder->amount, 2) }}
                            </div>

                            <div class="g97-recent-note">
                                {{ $recentOrder->note ?: $recentOrder->order_no }}
                            </div>

                        </div>

                        <span class="g97-status {{ $recentStatus }}">

                            @if ($recentStatusIcon === 'check')
                                <svg class="g97-ico"><use href="#g97-i-check-circle"/></svg>
                            @elseif ($recentStatusIcon === 'alert')
                                <svg class="g97-ico"><use href="#g97-i-alert"/></svg>
                            @elseif ($recentStatusIcon === 'x')
                                <svg class="g97-ico"><use href="#g97-i-x"/></svg>
                            @else
                                <svg class="g97-ico"><use href="#g97-i-clock"/></svg>
                            @endif

                            {{ $recentStatusLabel }}

                        </span>

                        <span class="g97-recent-time">
                            {{ $recentOrder->created_at->diffForHumans() }}
                        </span>

                        <div class="g97-recent-actions">

                            <button
                                type="button"
                                data-copy="{{ route('pay.show', $recentOrder) }}"
                                class="g97-recent-action"
                                title="Copy payment link"
                                aria-label="Copy payment link"
                            >
                                <svg class="g97-ico"><use href="#g97-i-copy"/></svg>
                            </button>

                            <a
                                href="{{ route('orders.show', $recentOrder) }}"
                                class="g97-recent-action"
                                title="View order"
                                aria-label="View order"
                            >
                                <svg class="g97-ico"><use href="#g97-i-up-right"/></svg>
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="g97-recent-empty">

                <svg class="g97-ico"><use href="#g97-i-link"/></svg>

                <strong>No payment links created yet</strong>

                <span>Your recent payment requests will appear here.</span>

            </div>

        @endif

    </section>

    {{-- =====================================================
         MARKETING SECTION
    ====================================================== --}}

    <section class="g97-marketing">

        <span class="g97-marketing-icon">
            <svg class="g97-ico"><use href="#g97-i-megaphone"/></svg>
        </span>

        <div class="g97-marketing-content">

            <div class="g97-marketing-title">
                Make payment collection easier
            </div>

            <p class="g97-marketing-text">
                Create links, share with customers and manage payment requests from one place.
            </p>

            <div class="g97-marketing-features">

                <span class="g97-marketing-feature">
                    <svg class="g97-ico"><use href="#g97-i-check-circle"/></svg>
                    Quick links
                </span>

                <span class="g97-marketing-feature">
                    <svg class="g97-ico"><use href="#g97-i-check-circle"/></svg>
                    Easy sharing
                </span>

                <span class="g97-marketing-feature">
                    <svg class="g97-ico"><use href="#g97-i-check-circle"/></svg>
                    Payment tracking
                </span>

            </div>

        </div>

    </section>

</div>

@endsection

{{-- =========================================================
     INTERACTIONS
     Exclusive accordion and desktop live summary.
========================================================= --}}

@push('scripts')
<script nonce="{{ $csp_nonce ?? '' }}">
(() => {

    const initializeG97 = () => {

        const page = document.querySelector('.g97-page');

        if (!page) {
            return;
        }

        /* =====================================================
           RECEIVE IN + CUSTOMER DETAILS
           Only one panel can be open.
        ===================================================== */

        const triggers = Array.from(
            page.querySelectorAll('[data-g97-trigger]')
        );

        const panels = Array.from(
            page.querySelectorAll('[data-g97-panel]')
        );

        const closeAllPanels = () => {

            triggers.forEach((trigger) => {
                trigger.setAttribute('aria-expanded', 'false');
            });

            panels.forEach((panel) => {
                panel.hidden = true;
            });

        };

        triggers.forEach((trigger) => {

            trigger.addEventListener('click', () => {

                const name = trigger.getAttribute('data-g97-trigger');

                const panel = panels.find((item) => {
                    return item.getAttribute('data-g97-panel') === name;
                });

                if (!panel) {
                    return;
                }

                const wasOpen =
                    trigger.getAttribute('aria-expanded') === 'true';

                closeAllPanels();

                if (!wasOpen) {
                    trigger.setAttribute('aria-expanded', 'true');
                    panel.hidden = false;
                }

            });

        });

        /* =====================================================
           DESKTOP LIVE SUMMARY
        ===================================================== */

        const amountInput = page.querySelector('#f-amount');
        const noteInput = page.querySelector('#f-note');
        const accountSelect = page.querySelector('#f-account');

        const amountOutput = page.querySelector('#g97-summary-amount');
        const noteOutput = page.querySelector('#g97-summary-note');
        const accountOutput = page.querySelector('#g97-summary-account');

        const formatAmount = (value) => {

            const amount = Number.parseFloat(value);

            if (!Number.isFinite(amount)) {
                return '₹0.00';
            }

            return '₹' + new Intl.NumberFormat('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(amount);

        };

        const updateAmount = () => {

            if (amountInput && amountOutput) {
                amountOutput.textContent = formatAmount(amountInput.value);
            }

        };

        const updateNote = () => {

            if (!noteOutput) {
                return;
            }

            const note = noteInput ? noteInput.value.trim() : '';

            noteOutput.textContent = note || 'Payment note is optional.';

        };

        const updateAccount = () => {

            if (!accountOutput || !accountSelect) {
                return;
            }

            const selected = accountSelect.options[
                accountSelect.selectedIndex
            ];

            accountOutput.textContent = selected
                ? selected.text
                : 'Automatic';

        };

        if (amountInput) {
            amountInput.addEventListener('input', updateAmount);
            amountInput.addEventListener('change', updateAmount);
        }

        if (noteInput) {
            noteInput.addEventListener('input', updateNote);
        }

        if (accountSelect) {
            accountSelect.addEventListener('change', updateAccount);
        }

        updateAmount();
        updateNote();
        updateAccount();

    };

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeG97,
            { once: true }
        );

    } else {

        initializeG97();

    }

})();
</script>
@endpush

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%234f46e5'/><path d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/></svg>">
    {{-- Google Fonts: Inter (sans) + JetBrains Mono (code) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
<meta name="google-site-verification" content="JNMWoa_j9HGAR6tdY6241DS-ZQ-xZoMdWWuT_PcuwJc" />

<style>
/* CizPay mobile design system — desktop unaffected */
@media (max-width: 767px) {
  html { -webkit-text-size-adjust:100%; text-size-adjust:100%; }
  body { font-size:15px; line-height:1.55; }
  .cizpay-app-shell { min-width:0; }
  .cizpay-app-shell > .cizpay-main-wrap { min-width:0; padding-bottom:calc(86px + env(safe-area-inset-bottom)); }
  .cizpay-app-shell main {padding:18px 14px 26px !important;min-width:0;}
  .cizpay-app-shell main h1 {font-size:25px;white-space:normal;}
  .cizpay-app-shell main .text-xs {font-size:12px!important;line-height:1.5;}
  .cizpay-app-shell main .text-sm {font-size:14px!important;line-height:1.5;}
  .cizpay-app-shell main .btn {min-height:46px;font-size:14px!important;}
  .cizpay-app-shell main input:not([type=checkbox]):not([type=radio]):not([type=hidden]), .cizpay-app-shell main select,.cizpay-app-shell main textarea {font-size:16px!important;min-height:44px;}
  .cizpay-app-shell main pre, .cizpay-app-shell main .overflow-x-auto {max-width:100%;overflow-x:auto;}
  .cizpay-app-shell #sidebar nav a {min-height:48px;font-size:15px;}
  .cizpay-app-shell #sidebar {width:min(84vw,320px);}
  .cizpay-app-shell [data-sidebar-toggle] {min-height:44px;min-width:44px;}
  .cizpay-bottom-nav {position:fixed;z-index:35;bottom:0;left:0;right:0;display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr));gap:2px;background:#fff;border-top:1px solid #e2e8f0;box-shadow:0 -4px 24px #17255412;padding:7px 8px calc(7px + env(safe-area-inset-bottom));}
  .cizpay-bottom-nav a {color:#586579;text-decoration:none;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;min-height:53px;padding:5px 2px;border-radius:12px;font-size:11px;font-weight:650;white-space:nowrap;}
  .cizpay-bottom-nav a svg {width:22px;height:22px;}
  .cizpay-bottom-nav a[aria-current=page] {background:#eef2ff;color:#4338ca;}
  .cizpay-bottom-nav a:focus-visible {outline:2px solid #4338ca;outline-offset:1px;}
  .g97-dashboard .g97-top-heading,.orders-heading-title,.accounts-hero-title {font-size:25px!important;line-height:1.2!important;}
  .g97-new-banner,.accounts-hero,.g97-banner,.gs-hero,.gb-hero,.od-hero {border-radius:20px!important;padding:20px!important;box-shadow:0 12px 30px #312e8120;}
  .g97-new-banner {background:radial-gradient(circle at 100% 0%,#6ec7ff55,transparent 43%),linear-gradient(135deg,#25228b,#4853d9 60%,#2668cb)!important;}
  .g97-new-banner-title,.g97-banner-title {font-size:26px!important;line-height:1.24!important;}
  .g97-new-banner-description,.g97-banner-text,.accounts-hero-description,.gb-hero-subtitle,.gs-hero-description {font-size:14px!important;line-height:1.55!important;}
  .g97-new-banner-actions {gap:10px!important;}
  .g97-new-banner-actions a,.g97-top-header-actions a {min-height:44px!important;flex:1 1 130px;font-size:13px!important;}
  .g97-stat {padding:15px 12px!important;border-radius:17px!important;min-width:0;}
  .g97-stat-value {font-size:clamp(18px,5.3vw,24px)!important;overflow-wrap:anywhere;}
  .g97-stats {gap:10px!important;}
  .g97-quick-card {padding:15px!important;min-height:66px;}
  .g97-panel,.g97-recent,.orders-results-card,.account-card,.g97-form-card,.gb-plan {border-radius:17px!important;}
  .orders-overview {padding:16px!important;}
  .orders-overview-stats {grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important;}
  .orders-stat {min-height:76px!important;flex-direction:row!important;justify-content:flex-start!important;padding:10px!important;text-align:left!important;}
  .orders-stat-value {font-size:23px!important;}
  .orders-env-link,.orders-status-tab,.orders-search-submit {min-height:42px!important;}
  .orders-search-toggle {width:44px!important;height:44px!important;}
  .orders-search-form {flex-wrap:wrap;}
  .orders-search-input {font-size:16px!important;}
  .account-card-summary {grid-template-columns:40px minmax(0,1fr) auto 16px!important;gap:7px!important;padding:13px!important;}
  .account-card-upi,.account-id,.od-detail-value,.od-webhook-url {overflow-wrap:anywhere;word-break:break-word;}
  .accounts-hero-stat {min-height:90px!important;padding:10px!important;}
  .accounts-hero-stat-value {font-size:15px!important;overflow-wrap:anywhere;}
  .account-action-footer button,.account-tool-trigger,.rotation-button {min-height:46px!important;}
  .g97-page .g97-banner {grid-template-columns:minmax(0,1fr) 54px!important;gap:8px!important;}
  .g97-page .g97-banner-art {width:52px!important;height:52px!important;}
  .g97-page .g97-banner-points {flex-wrap:wrap!important;}
  .g97-page .g97-form-body {padding:16px!important;}
  .g97-page .g97-option-grid {grid-template-columns:1fr!important;}
  .g97-page .g97-option-button {min-height:56px!important;padding:12px!important;}
  .g97-page .g97-amount-input {font-size:28px!important;height:56px!important;}
  .g97-page .g97-submit-button,.gb-purchase,.od-action-button {min-height:48px!important;font-size:15px!important;}
  .g97-page .g97-recent-row {grid-template-columns:30px minmax(0,1fr) auto!important;padding:10px!important;gap:8px!important;}
  .g97-page .g97-recent-actions {grid-column:2/-1;justify-content:flex-end;flex-wrap:wrap;}
  .g97-page .g97-recent-action {width:40px!important;height:40px!important;}
  .gb-plan-layout {grid-template-columns:1fr!important;}
  .gb-features {padding:12px 0 0!important;border-left:0!important;border-top:1px solid #e7e3f4;}
  .gb-plan {padding:18px!important;}
  .gb-price {font-size:34px!important;}
  .gs-input,.gs-mono,.od-reject-input {min-height:44px!important;font-size:16px!important;}
  .od-hero-amount {font-size:32px!important;}
  .pp-amount-display {font-size:30px!important;}
  .pp-button,.pp-app-button {min-height:46px!important;}
  .cp-app .cp-muted {font-size:14px!important;}
  .cizpay-public-hero > .relative.mx-auto {gap:28px!important;padding:26px 18px 42px!important;}
  .cizpay-public-hero h1 {font-size:clamp(31px,8.8vw,42px)!important;line-height:1.12!important;margin-top:18px!important;}
  .cizpay-public-hero h1 + p {font-size:16px!important;line-height:1.65!important;margin-top:16px!important;}
  .cizpay-public-hero .mt-10 {margin-top:22px!important;}
  .cizpay-public-hero .btn {min-height:48px;font-size:15px;}
  .cizpay-product-demo {margin-top:8px!important;width:calc(100% - 12px)!important;}
  .cizpay-product-demo > .absolute.-right-4 {right:-6px!important;bottom:8px!important;padding:8px!important;}
  .cizpay-product-demo > .absolute.-left-4 {left:-6px!important;top:86px!important;padding:6px!important;}
  .cizpay-product-demo .bg-slate-950 {padding:17px 15px!important;}
  .cizpay-product-demo .p-6 {padding:18px!important;}
  .g97-caption,
.g97-top-eyebrow,
.g97-top-action,
.g97-top-mode,
.g97-new-banner-kicker,
.g97-new-banner-description,
.g97-new-banner-secondary,
.g97-new-metric-label,
.g97-new-metric-bottom,
.g97-review-description,
.g97-stat-hint,
.g97-quick-desc,
.g97-panel-caption,
.g97-chart-label,
.g97-check-label,
.g97-view-all,
.g97-footer,
.orders-env-link,
.orders-search-submit,
.orders-status-tab,
.orders-status-count,
.orders-marketing,
.orders-results-environment,
.orders-add-mobile,
.orders-stat-value,
.orders-data-table,
.orders-number-link,
.orders-reference,
.orders-amount,
.orders-utr-value,
.orders-utr-note,
.orders-date,
.orders-time,
.orders-mobile-amount-label,
.orders-mobile-number,
.orders-mobile-detail-label,
.orders-mobile-utr,
.orders-mobile-reference-full,
.orders-mobile-open-order,
.g97-banner-tag,
.g97-banner-text,
.g97-banner-point,
.g97-label,
.g97-required,
.g97-amount-help,
.g97-panel-help,
.g97-field-error,
.g97-customer-help,
.g97-customer-field-error,
.g97-submit-button,
.g97-submit-note,
.g97-summary-label,
.g97-summary-note,
.g97-summary-destination-label,
.g97-summary-destination-value,
.g97-summary-number,
.g97-summary-step-text,
.g97-section-caption,
.g97-recent-note,
.g97-status,
.g97-recent-time,
.g97-marketing-text,
.g97-marketing-feature,
.g97-empty-description,
.g97-errors,
.od-back-link,
.od-top-button,
.od-hero-eyebrow,
.od-hero-environment,
.od-hero-amount-label,
.od-hero-order,
.od-status-pill,
.od-alert,
.od-detail-label,
.od-webhook-url,
.od-webhook-event,
.od-webhook-result,
.od-webhook-error,
.od-timeline-label,
.od-timeline-time,
.od-action-button,
.od-action-description,
.od-claim-label,
.od-claim-utr,
.od-claim-destination,
.od-fraud-warning,
.od-review-field-error,
.od-approve-button,
.od-reject-description,
.od-reject-button,
.od-collision-row,
.od-collision-meta,
.od-collision-time,
.accounts-hero-description,
.accounts-hero-add,
.account-rotation-description,
.rotation-button,
.accounts-section-count,
.account-id,
.account-card-upi,
.account-status,
.account-quick-label,
.account-quick-amount,
.account-detail-label,
.account-tool-trigger,
.saved-indicator,
.account-edit-help,
.account-error,
.accounts-empty-description,
.accounts-hero-stat-value,
.accounts-add-mobile,
.create-back,
.create-side-text,
.create-section-description,
.provider-option-description,
.provider-badge,
.create-field-help,
.environment-name,
.environment-description,
.create-advisory-text,
.create-side-number,
.create-side-step-text,
.gb-error,
.gb-expired-badge,
.gb-expired-copy,
.gb-benefit,
.gb-renew-button,
.gb-active-label,
.gb-active-copy,
.gb-days-label,
.gb-active-button,
.gb-welcome-copy,
.gb-same-features,
.gb-plan-badge,
.gb-plan-description,
.gb-monthly,
.gb-feature,
.gb-check,
.gb-purchase,
.gb-history-count,
.gb-history-name,
.gb-history-meta,
.gb-history-amount,
.gb-history-status,
.gb-continue,
.gb-footnote,
.gs-hero-kicker,
.gs-hero-description,
.gs-hero-link,
.gs-section-description,
.gs-section-badge,
.gs-status,
.gs-label,
.gs-mono,
.gs-help,
.gs-error,
.gs-notice,
.gs-danger-description,
.gs-footer,
.pp-verified-badge,
.pp-app-button,
.pp-share-status,
.pp-footer,
.pp-security-badge,
.pp-state-row,
.pp-state-error,
.pp-state-note,
.pp-timer,
.pp-timer-value {font-size:12px !important;line-height:1.45!important;}
.g97-top-subtitle,
.g97-review-title,
.g97-stat-label,
.g97-section-subtitle,
.g97-quick-title,
.g97-panel-title,
.orders-heading-subtitle,
.orders-search-panel-title,
.orders-status-heading,
.orders-stat-label,
.orders-mobile-amount-value,
.orders-mobile-details-heading,
.orders-mobile-detail-value,
.g97-form-heading-title,
.g97-form-heading-subtitle,
.g97-option-title,
.g97-option-subtitle,
.g97-panel-label,
.g97-summary-heading,
.g97-recent-amount,
.g97-marketing-title,
.g97-empty-title,
.od-alert-title,
.od-card-title,
.od-card-subtitle,
.od-detail-value,
.od-review-title,
.od-review-subtitle,
.od-reject-title,
.od-collision-heading,
.accounts-hero-stat-label,
.account-card-label,
.account-detail-value,
.account-rotation-title,
.account-panel-title,
.create-side-title,
.provider-option-title,
.provider-fields-heading,
.create-advisory-title,
.create-section-title,
.gb-hero-subtitle,
.gb-history-title,
.gs-card-title,
.gs-card-subtitle,
.gs-danger-title,
.pp-success-subtitle {font-size:14px !important;line-height:1.45!important;}
.orders-search-input,
.g97-panel-select,
.od-reject-input,
.gs-input {font-size:16px !important;line-height:1.45!important;}
}
@media (max-width:767px) and (prefers-reduced-motion:no-preference) {
  @keyframes cizpay-mobile-enter {from {opacity:.6;transform:translateY(8px);} to {opacity:1;transform:translateY(0);}}
  @keyframes cizpay-mobile-float {0%,100% {transform:translateY(0);} 50% {transform:translateY(-4px);}}
  .g97-new-banner,.accounts-hero,.g97-banner,.gs-hero,.gb-hero,.od-hero,.cp-hero,.cizpay-product-demo {animation:cizpay-mobile-enter .4s ease-out both;}
  .g97-banner-art {animation:cizpay-mobile-float 3s ease-in-out 2;}
  .cizpay-app-shell .btn,.cizpay-bottom-nav a {transition:background .18s ease,transform .18s ease;}
  .cizpay-app-shell .btn:active,.cizpay-bottom-nav a:active {transform:scale(.98);}
}
@media (prefers-reduced-motion:reduce) {html {scroll-behavior:auto!important;}}
</style>


<style>
/* CizPay Meridian — original mobile fintech visual system */
@media(max-width:767px){
  .cizpay-app-shell{background:#edf3f8!important;color:#10253b;}
  .cizpay-app-shell main{padding:16px 14px 28px!important;}
  .cizpay-app-shell > .cizpay-main-wrap{padding-bottom:calc(94px + env(safe-area-inset-bottom));}
  .cizpay-app-shell > .cizpay-mobile-header{height:66px!important;padding:0 17px!important;border-bottom:1px solid #e3edf3!important;}
  .cizpay-mobile-header [data-sidebar-toggle]{background:#edf3f8!important;border-radius:14px;color:#173957;}
  .cizpay-bottom-nav{grid-template-columns:repeat(5,minmax(0,1fr))!important;gap:3px!important;padding:7px 10px calc(8px + env(safe-area-inset-bottom))!important;border-top:1px solid #e0eaf1!important;}
  .cizpay-bottom-nav a{font-size:11px!important;min-height:56px!important;color:#52677b!important;}
  .cizpay-bottom-nav a[aria-current=page]{background:#e5f5f0!important;color:#086b58!important;}
  .cizpay-bottom-nav a.cizpay-nav-create{background:#103650!important;color:white!important;border-radius:16px;box-shadow:0 5px 12px #10365028;}
  .cizpay-bottom-nav a.cizpay-nav-create svg{width:25px;height:25px;}
  .cizpay-app-shell #sidebar nav a{border-radius:12px;}
  .g97-dashboard > .g97-top-area{display:none!important;}
  .cp-meridian-home{display:grid!important;gap:12px;margin:0 0 20px;}
  .cp-meridian-greeting{display:flex;align-items:center;justify-content:space-between;gap:10px;}
  .cp-meridian-greeting h1{font-size:23px!important;line-height:1.23!important;margin:2px 0;color:#122b42;font-weight:800;}
  .cp-meridian-greeting p{margin:0;color:#52677b;font-size:13px;font-weight:600;}
  .cp-meridian-switch{display:flex;gap:4px;border:1px solid #dce8ef;background:#fff;padding:4px;border-radius:13px;}
  .cp-meridian-switch a{flex:1;min-height:42px;display:grid;place-items:center;color:#53677b;font-size:13px;font-weight:700;text-decoration:none;border-radius:10px;}
  .cp-meridian-switch a[aria-current=page]{background:#0b7667;color:white;}
  .cp-meridian-hero{position:relative;isolation:isolate;overflow:hidden;border-radius:25px;background:radial-gradient(circle at 95% 8%,#1db7a23b,transparent 46%),linear-gradient(135deg,#0a263c,#11465a 78%,#087c75);color:white;padding:21px 19px;box-shadow:0 12px 25px #123c5328;}
  .cp-meridian-hero::after{content:"";position:absolute;width:160px;height:160px;border-radius:50%;right:-58px;bottom:-94px;border:1px solid #ffffff4d;box-shadow:0 0 0 22px #ffffff0e,0 0 0 44px #ffffff08;pointer-events:none;z-index:-1;}
  .cp-meridian-hero-top{display:grid;grid-template-columns:minmax(0,1fr) 100px;gap:8px;align-items:center;}
  .cp-meridian-hero-art{width:100%;height:auto;}
  .cp-meridian-caption{font-size:12px;color:#b8e1e2;margin-bottom:5px;font-weight:650;}
  .cp-meridian-amount{font-size:clamp(24px,7vw,32px);line-height:1.14;font-weight:800;letter-spacing:-.05em;overflow-wrap:anywhere;}
  .cp-meridian-hint{font-size:12px;color:#ddf4f0;margin-top:6px;}
  .cp-meridian-actions{display:grid;grid-template-columns:repeat(auto-fit,minmax(115px,1fr));gap:8px;margin-top:16px;}
  .cp-meridian-actions a{display:flex;align-items:center;justify-content:center;gap:6px;min-height:48px;padding:8px;border-radius:12px;font-size:13px;font-weight:750;text-decoration:none;text-align:center;}
  .cp-meridian-actions a:first-child{background:#fff;color:#103650;}
  .cp-meridian-actions a:nth-child(2){border:1px solid #ffffff44;background:#ffffff12;color:#fff;}
  .g97-stats{gap:12px!important;margin-bottom:22px!important;}
  .g97-stat{border:1px solid #dce8ef!important;border-top-width:1px!important;background:#fff!important;border-radius:19px!important;box-shadow:0 4px 12px #17395708!important;padding:16px 13px!important;}
  .g97-stat-label{font-size:13px!important;color:#52677b!important;}
  .g97-stat-value{font-size:clamp(20px,5vw,26px)!important;color:#102b42!important;}
  .g97-stat-hint{font-size:12px!important;color:#5c6e7e!important;}
  .g97-section-title,.g97-panel-title,.orders-results-title,.accounts-section-heading h2,.gs-section-title,.gb-plan-heading h2,.od-card-title{font-size:19px!important;font-weight:750!important;color:#16364c;}
  .g97-section-subtitle,.g97-panel-caption,.orders-heading-subtitle,.accounts-section-heading p{font-size:13px!important;color:#5c6e7e;}
  .g97-quick-card,.g97-panel,.g97-recent,.orders-results-card,.account-card,.g97-form-card,.gb-plan,.gs-section,.od-card,.cp-card{border:1px solid #dce8ef!important;box-shadow:0 4px 14px #17395709!important;border-radius:20px!important;background:#fff!important;}
  .g97-quick-card{min-height:78px!important;padding:14px!important;}
  .g97-quick-title{font-size:15px!important;color:#16364c!important;}
  .g97-quick-desc{font-size:13px!important;color:#5a6d80!important;}
  .orders-page,.accounts-page,.g97-page,.g97-settings,.od-page{background:transparent!important;padding-left:0!important;padding-right:0!important;}
  .orders-overview{border:1px solid #dce8ef!important;background:#fff!important;border-radius:22px!important;padding:16px!important;box-shadow:0 5px 16px #1739570b!important;}
  .orders-stat{background:#f3f8fb!important;border:1px solid #e0ebf1!important;border-radius:14px!important;padding:12px!important;}
  .orders-heading-title{color:#122b42!important;}
  .orders-marketing{min-height:52px!important;padding:12px!important;border-radius:14px!important;}
  .orders-mobile-number,.orders-mobile-amount-value{font-size:15px!important;}
  .accounts-hero,.g97-banner,.gs-hero,.gb-hero,.od-hero,.cp-hero{background:radial-gradient(circle at 95% 4%,#1db7a244,transparent 40%),linear-gradient(135deg,#0b2c44,#125468 80%,#087b72)!important;color:white!important;border-radius:23px!important;box-shadow:0 10px 22px #123c5324!important;}
  .accounts-hero-title,.gs-hero-title,.gb-hero-title,.od-hero-amount,.g97-banner-title{color:white!important;font-size:26px!important;}
  .accounts-hero-description,.g97-banner-text,.gs-hero-description,.gb-hero-subtitle{color:#d9f1f0!important;font-size:14px!important;}
  .accounts-hero-stat{background:#ffffff12!important;border:1px solid #ffffff28!important;}
  .g97-page .g97-banner{min-height:154px!important;grid-template-columns:minmax(0,1fr) 70px!important;}
  .g97-page .g97-banner-art{width:65px!important;height:65px!important;border-radius:18px!important;background:#ffffff24!important;}
  .g97-form-heading,.gs-section-head,.od-card-header{background:#f8fbfd!important;border-radius:19px 19px 0 0;}
  .g97-form-body{padding:18px!important;}
  .g97-option-button{border-radius:14px!important;}
  .g97-amount-box{border-radius:15px!important;background:#f5f9fc!important;}
  .g97-submit-button,.accounts-add-mobile,.orders-add-mobile,.gb-purchase{background:linear-gradient(135deg,#103650,#087e72)!important;color:#fff!important;border:0!important;border-radius:14px!important;min-height:52px!important;font-size:15px!important;}
  .gb-content{padding:16px 0 24px!important;}
  .gb-plan{padding:19px!important;}
  .gb-feature{font-size:14px!important;}
  .gb-price{color:#103650!important;}
  .cp-hero{padding:22px!important;}
  .cp-hero h2{font-size:27px!important;}
}
@media(max-width:767px) and (prefers-reduced-motion:no-preference){
  @keyframes cp-meridian-rise{from{opacity:.75;transform:translateY(7px)}to{opacity:1;transform:translateY(0)}}
  .cp-meridian-hero,.orders-overview,.g97-form-card,.account-card,.gb-plan,.gs-section,.od-card,.cp-card{animation:cp-meridian-rise .35s ease-out both;}
  .cp-meridian-hero-art{animation:cizpay-mobile-float 3s ease-in-out 2;}
}
</style>

<style nonce="{{ $csp_nonce ?? '' }}">

/* CIZPAY_BANNER_REFRESH_20261217 — visuals only; existing responsive dimensions remain intact. */
html body :is(.g97-new-banner,.cp-meridian-hero,.accounts-hero,.g97-banner,.gs-hero,.gb-hero,.cp-hero,.create-hero,.cp-password-hero,.gb-active-card,.od-hero,.orders-overview) {
  --cp-ink: #0b2340; --cp-mid: #12566b; --cp-end: #087b6d;
  --cp-line: rgba(170,238,226,.14);
  background:
    radial-gradient(ellipse at 100% -25%,rgba(80,235,200,.29),transparent 52%),
    repeating-linear-gradient(132deg,transparent 0 22px,var(--cp-line) 23px,transparent 24px 46px),
    linear-gradient(113deg,var(--cp-ink) 0%,var(--cp-mid) 66%,var(--cp-end) 100%) !important;
  border-color: rgba(93,196,183,.24) !important;
  box-shadow: 0 9px 24px rgba(10,48,67,.16) !important;
}
html body :is(.g97-new-banner,.cp-meridian-hero) { --cp-ink:#092645; --cp-mid:#104d66; --cp-end:#087467; }
html body .accounts-hero { --cp-ink:#102e45; --cp-mid:#096457; --cp-end:#087c6c; }
html body .g97-banner { --cp-ink:#0d2a49; --cp-mid:#18566d; --cp-end:#0b716b; }
html body .create-hero { --cp-ink:#103147; --cp-mid:#185566; --cp-end:#087b6d; }
html body .gs-hero { --cp-ink:#102740; --cp-mid:#194c72; --cp-end:#145f78; }
html body .gb-hero { --cp-ink:#0a3040; --cp-mid:#11604e; --cp-end:#08725e; }
html body .cp-hero { --cp-ink:#0b2442; --cp-mid:#17516c; --cp-end:#087569; }
html body .cp-password-hero { --cp-ink:#0b2741; --cp-mid:#174c65; --cp-end:#087266; }
html body .gb-active-card { --cp-ink:#0d3044; --cp-mid:#115646; --cp-end:#08705c; }
html body .gb-active-card.trial { --cp-ink:#103e3b; --cp-mid:#13644e; --cp-end:#087b60; }
html body :is(.g97-new-banner-primary,.gs-hero-link,.accounts-hero-add) {color:#075d57!important;}
html body :is(.g97-new-banner-metric,.accounts-hero-stat,.orders-stat) {
  background:linear-gradient(145deg,rgba(255,255,255,.16),rgba(255,255,255,.06))!important;
  border-color:rgba(213,250,242,.27)!important;
}
html body :is(.g97-new-banner-metric,.accounts-hero-stat) {box-shadow:0 5px 18px #062f4120;}
html body :is(.orders-heading-title,.orders-heading-subtitle,.orders-stat-value,.orders-stat-label,.orders-status-heading){color:#fff!important;}
html body .orders-status-tab.is-current {color:#075d57!important;}
html body :is(.orders-stat-icon,.orders-status-count){color:#087469!important;background:#d9f7ef!important;}
html body .od-hero { --cp-ink:#092b42; --cp-mid:#174e68; --cp-end:#116a68; }
html body :is(.od-hero-eyebrow,.od-hero-amount-label,.od-hero-order,.od-hero-status-area small){color:#d6efef!important;}
html body .od-hero-amount {color:#fff!important;}
html body .od-hero-top {border-color:#d8f7ee33!important;}
html body .gb-expired-top {
  background:radial-gradient(ellipse at 100% 0%,#f9a49b44,transparent 48%),repeating-linear-gradient(132deg,transparent 0 22px,#ffffff12 23px,transparent 24px 46px),linear-gradient(115deg,#701d3c,#a52e4a 65%,#b9384d)!important;
}
html body .gb-expired-bottom {background:linear-gradient(110deg,#fff1f2,#fff8fa)!important;}
html body .cizpay-public-hero {background:#eef8f7!important;}
html body .cizpay-public-hero > .absolute.inset-0 {
  background:radial-gradient(ellipse at 85% 42%,#a2e9d6 0,transparent 38%),repeating-linear-gradient(132deg,transparent 0 32px,#0b766709 33px,transparent 34px 66px),linear-gradient(115deg,#f7fcff,#e8f7f5 66%,#d2eee8)!important;
}
html body .cizpay-public-hero h1 .bg-clip-text {background-image:linear-gradient(120deg,#08735f,#145a88)!important;}
html body .cizpay-product-demo > .relative.bg-white {box-shadow:0 20px 45px #113b4c29!important;}
html body .cizpay-product-demo .bg-slate-950 {background:linear-gradient(120deg,#0b2340,#0a7468)!important;}
html body .cizpay-public-hero .btn-primary {background:linear-gradient(120deg,#0b3551,#087d69)!important;border-color:#0b6f65!important;}
html body .bg-gradient-to-br.from-slate-950.via-brand-950,
html body section > .relative.mx-auto.max-w-6xl.overflow-hidden.rounded-3xl.bg-slate-950 {
  background:radial-gradient(ellipse at 100% 0%,#58e7c333,transparent 52%),repeating-linear-gradient(132deg,transparent 0 22px,#a0f0e018 23px,transparent 24px 46px),linear-gradient(115deg,#092645,#14566b 65%,#0b7467)!important;
}
html body .bg-gradient-to-br.from-slate-950.via-brand-950 .text-slate-400 {color:#cbe6e9!important;}
html body .bg-gradient-to-br.from-slate-950.via-brand-950 .text-slate-500 {color:#b6d8de!important;}
@media(max-width:767px) {
  html body :is(.g97-new-banner,.cp-meridian-hero,.accounts-hero,.g97-banner,.gs-hero,.gb-hero,.cp-hero,.create-hero,.cp-password-hero,.gb-active-card,.od-hero,.orders-overview) {
    background:radial-gradient(ellipse at 100% -20%,#36d7b940,transparent 52%),repeating-linear-gradient(132deg,transparent 0 22px,#b5f7e910 23px,transparent 24px 46px),linear-gradient(125deg,var(--cp-ink),var(--cp-mid) 78%,var(--cp-end))!important;
  }
}
</style>
<style nonce="{{ $csp_nonce ?? '' }}">
/* CIZPAY_ACTIVE_BANNERS_V2 */ html body :is(.dh-hero,.op-hero){isolation:isolate;background:radial-gradient(ellipse at 95% 105%,#50d5bb 0%,#b5f0e2 22%,transparent 52%),linear-gradient(110deg,#fff 0%,#eff8ff 58%,#d9f4fa 100%)!important;color:#102e4c!important;box-shadow:inset 0 0 0 1px #bddedc,0 10px 24px #164f6420!important} html body :is(.dh-hero,.op-hero)::before{content:"";position:absolute;inset:0;width:auto;height:auto;border-radius:inherit;pointer-events:none;background:repeating-radial-gradient(ellipse at 100% 130%,transparent 0 16px,#198dc020 17px 18px,transparent 19px 25px)!important;opacity:1!important;z-index:-1} html body :is(.dh-hero,.op-hero)::after{content:"";position:absolute;inset:0;width:auto;height:auto;border-radius:inherit;pointer-events:none;background:linear-gradient(135deg,transparent 75%,#0bb49c25 75% 82%,transparent 82% 87%,#187bd023 87%)!important;z-index:-1} html body :is(.dh-kicker,.op-live,.dh-sub,.op-sub){color:#3c6276!important} html body :is(.dh-amt,.op-amt,.dh-sub b,.op-sub b){color:#113f6a!important} html body :is(.dh-kicker i,.op-live i){background:#009c80!important;box-shadow:0 0 0 3px #00a78b22} html body :is(.dh-new,.op-new){background:linear-gradient(135deg,#125eb2,#087c8a)!important;color:#fff!important;border-radius:12px!important;box-shadow:0 5px 13px #0c669a40!important} html body :is(.st-hero,.sb-hero,.ca-hero,.lk-hero,.dv-hero,.accounts-hero,.g97-banner,.gs-hero,.gb-hero,.od-hero,.cp-password-hero){background-image:repeating-linear-gradient(124deg,transparent 0 34px,#5edcd217 35px 36px,transparent 37px 58px),radial-gradient(ellipse at 100% 110%,#00ad9e 0%,transparent 58%),linear-gradient(112deg,#102c58,#174c8e 70%,#087d87)!important;box-shadow:inset 0 0 0 1px #ffffff28,0 10px 24px #164f6426!important}
</style>
<style nonce="{{ $csp_nonce ?? '' }}">
/* CIZPAY_UPI_SETTINGS_BANNERS_V3 */ html body :is(.cz-banner,.st-hero){isolation:isolate;background:radial-gradient(ellipse at 95% 105%,#50d5bb 0%,#b5f0e2 22%,transparent 52%),linear-gradient(110deg,#fff 0%,#eff8ff 58%,#d9f4fa 100%)!important;color:#102e4c!important;box-shadow:inset 0 0 0 1px #bddedc,0 10px 24px #164f6420!important} html body :is(.cz-banner,.st-hero)::before{content:"";position:absolute;inset:0;width:auto;height:auto;border-radius:inherit;pointer-events:none;background:repeating-radial-gradient(ellipse at 100% 130%,transparent 0 16px,#198dc020 17px 18px,transparent 19px 25px)!important;opacity:1!important;z-index:-1} html body :is(.cz-banner,.st-hero)::after{content:"";position:absolute;inset:0;width:auto;height:auto;border-radius:inherit;pointer-events:none;background:linear-gradient(135deg,transparent 75%,#0bb49c25 75% 82%,transparent 82% 87%,#187bd023 87%)!important;z-index:-1} html body :is(.cz-banner-txt h1,.st-hero h1){color:#113f6a!important} html body :is(.cz-banner-txt p,.st-kicker,.st-hero p){color:#3c6276!important} html body .cz-banner-txt p b{color:#007d68!important} html body .st-kicker i{background:#009c80!important;box-shadow:0 0 0 3px #00a78b22} html body :is(.cz-banner-ico,.st-hero-link){background:linear-gradient(135deg,#125eb2,#087c8a)!important;color:#fff!important;box-shadow:0 5px 13px #0c669a40!important} html body .st-hero-link{border-radius:12px!important} html body .cz-banner-pill{color:#075c51!important;background:#e0faf1!important}
</style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>

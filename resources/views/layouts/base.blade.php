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

</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>


@extends('layouts.app')

@php
    $user = auth()->user();

    $hour = now()->hour;
    $greeting = $hour < 12
        ? 'Good morning'
        : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    $firstName = Str::before($user->name, ' ');
    $inr = fn ($value) => '₹'.number_format((float) $value, 2);

    $isSandbox = $environment === 'sandbox';

    $checklist = $checklist ?? [];
    $chart = collect($chart ?? []);
    $recentOrders = $recentOrders ?? collect();

    $checklistTotal = max(count($checklist), 1);
    $done = collect($checklist)->where(1, true)->count();
    $completion = min(100, (int) round(($done / $checklistTotal) * 100));

    $maxChartAmount = max((float) $chart->max('amount'), 1);

    $reviewCount = (int) ($stats['review_count'] ?? 0);
    $pendingCount = (int) ($stats['pending_count'] ?? 0);
    $paidCount = (int) ($stats['paid_count'] ?? 0);
@endphp

@section('title', '')
@section('subtitle', '')
@section('actions')
@endsection

@section('content')

<style>
    /* =========================================
       GROW97 PREMIUM DASHBOARD THEME
    ========================================= */

    .g97-dashboard,
    .g97-dashboard * {
        box-sizing: border-box;
    }

    .g97-dashboard {
        margin-top: -5px;
        color: #202a40;
    }

    /* Hide default layout heading on this page */
    main > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
        display: none !important;
    }

    /* =========================================
       COMMON DESIGN
    ========================================= */

    .g97-surface {
        border: 1px solid #e6eaf2;
        border-radius: 16px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 3px 13px rgba(30, 45, 75, .035);
    }

    .g97-muted {
        color: #8994a8;
    }

    .g97-heading {
        color: #202a40;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .g97-caption {
        margin-top: 4px;
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    /* =========================================
       TOP GREETING HEADER
    ========================================= */

    .g97-top-area {
        margin-bottom: 19px;
    }

    .g97-top-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 17px 19px;
        margin-bottom: 11px;
        border: 1px solid #e6eaf2;
        border-radius: 15px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 3px 13px rgba(30, 45, 75, .035);
    }

    .g97-top-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #7055d3;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.1px;
        text-transform: uppercase;
    }

    .g97-top-heading {
        margin-top: 5px;
        color: #20283a;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.65px;
        line-height: 1.25;
    }

    .g97-top-subtitle {
        margin-top: 4px;
        color: #8992a4;
        font-size: 11px;
    }

    .g97-top-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .g97-top-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 37px;
        padding: 0 13px;
        border: 1px solid #e9e6fa;
        border-radius: 10px;
        background: #f5f2ff;
        color: #654bc7;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .g97-top-action:hover {
        border-color: #d9d0ff;
        background: #eee9ff;
        transform: translateY(-1px);
    }

    .g97-top-action-primary {
        border-color: #6049cf;
        background: #6049cf;
        color: #fff;
        box-shadow: 0 3px 9px rgba(96, 73, 207, .18);
    }

    .g97-top-action-primary:hover {
        border-color: #5039bd;
        background: #5039bd;
        color: #fff;
    }

    /* =========================================
       LIVE / SANDBOX SWITCH
    ========================================= */

    .g97-top-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .g97-top-switch {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        border: 1px solid #e6eaf2;
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(30, 45, 75, .025);
    }

    .g97-top-switch a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 32px;
        padding: 7px 12px;
        border-radius: 8px;
        color: #858da0;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .g97-top-switch a.live-active {
        background: #e8f8f0;
        color: #07865b;
    }

    .g97-top-switch a.sandbox-active {
        background: #fff2dd;
        color: #a7650b;
    }

    .g97-top-mode {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid #f5dfb5;
        border-radius: 30px;
        background: #fff7e9;
        color: #a56b12;
        font-size: 9px;
        font-weight: 800;
    }

    .g97-top-mode::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #eca52e;
    }

    /* =========================================
       PREMIUM PURPLE BANNER
    ========================================= */

    .g97-new-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 21px 22px;
        border: 1px solid rgba(76, 53, 183, .55);
        border-radius: 17px;
        color: #fff;
        background:
            radial-gradient(ellipse at 88% 8%, rgba(255,255,255,.19), transparent 29%),
            radial-gradient(ellipse at 5% 100%, rgba(255,255,255,.08), transparent 35%),
            linear-gradient(115deg, #3e2bad 0%, #5540cf 48%, #7059e7 100%);
        box-shadow: 0 8px 22px rgba(75, 60, 170, .13);
    }

    .g97-new-banner::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 235px;
        height: 235px;
        right: -76px;
        top: -154px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        box-shadow:
            0 0 0 22px rgba(255,255,255,.035),
            0 0 0 46px rgba(255,255,255,.025);
    }

    .g97-new-banner::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 130px;
        height: 130px;
        right: 19%;
        bottom: -100px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .g97-new-banner-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
    }

    .g97-new-banner-main {
        flex: 1;
        min-width: 0;
    }

    .g97-new-banner-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: rgba(255,255,255,.84);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.15px;
    }

    .g97-new-banner-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #75efaf;
        box-shadow: 0 0 0 4px rgba(117,239,175,.16);
    }

    .g97-new-banner-title {
        max-width: 510px;
        color: #fff;
        font-size: 25px;
        line-height: 1.23;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .g97-new-banner-description {
        max-width: 485px;
        margin-top: 7px;
        color: rgba(255,255,255,.84);
        font-size: 11px;
        line-height: 1.65;
    }

    .g97-new-banner-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
    }

    .g97-new-banner-primary,
    .g97-new-banner-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 0 13px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .g97-new-banner-primary {
        background: #fff;
        color: #5140b2;
        box-shadow: 0 2px 8px rgba(30, 20, 90, .09);
    }

    .g97-new-banner-primary:hover {
        background: #f0edff;
        color: #5140b2;
        transform: translateY(-1px);
    }

    .g97-new-banner-secondary {
        border: 1px solid rgba(255,255,255,.28);
        color: #fff;
        background: rgba(255,255,255,.08);
    }

    .g97-new-banner-secondary:hover {
        border-color: rgba(255,255,255,.5);
        background: rgba(255,255,255,.16);
        color: #fff;
    }

    .g97-new-banner-metric {
        flex: 0 0 175px;
        padding: 15px;
        border: 1px solid rgba(255,255,255,.23);
        border-radius: 13px;
        background: rgba(255,255,255,.13);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .g97-new-metric-label {
        color: rgba(255,255,255,.82);
        font-size: 10px;
        font-weight: 700;
    }

    .g97-new-metric-value {
        margin-top: 6px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.7px;
        overflow-wrap: anywhere;
    }

    .g97-new-metric-bottom {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-top: 10px;
        padding-top: 9px;
        border-top: 1px solid rgba(255,255,255,.2);
        color: rgba(255,255,255,.84);
        font-size: 9px;
    }

    /* =========================================
       REVIEW ALERT
    ========================================= */

    .g97-review-alert {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 17px;
        padding: 13px 15px;
        border: 1px solid #cfe5fa;
        border-radius: 14px;
        background: linear-gradient(100deg, #eff7ff, #f8fbff);
        color: #15518d;
        text-decoration: none;
        transition: .2s ease;
    }

    .g97-review-alert:hover {
        border-color: #9dccf5;
        background: #eaf5ff;
    }

    .g97-review-icon {
        display: grid;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 11px;
        background: #dceeff;
        color: #1872c7;
    }

    .g97-review-title {
        font-size: 12px;
        font-weight: 800;
    }

    .g97-review-description {
        margin-top: 3px;
        color: #54799d;
        font-size: 11px;
        line-height: 1.5;
    }

    /* =========================================
       STATISTICS CARDS
    ========================================= */

    .g97-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 21px;
    }

    .g97-stat {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 16px;
        border: 1px solid #e6eaf2;
        border-radius: 15px;
        background: rgba(255,255,255,.97);
        box-shadow: 0 3px 13px rgba(30, 45, 75, .035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .g97-stat::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--stat-color);
    }

    .g97-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 45, 75, .075);
    }

    .g97-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .g97-stat-label {
        color: #778298;
        font-size: 11px;
        font-weight: 700;
    }

    .g97-stat-icon {
        display: grid;
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        place-items: center;
        border-radius: 11px;
        background: var(--stat-bg);
        color: var(--stat-color);
    }

    .g97-stat-value {
        overflow: hidden;
        margin-top: 13px;
        color: #1c263b;
        font-size: clamp(19px, 2vw, 24px);
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.65px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .g97-stat-hint {
        margin-top: 6px;
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    .g97-stat-green {
        --stat-color: #0b9a68;
        --stat-bg: #e7f8f0;
    }

    .g97-stat-purple {
        --stat-color: #7656d9;
        --stat-bg: #f0ecff;
    }

    .g97-stat-orange {
        --stat-color: #dc8a22;
        --stat-bg: #fff3e1;
    }

    .g97-stat-blue {
        --stat-color: #2782d3;
        --stat-bg: #e9f4ff;
    }

    /* =========================================
       SECTION HEADINGS
    ========================================= */

    .g97-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 11px;
    }

    .g97-section-title {
        color: #202a40;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .g97-section-subtitle {
        margin-top: 4px;
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    /* =========================================
       QUICK ACTION CARDS
    ========================================= */

    .g97-quick-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 21px;
    }

    .g97-quick-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 14px;
        border: 1px solid #e6eaf2;
        border-radius: 14px;
        background: rgba(255,255,255,.97);
        box-shadow: 0 3px 12px rgba(30, 45, 75, .03);
        text-decoration: none;
        transition: .2s ease;
    }

    .g97-quick-card:hover {
        transform: translateY(-2px);
        border-color: #d8d1fa;
        box-shadow: 0 7px 18px rgba(40, 45, 90, .065);
    }

    .g97-quick-icon {
        display: grid;
        flex: 0 0 39px;
        width: 39px;
        height: 39px;
        place-items: center;
        border-radius: 12px;
    }

    .g97-quick-purple {
        color: #7153d5;
        background: #f0ecff;
    }

    .g97-quick-green {
        color: #0a9566;
        background: #e7f8f0;
    }

    .g97-quick-blue {
        color: #287ac4;
        background: #e9f4ff;
    }

    .g97-quick-title {
        color: #263149;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.4;
    }

    .g97-quick-desc {
        margin-top: 4px;
        color: #929bad;
        font-size: 10px;
        line-height: 1.4;
    }

    .g97-quick-arrow {
        flex: 0 0 auto;
        margin-left: auto;
        color: #a2aabd;
    }

    /* =========================================
       CHART + CHECKLIST PANELS
    ========================================= */

    .g97-panels {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(270px, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .g97-panel {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e6eaf2;
        border-radius: 16px;
        background: rgba(255,255,255,.97);
        box-shadow: 0 3px 13px rgba(30, 45, 75, .035);
    }

    .g97-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 17px;
        border-bottom: 1px solid #edf0f5;
    }

    .g97-panel-title {
        color: #202a40;
        font-size: 13px;
        font-weight: 800;
    }

    .g97-panel-caption {
        margin-top: 4px;
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    .g97-chart-total {
        color: #6952cf;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -.5px;
        white-space: nowrap;
    }

    .g97-chart-area {
        padding: 20px 17px 15px;
    }

    .g97-chart-bars {
        display: flex;
        align-items: stretch;
        gap: 12px;
        height: 145px;
    }

    .g97-chart-column {
        display: flex;
        flex: 1;
        min-width: 0;
        height: 100%;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
    }

    .g97-chart-track {
        display: flex;
        width: 100%;
        max-width: 38px;
        height: 100%;
        align-items: flex-end;
        justify-content: center;
        overflow: hidden;
        border-radius: 8px 8px 0 0;
        background: #f3f2fa;
    }

    .g97-chart-bar {
        width: 100%;
        min-height: 0;
        border-radius: 8px 8px 0 0;
        background: linear-gradient(180deg, #a18bed, #7055d5);
        transition: height .3s ease;
    }

    .g97-chart-column:last-child .g97-chart-bar {
        background: linear-gradient(180deg, #5ca4ed, #347fd5);
    }

    .g97-chart-labels {
        display: flex;
        gap: 12px;
        margin-top: 10px;
    }

    .g97-chart-label {
        flex: 1;
        min-width: 0;
        color: #98a0b0;
        font-size: 9px;
        text-align: center;
        white-space: nowrap;
    }

    .g97-chart-label:last-child {
        color: #347bd1;
        font-weight: 800;
    }

    /* =========================================
       GETTING STARTED
    ========================================= */

    .g97-progress {
        height: 6px;
        overflow: hidden;
        margin: 15px 16px 12px;
        border-radius: 20px;
        background: #edf0f5;
    }

    .g97-progress-fill {
        height: 100%;
        border-radius: 20px;
        background: linear-gradient(90deg, #16ae79, #53cf9c);
        transition: width .3s ease;
    }

    .g97-checklist {
        padding: 0 10px 10px;
    }

    .g97-check-item {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        padding: 10px 7px;
        border-radius: 9px;
        text-decoration: none;
        transition: background .2s ease;
    }

    .g97-check-item:hover {
        background: #f7f8fc;
    }

    .g97-check-icon {
        display: grid;
        flex: 0 0 23px;
        width: 23px;
        height: 23px;
        place-items: center;
        border: 1.5px solid #d9deea;
        border-radius: 50%;
        color: #fff;
    }

    .g97-check-icon.done {
        border-color: #12a873;
        background: #12a873;
    }

    .g97-check-label {
        min-width: 0;
        flex: 1;
        color: #46516a;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.45;
    }

    .g97-check-label.completed {
        color: #a1a8b7;
        text-decoration: line-through;
    }

    /* =========================================
       RECENT ORDERS
    ========================================= */

    .g97-recent {
        overflow: hidden;
        border: 1px solid #e6eaf2;
        border-radius: 16px;
        background: rgba(255,255,255,.97);
        box-shadow: 0 3px 13px rgba(30, 45, 75, .035);
    }

    .g97-recent-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid #edf0f5;
    }

    .g97-view-all {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #7055d4;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .g97-view-all:hover {
        color: #4f36b8;
    }

    .g97-footer {
        padding: 15px 4px 2px;
        color: #a0a7b5;
        font-size: 10px;
        text-align: center;
    }

    /* =========================================
       TABLET RESPONSIVENESS
    ========================================= */

    @media (max-width: 1050px) {
        .g97-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .g97-panels {
            grid-template-columns: minmax(0, 1.3fr) minmax(250px, 1fr);
        }
    }

    /* =========================================
       MOBILE RESPONSIVENESS
    ========================================= */

    @media (max-width: 700px) {
        .g97-dashboard {
            margin-top: -4px;
        }

        .g97-top-area {
            margin-bottom: 17px;
        }

        .g97-top-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 14px;
        }

        .g97-top-heading {
            font-size: 21px;
        }

        .g97-top-subtitle {
            font-size: 11px;
        }

        .g97-top-header-actions {
            display: flex;
            width: 100%;
            gap: 8px;
        }

        .g97-top-header-actions a {
            flex: 1;
        }

        .g97-top-toolbar {
            margin-bottom: 10px;
        }

        .g97-new-banner {
            padding: 17px;
            border-radius: 16px;
        }

        .g97-new-banner-inner {
            display: block;
        }

        .g97-new-banner-title {
            max-width: 100%;
            font-size: 22px;
            line-height: 1.25;
        }

        .g97-new-banner-description {
            font-size: 11px;
            line-height: 1.6;
        }

        .g97-new-banner-actions {
            margin-top: 13px;
        }

        .g97-new-banner-metric {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 5px 10px;
            width: 100%;
            margin-top: 15px;
            padding: 11px 12px;
            border-radius: 11px;
        }

        .g97-new-metric-label {
            flex: 1 1 100%;
        }

        .g97-new-metric-value {
            margin-top: 0;
            font-size: 21px;
        }

        .g97-new-metric-bottom {
            flex: 1;
            justify-content: flex-end;
            margin-top: 0;
            padding-top: 0;
            border-top: 0;
        }

        .g97-review-alert {
            align-items: flex-start;
            padding: 11px;
            border-radius: 12px;
        }

        .g97-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-bottom: 18px;
        }

        .g97-stat {
            padding: 13px 11px;
            border-radius: 13px;
        }

        .g97-stat-value {
            margin-top: 10px;
            font-size: 19px;
        }

        .g97-stat-label {
            font-size: 10px;
        }

        .g97-stat-icon {
            width: 31px;
            height: 31px;
            flex-basis: 31px;
            border-radius: 10px;
        }

        .g97-stat-hint {
            font-size: 9px;
        }

        .g97-quick-grid {
            grid-template-columns: 1fr;
            gap: 8px;
            margin-bottom: 18px;
        }

        .g97-quick-card {
            padding: 12px;
            border-radius: 12px;
        }

        .g97-panels {
            grid-template-columns: 1fr;
            gap: 12px;
            margin-bottom: 17px;
        }

        .g97-panel,
        .g97-recent {
            border-radius: 14px;
        }

        .g97-chart-area {
            padding: 17px 13px 13px;
        }

        .g97-chart-bars {
            height: 125px;
            gap: 7px;
        }

        .g97-chart-labels {
            gap: 7px;
        }

        .g97-panel-header,
        .g97-recent-header {
            padding: 14px;
        }

        .g97-chart-total {
            font-size: 16px;
        }
    }

    /* =========================================
       SMALL MOBILE
    ========================================= */

    @media (max-width: 380px) {
        .g97-top-action {
            padding: 0 8px;
            font-size: 9px;
        }

        .g97-new-banner {
            padding: 15px;
        }

        .g97-new-banner-title {
            font-size: 20px;
        }

        .g97-new-banner-primary,
        .g97-new-banner-secondary {
            padding: 0 9px;
            font-size: 9px;
        }

        .g97-stat-value {
            font-size: 17px;
        }

        .g97-stat-hint {
            font-size: 9px;
        }

        .g97-top-switch a {
            padding: 7px 9px;
            font-size: 10px;
        }
    }
@media(max-width:767px){
.cizpay-dashboard-visual{display:block!important;margin:12px 0 0;max-width:340px}
.cizpay-dashboard-visual svg{display:block;width:100%;height:auto}
}
@media(max-width:767px) and (prefers-reduced-motion:no-preference){
.cizpay-dashboard-visual{animation:cizpay-mobile-float 3s ease-in-out 2}
}
@media(max-width:767px){
    .cp-meridian-desktop-stat{display:none!important;}
    .cp-meridian-paid-stat{display:block!important;}
}


    /* CIZPAY_DASHBOARD_MOBILE_POLISH_V1 */
    @media (max-width: 640px) {
        .g97-dashboard { margin-top: 0; padding-bottom: 1rem; }
        .g97-top-header { align-items: flex-start; flex-direction: column; padding: 15px; gap: 12px; }
        .g97-top-header-actions, .g97-top-toolbar { width: 100%; flex-wrap: wrap; }
        .g97-top-header-actions > *, .g97-top-toolbar > * { flex: 1 1 140px; }
        .g97-top-action { width: 100%; min-height: 44px; }
        .g97-top-heading { font-size: 20px; }
        .g97-top-toolbar { align-items: stretch; }
        .g97-top-switch { justify-content: center; width: 100%; }
        .g97-top-switch a { flex: 1; min-height: 40px; }
        .g97-top-mode { justify-content: center; min-height: 38px; }
        .g97-new-banner { padding: 18px 16px; border-radius: 15px; }
        .g97-dashboard .grid { gap: 12px; }
        .g97-surface { border-radius: 14px; }
        .g97-dashboard table { display: block; width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .g97-dashboard button, .g97-dashboard a { touch-action: manipulation; }
        .g97-dashboard input, .g97-dashboard select { min-height: 44px; max-width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .g97-dashboard *, .g97-dashboard *::before, .g97-dashboard *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
    }


/* CIZPAY_MOBILE_DASHBOARD_V6 — ZapUPI-inspired structure, CizPay brand */
.cp-zap-home{display:none}
@media(max-width:767px){
 :root{--cz-navy:#0d2d55;--cz-blue:#0878c9;--cz-cyan:#21bfd0;--cz-green:#14a77b;--cz-bg:#edf4fb;--cz-line:#d9e4ef;--cz-text:#13233d;--cz-muted:#66768d}
 body:has(.cp-zap-home){background:var(--cz-bg)!important}
 body:has(.cp-zap-home) .cp-dashboard-shell{background:linear-gradient(180deg,#eef5fc 0%,#eaf2fa 100%)!important}
 .g97-dashboard{margin:0;color:var(--cz-text)}
 .g97-dashboard>.g97-top-area,.g97-dashboard>.g97-stats,.g97-dashboard>.g97-section-heading,.g97-dashboard>.g97-quick-grid,.g97-dashboard>.g97-panels,.g97-dashboard>.g97-footer{display:none!important}
 .cp-zap-home{display:block;margin:0 0 16px}

 /* ZapUPI-style compact header */
 .cizpay-mobile-header{height:60px!important;padding:0 14px!important;background:#fff!important;border-bottom:1px solid #dce5ee!important;box-shadow:0 2px 8px rgba(15,45,80,.045)!important}
 .cizpay-mobile-header img{max-height:37px!important;width:auto!important}
 .cizpay-mobile-header [data-sidebar-toggle]{width:40px!important;min-width:40px!important;max-width:40px!important;min-height:40px!important;padding:0!important;flex:0 0 40px!important;border:1px solid #d7e2ec!important;border-radius:10px!important;background:#f7fafc!important;color:var(--cz-navy)!important;box-shadow:0 3px 8px rgba(15,45,80,.06)!important}

 .cp-zap-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding:15px 2px 12px}
 .cp-zap-heading h1{margin:0;color:var(--cz-text);font-size:21px;line-height:1.2;font-weight:850;letter-spacing:-.035em}
 .cp-zap-heading p{margin:4px 0 0;color:var(--cz-muted);font-size:11px;font-weight:600}
 .cp-zap-account{display:flex;align-items:center;gap:8px;min-width:126px;padding:8px 9px;border:1px solid var(--cz-line);border-radius:11px;background:#fff;box-shadow:0 3px 9px rgba(15,45,80,.05)}
 .cp-zap-account-icon{display:grid;place-items:center;width:31px;height:31px;border-radius:8px;background:linear-gradient(145deg,var(--cz-blue),var(--cz-cyan));color:#fff}
 .cp-zap-account small{display:block;color:#8090a3;font-size:7px;font-weight:850;letter-spacing:.08em}
 .cp-zap-account strong{display:block;margin-top:2px;color:var(--cz-text);font-size:10px;font-weight:850}
 .cp-zap-switch{display:inline-flex;margin-left:auto;padding:4px 7px;border:1px solid #b8d5e7;border-radius:7px;color:var(--cz-blue);font-size:8px;font-weight:850;text-decoration:none}

 /* Live updates strip */
 .cp-zap-live{overflow:hidden;margin-bottom:19px;border-radius:13px;background:linear-gradient(100deg,#102d4d,#243f61);color:#fff;box-shadow:0 8px 18px rgba(13,45,85,.16)}
 .cp-zap-live-main{display:flex;align-items:center;gap:10px;padding:13px 14px 11px}
 .cp-zap-live-icon{display:grid;place-items:center;width:39px;height:39px;border-radius:10px;background:linear-gradient(145deg,#1767ff,#24a9df);color:#fff}
 .cp-zap-live h2{margin:0;font-size:14px;font-weight:850}
 .cp-zap-live p{margin:2px 0 0;color:#c8d5e4;font-size:10px}
 .cp-zap-ticker{display:flex;gap:22px;overflow:hidden;padding:8px 13px;border-top:1px solid rgba(255,255,255,.08);background:rgba(0,0,0,.10);color:#9fdbe4;font-size:9px;white-space:nowrap}
 .cp-zap-ticker span:before{content:"●";margin-right:6px;color:#22c58b;font-size:7px}

 .cp-zap-label{display:flex;align-items:center;gap:8px;margin:0 1px 9px;color:#64748b;font-size:9px;font-weight:900;letter-spacing:.12em}
 .cp-zap-label:after{content:"";height:1px;flex:1;background:#d5e0ea}

 /* Status cards: one column on mobile, like ZapUPI responsive */
 .cp-zap-grid{display:grid;grid-template-columns:1fr;gap:10px;margin-bottom:18px}
 .cp-zap-card{position:relative;display:grid;grid-template-columns:42px minmax(0,1fr) auto;align-items:center;gap:11px;min-height:82px;padding:13px 14px;border:1px solid var(--cz-line);border-radius:13px;background:#fff;box-shadow:0 5px 14px rgba(15,45,80,.06)}
 .cp-zap-card:before{content:"";position:absolute;top:0;left:0;right:0;height:3px;border-radius:13px 13px 0 0;background:var(--accent)}
 .cp-zap-card-icon{display:grid;place-items:center;width:40px;height:40px;border-radius:11px;background:var(--soft);color:var(--accent)}
 .cp-zap-card small{display:block;color:#75859b;font-size:8px;font-weight:900;letter-spacing:.07em}
 .cp-zap-card strong{display:block;margin-top:3px;color:var(--cz-text);font-size:16px;font-weight:850}
 .cp-zap-card p{margin:3px 0 0;color:#8794a6;font-size:9px}
 .cp-zap-card-action{padding:5px 8px;border:1px solid color-mix(in srgb,var(--accent) 45%,white);border-radius:7px;color:var(--accent);font-size:8px;font-weight:850;text-decoration:none}
 .cp-zap-blue{--accent:#3d63e8;--soft:#eef1ff}.cp-zap-teal{--accent:#11aa93;--soft:#e9faf6}.cp-zap-orange{--accent:#e69016;--soft:#fff6e5}.cp-zap-purple{--accent:#7759e7;--soft:#f2efff}.cp-zap-green{--accent:#5ebd1d;--soft:#effbe8}

 /* Analytics */
 .cp-zap-analytics-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:0 1px 10px}
 .cp-zap-range{display:flex;gap:3px;padding:3px;border:1px solid var(--cz-line);border-radius:9px;background:#fff}
 .cp-zap-range span{padding:5px 8px;border-radius:6px;color:#748399;font-size:8px;font-weight:800}
 .cp-zap-range span.active{background:var(--cz-navy);color:#fff}
 .cp-zap-chart{margin-bottom:10px;overflow:hidden;border:1px solid var(--cz-line);border-radius:13px;background:#fff;box-shadow:0 5px 14px rgba(15,45,80,.055)}
 .cp-zap-chart-head{display:flex;align-items:center;justify-content:space-between;padding:12px 13px;border-bottom:1px solid #e8eef4}
 .cp-zap-chart-title{display:flex;align-items:center;gap:7px;color:var(--cz-text);font-size:10px;font-weight:900;letter-spacing:.03em}
 .cp-zap-count{padding:4px 8px;border-radius:999px;background:#f0f4f8;color:#68788e;font-size:8px;font-weight:850}
 .cp-zap-distribution{display:grid;grid-template-columns:96px 1fr;align-items:center;gap:15px;padding:15px}
 .cp-zap-donut{position:relative;width:92px;height:92px;border-radius:50%;background:conic-gradient(#16b77d 0 var(--paid),#f1b23b var(--paid) var(--pending),#e95050 var(--pending) 100%)}
 .cp-zap-donut:after{content:"";position:absolute;inset:19px;border-radius:50%;background:#fff}
 .cp-zap-donut-center{position:absolute;z-index:1;inset:0;display:grid;place-content:center;text-align:center;color:var(--cz-text);font-size:16px;font-weight:900}
 .cp-zap-donut-center small{display:block;color:#8a98a9;font-size:7px}
 .cp-zap-legend{display:grid;gap:9px}.cp-zap-legend div{display:grid;grid-template-columns:8px 1fr auto;align-items:center;gap:7px;color:#708096;font-size:9px}.cp-zap-legend i{width:7px;height:7px;border-radius:50%;background:var(--dot)}.cp-zap-legend b{color:var(--cz-text);font-size:11px}
 .cp-zap-amount{padding:15px}
 .cp-zap-amount-total{margin-bottom:13px;color:var(--cz-text);font-size:24px;font-weight:900;letter-spacing:-.04em}
 .cp-zap-bar{display:flex;height:10px;overflow:hidden;border-radius:999px;background:#eef2f6}.cp-zap-bar i:nth-child(1){background:#16b77d}.cp-zap-bar i:nth-child(2){background:#f1b23b}.cp-zap-bar i:nth-child(3){background:#e95050}
 .cp-zap-amount-rows{display:grid;gap:8px;margin-top:13px}.cp-zap-amount-rows div{display:flex;align-items:center;justify-content:space-between;color:#718096;font-size:9px}.cp-zap-amount-rows b{color:var(--cz-text);font-size:11px}

 /* Recent orders continues as a clean ZapUPI panel */
 .g97-recent{margin-top:18px!important;overflow:hidden;border:1px solid var(--cz-line)!important;border-radius:13px!important;background:#fff!important;box-shadow:0 5px 14px rgba(15,45,80,.055)!important}
 .g97-recent-header{padding:12px 13px!important;border-bottom:1px solid #e8eef4!important}
 .g97-recent .g97-section-title{font-size:12px!important;color:var(--cz-text)!important}.g97-recent .g97-section-subtitle{font-size:9px!important}.g97-view-all{color:var(--cz-blue)!important;font-size:9px!important}
 .cp-mobile-nav{display:none!important}
 main{padding-bottom:28px!important}
}
@media(max-width:370px){
 .cp-zap-heading{display:block}.cp-zap-account{margin-top:10px;width:100%}.cp-zap-heading h1{font-size:20px}.cp-zap-distribution{grid-template-columns:84px 1fr}.cp-zap-donut{width:80px;height:80px}
}

</style>


<div class="g97-dashboard">

    {{-- CIZPAY_MOBILE_DASHBOARD_V6: ZapUPI-inspired mobile structure --}}
    <section class="cp-zap-home" aria-label="Mobile account overview">
        <div class="cp-zap-heading">
            <div>
                <h1>Account Overview</h1>
                <p>Welcome back! Here's what's happening today</p>
            </div>
            <div class="cp-zap-account">
                <span class="cp-zap-account-icon"><x-icon name="banknotes" class="w-4 h-4" /></span>
                <span><small>ACCOUNT</small><strong>{{ $isSandbox ? 'Test Account' : 'Main Account' }}</strong></span>
                <a class="cp-zap-switch" href="{{ route('dashboard', ['environment' => $isSandbox ? 'live' : 'sandbox']) }}">Switch</a>
            </div>
        </div>

        <section class="cp-zap-live" aria-label="Live status updates">
            <div class="cp-zap-live-main">
                <span class="cp-zap-live-icon"><x-icon name="chart" class="w-5 h-5" /></span>
                <div><h2>Live Status Updates</h2><p>Real-time payment notifications</p></div>
            </div>
            <div class="cp-zap-ticker"><span>UPI collections running normally</span><span>Payments update automatically</span><span>Secure merchant workspace</span></div>
        </section>

        <div class="cp-zap-label">SYSTEM STATUS</div>
        <div class="cp-zap-grid">
            <article class="cp-zap-card cp-zap-blue">
                <span class="cp-zap-card-icon"><x-icon name="settings" class="w-5 h-5" /></span>
                <div><small>API STATUS</small><strong>Live</strong><p>Payment API is operational</p></div>
                <a class="cp-zap-card-action" href="{{ route('settings') }}">Settings</a>
            </article>
            <article class="cp-zap-card cp-zap-teal">
                <span class="cp-zap-card-icon"><x-icon name="banknotes" class="w-5 h-5" /></span>
                <div><small>COLLECTED TODAY</small><strong>{{ $inr($stats['today_amount']) }}</strong><p>{{ $stats['today_count'] }} successful payment{{ $stats['today_count'] == 1 ? '' : 's' }}</p></div>
                <a class="cp-zap-card-action" href="{{ route('orders.index', ['environment' => $environment]) }}">View</a>
            </article>
            <article class="cp-zap-card cp-zap-green">
                <span class="cp-zap-card-icon"><x-icon name="check-circle" class="w-5 h-5" /></span>
                <div><small>ACCOUNT STATUS</small><strong>Active</strong><p>Main merchant account</p></div>
                <a class="cp-zap-card-action" href="{{ route('settings') }}">Manage</a>
            </article>
            <article class="cp-zap-card cp-zap-purple">
                <span class="cp-zap-card-icon"><x-icon name="chart" class="w-5 h-5" /></span>
                <div><small>TOTAL COLLECTED</small><strong>{{ $inr($stats['total_amount']) }}</strong><p>All successful payments</p></div>
                @if (! $isSandbox)<a class="cp-zap-card-action" href="{{ route('orders.create') }}">Create link</a>@endif
            </article>
            <article class="cp-zap-card cp-zap-orange">
                <span class="cp-zap-card-icon"><x-icon name="clock" class="w-5 h-5" /></span>
                <div><small>PENDING ORDERS</small><strong>{{ number_format($pendingCount) }}</strong><p>Waiting for confirmation</p></div>
                <a class="cp-zap-card-action" href="{{ route('orders.index', ['environment' => $environment, 'status' => 'pending']) }}">Review</a>
            </article>
        </div>

        <div class="cp-zap-analytics-head">
            <div class="cp-zap-label" style="margin:0;flex:1">ORDER ANALYTICS</div>
            <div class="cp-zap-range" aria-label="Analytics range"><span>Today</span><span>Yesterday</span><span class="active">This Week</span></div>
        </div>

        @php
            $orderTotal = max($paidCount + $pendingCount, 1);
            $paidArc = max(3, min(95, ($paidCount / $orderTotal) * 100));
            $pendingArc = max($paidArc + 2, min(98, (($paidCount + $pendingCount) / $orderTotal) * 100));
        @endphp
        <section class="cp-zap-chart">
            <div class="cp-zap-chart-head"><span class="cp-zap-chart-title"><x-icon name="chart" class="w-4 h-4" /> ORDERS DISTRIBUTION</span><span class="cp-zap-count">{{ number_format($paidCount + $pendingCount) }} orders</span></div>
            <div class="cp-zap-distribution">
                <div class="cp-zap-donut" style="--paid:{{ $paidArc }}%;--pending:{{ $pendingArc }}%"><span class="cp-zap-donut-center">{{ number_format($paidCount + $pendingCount) }}<small>TOTAL</small></span></div>
                <div class="cp-zap-legend">
                    <div><i style="--dot:#16b77d"></i><span>SUCCESS</span><b>{{ number_format($paidCount) }}</b></div>
                    <div><i style="--dot:#f1b23b"></i><span>PENDING</span><b>{{ number_format($pendingCount) }}</b></div>
                    <div><i style="--dot:#e95050"></i><span>REVIEW</span><b>{{ number_format($reviewCount) }}</b></div>
                </div>
            </div>
        </section>

        <section class="cp-zap-chart">
            <div class="cp-zap-chart-head"><span class="cp-zap-chart-title"><x-icon name="banknotes" class="w-4 h-4" /> AMOUNT BREAKDOWN</span><span class="cp-zap-count">{{ now()->format('d M') }}</span></div>
            <div class="cp-zap-amount">
                <div class="cp-zap-amount-total">{{ $inr($stats['total_amount']) }}</div>
                <div class="cp-zap-bar"><i style="width:72%"></i><i style="width:20%"></i><i style="width:8%"></i></div>
                <div class="cp-zap-amount-rows"><div><span>Collected today</span><b>{{ $inr($stats['today_amount']) }}</b></div><div><span>Successful orders</span><b>{{ number_format($paidCount) }}</b></div><div><span>Success rate</span><b>{{ ($stats['success_rate'] ?? null) === null ? '—' : $stats['success_rate'].'%' }}</b></div></div>
            </div>
        </section>
    </section>


    {{-- ==========================================
         GREETING HEADER
    =========================================== --}}

    <div class="g97-top-area">

        <div class="g97-top-header">

            <div>
                <div class="g97-top-eyebrow">
                    <x-icon name="shield" class="w-4 h-4" />
                    GROW97 PAYMENT WORKSPACE
                </div>

                <h1 class="g97-top-heading">
                    {{ $greeting }}, {{ $firstName }}
                </h1>

                <p class="g97-top-subtitle">
                    Your payment business at a glance.
                </p>
            </div>

            <div class="g97-top-header-actions">

                <a href="{{ route('orders.index', ['environment' => $environment]) }}"
                   class="g97-top-action">
                    <x-icon name="receipt" class="w-4 h-4" />
                    View orders
                </a>

                @if (! $isSandbox)
                    <a href="{{ route('orders.create') }}"
                       class="g97-top-action g97-top-action-primary">
                        <x-icon name="plus" class="w-4 h-4" />
                        Create link
                    </a>
                @endif

            </div>

        </div>


        {{-- Live / Sandbox Switch --}}
        <div class="g97-top-toolbar">

            <div class="g97-top-switch">

                <a href="{{ route('dashboard', ['environment' => 'live']) }}"
                   class="{{ ! $isSandbox ? 'live-active' : '' }}">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Live
                </a>

                <a href="{{ route('dashboard', ['environment' => 'sandbox']) }}"
                   class="{{ $isSandbox ? 'sandbox-active' : '' }}">
                    <x-icon name="chart" class="w-4 h-4" />
                    Sandbox
                </a>

            </div>

            @if ($isSandbox)
                <span class="g97-top-mode">TEST MODE</span>
            @endif

        </div>


        {{-- Premium Banner --}}
        <section class="g97-new-banner">

            <div class="g97-new-banner-inner">

                <div class="g97-new-banner-main">

                    <div class="g97-new-banner-kicker">
                        <span class="g97-new-banner-dot"></span>
                        {{ $isSandbox ? 'GROW97 SANDBOX' : 'GROW97 PAYMENT DASHBOARD' }}
                    </div>

                    <h2 class="g97-new-banner-title">
                        {{ $isSandbox
                            ? 'Explore your test payments.'
                            : 'Payments made simple. Business made smarter.' }}
                    </h2>

                    <p class="g97-new-banner-description">
                        {{ $isSandbox
                            ? 'Test payment flows without affecting real transactions.'
                            : 'Track collections, manage payment links and monitor every transaction in one place.' }}
                    </p>

                    <div class="g97-new-banner-actions">

                        @if (! $isSandbox)
                            <a href="{{ route('orders.create') }}"
                               class="g97-new-banner-primary">
                                <x-icon name="plus" class="w-4 h-4" />
                                Create payment link
                            </a>
                        @endif

                        <a href="{{ route('orders.index', ['environment' => $environment]) }}"
                           class="g97-new-banner-secondary">
                            View transactions
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>

                    </div>

                </div>


                {{-- Decorative mobile payment illustration, no live data or controls --}}
                <div class="cizpay-dashboard-visual" style="display:none" aria-hidden="true">
                    <svg viewBox="0 0 320 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="18" y="20" width="118" height="72" rx="16" fill="#ffffff" fill-opacity=".14" stroke="#fff" stroke-opacity=".3"/>
                        <rect x="40" y="33" width="40" height="40" rx="8" fill="#fff"/>
                        <path d="M47 40h10v10H47zm17 0h10v10H64zM47 57h10v10H47zm17 0h4v4h-4zm6 6h4v4h-4z" fill="#4338ca"/>
                        <path d="M91 45h30m-30 10h23m-23 10h16" stroke="#fff" stroke-opacity=".76" stroke-width="4" stroke-linecap="round"/>
                        <path d="M143 56h31" stroke="#c7d2fe" stroke-width="2" stroke-dasharray="4 5"/>
                        <path d="m170 50 7 6-7 6" stroke="#c7d2fe" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="189" y="12" width="110" height="80" rx="16" fill="#fff" fill-opacity=".16" stroke="#fff" stroke-opacity=".3"/>
                        <path d="M207 75V39m0 36h75" stroke="#fff" stroke-opacity=".38" stroke-width="2" stroke-linecap="round"/>
                        <path d="m211 65 16-13 12 7 19-22 20-12" stroke="#86efac" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="278" cy="25" r="4" fill="#86efac"/>
                        <circle cx="157" cy="20" r="13" fill="#22c55e"/>
                        <path d="m151 20 4 4 8-8" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                {{-- Today's Collection --}}
                <div class="g97-new-banner-metric">

                    <div class="g97-new-metric-label">
                        {{ $isSandbox ? 'Simulated today' : 'Collected today' }}
                    </div>

                    <div class="g97-new-metric-value">
                        {{ $inr($stats['today_amount']) }}
                    </div>

                    <div class="g97-new-metric-bottom">
                        <span>
                            {{ $stats['today_count'] }} payments
                        </span>

                        <span>
                            {{ now()->format('d M') }}
                        </span>
                    </div>

                </div>

            </div>

        </section>

    </div>


    {{-- ==========================================
         PAYMENT REVIEW ALERT
    =========================================== --}}

    @if ($reviewCount > 0)

        <a href="{{ route('orders.index', ['environment' => $environment, 'status' => 'review']) }}"
           class="g97-review-alert">

            <span class="g97-review-icon">
                <x-icon name="shield" class="w-5 h-5" />
            </span>

            <span class="min-w-0 flex-1">

                <span class="g97-review-title block">
                    {{ $reviewCount }} {{ Str::plural('payment', $reviewCount) }} waiting for review
                </span>

                <span class="g97-review-description block">
                    Customers have submitted UTRs. Verify them with your bank statement.
                </span>

            </span>

            <x-icon name="arrow-right" class="w-5 h-5 shrink-0" />

        </a>

    @endif


    {{-- ==========================================
         STATISTICS
    =========================================== --}}

    <div class="g97-stats">

        {{-- Collected Today --}}
        <div class="g97-stat g97-stat-green cp-meridian-desktop-stat">

            <div class="g97-stat-top">
                <div class="g97-stat-label">
                    {{ $isSandbox ? 'Simulated today' : 'Collected today' }}
                </div>

                <span class="g97-stat-icon">
                    <x-icon name="banknotes" class="w-5 h-5" />
                </span>
            </div>

            <div class="g97-stat-value">
                {{ $inr($stats['today_amount']) }}
            </div>

            <div class="g97-stat-hint">
                {{ $stats['today_count'] }} payments received today
            </div>

        </div>


        {{-- Total Collected --}}
        <div class="g97-stat g97-stat-purple">

            <div class="g97-stat-top">
                <div class="g97-stat-label">
                    {{ $isSandbox ? 'Total simulated' : 'Total collected' }}
                </div>

                <span class="g97-stat-icon">
                    <x-icon name="chart" class="w-5 h-5" />
                </span>
            </div>

            <div class="g97-stat-value">
                {{ $inr($stats['total_amount']) }}
            </div>

            <div class="g97-stat-hint">
                {{ $paidCount }} successful {{ Str::plural('payment', $paidCount) }}
            </div>

        </div>


        <div class="g97-stat g97-stat-green cp-meridian-paid-stat" style="display:none">
            <div class="g97-stat-top">
                <div class="g97-stat-label">Paid orders</div>
                <span class="g97-stat-icon"><x-icon name="check-circle" class="w-5 h-5" /></span>
            </div>
            <div class="g97-stat-value">{{ number_format($paidCount) }}</div>
            <div class="g97-stat-hint">Successful payments</div>
        </div>

        {{-- Pending --}}
        <div class="g97-stat g97-stat-orange">

            <div class="g97-stat-top">
                <div class="g97-stat-label">
                    Pending orders
                </div>

                <span class="g97-stat-icon">
                    <x-icon name="clock" class="w-5 h-5" />
                </span>
            </div>

            <div class="g97-stat-value">
                {{ number_format($pendingCount) }}
            </div>

            <div class="g97-stat-hint">
                Waiting for customer payment
            </div>

        </div>


        {{-- Success Rate --}}
        <div class="g97-stat g97-stat-blue">

            <div class="g97-stat-top">
                <div class="g97-stat-label">
                    Success rate
                </div>

                <span class="g97-stat-icon">
                    <x-icon name="check-circle" class="w-5 h-5" />
                </span>
            </div>

            <div class="g97-stat-value">
                {{ ($stats['success_rate'] ?? null) === null ? '—' : $stats['success_rate'].'%' }}
            </div>

            <div class="g97-stat-hint">
                Paid vs expired orders
            </div>

        </div>

    </div>


    {{-- ==========================================
         QUICK ACTIONS
    =========================================== --}}

    <div class="g97-section-heading">

        <div>
            <div class="g97-section-title">
                Quick actions
            </div>

            <div class="g97-section-subtitle">
                Manage your payment gateway
            </div>
        </div>

    </div>


    <div class="g97-quick-grid">

        @if (! $isSandbox)

            <a href="{{ route('orders.create') }}" class="g97-quick-card">

                <span class="g97-quick-icon g97-quick-purple">
                    <x-icon name="plus" class="w-5 h-5" />
                </span>

                <span class="min-w-0">
                    <span class="g97-quick-title block">
                        Create payment link
                    </span>

                    <span class="g97-quick-desc block">
                        Collect a new payment
                    </span>
                </span>

                <x-icon name="arrow-right" class="g97-quick-arrow w-4 h-4" />

            </a>

        @endif


        <a href="{{ route('accounts.index') }}" class="g97-quick-card">

            <span class="g97-quick-icon g97-quick-green">
                <x-icon name="qr" class="w-5 h-5" />
            </span>

            <span class="min-w-0">
                <span class="g97-quick-title block">
                    Manage UPI accounts
                </span>

                <span class="g97-quick-desc block">
                    Accounts and payment methods
                </span>
            </span>

            <x-icon name="arrow-right" class="g97-quick-arrow w-4 h-4" />

        </a>


        <a href="{{ route('settings') }}" class="g97-quick-card">

            <span class="g97-quick-icon g97-quick-blue">
                <x-icon name="settings" class="w-5 h-5" />
            </span>

            <span class="min-w-0">
                <span class="g97-quick-title block">
                    API & Webhooks
                </span>

                <span class="g97-quick-desc block">
                    Configure your integration
                </span>
            </span>

            <x-icon name="arrow-right" class="g97-quick-arrow w-4 h-4" />

        </a>

    </div>


    {{-- ==========================================
         COLLECTION CHART + GETTING STARTED
    =========================================== --}}

    <div class="g97-panels">


        {{-- Last 7 Days Chart --}}
        <section class="g97-panel">

            <div class="g97-panel-header">

                <div>
                    <div class="g97-panel-title">
                        {{ $isSandbox ? 'Simulated payments' : 'Collection overview' }}
                    </div>

                    <div class="g97-panel-caption">
                        Your performance over the last 7 days
                    </div>
                </div>

                <div class="g97-chart-total">
                    {{ $inr($weekTotal) }}
                </div>

            </div>


            <div class="g97-chart-area">

                <div class="g97-chart-bars">

                    @foreach ($chart as $day)

                        @php
                            $height = $day['amount'] > 0
                                ? max(4, ((float) $day['amount'] / $maxChartAmount) * 100)
                                : 0;
                        @endphp

                        <div class="g97-chart-column">

                            <div class="g97-chart-track"
                                 title="{{ $day['date'] }} · {{ $inr($day['amount']) }} · {{ $day['count'] }} payments">

                                <div class="g97-chart-bar"
                                     style="height: {{ $height }}%">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                <div class="g97-chart-labels">

                    @foreach ($chart as $day)

                        <div class="g97-chart-label">
                            {{ $loop->last ? 'Today' : $day['label'] }}
                        </div>

                    @endforeach

                </div>

            </div>

        </section>



        {{-- Getting Started --}}
        <section class="g97-panel">

            <div class="g97-panel-header">

                <div>
                    <div class="g97-panel-title">
                        Getting started
                    </div>

                    <div class="g97-panel-caption">
                        Complete your account setup
                    </div>
                </div>

                <span class="text-xs font-extrabold text-emerald-600">
                    {{ $done }}/{{ count($checklist) }}
                </span>

            </div>


            <div class="g97-progress">

                <div class="g97-progress-fill"
                     style="width: {{ $completion }}%">
                </div>

            </div>


            <div class="g97-checklist">

                @foreach ($checklist as [$label, $isDone, $url])

                    <a
                        @if (! $isDone && $url)
                            href="{{ $url }}"
                        @endif
                        class="g97-check-item"
                    >

                        <span class="g97-check-icon {{ $isDone ? 'done' : '' }}">

                            @if ($isDone)
                                <x-icon name="check" class="w-3.5 h-3.5" />
                            @endif

                        </span>


                        <span class="g97-check-label {{ $isDone ? 'completed' : '' }}">
                            {{ $label }}
                        </span>


                        @if (! $isDone && $url)
                            <x-icon name="arrow-right" class="w-3.5 h-3.5 text-slate-400" />
                        @endif

                    </a>

                @endforeach

            </div>

        </section>

    </div>


    {{-- ==========================================
         RECENT ORDERS
    =========================================== --}}

    <section class="g97-recent">

        <div class="g97-recent-header">

            <div>
                <div class="g97-section-title">
                    Recent orders
                </div>

                <div class="g97-section-subtitle">
                    Your latest payment activity
                </div>
            </div>


            <a href="{{ route('orders.index', ['environment' => $environment]) }}"
               class="g97-view-all">

                View all

                <x-icon name="arrow-right" class="w-4 h-4" />

            </a>

        </div>


        {{-- Existing orders table --}}
        @include('orders._table', ['orders' => $recentOrders])

    </section>


    {{-- Footer --}}
    <div class="g97-footer">
        Grow97 · Your payments, all in one place.
    </div>

</div>

@endsection

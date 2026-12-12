@extends('layouts.base')

@section('body')

<style>
/* CIZPAY_RAZORPAY_DASHBOARD_SYSTEM_V1 */
:root { --cp-ink:#102a43; --cp-navy:#123b52; --cp-teal:#0f9f86; --cp-purple:#6554d9; --cp-bg:#f4f8fb; }
body:has(.cp-dashboard-shell) { background:var(--cp-bg); }
.cp-dashboard-shell { color:var(--cp-ink); }
.cp-dashboard-shell .cp-mobile-nav { display:none; }
@media (max-width: 1023px) {
  .cp-dashboard-shell { padding-bottom:88px; }
  .cp-dashboard-shell main { padding-top:1rem !important; }
  .cp-mobile-nav { position:fixed; display:grid !important; grid-template-columns:repeat(5,1fr); gap:4px; left:12px; right:12px; bottom:12px; z-index:60; padding:8px 6px; border:1px solid #dce8ee; border-radius:22px; background:rgba(255,255,255,.96); box-shadow:0 12px 30px rgba(16,42,67,.16); backdrop-filter:blur(14px); }
  .cp-mobile-nav a { display:flex; min-height:58px; flex-direction:column; align-items:center; justify-content:center; gap:3px; border-radius:16px; color:#607487; font-size:10px; font-weight:800; text-decoration:none; }
  .cp-mobile-nav a.active { color:var(--cp-teal); background:#e4f7f1; }
  .cp-mobile-nav a.cp-create { margin-top:-24px; min-height:74px; border:6px solid var(--cp-bg); border-radius:24px; color:white; background:var(--cp-navy); box-shadow:0 8px 18px rgba(18,59,82,.26); font-size:11px; }
  .cp-mobile-nav a.cp-create svg { width:25px; height:25px; }
  .cp-mobile-nav svg { width:21px; height:21px; }
  .cp-dashboard-shell aside { box-shadow:12px 0 32px rgba(16,42,67,.12); }
}
@media (min-width:1024px) {
  .cp-dashboard-shell aside { border-right-color:#dce8ee !important; box-shadow:5px 0 22px rgba(16,42,67,.04); }
  .cp-dashboard-shell aside .btn-primary { background:linear-gradient(135deg,var(--cp-teal),#0b8874) !important; border-color:var(--cp-teal) !important; box-shadow:0 8px 18px rgba(15,159,134,.18); }
}

/* CIZPAY_DASHBOARD_SECTIONS_V1 */
.cp-dashboard-shell .card,.cp-dashboard-shell [class*="rounded-xl"],.cp-dashboard-shell [class*="rounded-2xl"]{border-color:#dce8ee;box-shadow:0 8px 24px rgba(16,42,67,.06);}
.cp-dashboard-shell .card{background:#fff;border-radius:20px;}
.cp-dashboard-shell table{border-collapse:separate;border-spacing:0;width:100%;overflow:hidden;border:1px solid #e2ebf0;border-radius:16px;background:#fff;}
.cp-dashboard-shell thead{background:#f1f7f8;color:#587082;}
.cp-dashboard-shell th{font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;font-weight:800;padding:.85rem 1rem;text-align:left;}
.cp-dashboard-shell td{padding:.9rem 1rem;border-top:1px solid #edf2f5;color:#243b53;}
.cp-dashboard-shell input,.cp-dashboard-shell select,.cp-dashboard-shell textarea{border:1px solid #d7e3e9;border-radius:12px;min-height:44px;background:#fff;transition:border-color .2s,box-shadow .2s;}
.cp-dashboard-shell input:focus,.cp-dashboard-shell select:focus,.cp-dashboard-shell textarea:focus{border-color:var(--cp-teal);box-shadow:0 0 0 4px rgba(15,159,134,.12);outline:none;}
.cp-dashboard-shell .btn{border-radius:12px;font-weight:800;min-height:44px;}
.cp-dashboard-shell .btn-primary{background:linear-gradient(135deg,var(--cp-teal),#087e70);border-color:var(--cp-teal);box-shadow:0 8px 18px rgba(15,159,134,.16);}
.cp-dashboard-shell .badge,.cp-dashboard-shell [class*="badge"]{border-radius:999px;font-weight:800;}
@media(max-width:1023px){.cp-dashboard-shell main{padding-left:1rem!important;padding-right:1rem!important}.cp-dashboard-shell table{display:block;overflow-x:auto;white-space:nowrap}.cp-dashboard-shell td,.cp-dashboard-shell th{padding:.75rem .8rem}.cp-dashboard-shell .btn{width:100%}}

/* CIZPAY_MOBILE_VISUAL_REFRESH_V2 */
@media(max-width:1023px){
 body:has(.cp-dashboard-shell){background:#eef5f8!important;color:#123b52;}
 .cp-dashboard-shell{background:linear-gradient(180deg,#eef7fb 0%,#f7fbfc 58%,#edf5f7 100%)!important;}
 .cp-dashboard-shell .cizpay-main-wrap{background:transparent!important;}
 .cp-dashboard-shell main{padding-top:1.25rem!important;padding-bottom:1.5rem!important;}
 .cp-dashboard-shell main>div:first-child{margin-bottom:1.25rem!important;}
 .cp-dashboard-shell main h1{font-size:1.75rem!important;line-height:1.15!important;color:#102a43!important;letter-spacing:-.03em;}
 .cp-dashboard-shell main h2{font-size:1.25rem!important;color:#123b52!important;}
 .cp-dashboard-shell main p{line-height:1.5;}
 .cp-dashboard-shell .card,.cp-dashboard-shell [class*="rounded-xl"],.cp-dashboard-shell [class*="rounded-2xl"]{border-radius:20px!important;background:#fff!important;box-shadow:0 8px 22px rgba(18,59,82,.08)!important;}
 .cp-dashboard-shell .btn{min-height:48px!important;font-size:.95rem!important;}
 .cp-dashboard-shell input,.cp-dashboard-shell select,.cp-dashboard-shell textarea{min-height:48px!important;font-size:16px!important;}
 .cp-dashboard-shell .cp-mobile-nav{left:10px;right:10px;bottom:10px;padding:7px 5px;border-radius:24px;background:rgba(255,255,255,.98);box-shadow:0 12px 32px rgba(18,59,82,.2);}
 .cp-dashboard-shell .cp-mobile-nav a{min-height:56px;font-size:11px;color:#617487;}
 .cp-dashboard-shell .cp-mobile-nav a.active{background:#dff7ef;color:#087e70;}
 .cp-dashboard-shell .cp-mobile-nav a.cp-create{min-height:72px;background:linear-gradient(145deg,#123b52,#0b5369);border-color:#eef5f8;box-shadow:0 10px 22px rgba(18,59,82,.3);}
 .cp-dashboard-shell table{font-size:.88rem;border-radius:16px!important;}
 .cp-dashboard-shell .grid{gap:1rem!important;}
}
</style>

@php
    $user = auth()->user();

    $reviewCount = $user->orders()
        ->where('status', \App\Models\Order::REVIEW)
        ->count();

    $sections = [
        'Payments' => [
            ['dashboard', 'Dashboard', 'home', 'dashboard'],
            ['orders.index', 'Orders', 'receipt', 'orders.*'],
            ['accounts.index', 'UPI Accounts', 'qr', 'accounts.*'],
        ],
        'Developers' => [
            ['settings', 'API & Webhooks', 'key', 'settings*'],
            ['docs', 'API Docs', 'book', 'docs'],
        ],
    ];

    if (! $user->isAdmin()) {
        $sections['Payments'][] = ['mobile-app.index', 'Mobile App', 'phone', 'mobile-app.*'];
        $sections['Account'] = [
            ['subscription.plans', 'Plans & Billing', 'receipt', 'subscription.*'],
        ];
    }

    if ($user->isAdmin()) {
        $sections['Admin'] = [
            ['admin.merchants', 'Merchants', 'users', 'admin.merchants*'],
            ['admin.orders', 'All Orders', 'chart', 'admin.orders'],
            ['admin.transactions.index', 'Transaction Debugger', 'search', 'admin.transactions.*'],
        ];
    }
@endphp

<div
    class="min-h-screen cizpay-app-shell cp-dashboard-shell"
    style="
        background-color: #f8faff;
        background-image:
            radial-gradient(
                ellipse at 0% 0%,
                rgba(124, 103, 220, .035),
                transparent 36%
            ),
            radial-gradient(
                ellipse at 100% 15%,
                rgba(80, 145, 220, .035),
                transparent 34%
            ),
            linear-gradient(
                180deg,
                #ffffff 0%,
                #f8faff 55%,
                #f6f8fc 100%
            );
        background-attachment: fixed;
    "
>
    {{-- MOBILE TOP HEADER --}}
    <div
        class="lg:hidden sticky top-0 z-50 flex items-center justify-between px-4 h-14 cizpay-mobile-header"
        style="
            position: sticky;
            top: 0;
            z-index: 50;

            background: #ffffff !important;
            background-color: #ffffff !important;

            opacity: 1 !important;

            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;

            border: 0 !important;
            border-bottom: 0 !important;
            outline: 0 !important;

            box-shadow: 0 3px 12px rgba(30, 41, 59, .045);

            isolation: isolate;
            transform: translateZ(0);
        "
    >
        <a href="{{ route('dashboard') }}" class="relative z-10">
            <x-logo />
        </a>

        <button
            type="button"
            data-sidebar-toggle
            class="btn btn-ghost p-2 relative z-10"
            aria-label="Open menu"
        >
            <x-icon name="menu" class="w-6 h-6" />
        </button>
    </div>

    {{-- MOBILE SIDEBAR BACKDROP --}}
    <div
        id="backdrop"
        data-sidebar-close
        class="hidden lg:hidden fixed inset-0 z-40 bg-slate-900/40"
    ></div>

    {{-- SIDEBAR --}}
    <aside
        id="sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:translate-x-0 transition-transform bg-white border-r border-slate-200/70 flex flex-col shadow-sm"
    >
        <div class="h-16 flex items-center px-5 border-b border-slate-100">
            <a href="{{ route('dashboard') }}">
                <x-logo />
            </a>
        </div>

        <div class="px-3 pt-4">
            <a href="{{ route('orders.create') }}" class="btn btn-primary w-full">
                <x-icon name="plus" class="w-4 h-4" />
                New payment link
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
            @foreach ($sections as $heading => $items)
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        {{ $heading }}
                    </div>

                    <div class="space-y-0.5">
                        @foreach ($items as [$route, $label, $icon, $pattern])
                            @php
                                $active = request()->routeIs($pattern);
                            @endphp

                            <a
                                href="{{ route($route) }}"
                                @class([
                                    'group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                                    'bg-brand-50 text-brand-700' => $active,
                                    'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $active,
                                ])
                            >
                                <x-icon
                                    :name="$icon"
                                    @class([
                                        'w-5 h-5',
                                        'text-brand-600' => $active,
                                        'text-slate-400 group-hover:text-slate-600' => ! $active,
                                    ])
                                />

                                <span class="flex-1">{{ $label }}</span>

                                @if ($route === 'orders.index' && $reviewCount)
                                    <span
                                        class="rounded-full bg-sky-500 px-1.5 text-[11px] font-semibold text-white tabular-nums"
                                        title="Payments waiting for your review"
                                    >
                                        {{ $reviewCount }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- USER PROFILE --}}
        <div class="border-t border-slate-100 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <x-avatar :name="$user->displayName()" />

                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold text-slate-900 truncate">
                        {{ $user->displayName() }}
                    </div>

                    <div class="text-xs text-slate-500 truncate">
                        {{ $user->email }}
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        class="p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                        title="Log out"
                        aria-label="Log out"
                    >
                        <x-icon name="logout" class="w-5 h-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>


    <nav class="cp-mobile-nav" aria-label="Quick navigation">
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])><x-icon name="home" /><span>Home</span></a>
        <a href="{{ route('orders.index') }}" @class(['active' => request()->routeIs('orders.*')])><x-icon name="receipt" /><span>Orders</span></a>
        <a href="{{ route('orders.create') }}" class="cp-create"><x-icon name="plus" /><span>Create</span></a>
        <a href="{{ route('accounts.index') }}" @class(['active' => request()->routeIs('accounts.*')])><x-icon name="qr" /><span>UPI</span></a>
        <a href="{{ route('settings') }}" @class(['active' => request()->routeIs('settings*')])><x-icon name="key" /><span>Settings</span></a>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="lg:pl-64 min-h-screen cizpay-main-wrap">
        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-6 lg:py-10">

            {{-- PAGE HEADING --}}
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div class="min-w-0">
                    @hasSection('back')
                        <a
                            href="@yield('back')"
                            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-800 mb-2"
                        >
                            <x-icon name="arrow-left" class="w-4 h-4" />
                            Back
                        </a>
                    @endif

                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 truncate">
                        @yield('title')
                    </h1>

                    @hasSection('subtitle')
                        <p class="mt-1 text-sm text-slate-500">
                            @yield('subtitle')
                        </p>
                    @endif
                </div>

                <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                    @yield('actions')
                </div>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('status'))
                <div class="mb-6 flex items-start gap-3 rounded-xl bg-emerald-50 ring-1 ring-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    <x-icon name="check-circle" class="w-5 h-5 text-emerald-600" />

                    <div>{{ session('status') }}</div>
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-3 text-sm">
                    <x-icon name="alert" class="w-5 h-5 text-red-600" />

                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- PAGE CONTENT --}}
            @yield('content')

        </main>
    </div>
    <nav class="cizpay-bottom-nav" style="display:none" aria-label="Quick navigation">
        @foreach ([
            ['dashboard','Home','home','dashboard'],
            ['orders.index','Orders','receipt','orders.index'],
            ['orders.create','Create','plus','orders.create'],
            ['accounts.index','UPI','qr','accounts.*'],
            ['settings','Settings','key','settings*']
        ] as [$quickRoute,$quickLabel,$quickIcon,$quickPattern])
            <a href="{{ route($quickRoute) }}" @class(['cizpay-nav-create' => $quickRoute === 'orders.create']) aria-current="{{ request()->routeIs($quickPattern) ? 'page' : 'false' }}">
                <x-icon :name="$quickIcon" />
                <span>{{ $quickLabel }}</span>
            </a>
        @endforeach
    </nav>
</div>
@endsection
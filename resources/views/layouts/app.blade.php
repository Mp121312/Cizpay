@extends('layouts.base')

@section('body')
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
    class="min-h-screen cizpay-app-shell"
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
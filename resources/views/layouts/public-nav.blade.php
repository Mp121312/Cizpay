
<style nonce="{{ $csp_nonce }}">
    /* CizPay sticky header */
    #site-header {
        position: sticky !important;
        position: -webkit-sticky !important;
        top: 0 !important;
        z-index: 9999 !important;
        width: 100%;
        background: #ffffff !important;
        background-color: #ffffff !important;
        opacity: 1 !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        isolation: isolate;
        border-bottom: 1px solid #e8edf5;
    }

    #site-header,
    #site-header * {
        box-sizing: border-box;
    }

    #site-header .site-header-inner {
        width: 100%;
        max-width: 1152px;
        min-width: 0;
        height: 70px;
        margin: 0 auto;
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff !important;
    }

    /* Logo */
    #site-header .public-brand {
        display: inline-flex;
        align-items: center;
        flex: 0 1 auto;
        min-width: 0;
        max-width: 100%;
        text-decoration: none;
        overflow: visible;
    }

    #site-header .public-brand > span {
        display: inline-flex;
        align-items: center;
        gap: 8px !important;
        min-width: 0;
        max-width: 100%;
        flex-shrink: 0;
    }

    #site-header .public-brand svg {
        width: 44px !important;
        height: 44px !important;
        min-width: 44px !important;
        max-width: 44px !important;
        flex: 0 0 44px !important;
    }

    #site-header .public-brand > span > span {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        overflow: visible !important;
    }

    #site-header .public-brand > span > span > span:first-child {
        font-size: 23px !important;
        line-height: 1.15 !important;
        font-weight: 800;
        white-space: nowrap !important;
    }

    #site-header .public-brand > span > span > span:last-child {
        display: block !important;
        width: max-content !important;
        max-width: none !important;
        margin-top: 3px !important;
        font-size: 8px !important;
        line-height: 1.3 !important;
        letter-spacing: 0.025em !important;
        white-space: nowrap !important;
        overflow: visible !important;
        text-overflow: clip !important;
    }

    /* Desktop links */
    #site-header .public-nav-links {
        display: none;
        align-items: center;
        justify-content: center;
        gap: 24px;
        flex: 1 1 auto;
        min-width: 0;
        white-space: nowrap;
    }

    #site-header .public-nav-links a {
        color: #475569;
        transition: color 0.2s ease;
    }

    #site-header .public-nav-links a:hover {
        color: #2563eb;
    }

    /* Action buttons */
    #site-header .public-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-left: auto;
    }

    #site-header .site-cta {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        gap: 8px;
        min-width: max-content;
        width: auto !important;
        padding: 11px 14px !important;
        border: 1px solid #2563eb !important;
        border-radius: 12px !important;
        background: #2563eb !important;
        background-image: none !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.18);
        text-decoration: none;
        transition: background 0.2s ease, box-shadow 0.2s ease;
    }

    #site-header .site-cta:hover {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        box-shadow: 0 5px 15px rgba(37, 99, 235, 0.25);
    }

    #site-header .site-cta svg {
        width: 17px !important;
        height: 17px !important;
        flex: 0 0 17px;
    }

    #site-header .site-login {
        white-space: nowrap;
        flex: 0 0 auto;
    }

    /* Desktop */
    @media (min-width: 768px) {
        #site-header .site-header-inner {
            height: 76px;
            padding: 0 24px;
            gap: 24px;
        }

        #site-header .public-brand svg {
            width: 50px !important;
            height: 50px !important;
            min-width: 50px !important;
            max-width: 50px !important;
            flex-basis: 50px !important;
        }

        #site-header .public-brand > span > span > span:first-child {
            font-size: 27px !important;
        }

        #site-header .public-brand > span > span > span:last-child {
            font-size: 9px !important;
        }

        #site-header .public-nav-links {
            display: flex;
        }

        #site-header .site-cta {
            padding: 12px 18px !important;
            font-size: 14px !important;
        }
    }

    /* Small mobile screens */
    @media (max-width: 390px) {
        #site-header .site-header-inner {
            height: 68px;
            padding-left: 12px;
            padding-right: 12px;
            gap: 7px;
        }

        #site-header .public-brand > span {
            gap: 6px !important;
        }

        #site-header .public-brand svg {
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            max-width: 40px !important;
            flex-basis: 40px !important;
        }

        #site-header .public-brand > span > span > span:first-child {
            font-size: 22px !important;
        }

        #site-header .public-brand > span > span > span:last-child {
            font-size: 7px !important;
        }

        #site-header .site-cta {
            padding: 10px 11px !important;
            font-size: 12px !important;
            gap: 5px;
            border-radius: 10px !important;
        }

        #site-header .site-cta svg {
            width: 15px !important;
            height: 15px !important;
            flex-basis: 15px;
        }
    }
</style>

<header
    class="sticky top-0 z-30 bg-white border-b border-slate-200 transition-shadow"
    id="site-header"
>
    <div class="site-header-inner">

        {{-- CizPay Logo --}}
        <a
            href="{{ route('home') }}"
            class="public-brand"
            aria-label="CizPay Home"
        >
            <x-logo />
        </a>

        {{-- Desktop Navigation --}}
        <nav class="public-nav-links text-sm font-medium">

            <a href="{{ route('home') }}#features">
                Features
            </a>

            <a href="{{ route('home') }}#how">
                How it works
            </a>

            <a href="{{ route('home') }}#pricing">
                Pricing
            </a>

            <a href="{{ route('docs') }}">
                Developers
            </a>

        </nav>

        {{-- Header Actions --}}
        <div class="public-actions">

            @auth

                <a
                    href="{{ route('dashboard') }}"
                    class="btn btn-primary site-cta"
                >
                    <span>Dashboard</span>
                    <x-icon name="arrow-right" />
                </a>

            @else

                <a
                    href="{{ route('login') }}"
                    class="btn btn-ghost site-login hidden sm:inline-flex"
                >
                    Log in
                </a>

                @if (config('auth.allow_registration', false))

                    <a
                        href="{{ route('register') }}"
                        class="btn btn-primary site-cta"
                    >
                        <span>Get started</span>
                        <x-icon name="arrow-right" />
                    </a>

                @endif

            @endauth

        </div>

    </div>
</header>

<script nonce="{{ $csp_nonce }}">
    (() => {
        const hdr = document.getElementById('site-header');

        if (!hdr) return;

        const updateHeader = () => {
            hdr.classList.toggle(
                'shadow-sm',
                window.scrollY > 10
            );
        };

        window.addEventListener('scroll', updateHeader, {
            passive: true
        });

        updateHeader();
    })();
</script>

<style>
/* CIZPAY_LOGO_SIZE_TUNE_V1 */
#site-header .public-brand svg {
    width: 46px !important;
    height: 46px !important;
    min-width: 46px !important;
    max-width: 46px !important;
    flex: 0 0 46px !important;
}
#site-header .public-brand > span > span > span:first-child {
    font-size: 24px !important;
}
@media (max-width: 390px) {
    #site-header .public-brand svg {
        width: 42px !important;
        height: 42px !important;
        min-width: 42px !important;
        max-width: 42px !important;
        flex-basis: 42px !important;
    }
    #site-header .public-brand > span > span > span:first-child {
        font-size: 23px !important;
    }
}
</style>

<style>
/* CIZPAY_CTA_BALANCE_V2 */
#site-header .site-cta {
    min-height: 38px !important;
    padding: 0 12px !important;
    border-radius: 11px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    gap: 6px !important;
    background: linear-gradient(110deg,#4338CA,#2563EB) !important;
    border: 1px solid transparent !important;
    box-shadow: 0 3px 9px rgba(67,56,202,.18) !important;
}

#site-header .site-cta svg {
    width: 15px !important;
    height: 15px !important;
    flex: 0 0 15px !important;
}

@media (min-width:768px) {
    #site-header .site-cta {
        min-height: 42px !important;
        padding: 0 16px !important;
        font-size: 13px !important;
    }
}
</style>

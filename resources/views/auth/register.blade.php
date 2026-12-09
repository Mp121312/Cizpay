<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f3f7fc">
    <title>Create Account | CizPay</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #1769e8;
            --blue-dark: #164fce;
            --green: #16a765;
            --ink: #14213d;
            --muted: #78849a;
            --line: #dfe6f0;
        }

        * { box-sizing: border-box; }
        html { min-height: 100%; }
        body {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(ellipse at 0 0, rgba(37,117,244,.10), transparent 35%),
                radial-gradient(ellipse at 100% 100%, rgba(22,167,101,.09), transparent 34%),
                #f3f7fc;
            -webkit-font-smoothing: antialiased;
        }

        input, button { font: inherit; }
        a, button { -webkit-tap-highlight-color: transparent; }

        .page {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(10px, env(safe-area-inset-top)) 12px max(10px, env(safe-area-inset-bottom));
        }

        .signup-card {
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: 448px;
            margin: auto 0;
            padding: 20px 23px 14px;
            overflow: hidden;
            border: 1px solid rgba(224,232,243,.98);
            border-radius: 24px;
            background: rgba(255,255,255,.985);
            box-shadow: 0 20px 52px rgba(31,67,126,.105), 0 3px 10px rgba(31,67,126,.035);
            animation: card-in .32s ease both;
        }

        .signup-card::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: 0 0 auto;
            height: 4px;
            background: linear-gradient(90deg,#1769e8 0%,#159be8 48%,#16a765 100%);
        }
        .signup-card::after {
            content: "";
            position: absolute;
            z-index: -1;
            top: -62px;
            right: -72px;
            width: 145px;
            height: 145px;
            border-radius: 50%;
            background: radial-gradient(circle,rgba(22,167,101,.07),transparent 68%);
            pointer-events: none;
        }

        @keyframes card-in {
            from { opacity: 0; transform: translateY(7px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand {
            width: fit-content;
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            gap: 9px;
            color: inherit;
            text-decoration: none;
        }
        .brand-mark { display: block; width: 42px; height: 42px; flex: 0 0 42px; }
        .brand-copy { display: flex; flex-direction: column; gap: 2px; }
        .brand-name {
            display: block;
            font-size: 24px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -.85px;
            white-space: nowrap;
        }
        .brand-name .ciz { color: #14213d; }
        .brand-name .pay { color: var(--green); }
        .brand-tagline { color: #758197; font-size: 10px; line-height: 1.2; font-weight: 600; }

        .intro { margin: 0 0 13px; text-align: center; }
        .heading {
            margin: 0;
            color: #14213d;
            font-size: 27px;
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -.95px;
        }
        .subheading { margin: 4px 0 0; color: var(--muted); font-size: 12px; line-height: 1.4; }

        .alert {
            margin: 0 0 9px;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.4;
        }
        .alert-success { color: #08784e; background: #edfaf3; border: 1px solid #ccefdc; }
        .alert-error { color: #b52e46; background: #fff1f3; border: 1px solid #f8d4dc; }

        .register-form { display: flex; flex-direction: column; gap: 8px; }
        .field { min-width: 0; }
        .field-label {
            display: block;
            margin: 0 0 4px 2px;
            color: #344057;
            font-size: 11.5px;
            line-height: 1.2;
            font-weight: 750;
        }
        .input-wrap { position: relative; }
        .field-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            width: 17px;
            height: 17px;
            transform: translateY(-50%);
            color: #8996aa;
            pointer-events: none;
        }
        .field-input {
            display: block;
            width: 100%;
            height: 43px;
            padding: 0 41px;
            border: 1px solid var(--line);
            border-radius: 11px;
            outline: none;
            background: #f9fbfd;
            color: #17233d;
            font-size: 12.5px;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .field-input::placeholder { color: #9aa5b4; opacity: 1; }
        .field-input:hover { border-color: #c7d5e9; }
        .field-input:focus {
            border-color: #4384ed;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37,105,232,.10);
        }
        .field-input.invalid { border-color: #df8795; background: #fffafa; }
        .field-error { display: block; margin: 4px 2px 0; color: #c53c50; font-size: 10px; line-height: 1.35; }

        .password-input { padding-right: 44px; }
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 5px;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            transform: translateY(-50%);
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #8290a4;
            cursor: pointer;
        }
        .password-toggle:hover { color: var(--blue); background: #f0f6ff; }
        .password-toggle:focus-visible { outline: 2px solid #4384ed; outline-offset: 1px; }
        .password-toggle svg { width: 18px; height: 18px; }
        .password-hint { margin: 3px 2px 0; color: #8994a6; font-size: 9.5px; line-height: 1.25; }

        .payment-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 2px;
            padding: 8px 10px;
            border: 1px solid #d7f0e2;
            border-radius: 11px;
            background: linear-gradient(110deg,#effbf4,#f7fcf8);
            color: #657487;
            font-size: 10px;
            line-height: 1.38;
        }
        .payment-note svg { width: 18px; height: 18px; flex: 0 0 18px; color: #159b5c; }
        .payment-note strong { color: #16834f; font-weight: 800; }

        .submit-button {
            width: 100%;
            min-height: 46px;
            margin-top: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 11px;
            color: #fff;
            background: linear-gradient(105deg,#1685f4,#1760e8 58%,#174fda);
            box-shadow: 0 8px 17px rgba(28,99,224,.19);
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .submit-button:hover { box-shadow: 0 10px 21px rgba(28,99,224,.24); }
        .submit-button:active { transform: scale(.99); }
        .submit-button:focus-visible { outline: 3px solid rgba(37,105,232,.25); outline-offset: 3px; }
        .submit-button svg { width: 17px; height: 17px; }

        .login-line { margin: 10px 0 0; color: #778398; text-align: center; font-size: 11px; line-height: 1.4; }
        .login-line a { margin-left: 3px; color: #1762dc; font-weight: 800; text-decoration: none; }
        .login-line a:hover { text-decoration: underline; }

        .footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 11px;
            padding-top: 9px;
            border-top: 1px solid #edf0f5;
            color: #9aa3b1;
            font-size: 9px;
        }
        .secure { display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
        .secure svg { width: 12px; height: 12px; color: #75849b; }

        @media (max-width: 390px) {
            .page { padding-left: 10px; padding-right: 10px; }
            .signup-card { padding: 17px 17px 12px; border-radius: 20px; }
            .brand { margin-bottom: 7px; }
            .brand-mark { width: 39px; height: 39px; flex-basis: 39px; }
            .brand-name { font-size: 22px; }
            .heading { font-size: 25px; }
            .intro { margin-bottom: 11px; }
            .register-form { gap: 7px; }
            .field-input { height: 41px; }
            .payment-note { padding: 7px 9px; font-size: 9.5px; }
            .submit-button { min-height: 44px; }
        }

        @media (max-height: 720px) and (max-width: 600px) {
            .page {
                align-items: flex-start;
                padding-top: max(6px, env(safe-area-inset-top));
                padding-bottom: max(6px, env(safe-area-inset-bottom));
            }
            .signup-card { margin: auto 0; padding-top: 14px; padding-bottom: 10px; }
            .brand { margin-bottom: 6px; }
            .brand-mark { width: 34px; height: 34px; flex-basis: 34px; }
            .brand-name { font-size: 20px; }
            .brand-tagline { font-size: 9px; }
            .intro { margin-bottom: 8px; }
            .heading { font-size: 23px; }
            .subheading { margin-top: 3px; font-size: 10px; }
            .register-form { gap: 6px; }
            .field-label { margin-bottom: 3px; font-size: 10px; }
            .field-input { height: 36px; border-radius: 9px; font-size: 11px; }
            .field-icon { width: 15px; height: 15px; }
            .password-toggle { width: 30px; height: 30px; }
            .password-hint { font-size: 8.5px; }
            .payment-note { padding: 6px 8px; font-size: 8.8px; }
            .submit-button { min-height: 39px; font-size: 11.5px; }
            .login-line { margin-top: 7px; font-size: 9.5px; }
            .footer { margin-top: 7px; padding-top: 6px; font-size: 8px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
<style>@media(max-width:767px){.heading{font-size:29px!important}.subheading{font-size:14px!important;line-height:1.55!important}.field-label,.login-line{font-size:13px!important}.field-input{font-size:16px!important;min-height:49px!important}.submit-button{font-size:15px!important;min-height:50px!important}.password-hint,.payment-note,.field-error,.footer,.alert{font-size:12px!important;line-height:1.5!important}} </style><style>@media(max-width:767px){.page{background:linear-gradient(150deg,#ecf7f5,#edf3f8)!important}.signup-card{border-radius:24px!important;border:1px solid #dce8ef!important;box-shadow:0 10px 28px #17395714!important}.heading{color:#103650!important}.submit-button{background:linear-gradient(135deg,#103650,#087e72)!important;box-shadow:0 7px 16px #10365025!important;border-radius:14px!important}.field-input{border-radius:13px!important;background:#f7fbfc!important}.payment-note{background:#e6f5ef!important;color:#145a49!important}.login-line a{color:#08715e!important}}</style></head>
<body>
<div class="page">
    <main class="signup-card">
        <a href="{{ route('home') }}" class="brand" aria-label="CizPay home">
            <svg class="brand-mark" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="CizPay">
                <path d="M53 15A27 27 0 1 0 53 57" stroke="#1264F3" stroke-width="9" stroke-linecap="round"/>
                <path d="M17 24A26 26 0 0 1 39 9" stroke="#13BDF2" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M8 53Q22 66 40 55" stroke="#18C957" stroke-width="3" stroke-linecap="round"/>
                <path d="M31 30 62 20 47 51 40 38Z" fill="#16C653"/>
                <path d="M40 38 62 20" stroke="#B9FFD0" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="brand-copy">
                <span class="brand-name"><span class="ciz">Ciz</span><span class="pay">Pay</span></span>
                <span class="brand-tagline">UPI Payment Gateway</span>
            </span>
        </a>

        <div class="intro">
            <h1 class="heading">Create Account</h1>
            <p class="subheading">Get started in minutes.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="register-form" id="register-form">
            @csrf

            <div class="field">
                <label for="name" class="field-label">Full name</label>
                <div class="input-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="150" autocomplete="name" placeholder="Your full name" class="field-input {{ $errors->has('name') ? 'invalid' : '' }}">
                </div>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="business_name" class="field-label">Business name</label>
                <div class="input-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 21v-4h4v4"/>
                    </svg>
                    <input id="business_name" name="business_name" type="text" value="{{ old('business_name') }}" required maxlength="190" autocomplete="organization" placeholder="Your business / company name" class="field-input {{ $errors->has('business_name') ? 'invalid' : '' }}">
                </div>
                @error('business_name') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="email" class="field-label">Email address</label>
                <div class="input-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/>
                    </svg>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" placeholder="you@business.com" class="field-input {{ $errors->has('email') ? 'invalid' : '' }}">
                </div>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="phone" class="field-label">Mobile number</label>
                <div class="input-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M6.6 3h3l2 5-2.5 1.7a15 15 0 0 0 5.2 5.2L16 12.5l5 2v3c0 1.1-.9 2-2 2C10 19.5 4.5 14 4.5 5c0-1.1.9-2 2.1-2Z"/>
                    </svg>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel" placeholder="Enter mobile number" class="field-input {{ $errors->has('phone') ? 'invalid' : '' }}">
                </div>
                @error('phone') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password" class="field-label">Password</label>
                <div class="input-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                    <input id="password" name="password" type="password" required minlength="6" autocomplete="new-password" placeholder="Minimum 6 characters" class="field-input password-input {{ $errors->has('password') ? 'invalid' : '' }}">
                    <button type="button" class="password-toggle" data-toggle-password="password" aria-label="Show password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div class="password-hint">Minimum 6 characters</div>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <div class="input-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" autocomplete="new-password" placeholder="Enter your password again" class="field-input password-input {{ $errors->has('password') ? 'invalid' : '' }}">
                    <button type="button" class="password-toggle" data-toggle-password="password_confirmation" aria-label="Show confirm password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                @error('password')
                    @if (str_contains(strtolower($message), 'confirmation') || str_contains(strtolower($message), 'match'))
                        <span class="field-error">{{ $message }}</span>
                    @endif
                @enderror
            </div>

            <div class="payment-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M8 15h4"/>
                </svg>
                <span><strong>Your payments stay yours.</strong> Payments go directly to your UPI account.</span>
            </div>

            <button type="submit" class="submit-button" id="submit-button">
                <span>Create my account</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
        </form>

        <p class="login-line">Already have an account? <a href="{{ route('login') }}">Log in</a></p>

        <footer class="footer">
            <span>© {{ date('Y') }} CizPay</span>
            <span class="secure">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                Secure registration
            </span>
        </footer>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.innerHTML = show
                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.5 15.5 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/></svg>'
                : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
        });
    });

    const form = document.getElementById('register-form');
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');

    if (form && password && confirmation) {
        form.addEventListener('submit', function (event) {
            if (password.value !== confirmation.value) {
                event.preventDefault();
                confirmation.setCustomValidity('Passwords do not match.');
                confirmation.reportValidity();
                confirmation.addEventListener('input', function clearPasswordError() {
                    confirmation.setCustomValidity('');
                    confirmation.removeEventListener('input', clearPasswordError);
                });
            } else {
                confirmation.setCustomValidity('');
            }
        });
    }
});
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#edf6ff">
    <title>Login | CizPay</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #1264f3;
            --blue-dark: #164bc7;
            --green: #16a765;
            --navy: #102044;
            --text: #24344f;
            --muted: #718099;
            --border: #e1e9f3;
        }

        * { box-sizing: border-box; }
        html, body { width: 100%; height: 100%; margin: 0; }
        html { overflow: hidden; }
        body {
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: #edf6ff;
            -webkit-font-smoothing: antialiased;
        }
        button, input { font: inherit; }
        a, button { -webkit-tap-highlight-color: transparent; }

        /* Full-screen CizPay background */
        .screen {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            isolation: isolate;
            background:
                radial-gradient(ellipse at 6% 12%, rgba(37, 120, 255, .21), transparent 36%),
                radial-gradient(ellipse at 94% 7%, rgba(45, 211, 157, .23), transparent 32%),
                radial-gradient(ellipse at 80% 100%, rgba(66, 144, 255, .20), transparent 40%),
                linear-gradient(135deg, #f8fcff 0%, #eaf4ff 54%, #eafaf3 100%);
        }
        .screen::before,
        .screen::after {
            content: "";
            position: absolute;
            z-index: -1;
            pointer-events: none;
            border-radius: 50%;
        }
        .screen::before {
            width: min(58vw, 560px);
            aspect-ratio: 1;
            top: -34%;
            right: -18%;
            background: linear-gradient(135deg, rgba(68, 224, 174, .18), rgba(54, 133, 255, .13));
            filter: blur(2px);
        }
        .screen::after {
            width: min(45vw, 440px);
            aspect-ratio: 1;
            left: -21%;
            bottom: -37%;
            background: linear-gradient(135deg, rgba(23, 194, 145, .15), rgba(31, 112, 255, .12));
            filter: blur(4px);
        }

        /* Single viewport composition: hero background above, form card below */
        .layout {
            position: relative;
            z-index: 1;
            width: min(100%, 820px);
            height: 100%;
            margin: 0 auto;
            padding:
                max(12px, env(safe-area-inset-top))
                max(14px, env(safe-area-inset-right))
                max(10px, env(safe-area-inset-bottom))
                max(14px, env(safe-area-inset-left));
            display: grid;
            grid-template-rows: minmax(150px, .58fr) minmax(0, 1.42fr);
            gap: 10px;
        }

        /* Background mockup / brand hero */
        .hero {
            position: relative;
            min-height: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 6px 18px 2px;
            overflow: visible;
            border-radius: 0;
            background: transparent;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            width: fit-content;
            color: var(--navy);
            text-decoration: none;
            flex: 0 0 auto;
        }
        .brand-mark { display: block; width: 47px; height: 47px; flex: 0 0 47px; }
        .brand-copy { display: flex; flex-direction: column; gap: 4px; }
        .brand-name { font-size: 27px; line-height: 1; font-weight: 800; letter-spacing: -1.1px; white-space: nowrap; }
        .brand-tagline { color: #687991; font-size: 10px; font-weight: 600; letter-spacing: .02em; white-space: nowrap; }

        .hero-main {
            min-height: 0;
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(112px, .88fr);
            align-items: center;
            gap: 8px;
            flex: 1 1 auto;
        }
        .hero-copy { min-width: 0; position: relative; z-index: 2; padding: 2px 0 7px; }
        .hero-title {
            max-width: 480px;
            margin: 0;
            color: var(--navy);
            font-size: clamp(25px, 4vw, 38px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -1.35px;
        }
        .hero-title .blue { color: #1264f3; }
        .hero-title .green { color: #16a765; }
        .hero-underline {
            width: min(82%, 255px);
            height: 6px;
            margin: 8px 0 0 4px;
            border-radius: 99px;
            background: linear-gradient(90deg, #16b978, #36c9a2 72%, transparent);
            transform: rotate(-2deg);
        }
        .art-wrap {
            position: relative;
            width: 100%;
            max-width: 230px;
            justify-self: end;
            align-self: center;
        }
        .art-glow {
            position: absolute;
            inset: 12% 4%;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(75, 226, 176, .32), rgba(55, 135, 255, .31));
            filter: blur(24px);
        }
        .payment-art {
            position: relative;
            display: block;
            width: 100%;
            height: auto;
            max-height: 205px;
            filter: drop-shadow(0 13px 16px rgba(37, 92, 158, .13));
        }
        .feature-row {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 2px 0 3px;
        }
        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 32px;
            padding: 6px 11px;
            border: 1px solid rgba(255,255,255,.92);
            border-radius: 999px;
            background: rgba(255,255,255,.82);
            color: #18345d;
            box-shadow: 0 4px 14px rgba(33, 91, 145, .045);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }
        .feature-pill svg { width: 14px; height: 14px; color: var(--blue); flex: 0 0 14px; }

        /* White login details card */
        .login-card {
            position: relative;
            min-height: 0;
            width: 100%;
            max-width: 720px;
            justify-self: center;
            display: flex;
            flex-direction: column;
            padding: clamp(15px, 2.4vh, 24px) clamp(18px, 4vw, 42px) 13px;
            border: 1px solid rgba(255,255,255,.96);
            border-radius: 25px;
            background: rgba(255,255,255,.97);
            box-shadow: 0 20px 55px rgba(36, 105, 180, .12), 0 3px 12px rgba(27, 74, 130, .045);
        }
        .card-content {
            flex: 0 0 auto;
            min-height: 0;
            width: 100%;
            max-width: 560px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 13px;
        }
        .login-intro {
            flex: 0 0 auto;
        }
        .welcome-tag {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 32px;
            margin-bottom: 11px;
            padding: 7px 12px;
            border: 1px solid #dceeff;
            border-radius: 999px;
            background: linear-gradient(100deg, #edf7ff, #effbf7);
            color: #1761c6;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .75px;
        }
        .welcome-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--green); box-shadow: 0 0 0 4px rgba(22,167,101,.10); }
        .heading { margin: 0 0 6px; color: var(--navy); font-size: clamp(25px, 4vh, 34px); line-height: 1.08; font-weight: 800; letter-spacing: -1.15px; }
        .subheading { margin: 0 0 3px; color: var(--muted); font-size: 12px; line-height: 1.45; }
        .alert { padding: 8px 10px; margin-bottom: 9px; border-radius: 9px; font-size: 11px; line-height: 1.4; }
        .alert-success { color: #08784e; background: #eaf9f1; border: 1px solid #c8eed9; }
        .alert-error { color: #b93449; background: #fff0f2; border: 1px solid #ffd9de; }
        .login-form { display: flex; flex-direction: column; gap: 11px; }
        .field-group { min-width: 0; }
        .field-heading { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 6px; }
        .field-label { color: #243752; font-size: 11px; font-weight: 800; }
        .forgot-link { color: var(--blue); font-size: 11px; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .forgot-link:hover { color: var(--blue-dark); text-decoration: underline; }
        .input-wrap { position: relative; width: 100%; }
        .input-icon { position: absolute; top: 50%; left: 13px; width: 18px; height: 18px; transform: translateY(-50%); color: #8290a6; pointer-events: none; }
        .input {
            width: 100%;
            height: 43px;
            padding: 0 43px;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            outline: none;
            background: #fbfdff;
            color: #1c2d4b;
            font-size: 12px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .input::placeholder { color: #9aa6b7; }
        .input:hover { border-color: #b8d5f7; }
        .input:focus { border-color: #2878ed; background: #fff; box-shadow: 0 0 0 3px rgba(37,116,238,.10); }
        .input.invalid { border-color: #e58b98; background: #fffafa; }
        .password-input { padding-right: 45px; }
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
            color: #78889f;
            cursor: pointer;
        }
        .password-toggle:hover { color: var(--blue); background: #edf5ff; }
        .password-toggle svg { width: 19px; height: 19px; }
        .field-error { display: block; margin-top: 4px; color: #c9364d; font-size: 10px; font-weight: 600; line-height: 1.4; }
        .options { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin: 0 0 2px; }
        .remember { display: inline-flex; align-items: center; gap: 7px; color: #45546d; font-size: 10px; font-weight: 700; cursor: pointer; }
        .remember input { appearance: none; position: relative; width: 16px; height: 16px; flex: 0 0 16px; margin: 0; border: 1.5px solid #b7c3d3; border-radius: 4px; background: #fff; cursor: pointer; }
        .remember input:checked { border-color: var(--blue); background: var(--blue); }
        .remember input:checked::after { content: ""; position: absolute; top: 1px; left: 4px; width: 5px; height: 9px; border: solid #fff; border-width: 0 2px 2px 0; transform: rotate(45deg); }
        .secure-label { display: inline-flex; align-items: center; gap: 5px; color: #7e8ba0; font-size: 10px; white-space: nowrap; }
        .secure-label svg { width: 15px; height: 15px; color: #71849e; }
        .login-button {
            width: 100%;
            min-height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 14px;
            border: 0;
            border-radius: 11px;
            color: #fff;
            background: linear-gradient(105deg, #2688f5 0%, #1264f3 58%, #0b55df 100%);
            box-shadow: 0 8px 18px rgba(18,100,243,.19);
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: transform .18s, box-shadow .18s;
        }
        .login-button:hover { transform: translateY(-1px); box-shadow: 0 11px 21px rgba(18,100,243,.25); }
        .login-button:active { transform: scale(.99); }
        .login-button svg { width: 18px; height: 18px; transition: transform .18s; }
        .login-button:hover svg { transform: translateX(3px); }
        .register-line { margin-top: 1px; color: #718099; text-align: center; font-size: 10px; line-height: 1.4; }
        .register-line a { margin-left: 3px; color: var(--blue); font-weight: 800; text-decoration: none; }
        .register-line a:hover { text-decoration: underline; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-top: 16px; flex: 0 0 auto; padding-top: 11px; border-top: 1px solid #edf1f6; color: #8794a8; font-size: 9px; }
        .footer-lock { display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
        .footer-lock svg { width: 13px; height: 13px; color: #71849e; }

        /* Wider screens: keep the same background-plus-card composition */
        @media (min-width: 760px) {
            .layout { width: min(100%, 920px); padding: 22px 28px; grid-template-rows: minmax(205px, .72fr) minmax(0, 1.28fr); gap: 14px; }
            .hero { padding: 8px 35px 4px; background: transparent; border-radius: 0; }
            .brand-mark { width: 54px; height: 54px; flex-basis: 54px; }
            .brand-name { font-size: 31px; }
            .brand-tagline { font-size: 11px; }
            .hero-title { font-size: clamp(36px, 4.2vw, 48px); }
            .art-wrap { max-width: 255px; }
            .payment-art { max-height: 235px; }
            .feature-pill { min-height: 36px; padding: 7px 14px; font-size: 11px; }
            .login-card { padding: 23px 48px 16px; }
            .heading { font-size: 35px; }
            .subheading { font-size: 13px; margin-bottom: 18px; }
            .login-form { gap: 13px; }
            .input { height: 47px; font-size: 13px; }
            .login-button { min-height: 50px; font-size: 14px; }
            .register-line { font-size: 11px; margin-top: 14px; }
            .card-footer { font-size: 10px; margin-top: 14px; padding-top: 12px; }
        }

        /* Short mobile viewports: compress spacing without page scrolling */
        @media (max-width: 759px) {
            .layout { grid-template-rows: minmax(142px, 190px) auto; align-content: center; gap: 9px; }
            .hero { padding: 2px 13px 1px; border-radius: 0; background: transparent; overflow: visible; }
            .hero-main { grid-template-columns: minmax(0, 1.2fr) minmax(92px, .8fr); gap: 2px; }
            .hero-title { font-size: clamp(21px, 5.8vw, 29px); letter-spacing: -1px; }
            .art-wrap { max-width: 145px; }
            .payment-art { max-height: 128px; }
            .feature-pill { min-height: 29px; padding: 5px 9px; gap: 5px; font-size: 9px; }
            .feature-pill svg { width: 12px; height: 12px; flex-basis: 12px; }
            .login-card { height: auto; align-self: stretch; padding: 18px clamp(16px, 4.5vw, 25px) 14px; }
            .card-content { flex: 0 0 auto; justify-content: flex-start; gap: 13px; }
            .heading { font-size: clamp(26px, 3.6vh, 32px); }
            .subheading { font-size: 13px; line-height: 1.5; margin-bottom: 3px; }
            .login-form { gap: 11px; }
            .field-heading { margin-bottom: 7px; }
            .field-label, .forgot-link { font-size: 12px; }
            .input { height: 48px; font-size: 13px; }
            .input-icon { width: 19px; height: 19px; }
            .options { margin-top: 1px; }
            .remember, .secure-label { font-size: 10px; }
            .login-button { min-height: 50px; font-size: 13px; }
            .register-line { margin-top: 0; font-size: 11px; }
            .card-footer { margin-top: 16px; padding-top: 11px; font-size: 9px; }
        }

        @media (max-width: 759px) and (max-height: 760px) {
            .layout { grid-template-rows: minmax(132px, 168px) auto; align-content: center; gap: 7px; padding-top: max(7px, env(safe-area-inset-top)); padding-bottom: max(7px, env(safe-area-inset-bottom)); }
            .hero { padding: 2px 13px 1px; border-radius: 0; background: transparent; overflow: visible; }
            .brand-mark { width: 39px; height: 39px; flex-basis: 39px; }
            .brand-name { font-size: 23px; }
            .brand-tagline { font-size: 9px; }
            .hero-main { grid-template-columns: minmax(0, 1.2fr) minmax(92px, .8fr); gap: 2px; }
            .hero-title { font-size: clamp(21px, 6.1vw, 29px); letter-spacing: -1px; }
            .hero-underline { height: 4px; margin-top: 5px; }
            .art-wrap { max-width: 155px; }
            .payment-art { max-height: 140px; }
            .feature-row { gap: 5px; }
            .feature-pill { min-height: 27px; padding: 4px 8px; gap: 5px; font-size: 9px; }
            .feature-pill svg { width: 12px; height: 12px; flex-basis: 12px; }
            .login-card { height: auto; padding: 13px 16px 10px; border-radius: 20px; }
            .card-content { flex: 0 0 auto; justify-content: flex-start; gap: 9px; }
            .welcome-tag { min-height: 27px; margin-bottom: 7px; padding: 5px 9px; font-size: 9px; }
            .heading { font-size: 24px; margin-bottom: 4px; }
            .subheading { font-size: 11px; margin-bottom: 2px; }
            .login-form { gap: 8px; }
            .field-heading { margin-bottom: 4px; }
            .field-label, .forgot-link { font-size: 10px; }
            .input { height: 38px; border-radius: 9px; font-size: 11px; padding-left: 38px; }
            .input-icon { left: 11px; width: 16px; height: 16px; }
            .password-toggle { width: 31px; height: 31px; }
            .password-toggle svg { width: 17px; height: 17px; }
            .options { margin-top: 0; }
            .remember, .secure-label { font-size: 9px; }
            .remember input { width: 15px; height: 15px; flex-basis: 15px; }
            .login-button { min-height: 40px; border-radius: 9px; font-size: 11px; }
            .login-button svg { width: 16px; height: 16px; }
            .register-line { margin-top: 0; font-size: 9px; }
            .card-footer { margin-top: 12px; padding-top: 8px; font-size: 8px; }
            .footer-lock svg { width: 11px; height: 11px; }
            .alert { margin-bottom: 7px; padding: 6px 8px; font-size: 10px; }
        }

        @media (max-width: 370px) {
            .layout { padding-left: 9px; padding-right: 9px; }
            .hero { padding-left: 9px; padding-right: 9px; background: transparent; }
            .brand { gap: 8px; }
            .brand-mark { width: 35px; height: 35px; flex-basis: 35px; }
            .brand-name { font-size: 21px; }
            .brand-tagline { font-size: 8px; }
            .hero-title { font-size: 21px; }
            .art-wrap { max-width: 130px; }
            .feature-pill { font-size: 8px; padding: 4px 7px; }
            .login-card { padding-left: 13px; padding-right: 13px; }
            .heading { font-size: 22px; }
        }

        /* On tiny landscape/short screens the card itself can scroll; the page stays fixed. */
        @media (max-height: 620px) {
            .layout { grid-template-rows: 118px minmax(0, 1fr); gap: 6px; padding-top: 6px; padding-bottom: 6px; align-content: stretch; }
            .hero { padding: 1px 12px 0; border-radius: 0; background: transparent; overflow: visible; }
            .hero-title { font-size: 21px; }
            .art-wrap { max-width: 112px; }
            .payment-art { max-height: 105px; }
            .feature-pill { min-height: 23px; padding: 3px 6px; font-size: 8px; }
            .login-card { overflow-y: auto; overscroll-behavior: contain; scrollbar-width: thin; }
            .card-content { flex: 0 0 auto; margin: 0 auto; display: block; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }


        /* CIZPAY_LOGIN_CARD_REFINEMENT_V2
           Refined login card: clearer hierarchy, softer field surfaces and stronger CTA. */
        .login-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 27px;
            background: linear-gradient(180deg, #ffffff 0%, #ffffff 78%, #fbfdff 100%);
            box-shadow:
                0 24px 62px rgba(30, 91, 160, .14),
                0 5px 18px rgba(24, 72, 132, .055);
        }
        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 28px;
            right: 28px;
            height: 3px;
            border-radius: 0 0 8px 8px;
            background: linear-gradient(90deg, #16b978 0%, #28a9ed 48%, #2563eb 100%);
        }
        .card-content {
            gap: 12px;
        }
        .login-intro {
            padding: 2px 0 10px;
            border-bottom: 1px solid #edf3f9;
        }
        .welcome-tag {
            min-height: 33px;
            margin-bottom: 10px;
            padding: 7px 13px;
            border: 1px solid #dceeff;
            background: linear-gradient(105deg, #eef7ff 0%, #f0fbf7 100%);
            box-shadow: 0 2px 7px rgba(33, 110, 180, .035);
            letter-spacing: .8px;
        }
        .heading {
            margin-bottom: 7px;
            color: #102044;
            letter-spacing: -1.25px;
        }
        .subheading {
            max-width: 520px;
            color: #718099;
            line-height: 1.55;
        }
        .login-form {
            gap: 12px;
        }
        .field-heading {
            margin-bottom: 7px;
        }
        .field-label {
            color: #263a58;
            font-size: 12px;
            letter-spacing: .005em;
        }
        .input {
            height: 47px;
            border: 1px solid #dfe8f2;
            border-radius: 13px;
            background: #f8fbff;
            box-shadow: inset 0 1px 2px rgba(18, 54, 92, .025);
            color: #1b3153;
            font-size: 13px;
        }
        .input:focus {
            border-color: #2b7dec;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 116, 238, .105);
        }
        .input-icon {
            color: #7c8da5;
        }
        .password-toggle {
            width: 36px;
            height: 36px;
            right: 6px;
            border-radius: 10px;
        }
        .options {
            margin: 1px 0 0;
            padding: 9px 11px;
            border: 1px solid #e9f0f7;
            border-radius: 12px;
            background: #f7faff;
        }
        .remember,
        .secure-label {
            font-size: 10px;
        }
        .login-button {
            min-height: 49px;
            border-radius: 13px;
            background: linear-gradient(105deg, #2788f5 0%, #1769ec 52%, #1254dc 100%);
            box-shadow: 0 9px 21px rgba(18, 100, 243, .20);
            letter-spacing: .005em;
        }
        .login-button:hover {
            box-shadow: 0 12px 25px rgba(18, 100, 243, .26);
        }
        .register-line {
            margin-top: 1px;
            padding: 10px 8px;
            border: 1px solid #eaf2fb;
            border-radius: 11px;
            background: linear-gradient(100deg, #f7fbff, #f6fcfa);
            color: #718099;
        }
        .register-line a {
            color: #1769df;
        }
        .card-footer {
            margin-top: 12px;
            padding-top: 11px;
            border-top: 1px solid #eaf0f6;
        }

        @media (min-width: 760px) {
            .login-card {
                border-radius: 29px;
            }
            .card-content {
                gap: 15px;
            }
            .login-intro {
                padding-bottom: 13px;
            }
            .input {
                height: 50px;
            }
            .login-button {
                min-height: 52px;
            }
        }

        @media (max-width: 759px) {
            .login-card {
                border-radius: 24px;
                padding-top: 16px;
                padding-bottom: 12px;
            }
            .card-content {
                gap: 10px;
            }
            .login-intro {
                padding-bottom: 9px;
            }
            .welcome-tag {
                min-height: 30px;
                margin-bottom: 8px;
            }
            .heading {
                font-size: clamp(25px, 3.8vh, 31px);
            }
            .subheading {
                font-size: 12px;
            }
            .login-form {
                gap: 10px;
            }
            .input {
                height: 45px;
            }
            .options {
                padding: 8px 9px;
            }
            .login-button {
                min-height: 47px;
            }
            .register-line {
                padding: 9px 6px;
            }
            .card-footer {
                margin-top: 10px;
                padding-top: 9px;
            }
        }

        @media (max-width: 759px) and (max-height: 760px) {
            .login-card {
                padding-top: 12px;
                padding-bottom: 9px;
            }
            .login-intro {
                padding-bottom: 7px;
            }
            .card-content {
                gap: 8px;
            }
            .login-form {
                gap: 7px;
            }
            .input {
                height: 39px;
            }
            .options {
                padding: 6px 8px;
            }
            .login-button {
                min-height: 41px;
            }
            .register-line {
                padding: 7px 5px;
            }
        }



        /* CIZPAY_LOGIN_FINAL_POLISH_V3
           Cleaner card, better compact proportions, and more visible page background. */
        .login-card {
            align-self: center;
            height: max-content;
            max-height: 100%;
            overflow: auto;
            scrollbar-width: none;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 26px;
            background: rgba(255,255,255,.985);
            box-shadow:
                0 20px 54px rgba(25, 87, 155, .13),
                0 4px 14px rgba(20, 66, 122, .045);
        }
        .login-card::-webkit-scrollbar { display: none; }
        .login-card::before {
            left: 34px;
            right: 34px;
            height: 2px;
            opacity: .78;
        }
        .card-content {
            gap: 10px;
        }
        .login-intro {
            padding: 0 0 3px;
            border-bottom: 0;
        }
        .welcome-tag {
            min-height: 30px;
            margin-bottom: 9px;
            padding: 6px 12px;
            font-size: 9px;
            letter-spacing: .7px;
            box-shadow: none;
        }
        .heading {
            margin: 0 0 5px;
            font-size: clamp(25px, 3.6vh, 32px);
            letter-spacing: -1.1px;
        }
        .subheading {
            margin: 0;
            max-width: 520px;
            font-size: 12px;
            line-height: 1.48;
        }
        .login-form {
            gap: 10px;
        }
        .field-heading {
            margin-bottom: 6px;
        }
        .field-label,
        .forgot-link {
            font-size: 11px;
        }
        .input {
            height: 46px;
            border-radius: 12px;
            background: #fbfdff;
            font-size: 12px;
        }
        .input:focus {
            border-color: #2678e9;
            box-shadow: 0 0 0 3px rgba(37,116,238,.09);
        }
        .options {
            margin: 0;
            padding: 2px 1px;
            border: 0;
            border-radius: 0;
            background: transparent;
        }
        .remember { gap: 8px; }
        .remember input { width: 18px; height: 18px; flex-basis: 18px; }
        .remember input:checked::after { top: 2px; left: 5px; }
        .secure-label { gap: 6px; }
        .login-button {
            min-height: 48px;
            border-radius: 12px;
            font-size: 12px;
            box-shadow: 0 8px 18px rgba(18,100,243,.18);
        }
        .register-line {
            margin: 0;
            padding: 7px 0 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            font-size: 10px;
        }
        .card-footer {
            margin-top: 12px;
            padding-top: 10px;
            font-size: 9px;
        }

        @media (min-width: 760px) {
            .layout {
                grid-template-rows: minmax(190px, .65fr) minmax(0, 1fr);
                align-content: center;
                gap: 14px;
            }
            .login-card {
                width: 100%;
                max-width: 670px;
                padding: 22px 42px 15px;
            }
            .card-content { gap: 13px; }
            .login-intro { padding-bottom: 4px; }
            .heading { font-size: 34px; }
            .subheading { font-size: 13px; }
            .login-form { gap: 13px; }
            .input { height: 49px; font-size: 13px; }
            .login-button { min-height: 51px; font-size: 13px; }
            .register-line { padding-top: 9px; font-size: 11px; }
            .card-footer { margin-top: 14px; padding-top: 12px; }
        }

        @media (max-width: 759px) {
            .layout {
                grid-template-rows: minmax(132px, 154px) minmax(0, 1fr);
                align-content: stretch;
                gap: 8px;
                padding-top: max(7px, env(safe-area-inset-top));
                padding-bottom: max(7px, env(safe-area-inset-bottom));
            }
            .hero {
                min-height: 0;
                padding: 2px 13px 1px;
                background: transparent;
                border-radius: 0;
            }
            .login-card {
                align-self: start;
                width: 100%;
                height: max-content;
                max-height: 100%;
                padding: 14px clamp(16px, 4.5vw, 25px) 11px;
                border-radius: 23px;
                overflow-y: auto;
                overscroll-behavior: contain;
            }
            .card-content { gap: 9px; }
            .welcome-tag { min-height: 29px; margin-bottom: 8px; }
            .heading { font-size: clamp(25px, 3.5vh, 30px); }
            .subheading { font-size: 12px; line-height: 1.45; }
            .login-form { gap: 9px; }
            .field-heading { margin-bottom: 5px; }
            .input { height: 45px; font-size: 12px; }
            .options { padding: 2px 0; }
            .remember,
            .secure-label { font-size: 10px; }
            .login-button { min-height: 47px; }
            .register-line { padding-top: 6px; font-size: 10px; }
            .card-footer { margin-top: 11px; padding-top: 9px; }
        }

        @media (max-width: 759px) and (max-height: 760px) {
            .layout {
                grid-template-rows: minmax(118px, 144px) minmax(0, 1fr);
                gap: 7px;
            }
            .login-card { padding-top: 12px; padding-bottom: 9px; }
            .card-content { gap: 8px; }
            .welcome-tag { min-height: 27px; margin-bottom: 6px; padding: 5px 10px; }
            .heading { font-size: 24px; margin-bottom: 4px; }
            .subheading { font-size: 11px; }
            .login-form { gap: 7px; }
            .field-heading { margin-bottom: 4px; }
            .field-label,
            .forgot-link { font-size: 10px; }
            .input { height: 40px; border-radius: 10px; font-size: 11px; }
            .input-icon { width: 16px; height: 16px; left: 11px; }
            .options { padding: 1px 0; }
            .remember,
            .secure-label { font-size: 9px; }
            .login-button { min-height: 41px; border-radius: 10px; font-size: 11px; }
            .register-line { padding-top: 5px; font-size: 9px; }
            .card-footer { margin-top: 9px; padding-top: 7px; font-size: 8px; }
        }

        @media (max-width: 370px) {
            .layout { padding-left: 9px; padding-right: 9px; }
            .login-card { padding-left: 13px; padding-right: 13px; }
            .remember,
            .secure-label { font-size: 8px; }
        }

        @media (max-height: 620px) {
            .layout { grid-template-rows: 112px minmax(0, 1fr); }
            .login-card { align-self: stretch; height: auto; max-height: 100%; overflow-y: auto; }
        }



        /* CIZPAY_MOBILE_CARD_ONLY_V1
           Mobile: neutral page, no hero/background artwork, one self-contained login card. */
        .mobile-brand { display: none; }

        @media (max-width: 759px) {
            html, body {
                width: 100%;
                height: 100%;
                min-height: 100%;
                overflow: hidden !important;
                background: #f4f7fb !important;
            }

            body {
                background: #f4f7fb !important;
            }

            .screen {
                position: fixed;
                inset: 0;
                width: 100%;
                height: 100vh;
                height: 100dvh;
                overflow: hidden;
                background: #f4f7fb !important;
            }

            .screen::before,
            .screen::after {
                display: none !important;
                content: none !important;
            }

            .layout {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                max-width: 500px;
                height: 100%;
                min-height: 0;
                margin: 0 auto;
                gap: 0;
                padding:
                    max(14px, env(safe-area-inset-top))
                    max(14px, env(safe-area-inset-right))
                    max(14px, env(safe-area-inset-bottom))
                    max(14px, env(safe-area-inset-left));
            }

            .hero {
                display: none !important;
            }

            .login-card {
                display: flex;
                flex: 0 1 auto;
                align-self: center;
                width: 100%;
                max-width: 440px;
                height: auto;
                max-height: 100%;
                min-height: 0;
                overflow-x: hidden;
                overflow-y: auto;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: touch;
                padding: 22px 22px 16px;
                border: 1px solid #e7edf5;
                border-radius: 22px;
                background: #ffffff;
                box-shadow: 0 12px 38px rgba(27, 52, 88, .09);
            }

            .login-card::before {
                display: none;
            }

            .mobile-brand {
                display: inline-flex;
                align-items: center;
                align-self: flex-start;
                gap: 10px;
                margin: 0 0 21px;
                color: var(--navy);
                text-decoration: none;
                flex: 0 0 auto;
            }

            .mobile-brand > svg {
                display: block;
                width: 42px;
                height: 42px;
                flex: 0 0 42px;
            }

            .mobile-brand-copy {
                display: flex;
                flex-direction: column;
                gap: 3px;
            }

            .mobile-brand-name {
                display: block;
                font-size: 23px;
                line-height: 1;
                font-weight: 800;
                letter-spacing: -1px;
                white-space: nowrap;
            }

            .mobile-brand-name span:first-child { color: #102044; }
            .mobile-brand-name span:last-child { color: #16a765; }

            .mobile-brand-tagline {
                color: #718099;
                font-size: 9px;
                font-weight: 600;
                letter-spacing: .01em;
                white-space: nowrap;
            }

            .card-content {
                width: 100%;
                max-width: 100%;
                margin: 0;
                gap: 13px;
            }

            .login-intro {
                padding: 0 0 13px;
                border-bottom: 1px solid #edf1f6;
            }

            .welcome-tag {
                min-height: 31px;
                margin-bottom: 11px;
                padding: 6px 12px;
                font-size: 10px;
            }

            .heading {
                margin-bottom: 6px;
                font-size: clamp(27px, 7vw, 32px);
                line-height: 1.12;
            }

            .subheading {
                margin: 0;
                font-size: 12px;
                line-height: 1.55;
            }

            .login-form { gap: 13px; }

            .field-heading { margin-bottom: 7px; }
            .field-label, .forgot-link { font-size: 12px; }

            .input {
                height: 49px;
                padding-left: 43px;
                border-radius: 12px;
                background: #fbfcfe;
                font-size: 13px;
            }

            .input-icon { left: 13px; width: 18px; height: 18px; }

            .password-toggle {
                width: 38px;
                height: 38px;
                right: 5px;
            }

            .options {
                margin: 0;
                padding: 3px 0;
                border: 0;
                background: transparent;
            }

            .remember, .secure-label { font-size: 10px; }
            .remember input { width: 18px; height: 18px; flex-basis: 18px; }

            .login-button {
                min-height: 50px;
                border-radius: 12px;
                font-size: 13px;
            }

            .register-line {
                margin: 0;
                padding: 11px 8px;
                border: 1px solid #e8eef6;
                border-radius: 11px;
                background: #f7faff;
                font-size: 11px;
                line-height: 1.5;
            }

            .card-footer {
                margin-top: 15px;
                padding-top: 12px;
                font-size: 9px;
            }
        }

        @media (max-width: 380px) {
            .login-card { padding: 18px 16px 13px; border-radius: 19px; }
            .mobile-brand { margin-bottom: 17px; }
            .mobile-brand > svg { width: 38px; height: 38px; flex-basis: 38px; }
            .mobile-brand-name { font-size: 21px; }
            .card-content { gap: 11px; }
            .heading { font-size: 26px; }
            .login-form { gap: 11px; }
            .input { height: 46px; }
            .login-button { min-height: 47px; }
            .register-line { font-size: 10px; }
        }

        @media (max-height: 650px) and (max-width: 759px) {
            .login-card { justify-content: flex-start; }
            .mobile-brand { margin-bottom: 12px; }
            .card-content { gap: 9px; }
            .login-intro { padding-bottom: 9px; }
            .welcome-tag { min-height: 27px; margin-bottom: 7px; }
            .heading { font-size: 24px; }
            .subheading { font-size: 11px; }
            .login-form { gap: 8px; }
            .input { height: 41px; }
            .login-button { min-height: 42px; }
            .card-footer { margin-top: 10px; padding-top: 8px; }
        }

    </style>
<style>@media(max-width:767px){.heading{font-size:clamp(27px,7vw,34px)!important}.subheading{font-size:14px!important;line-height:1.5!important}.field-label,.forgot-link,.remember,.register-line{font-size:13px!important}.input{font-size:16px!important;min-height:49px!important}.login-button{font-size:15px!important;min-height:50px!important}.login-form{gap:13px!important}.card-footer,.secure-label,.field-error,.alert{font-size:12px!important}.login-card{height:auto!important;min-height:0!important}.card-content{gap:12px!important;}.mobile-brand{margin-bottom:18px!important;}} </style><style>@media(max-width:767px){.screen,.layout{background:linear-gradient(150deg,#ecf7f5,#edf3f8)!important}.login-card{border-radius:24px!important;border:1px solid #dce8ef!important;box-shadow:0 10px 28px #17395714!important}.heading{color:#103650!important}.login-button{background:linear-gradient(135deg,#103650,#087e72)!important;box-shadow:0 7px 16px #10365025!important;border-radius:14px!important}.input{border-radius:13px!important;background:#f7fbfc!important}.welcome-tag{background:#e6f5ef!important;color:#08715e!important}.forgot-link{color:#08715e!important}.mobile-brand{padding-bottom:10px}}</style><style nonce="{{ $csp_nonce ?? '' }}">

/* CIZPAY_BANNER_REFRESH_20261217 */
html body .hero {
  background:radial-gradient(ellipse at 93% 23%,#9eead4a0,transparent 39%),repeating-linear-gradient(132deg,transparent 0 31px,#08776b0b 32px,transparent 33px 64px),linear-gradient(125deg,#f5fbff,#e6f6f4 70%,#d7f2eb)!important;
}
html body .hero-title .blue{color:#164d79!important}
html body .hero-title .green{color:#078369!important}
html body .hero-underline{background:linear-gradient(90deg,#078369,#72d4c1,transparent)!important}
html body .art-glow{background:linear-gradient(130deg,#65dfb366,#185d8b33)!important}
html body .login-button{background:linear-gradient(120deg,#103b58,#087b69)!important}
</style>
</head>
<body>
<div class="screen">
    <main class="layout">
        <!-- Full background brand and payment mockup -->
        <section class="hero" aria-label="CizPay payment platform">
            <a href="{{ url('/') }}" class="brand" aria-label="CizPay home">
                <svg class="brand-mark" viewBox="0 0 72 72" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true">
                    <path d="M53 15 A27 27 0 1 0 53 57" stroke="#1264F3" stroke-width="10" stroke-linecap="round"/>
                    <path d="M17 24 A26 26 0 0 1 39 9" stroke="#13BDF2" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M8 53 Q22 66 40 55" stroke="#18C957" stroke-width="3" stroke-linecap="round"/>
                    <path d="M31 30 L62 20 L47 51 L40 38 Z" fill="#16C653"/>
                    <path d="M40 38 L62 20" stroke="#B9FFD0" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span class="brand-copy">
                    <span class="brand-name"><span style="color:#102044">Ciz</span><span style="color:#16a765">Pay</span></span>
                    <span class="brand-tagline">UPI Payment Gateway</span>
                </span>
            </a>

            <div class="hero-main">
                <div class="hero-copy">
                    <h1 class="hero-title">Your payments,<br><span class="blue">all in one</span> <span class="green">place.</span></h1>
                    <div class="hero-underline" aria-hidden="true"></div>
                </div>

                <div class="art-wrap" aria-hidden="true">
                    <div class="art-glow"></div>
                    <svg class="payment-art" viewBox="0 0 300 270" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="cizPhoneFrame" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#12c8b5"/>
                                <stop offset=".52" stop-color="#1687f4"/>
                                <stop offset="1" stop-color="#1354d8"/>
                            </linearGradient>
                            <linearGradient id="cizPhoneScreen" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#ffffff"/>
                                <stop offset="1" stop-color="#eef7ff"/>
                            </linearGradient>
                            <linearGradient id="cizBubble" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#86f0cb" stop-opacity=".65"/>
                                <stop offset="1" stop-color="#3d91ff" stop-opacity=".42"/>
                            </linearGradient>
                        </defs>
                        <ellipse cx="158" cy="236" rx="103" ry="15" fill="#3b8ee8" opacity=".12"/>
                        <ellipse cx="144" cy="137" rx="132" ry="102" fill="url(#cizBubble)" opacity=".75"/>
                        <circle cx="45" cy="197" r="18" fill="#65e5c0" opacity=".24"/>
                        <circle cx="267" cy="177" r="29" fill="#5e9fff" opacity=".20"/>
                        <g transform="rotate(7 153 132)">
                            <rect x="83" y="10" width="145" height="236" rx="29" fill="#0c3e8c" opacity=".16"/>
                            <rect x="75" y="5" width="145" height="236" rx="28" fill="url(#cizPhoneFrame)"/>
                            <rect x="83" y="13" width="129" height="220" rx="21" fill="url(#cizPhoneScreen)"/>
                            <rect x="124" y="20" width="48" height="6" rx="3" fill="#a9c5e2"/>
                            <text x="146" y="65" text-anchor="middle" fill="#102b55" font-size="22" font-weight="800" font-family="Arial,sans-serif">UPI</text>
                            <path d="M176 47 183 54 176 61h7l8-7-8-7h-7Z" fill="#16a765"/>
                            <rect x="103" y="78" width="89" height="103" rx="11" fill="#fff" stroke="#dceafa"/>
                            <g fill="#142e59">
                                <rect x="112" y="87" width="25" height="25" rx="2"/><rect x="117" y="92" width="15" height="15" fill="#fff"/><rect x="121" y="96" width="7" height="7"/>
                                <rect x="158" y="87" width="25" height="25" rx="2"/><rect x="163" y="92" width="15" height="15" fill="#fff"/><rect x="167" y="96" width="7" height="7"/>
                                <rect x="112" y="133" width="25" height="25" rx="2"/><rect x="117" y="138" width="15" height="15" fill="#fff"/><rect x="121" y="142" width="7" height="7"/>
                                <rect x="143" y="90" width="5" height="5"/><rect x="149" y="101" width="5" height="5"/><rect x="144" y="119" width="5" height="5"/><rect x="154" y="128" width="5" height="5"/><rect x="166" y="137" width="5" height="5"/><rect x="146" y="151" width="5" height="5"/><rect x="176" y="158" width="5" height="5"/>
                            </g>
                            <circle cx="148" cy="194" r="17" fill="#16b978"/>
                            <path d="m140 194 6 6 12-13" stroke="#fff" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <path d="M35 43 40 55 52 60 40 65 35 77 30 65 18 60 30 55Z" fill="#40c9ae" opacity=".8"/>
                        <path d="M265 66 269 76 279 80 269 84 265 94 261 84 251 80 261 76Z" fill="#2f91f5" opacity=".75"/>
                    </svg>
                </div>
            </div>

            <div class="feature-row">
                <span class="feature-pill"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2 4 13h6l-1 9 11-13h-7l1-7Z"/></svg>Fast Setup</span>
                <span class="feature-pill"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 20 5v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5l8-3Zm-1 13 6-6-1.4-1.4-4.6 4.6-2.2-2.2-1.4 1.4 3.6 3.6Z"/></svg>Secure</span>
                <span class="feature-pill"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 19h18v2H3zM5 11h4v6H5zM11 7h4v10h-4zM17 3h4v14h-4z"/></svg>Easy Manage</span>
            </div>
        </section>

        <!-- Login details stay inside this white card -->
        <section class="login-card" aria-labelledby="login-heading">
        <!-- Compact CizPay brand inside the mobile login card -->
        <a href="{{ url('/') }}" class="mobile-brand" aria-label="CizPay home">
            <svg viewBox="0 0 72 72" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true">
                <path d="M53 15 A27 27 0 1 0 53 57" stroke="#1264F3" stroke-width="10" stroke-linecap="round"/>
                <path d="M17 24 A26 26 0 0 1 39 9" stroke="#13BDF2" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M8 53 Q22 66 40 55" stroke="#18C957" stroke-width="3" stroke-linecap="round"/>
                <path d="M31 30 L62 20 L47 51 L40 38 Z" fill="#16C653"/>
                <path d="M40 38 L62 20" stroke="#B9FFD0" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="mobile-brand-copy">
                <span class="mobile-brand-name"><span>Ciz</span><span>Pay</span></span>
                <span class="mobile-brand-tagline">UPI Payment Gateway</span>
            </span>
        </a>

            <div class="card-content">
                <div class="login-intro">
                    <div class="welcome-tag"><span class="welcome-dot"></span> MERCHANT LOGIN</div>
                    <h2 class="heading" id="login-heading">Welcome back!</h2>
                    <p class="subheading">Sign in to manage your payments and merchant dashboard.</p>

                    @if (session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
                    @endif
                </div>

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    <div class="field-group">
                        <div class="field-heading">
                            <label for="f-email" class="field-label">Email address</label>
                        </div>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
                            <input id="f-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email" autocapitalize="off" spellcheck="false" placeholder="you@business.com" class="input {{ $errors->has('email') ? 'invalid' : '' }}">
                        </div>
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field-group">
                        <div class="field-heading">
                            <label for="f-password" class="field-label">Password</label>
                            <a href="{{ Route::has('password.request') ? route('password.request') : url('/forgot-password') }}" class="forgot-link">Forgot password?</a>
                        </div>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="f-password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" class="input password-input {{ $errors->has('password') ? 'invalid' : '' }}">
                            <button type="button" id="togglePassword" class="password-toggle" aria-label="Show password" aria-controls="f-password">
                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="options">
                        <label class="remember" for="remember">
                            <input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Keep me logged in</span>
                        </label>
                        <span class="secure-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2 20 5v6c0 5.2-3.4 9.2-8 11-4.6-1.8-8-5.8-8-11V5l8-3Z"/><path d="m8.5 12 2.3 2.3 4.8-5"/></svg>
                            Secure access
                        </span>
                    </div>

                    <button type="submit" class="login-button">
                        <span>Log in to Dashboard</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>

                @if (config('auth.allow_registration', false))
                    <div class="register-line">New to CizPay? <a href="{{ route('register') }}">Create a free account</a></div>
                @endif
            </div>

            <footer class="card-footer">
                <span>© {{ date('Y') }} CizPay</span>
                <span class="footer-lock">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    Secure &amp; Protected
                </span>
            </footer>
        </section>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('f-password');
    const toggle = document.getElementById('togglePassword');
    const eye = document.getElementById('eyeIcon');

    if (!password || !toggle || !eye) return;

    toggle.addEventListener('click', function () {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');

        eye.innerHTML = show
            ? `
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.5 15.5 0 0 1-3.1 3.9"/>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/>
            `
            : `
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
    });
});
</script>
</body>
</html>

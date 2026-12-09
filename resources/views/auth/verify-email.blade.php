<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Email | {{ config('app.name', 'UPI Gateway') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(20px, env(safe-area-inset-top)) 16px max(20px, env(safe-area-inset-bottom));
            font-family: 'DM Sans', sans-serif;
            color: #19213b;
            background:
                radial-gradient(ellipse at 0 0, rgba(122,99,247,.12), transparent 35%),
                radial-gradient(ellipse at 100% 100%, rgba(115,93,230,.10), transparent 33%),
                #f6f7fc;
            -webkit-font-smoothing: antialiased;
        }
        button, input { font-family: inherit; }
        .card {
            width: 100%;
            max-width: 490px;
            padding: 30px;
            background: #fff;
            border: 1px solid #e8eaf2;
            border-radius: 23px;
            box-shadow: 0 20px 60px rgba(31,37,80,.08);
            animation: enter .4s ease both;
        }
        @keyframes enter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .brand { display: inline-flex; align-items: center; gap: 11px; text-decoration: none; color: #19213b; }
        .brand-logo {
            width: 43px; height: 43px; flex: 0 0 43px;
            display: grid; place-items: center; border-radius: 13px;
            color: #fff; background: linear-gradient(140deg,#8268ff,#5140dc);
            box-shadow: 0 7px 16px rgba(96,73,226,.22);
        }
        .brand-logo svg { width: 24px; height: 24px; }
        .brand-title { display: block; font-size: 20px; font-weight: 800; letter-spacing: -.7px; line-height: 1.1; }
        .brand-subtitle { display: block; color: #8c95a9; font-size: 11px; font-weight: 600; margin-top: 3px; }
        .tag {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 12px; margin-top: 34px; margin-bottom: 16px;
            border-radius: 8px; background: #f1efff; color: #6650d7;
            font-size: 11px; font-weight: 800; letter-spacing: .8px;
        }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: #7659ee; }
        h1 { font-size: clamp(27px,6vw,34px); line-height: 1.15; letter-spacing: -1.1px; font-weight: 800; }
        .intro { color: #78839a; font-size: 14px; line-height: 1.7; margin-top: 11px; }
        .email-chip {
            margin-top: 18px; padding: 13px 14px; border-radius: 11px;
            background: #f7f6ff; border: 1px solid #ece9ff;
            color: #5c4bb6; font-size: 13px; font-weight: 700;
            overflow-wrap: anywhere;
        }
        .alert { padding: 12px 13px; margin-top: 17px; border-radius: 10px; font-size: 12px; line-height: 1.5; }
        .alert-success { color: #08784e; background: #eaf9f1; border: 1px solid #c8eed9; }
        .alert-error { color: #b93449; background: #fff0f2; border: 1px solid #ffd9de; }
        .form { margin-top: 24px; }
        .label { display: block; margin-bottom: 9px; color: #333d56; font-size: 13px; font-weight: 800; }
        .otp-input {
            width: 100%; height: 60px; border: 1.5px solid #e5e7f0;
            border-radius: 12px; outline: none; background: #fbfcff;
            color: #202947; text-align: center; letter-spacing: .48em;
            padding-left: .48em; font-size: 25px; font-weight: 800;
            transition: .2s;
        }
        .otp-input:focus { background: #fff; border-color: #8067ee; box-shadow: 0 0 0 4px rgba(104,80,232,.10); }
        .otp-input.invalid { border-color: #e58b98; }
        .hint { margin-top: 9px; color: #8a93a8; font-size: 11px; line-height: 1.5; }
        .button {
            height: 52px; width: 100%; margin-top: 20px;
            display: flex; justify-content: center; align-items: center; gap: 10px;
            border: 0; border-radius: 11px; color: white;
            background: linear-gradient(105deg,#8d4df0,#5944e5);
            box-shadow: 0 8px 18px rgba(103,64,228,.21);
            font-size: 14px; font-weight: 800; cursor: pointer; transition: .2s;
        }
        .button:hover { transform: translateY(-2px); box-shadow: 0 12px 22px rgba(103,64,228,.28); }
        .button svg { width: 19px; height: 19px; }
        .resend-row { margin-top: 21px; text-align: center; color: #7b8498; font-size: 12px; }
        .resend-button { border: 0; background: transparent; color: #6b4ce6; font-size: 12px; font-weight: 800; cursor: pointer; }
        .resend-button:hover { text-decoration: underline; }
        .back-link { display: block; margin-top: 18px; text-align: center; color: #6b4ce6; font-size: 13px; font-weight: 800; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .footer { display: flex; justify-content: space-between; gap: 10px; margin-top: 25px; padding-top: 16px; border-top: 1px solid #eff0f5; color: #9ba2b1; font-size: 10px; }
        @media (max-width: 480px) {
            .card { padding: 24px 21px; border-radius: 20px; }
            .tag { margin-top: 28px; }
            .intro { font-size: 13px; }
            .otp-input { height: 56px; font-size: 23px; }
        }
    </style>
</head>
<body>
    <main class="card">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-logo">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.1 2 4.8 13h6.1L9.9 22 19.2 10.8h-6.3L13.1 2Z"/></svg>
            </span>
            <span>
                <span class="brand-title">UPI Gateway</span>
                <span class="brand-subtitle">Grow97 Payment Platform</span>
            </span>
        </a>

        <div class="tag"><span class="dot"></span> EMAIL VERIFICATION</div>

        <h1>Verify your email</h1>
        <p class="intro">We sent a 6-digit verification code to your email address. Enter it below to complete your merchant registration.</p>

        <div class="email-chip">{{ $maskedEmail }}</div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.verify-email.submit') }}" class="form">
            @csrf
            <label for="otp" class="label">6-digit verification code</label>
            <input
                id="otp"
                name="otp"
                type="text"
                class="otp-input {{ $errors->has('otp') ? 'invalid' : '' }}"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                minlength="6"
                placeholder="••••••"
                value="{{ old('otp') }}"
                required
                autofocus
            >
            <p class="hint">The code is valid for 5 minutes. Check your inbox and spam folder.</p>

            <button type="submit" class="button">
                Verify email and create account
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </button>
        </form>

        <div class="resend-row">
            Didn't receive the code?
            <form method="POST" action="{{ route('register.resend-otp') }}" style="display:inline;">
                @csrf
                <button type="submit" class="resend-button">Resend OTP</button>
            </form>
        </div>

        <a href="{{ route('register') }}" class="back-link">← Back to registration</a>

        <footer class="footer">
            <span>© {{ date('Y') }} {{ config('app.name', 'UPI Gateway') }}</span>
            <span>Secure email verification</span>
        </footer>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const otp = document.getElementById('otp');
            if (otp) {
                otp.addEventListener('input', function () {
                    otp.value = otp.value.replace(/\D/g, '').slice(0, 6);
                });
            }
        });
    </script>
</body>
</html>

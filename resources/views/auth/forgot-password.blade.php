<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password | {{ config('app.name', 'UPI Gateway') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100vh;min-height:100dvh;font-family:'DM Sans',sans-serif;color:#192039;background:radial-gradient(circle at 5% 5%,rgba(124,101,255,.12),transparent 32%),radial-gradient(circle at 100% 100%,rgba(112,91,237,.09),transparent 32%),#f7f8fc;display:flex;align-items:center;justify-content:center;padding:22px;-webkit-font-smoothing:antialiased}
        .card{width:100%;max-width:460px;background:#fff;border:1px solid #e9eaf2;border-radius:23px;padding:30px;box-shadow:0 22px 60px rgba(31,37,80,.08);animation:enter .4s ease both}
        @keyframes enter{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
        .brand{display:flex;align-items:center;gap:11px;text-decoration:none;color:#192039;margin-bottom:33px}
        .logo{width:43px;height:43px;display:grid;place-items:center;border-radius:13px;background:linear-gradient(140deg,#8268ff,#5140dc);color:#fff;box-shadow:0 7px 16px rgba(96,73,226,.22)}
        .logo svg{width:24px;height:24px}.brand-title{font-size:20px;font-weight:800;letter-spacing:-.7px}.brand-sub{font-size:10px;color:#9299aa;font-weight:600;margin-top:3px}
        .tag{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border-radius:7px;background:#f1efff;color:#6b50df;font-size:10px;font-weight:800;letter-spacing:.7px;margin-bottom:15px}
        .dot{width:7px;height:7px;border-radius:50%;background:#7259ef}
        h1{font-size:30px;line-height:1.15;letter-spacing:-1px;font-weight:800;margin-bottom:9px}
        .desc{font-size:13px;line-height:1.65;color:#8490a5;margin-bottom:25px}
        .alert{padding:11px 13px;border-radius:10px;font-size:12px;line-height:1.5;margin-bottom:15px}
        .success{color:#08784e;background:#eaf9f1;border:1px solid #c8eed9}.error{color:#b93449;background:#fff0f2;border:1px solid #ffd9de}
        label{display:block;font-size:12px;font-weight:800;color:#353d54;margin-bottom:8px}
        .wrap{position:relative}.icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);width:19px;height:19px;color:#929bb0;pointer-events:none}
        input{width:100%;height:50px;border:1px solid #e7e9f1;border-radius:11px;background:#fbfcff;padding:0 13px 0 42px;font-family:inherit;font-size:14px;outline:none;color:#1b2340}
        input:focus{border-color:#8067ee;background:#fff;box-shadow:0 0 0 3px rgba(104,80,232,.10)}input::placeholder{color:#a3a9b7}
        .field-error{display:block;margin-top:6px;color:#d13d52;font-size:11px;font-weight:600}
        button{width:100%;height:51px;margin-top:20px;border:0;border-radius:11px;background:linear-gradient(105deg,#8d4df0,#5944e5);box-shadow:0 8px 18px rgba(103,64,228,.21);color:#fff;font-family:inherit;font-size:14px;font-weight:800;cursor:pointer;transition:.2s}
        button:hover{transform:translateY(-2px);box-shadow:0 12px 22px rgba(103,64,228,.28)}
        .back{display:block;text-align:center;margin-top:20px;color:#6850e8;font-size:12px;font-weight:800;text-decoration:none}.back:hover{text-decoration:underline}
        .foot{border-top:1px solid #eff0f5;margin-top:25px;padding-top:15px;display:flex;justify-content:space-between;gap:8px;color:#969eaf;font-size:10px}
        @media(max-width:380px){body{padding:13px}.card{padding:23px 19px}h1{font-size:27px}.brand{margin-bottom:26px}}
    </style>
</head>
<body>
    <main class="card">
        <a href="{{ route('home') }}" class="brand">
            <span class="logo"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.1 2 4.8 13h6.1L9.9 22 19.2 10.8h-6.3L13.1 2Z"/></svg></span>
            <span><span class="brand-title">UPI Gateway</span><span class="brand-sub">Grow97 Payment Platform</span></span>
        </a>

        <div class="tag"><span class="dot"></span> ACCOUNT RECOVERY</div>
        <h1>Forgot your password?</h1>
        <p class="desc">Enter the email address registered with your merchant account. If an account exists, we'll email you a secure password reset link.</p>

        @if (session('status'))
            <div class="alert success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label for="email">Registered email address</label>
            <div class="wrap">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@business.com">
            </div>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
            <button type="submit">Send password reset link&nbsp; →</button>
        </form>

        <a href="{{ route('login') }}" class="back">← Back to login</a>

        <footer class="foot"><span>© {{ date('Y') }} {{ config('app.name', 'UPI Gateway') }}</span><span>Secure account recovery</span></footer>
    </main>
</body>
</html>

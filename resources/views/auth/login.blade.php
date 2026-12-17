<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#eaf8f6">
<title>Login | CizPay</title>
<style nonce="{{ $csp_nonce ?? '' }}">
:root{--navy:#102d50;--green:#009b76;--mint:#d8fff0;--muted:#61758a;--border:#d6e6ed}
*{box-sizing:border-box}
html,body{margin:0;min-height:100%;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--navy)}
body{background:#f1f8fa}
a{color:#05866b;text-decoration:none}
a:hover{text-decoration:underline}
button,input{font:inherit}
button{cursor:pointer}
:focus-visible{outline:3px solid #36baa3;outline-offset:3px}
.page{display:grid;grid-template-columns:minmax(0,1fr) minmax(410px,1fr);min-height:100vh}
.hero{position:relative;isolation:isolate;overflow:hidden;padding:44px clamp(28px,5vw,84px);background:radial-gradient(circle at 75% 46%,#bcffe59c,transparent 47%),linear-gradient(140deg,#eaf5ff 0%,#f8fffc 55%,#e6fff2 100%);display:flex;flex-direction:column;justify-content:space-between}
.hero::before{content:"";position:absolute;inset:-10%;z-index:-1;pointer-events:none;background:repeating-radial-gradient(ellipse at 95% 72%,transparent 0 45px,#24bdb00b 46px 47px,transparent 48px 74px)}
.brand{display:inline-flex;align-items:center;gap:12px;width:max-content;font-size:29px;font-weight:850;letter-spacing:-1.3px;color:#102d50;text-decoration:none!important}
.brand-icon{width:47px;height:47px;background:#fff;border-radius:15px;padding:6px;box-shadow:0 7px 22px #2f709019}
.brand b{color:#11a66d}
.hero-content{position:relative;margin:22px 0;max-width:570px}
.hero-art{display:block;width:min(100%,440px);max-height:375px;object-fit:contain;margin:0 auto 10px;filter:drop-shadow(0 18px 22px #126d9630);animation:float 5s ease-in-out infinite}
.hero-content h1{margin:0;text-align:center;font-size:clamp(34px,3.7vw,54px);letter-spacing:-.055em;line-height:1.12}
.hero-content h1 span{color:#05a978}
.hero-content p{margin:15px auto 0;text-align:center;color:#567287;line-height:1.55;font-size:15px;max-width:330px}
.hero-footer{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.hero-footer span{font-size:12px;font-weight:700;background:#ffffffbb;border:1px solid #cdeee4;padding:10px 14px;border-radius:999px;color:#226b69}
.form-region{display:flex;justify-content:center;align-items:center;padding:54px clamp(25px,5vw,86px);background:#fff}
.form-card{width:100%;max-width:450px}
.eyebrow{display:inline-flex;align-items:center;gap:8px;color:#068a70;letter-spacing:.09em;font-size:11px;font-weight:850;text-transform:uppercase;margin-bottom:13px}
.eyebrow:before{content:"";width:8px;height:8px;border-radius:50%;background:#12b886;box-shadow:0 0 0 4px #dff8ec}
.heading{margin:0 0 8px;font-size:clamp(30px,3vw,43px);letter-spacing:-.05em;line-height:1.1;color:#0e2a49}
.subheading{margin:0;color:#697f90;font-size:14px;line-height:1.55}
.login-intro{margin-bottom:29px}
.login-form{display:grid;gap:19px}
.field-heading{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px}
.field-label{font-weight:750;color:#1c3952;font-size:13px}
.forgot-link{font-size:12px;font-weight:750;white-space:nowrap}
.input-wrap{position:relative}
.input-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);width:20px;height:20px;color:#7394a2;pointer-events:none}
.input{width:100%;height:55px;padding:0 45px;background:#f9fcfe;border:1px solid #d7e5ed;border-radius:14px;font-size:16px;color:#14334e;transition:border-color .2s,box-shadow .2s}
.input::placeholder{color:#91a2ae}
.input:focus{outline:none;border-color:#0eb391;box-shadow:0 0 0 4px #0eb39113;background:#fff}
.input.invalid{border-color:#db6475}
.password-toggle{position:absolute;right:5px;top:50%;transform:translateY(-50%);width:44px;height:44px;display:grid;place-items:center;border:0;border-radius:10px;color:#658598;background:transparent}
.password-toggle svg{width:20px;height:20px}
.password-toggle:hover{background:#eaf8f5}
.options{display:flex;align-items:center;justify-content:space-between;gap:10px}
.remember,.secure-label{display:inline-flex;align-items:center;gap:8px;color:#577082;font-size:12px;font-weight:600}
.remember input{width:18px;height:18px;accent-color:#00aa77;margin:0}
.secure-label svg{width:17px;height:17px;color:#039d80}
.login-button{display:flex;justify-content:center;align-items:center;gap:10px;width:100%;height:55px;border:0;border-radius:14px;color:#fff;font-size:16px;font-weight:800;background:linear-gradient(115deg,#23c983 0%,#00a878 52%,#078b86 100%);box-shadow:0 10px 23px #0ca98136;transition:transform .2s,box-shadow .2s}
.login-button:hover{box-shadow:0 13px 28px #0ca98140;transform:translateY(-1px)}
.login-button svg{width:19px;height:19px}
.register-line{margin-top:26px;padding-top:22px;border-top:1px solid #e3edf0;text-align:center;font-size:13px;color:#677e8b}
.register-line a{font-weight:800}
.card-footer{margin-top:27px;text-align:center;color:#92a1ad;font-size:11px}
.alert{padding:11px 13px;border-radius:11px;margin-top:15px;font-size:13px}
.alert-success{color:#12664c;background:#e5f9ef}
.alert-error{color:#a33243;background:#ffeff1}
.field-error{display:block;color:#bc394c;font-size:12px;margin-top:5px}
.mobile-brand,.mobile-hero{display:none}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
@keyframes entrance{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:760px){
 html,body{background:#eef8fa}
 .page{display:flex;flex-direction:column;min-height:100dvh;background:radial-gradient(ellipse at 0% 10%,#e9f3ff,transparent 47%),radial-gradient(ellipse at 100% 45%,#d6fff0,transparent 55%),#f6fcff;padding-bottom:max(24px,env(safe-area-inset-bottom))}
 .hero{display:none}
 .form-region{display:block;width:100%;margin:0;padding:max(23px,env(safe-area-inset-top)) 18px 25px;background:transparent}
 .form-card{max-width:460px;margin:auto}
 .mobile-brand{display:flex;align-items:center;justify-content:center;gap:8px;font-size:27px;font-weight:850;letter-spacing:-1px;color:#123351;text-decoration:none!important}
 .mobile-brand svg{height:40px;width:40px;flex:none;background:#fff;border-radius:13px;padding:4px;box-shadow:0 5px 15px #1687821b}
 .mobile-brand b{color:#10a76d}
 .mobile-hero{display:flex;flex-direction:column;align-items:center;position:relative;overflow:hidden;isolation:isolate;margin-top:18px;margin-bottom:15px;padding:4px 10px 15px;min-height:206px;border-radius:24px;background:radial-gradient(circle at 83% 61%,#b4fadd81,transparent 43%),linear-gradient(140deg,#eaf5ff,#edfffa 71%,#dffbf1);border:1px solid #d7eeed;animation:entrance .4s ease-out both}
 .mobile-hero:before{content:"";position:absolute;z-index:-1;inset:0;background:repeating-radial-gradient(ellipse at 75% 110%,transparent 0 25px,#0ebdac0a 26px 27px,transparent 28px 47px)}
 .mobile-hero img{width:min(215px,55vw);height:146px;object-fit:contain;filter:drop-shadow(0 9px 10px #198cab27);animation:float 5s ease-in-out infinite}
 .mobile-hero strong{font-size:24px;letter-spacing:-.05em;line-height:1.2;color:#102e4d;white-space:nowrap}
 .mobile-hero strong span{color:#08a676}
 .login-intro{margin:0 0 22px}
 .eyebrow{font-size:10px;margin-bottom:9px}
 .heading{font-size:29px;letter-spacing:-.047em}
 .subheading{font-size:13px}
 .login-form{gap:17px}
 .input{height:53px;background:#fff;border-radius:13px}
 .field-label{font-size:13px}.forgot-link{font-size:12px}
 .login-button{height:55px}
 .register-line{margin-top:24px;padding-top:19px}
 .card-footer{margin-top:22px}
}
@media(max-width:360px){
 .form-region{padding-left:14px;padding-right:14px}
 .mobile-hero{min-height:185px;margin-top:14px}
 .mobile-hero img{height:128px}
 .mobile-hero strong{font-size:21px}
 .heading{font-size:26px}
 .options{gap:5px}.remember,.secure-label{font-size:11px}
}
@media(prefers-reduced-motion:reduce){
 *,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}
}
</style>
</head>
<body>
<main class="page">
<section class="hero" aria-label="CizPay platform">
<a href="{{ url('/') }}" class="brand" aria-label="CizPay home"><svg class="brand-icon" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M53 15 A27 27 0 1 0 53 57" stroke="#1264F3" stroke-width="10" stroke-linecap="round"/><path d="M17 24 A26 26 0 0 1 39 9" stroke="#13BDF2" stroke-width="3.5" stroke-linecap="round"/><path d="M8 53 Q22 66 40 55" stroke="#18C957" stroke-width="3" stroke-linecap="round"/><path d="M31 30 L62 20 L47 51 L40 38 Z" fill="#16C653"/></svg><span>Ciz<b>Pay</b></span></a>
<div class="hero-content"><img class="hero-art" src="{{ url('/public/cizpay-login-hero.webp') }}" alt="" width="440" height="440" decoding="async"><h1>Payments, <span>Simplified.</span></h1><p>Payment links, UPI accounts and collections in one place.</p></div>
<div class="hero-footer"><span>✓ Secure sign-in</span><span>✓ UPI payments</span><span>✓ Easy management</span></div>
</section>
<section class="form-region" aria-labelledby="login-heading">
<div class="form-card">
<a href="{{ url('/') }}" class="mobile-brand" aria-label="CizPay home"><svg viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M53 15 A27 27 0 1 0 53 57" stroke="#1264F3" stroke-width="10" stroke-linecap="round"/><path d="M17 24 A26 26 0 0 1 39 9" stroke="#13BDF2" stroke-width="3.5" stroke-linecap="round"/><path d="M8 53 Q22 66 40 55" stroke="#18C957" stroke-width="3" stroke-linecap="round"/><path d="M31 30 L62 20 L47 51 L40 38 Z" fill="#16C653"/></svg><span>Ciz<b>Pay</b></span></a>
<div class="mobile-hero" aria-hidden="true"><img src="{{ url('/public/cizpay-login-hero.webp') }}" width="215" height="146" alt="" decoding="async"><strong>Payments, <span>Simplified.</span></strong></div>
<div class="login-intro"><div class="eyebrow">Merchant access</div><h1 class="heading" id="login-heading">Welcome back!</h1><p class="subheading">Sign in to your CizPay dashboard.</p>
@if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif
</div>
<form method="POST" action="{{ route('login') }}" class="login-form">
@csrf
<div class="field-group"><div class="field-heading"><label for="f-email" class="field-label">Email address</label></div><div class="input-wrap"><svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg><input id="f-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email" autocapitalize="off" spellcheck="false" placeholder="you@business.com" class="input {{ $errors->has('email') ? 'invalid' : '' }}"></div>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
<div class="field-group"><div class="field-heading"><label for="f-password" class="field-label">Password</label><a href="{{ Route::has('password.request') ? route('password.request') : url('/forgot-password') }}" class="forgot-link">Forgot password?</a></div><div class="input-wrap"><svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg><input id="f-password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" class="input password-input {{ $errors->has('password') ? 'invalid' : '' }}"><button type="button" id="togglePassword" class="password-toggle" aria-label="Show password" aria-controls="f-password"><svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>@error('password')<span class="field-error">{{ $message }}</span>@enderror</div>
<div class="options"><label class="remember" for="remember"><input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}><span>Keep me logged in</span></label><span class="secure-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2 20 5v6c0 5.2-3.4 9.2-8 11-4.6-1.8-8-5.8-8-11V5l8-3Z"/><path d="m8.5 12 2.3 2.3 4.8-5"/></svg>Secure access</span></div>
<button type="submit" class="login-button">Sign in <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></button>
</form>
@if (config('auth.allow_registration', false))<div class="register-line">New to CizPay? <a href="{{ route('register') }}">Create a free account</a></div>@endif
<div class="card-footer">© {{ date('Y') }} CizPay · Secure merchant portal</div>
</div>
</section>
</main>
<script nonce="{{ $csp_nonce ?? '' }}">
document.addEventListener('DOMContentLoaded',()=>{
 const input=document.getElementById('f-password');
 const button=document.getElementById('togglePassword');
 if(!input||!button)return;
 button.addEventListener('click',()=>{
  const showing=input.type==='password';
  input.type=showing?'text':'password';
  button.setAttribute('aria-label',showing?'Hide password':'Show password');
  const svg=document.getElementById('eyeIcon');
  if(svg){svg.style.opacity=showing?'.55':'1';}
 });
});
</script>
</body>
</html>
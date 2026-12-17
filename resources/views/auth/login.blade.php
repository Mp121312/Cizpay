<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#123d5d">
<title>Login | CizPay</title>
<link rel="stylesheet" href="/public/fonts.css">
<style nonce="{{ $csp_nonce ?? '' }}">
/* CIZPAY_LOGIN_ATLAS_V1 */
:root{--ink:#12334f;--muted:#607489;--line:#dce7eb;--teal:#087e74;--blue:#1762b5}*{box-sizing:border-box}html,body{margin:0;min-height:100%;font-family:Inter,"DM Sans",system-ui,-apple-system,sans-serif;color:var(--ink)}body{background:#f3f8fa}a{color:#086e73;text-decoration:none}a:hover{text-decoration:underline}button,input{font:inherit}button{cursor:pointer}a:focus-visible,button:focus-visible,input:focus-visible{outline:3px solid #5cc6dc;outline-offset:3px}
.atlas{display:grid;grid-template-columns:minmax(330px,47%) minmax(0,1fr);min-height:100vh;min-height:100dvh}.atlas-side{position:relative;isolation:isolate;overflow:hidden;background:radial-gradient(ellipse at 85% 90%,#0da591 0%,transparent 45%),linear-gradient(145deg,#0d264a 0%,#154b70 56%,#087e81 100%);color:#fff;padding:clamp(30px,5vw,76px);display:flex;flex-direction:column;justify-content:space-between;min-height:100%}.atlas-side::before{content:"";position:absolute;inset:0;z-index:-1;background:repeating-radial-gradient(ellipse at 110% 85%,transparent 0 30px,#c7f9ee21 31px 32px,transparent 33px 55px);pointer-events:none}.atlas-side::after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(132deg,transparent 78%,#b5ffdd20 78% 84%,transparent 84% 89%,#88e8ff22 89%);pointer-events:none}
.wordmark{display:inline-flex;align-items:center;gap:10px;color:#fff;width:max-content;text-decoration:none!important}.wordmark-icon{height:43px;width:43px;background:#fff;border-radius:12px;padding:5px;flex:none}.wordmark-text{font-weight:850;font-size:26px;line-height:1;letter-spacing:-1.2px}.wordmark-text b{color:#77edbf}.side-content{max-width:510px;margin:64px 0}.side-content h2{font-size:clamp(34px,4.2vw,65px);letter-spacing:-.055em;line-height:1.08;margin:0 0 18px}.side-content h2 em{font-style:normal;color:#8ff1cc}.side-content p{max-width:340px;margin:0;color:#d3ecef;font-size:16px;line-height:1.7}.side-features{display:flex;gap:14px;flex-wrap:wrap;margin-top:36px}.side-feature{display:flex;align-items:center;gap:8px;padding:10px 13px;border:1px solid #ffffff35;border-radius:9px;background:#ffffff10;font-size:12px;font-weight:700}.side-feature i{display:grid;place-items:center;border-radius:50%;width:20px;height:20px;background:#91f1c6;color:#075b57;font-style:normal;font-weight:900}.side-footer{color:#d4e8ef;font-size:12px}
.atlas-main{display:flex;flex-direction:column;justify-content:center;align-items:center;padding:44px clamp(20px,5vw,80px);position:relative}.login-card{width:100%;max-width:440px}.login-intro{margin-bottom:27px}.heading{font-size:clamp(29px,3.15vw,40px);margin:0 0 8px;letter-spacing:-.045em;line-height:1.12;font-weight:800;color:#123650}.subheading{font-size:15px;line-height:1.5;color:var(--muted);margin:0}.login-form{display:grid;gap:19px}.field-group{min-width:0}.field-heading{display:flex;align-items:baseline;justify-content:space-between;gap:12px;margin-bottom:8px}.field-label{font-size:13px;font-weight:700}.forgot-link{font-size:13px;font-weight:700;white-space:nowrap}.input-wrap{position:relative}.input-icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);width:20px;height:20px;color:#7692a2;pointer-events:none}.input{width:100%;height:53px;padding:0 15px 0 45px;background:#fff;border:1px solid #cfdee5;border-radius:12px;font-size:16px;color:var(--ink);transition:border-color .15s,box-shadow .15s}.input::placeholder{color:#8a9aa8;font-size:14px}.input:focus{border-color:#098c85;box-shadow:0 0 0 3px #13a89e19;outline:none}.password-input{padding-right:49px}.password-toggle{position:absolute;right:4px;top:50%;transform:translateY(-50%);height:44px;width:44px;display:grid;place-items:center;background:transparent;border:0;border-radius:8px;color:#5f8196}.password-toggle svg{width:19px;height:19px}.options{display:flex;align-items:center;justify-content:space-between;gap:9px;flex-wrap:wrap}.remember,.secure-label{display:inline-flex;align-items:center;gap:7px;color:#526b7f;font-size:12px;font-weight:600}.remember input{width:17px;height:17px;accent-color:#087e74;margin:0}.secure-label svg{width:15px;height:15px;color:#128b76}.login-button{width:100%;min-height:53px;border:0;border-radius:12px;background:linear-gradient(110deg,#1161bb,#07867c);box-shadow:0 8px 20px #185e8e35;color:white;display:flex;align-items:center;justify-content:center;gap:12px;font-size:15px;font-weight:750}.login-button svg{width:20px;height:20px}.login-button:hover{filter:brightness(1.06)}.register-line{text-align:center;font-size:14px;color:var(--muted);margin-top:26px;padding-top:23px;border-top:1px solid var(--line)}.register-line a{font-weight:750}.card-footer{margin-top:35px;text-align:center;font-size:12px;color:#6c8190}.alert{padding:12px 14px;margin-top:14px;border-radius:10px;font-size:13px;line-height:1.5}.alert-error{background:#fff0f0;color:#982c37;border:1px solid #ffd0d2}.alert-success{background:#e7faf3;color:#126b55;border:1px solid #bdebdc}.field-error{display:block;color:#a32939;font-size:12px;margin-top:6px}.invalid{border-color:#d75a65}
@media(max-width:760px){.atlas{display:block}.atlas-side{min-height:0;padding:25px 22px 49px;border-radius:0 0 30px 30px}.wordmark-icon{width:38px;height:38px;border-radius:10px}.wordmark-text{font-size:25px}.side-content{margin:22px 0 0}.side-content h2{font-size:27px;max-width:290px;margin:0;letter-spacing:-.035em}.side-content p,.side-features,.side-footer{display:none}.atlas-main{margin:-30px 14px 0;padding:26px 19px 20px;background:#fff;border:1px solid #e1ecef;border-radius:22px;box-shadow:0 12px 32px #1b637315;align-items:stretch}.login-card{max-width:none}.login-intro{margin-bottom:22px}.heading{font-size:29px}.subheading{font-size:13px}.login-form{gap:16px}.input{height:52px;background:#f9fcfd}.register-line{margin-top:20px;padding-top:18px;font-size:13px}.card-footer{margin-top:24px;font-size:11px}.secure-label{font-size:11px}}
@media(max-width:350px){.atlas-main{margin-left:9px;margin-right:9px;padding:22px 15px}.side-content h2{font-size:24px}.forgot-link,.field-label{font-size:12px}.remember,.secure-label{font-size:11px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
/* CIZPAY_LOGIN_MOBILE_V2 */
@media(max-width:760px){
 body{background:linear-gradient(160deg,#e9f6f7 0%,#f7fbfd 46%,#edf7f4 100%)}
 .atlas{max-width:480px;margin:auto;min-height:100dvh;padding:0 0 max(22px,env(safe-area-inset-bottom));display:flex;flex-direction:column;align-items:center;justify-content:center}
 .atlas-side{width:100%;min-height:0;padding:max(24px,env(safe-area-inset-top)) 20px 20px;border-radius:0;background:transparent;color:#123650;align-items:center;overflow:visible}
 .atlas-side::before,.atlas-side::after{display:none}
 .wordmark{color:#123650;gap:9px;justify-content:center}
 .wordmark-icon{width:46px;height:46px;padding:6px;border-radius:14px;background:#fff;box-shadow:0 4px 16px #137c9820}
 .wordmark-text{font-size:29px;letter-spacing:-1.2px}.wordmark-text b{color:#11945e}
 .side-content{display:none}.side-footer{display:block;color:#688697;font-size:11px;font-weight:650;margin-top:8px;letter-spacing:.02em}
 .atlas-main{position:relative;display:block;width:calc(100% - 32px);margin:0 16px;padding:27px 19px 19px;max-width:390px;border:1px solid #dbe9eb;border-radius:24px;box-shadow:0 12px 34px #165d7420;background:#fff;overflow:hidden}
 .atlas-main::before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#1264c7,#22c9a2)}
 .login-intro{text-align:center;margin-bottom:23px}.heading{font-size:26px;line-height:1.18;letter-spacing:-.04em;margin:0 0 7px}.subheading{font-size:13px;color:#627d8e}
 .login-form{gap:15px}.field-heading{margin-bottom:7px}.field-label,.forgot-link{font-size:12px}.input{height:51px;background:#f7fbfc;border:1px solid #d1e2e7;border-radius:11px}.input-icon{left:13px;color:#7393a6;width:19px;height:19px}.input{padding-left:42px}.password-input{padding-right:46px}
 .options{gap:6px}.remember,.secure-label{font-size:11px}.remember input{width:17px;height:17px}.login-button{min-height:52px;border-radius:12px;background:linear-gradient(112deg,#1266bf,#087f78);font-size:15px;box-shadow:0 6px 16px #0b719c30}
 .register-line{font-size:12px;margin-top:19px;padding-top:17px;line-height:1.5;border-top:1px solid #e2edef}.card-footer{margin-top:17px;font-size:11px;color:#8095a1}
}
@media(max-width:350px){.atlas-main{width:calc(100% - 24px);margin:0 12px;padding:23px 15px 16px}.heading{font-size:24px}.options{gap:4px}.secure-label{font-size:10px}.wordmark-text{font-size:26px}}
@media(max-width:760px) and (max-height:640px){.atlas{justify-content:flex-start}.atlas-side{padding-top:18px;padding-bottom:15px}.atlas-main{padding-top:21px}.login-intro{margin-bottom:17px}.login-form{gap:12px}.register-line{margin-top:15px;padding-top:13px}.card-footer{margin-top:13px}}

/* CIZPAY_LOGIN_SIGNATURE_V3 */
.atlas-art{display:none}
@media(max-width:760px){
 body{background:#f2f7fa}
 .atlas{max-width:none;width:100%;padding:0 0 max(18px,env(safe-area-inset-bottom));display:block;min-height:100dvh;background:linear-gradient(180deg,#0d294b 0 190px,#eef5f8 190px 100%)}
 .atlas-side{display:block;width:100%;max-width:none;min-height:0;position:relative;isolation:isolate;overflow:hidden;padding:max(19px,env(safe-area-inset-top)) 23px 42px;border-radius:0;background:radial-gradient(ellipse at 92% 67%,#137e8a 0,transparent 58%),linear-gradient(126deg,#10274b,#174a73 66%,#107f80);color:#fff}
 .atlas-side::before{display:block;inset:0;background:repeating-radial-gradient(ellipse at 104% 86%,transparent 0 20px,#a6f4e218 21px 22px,transparent 23px 36px);opacity:.8}
 .atlas-side::after{display:none}
 .wordmark{position:relative;z-index:2;gap:8px;color:#fff}.wordmark-icon{height:33px;width:33px;padding:4px;border-radius:9px;box-shadow:0 4px 10px #00182a30}.wordmark-text{font-size:25px;letter-spacing:-1px}.wordmark-text b{color:#81efc4}
 .side-footer{display:none}
 .side-content{display:block;position:relative;z-index:2;max-width:58%;margin:22px 0 0;pointer-events:none}
 .side-content h2{color:#fff;font-size:clamp(24px,7.1vw,32px);line-height:1.04;letter-spacing:-.045em;margin:0 0 9px}
 .side-content h2 em{display:block;color:#9ef1d3}
 .side-content p{display:block;font-size:11px;line-height:1.4;max-width:160px;color:#cfebed;margin:0}
 .side-features{display:none}
 .atlas-art{display:block;position:absolute;z-index:1;right:6px;bottom:23px;width:clamp(128px,43vw,190px);height:auto;object-fit:contain;filter:drop-shadow(0 9px 9px #06243944);pointer-events:none}
 .atlas-main{position:relative;z-index:3;display:block;width:calc(100% - 24px);max-width:420px;margin:-24px auto 0;background:#fff;border:1px solid #dce8eb;border-radius:25px;padding:25px 20px 18px;box-shadow:0 14px 35px #0b38551a;overflow:hidden}
 .atlas-main::before{display:none}
 .login-intro{text-align:left;margin-bottom:21px}
 .heading{font-size:27px;letter-spacing:-.048em;font-weight:850;line-height:1.14;margin:0 0 5px;color:#12334f}
 .subheading{font-size:13px;color:#6d8394}
 .login-form{gap:14px}.field-heading{margin-bottom:6px}.field-label,.forgot-link{font-size:12px}
 .input{height:51px;background:#f7fbfc;border:1px solid #d7e5e9;border-radius:13px;font-size:16px}.input:focus{background:#fff}.input-icon{color:#33798e}
 .options{gap:6px}.remember,.secure-label{font-size:11px}.remember input{border-radius:4px}
 .login-button{min-height:52px;border-radius:13px;position:relative;background:linear-gradient(110deg,#155ab6,#087e7d);font-size:15px;box-shadow:0 8px 20px #0c7e9b32}
 .login-button svg{position:absolute;right:17px;width:19px;height:19px}
 .register-line{font-size:12px;line-height:1.5;margin-top:17px;padding-top:16px;border-top:1px solid #e2ebef}
 .card-footer{font-size:10px;margin-top:16px;color:#91a2ae}
}
@media(max-width:350px){.atlas-side{padding-left:18px;padding-right:18px}.side-content h2{font-size:23px}.side-content p{font-size:10px}.atlas-art{right:3px;width:125px}.atlas-main{width:calc(100% - 18px);padding:21px 15px 16px}.heading{font-size:24px}}
@media(max-width:760px) and (max-height:640px){.atlas-side{padding-top:15px;padding-bottom:34px}.side-content{margin-top:15px}.side-content h2{font-size:24px}.side-content p{display:none}.atlas-art{width:118px;bottom:16px}.atlas-main{margin-top:-20px;padding-top:20px}.login-intro{margin-bottom:16px}.login-form{gap:12px}.register-line{margin-top:13px;padding-top:12px}.card-footer{margin-top:11px}}

/* CIZPAY_LOGIN_CLEAN_V4 */
.atlas-mobile-copy{display:none}
@media(max-width:760px){
 .atlas{background:#eef5f7;padding-bottom:max(15px,env(safe-area-inset-bottom))}
 .atlas-side{padding:max(17px,env(safe-area-inset-top)) 21px 35px;background:radial-gradient(ellipse at 100% 70%,#127d86 0%,transparent 65%),linear-gradient(112deg,#102e51 0%,#154969 100%);min-height:184px}
 .atlas-side::before{opacity:.38;background:repeating-radial-gradient(ellipse at 105% 90%,transparent 0 29px,#b5f4ef2b 30px 31px,transparent 32px 48px)}
 .wordmark{gap:8px}.wordmark-icon{width:31px;height:31px;border-radius:8px}.wordmark-text{font-size:24px}
 .side-content{margin-top:15px;max-width:56%}.side-content h2{font-size:25px;line-height:1.08;margin-bottom:8px;letter-spacing:-.035em}
 .side-content p:not(.atlas-mobile-copy){display:none}.side-content .atlas-mobile-copy{display:block;font-size:11.5px;line-height:1.4;font-weight:500;max-width:166px;color:#d7edf0}
 .atlas-art{width:clamp(126px,39vw,176px);right:11px;bottom:19px;filter:drop-shadow(0 6px 8px #06243930)}
 .atlas-main{width:calc(100% - 24px);margin:-22px auto 0;padding:22px 20px 17px;border-radius:22px;border:1px solid #e0eaed;box-shadow:0 9px 24px #1b536514}
 .login-intro{margin-bottom:20px}.heading{font-size:25px;font-weight:800;letter-spacing:-.036em;margin-bottom:6px}.subheading{font-size:13px;color:#647a8b;line-height:1.4}
 .login-form{gap:15px}.field-heading{margin-bottom:7px}.field-label,.forgot-link{font-size:12.5px;font-weight:700}
 .input{height:50px;border-color:#d5e3e9;background:#f9fcfd;border-radius:11px}.input::placeholder{color:#8598a6}.input-icon{color:#708c9e}
 .options{gap:6px;min-height:22px}.remember,.secure-label{font-size:11px;color:#526c7e}.login-button{min-height:51px;border-radius:11px;box-shadow:0 5px 13px #0c7e9b24}.login-button svg{right:16px}
 .register-line{font-size:12.5px;margin-top:17px;padding-top:16px;color:#607487}.card-footer{margin-top:15px;font-size:11px;color:#8195a3}
}
@media(max-width:350px){.atlas-side{padding-left:16px;padding-right:16px;min-height:173px}.side-content h2{font-size:23px}.side-content .atlas-mobile-copy{font-size:10.5px}.atlas-art{right:5px;width:120px}.atlas-main{width:calc(100% - 18px);padding:20px 15px 16px}.heading{font-size:23px}.field-label,.forgot-link{font-size:12px}}
@media(max-width:760px) and (max-height:640px){.atlas-side{min-height:153px;padding-top:12px;padding-bottom:29px}.side-content{margin-top:12px}.side-content h2{font-size:23px;margin:0}.side-content .atlas-mobile-copy{display:none}.atlas-art{width:116px;bottom:17px}.atlas-main{margin-top:-18px;padding-top:19px}.login-intro{margin-bottom:16px}.login-form{gap:12px}.card-footer{margin-top:11px}}

/* CIZPAY_LOGIN_MOBILE_NATIVE_V5 */
@media(max-width:760px){
 html,body{background:#fff;color:#17324a}
 .atlas{display:flex;flex-direction:column;max-width:460px;width:100%;min-height:100dvh;margin:0 auto;padding:0 0 max(16px,env(safe-area-inset-bottom));background:#fff}
 .atlas-side{display:grid;grid-template-columns:1fr auto;align-items:center;gap:12px;width:100%;min-height:0;padding:max(17px,env(safe-area-inset-top)) 20px 0;background:none;color:#15334d;overflow:visible;border-radius:0}
 .atlas-side::before,.atlas-side::after{display:none}
 .wordmark{display:inline-flex;position:static;color:#123650;gap:8px;justify-content:flex-start}
 .wordmark-icon{width:36px;height:36px;padding:3px;border-radius:10px;background:#f1f8ff;box-shadow:none}
 .wordmark-text{font-size:25px;letter-spacing:-1px}.wordmark-text b{color:#12955f}
 .side-footer{display:block;grid-column:2;grid-row:1;font-size:10px;line-height:1.2;margin:0;max-width:100px;color:#627f91;text-align:right;font-weight:650}
 .side-content{grid-column:1/-1;grid-row:2;display:flex;flex-direction:column;justify-content:center;position:relative;isolation:isolate;min-height:128px;width:100%;max-width:none;margin:0;padding:18px 42% 18px 16px;border:1px solid #cce6ea;border-radius:17px;overflow:hidden;background:radial-gradient(circle at 100% 90%,#c1f3e1 0,transparent 63%),linear-gradient(120deg,#edf5ff,#e8fbf4);pointer-events:none}
 .side-content::before{content:"";position:absolute;inset:0;z-index:-1;background:repeating-radial-gradient(ellipse at 93% 115%,transparent 0 21px,#1b90a51a 22px 23px,transparent 24px 38px)}
 .side-content h2{font-size:24px;line-height:1.08;letter-spacing:-.045em;color:#123650;margin:0 0 7px;font-weight:850}.side-content h2 em{display:block;color:#087d72}
 .side-content .atlas-mobile-copy{display:block;font-size:11px;line-height:1.4;color:#527486;margin:0;max-width:155px}
 .atlas-art{display:block;z-index:3;position:absolute;right:25px;bottom:4px;width:clamp(111px,36vw,153px);height:auto;filter:drop-shadow(0 5px 6px #0e687d20);pointer-events:none}
 .atlas-main{display:block;position:relative;width:100%;max-width:none;margin:0;padding:25px 21px 0;border:0;border-radius:0;box-shadow:none;background:transparent;overflow:visible}
 .atlas-main::before{display:none}
 .login-card{max-width:none}.login-intro{text-align:left;margin:0 0 20px}
 .heading{font-size:27px;line-height:1.15;margin-bottom:6px;color:#142f49}.subheading{font-size:13px;line-height:1.4;color:#6c8090}
 .login-form{gap:16px}.field-heading{margin-bottom:8px}.field-label,.forgot-link{font-size:13px}
 .input{height:52px;background:#fff;border-color:#d9e3ea;border-radius:10px;box-shadow:0 2px 4px #15334d06}.input-icon{color:#648294}.input:focus{background:#fafefe}
 .options{min-height:22px}.remember,.secure-label{font-size:11px;color:#557080}
 .login-button{height:52px;position:relative;border-radius:10px;background:#123e62;box-shadow:0 6px 16px #173d5c1a;color:#fff}.login-button svg{right:17px}
 .register-line{margin-top:20px;padding:0;border:0;font-size:12px;text-align:center;color:#6e8493}
 .register-line a{display:flex;align-items:center;justify-content:center;min-height:44px;margin-top:8px;padding:8px 10px;border:1px solid #b3d5d8;border-radius:10px;background:#f6fcfc;color:#087e74;font-size:13px;text-decoration:none}
 .card-footer{margin-top:18px;padding-top:0;font-size:11px;color:#8ba0af;text-align:center}
}
@media(max-width:350px){.atlas-side{padding-left:15px;padding-right:15px}.side-content{min-height:119px;padding-left:13px}.side-content h2{font-size:22px}.atlas-art{right:18px;width:109px}.atlas-main{padding:22px 16px 0}.heading{font-size:25px}}
@media(max-width:760px) and (max-height:640px){.atlas-side{padding-top:13px;gap:9px}.side-content{min-height:108px;padding-top:13px;padding-bottom:13px}.side-content h2{font-size:22px;margin-bottom:5px}.atlas-art{width:106px;bottom:3px}.atlas-main{padding-top:19px}.login-intro{margin-bottom:15px}.login-form{gap:12px}.register-line{margin-top:15px}.card-footer{margin-top:12px}}

</style>
</head>
<body>
<main class="atlas">
<section class="atlas-side" aria-label="CizPay">
<a href="{{ url('/') }}" class="wordmark" aria-label="CizPay home"><svg class="wordmark-icon" viewBox="0 0 72 72" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true">
                    <path d="M53 15 A27 27 0 1 0 53 57" stroke="#1264F3" stroke-width="10" stroke-linecap="round"/>
                    <path d="M17 24 A26 26 0 0 1 39 9" stroke="#13BDF2" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M8 53 Q22 66 40 55" stroke="#18C957" stroke-width="3" stroke-linecap="round"/>
                    <path d="M31 30 L62 20 L47 51 L40 38 Z" fill="#16C653"/>
                    <path d="M40 38 L62 20" stroke="#B9FFD0" stroke-width="2" stroke-linecap="round"/>
                </svg><span class="wordmark-text">Ciz<b>Pay</b></span></a>
<div class="side-content"><h2>Payments, <em>simplified.</em></h2><p>Manage UPI payments, payment links and merchant accounts from your dashboard.</p><p class="atlas-mobile-copy">Track payments and manage UPI accounts.</p><div class="side-features"><span class="side-feature"><i aria-hidden="true">✓</i> UPI payment links</span><span class="side-feature"><i aria-hidden="true">✓</i> Payment tracking</span></div></div>
<img class="atlas-art" src="{{ url('/public/cizpay-login-hero.webp') }}" alt="" width="420" height="420" decoding="async"><span class="side-footer">CizPay · UPI Payment Gateway</span>
</section>
<section class="atlas-main" aria-labelledby="login-heading">
<div class="login-card"><div class="card-content"><div class="login-intro">
                    
                    <h2 class="heading" id="login-heading">Sign in to CizPay</h2>
                    <p class="subheading">Enter your account details to continue.</p>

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
                        <span>Sign in</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>

                @if (config('auth.allow_registration', false))
                    <div class="register-line">New to CizPay? <a href="{{ route('register') }}">Create a free account</a></div>
                @endif
            </div>
<footer class="card-footer">© {{ date('Y') }} CizPay</footer></div>
</section>
</main>
<script nonce="{{ $csp_nonce ?? '' }}">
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

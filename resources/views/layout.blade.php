<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>All Seasons · Uttarakhand Car Rental</title>
<style>
*{box-sizing:border-box}body{margin:auto;background:#f4f4ed;color:#173d37;font:16px/1.55 system-ui}main,header{max-width:1100px;margin:auto;padding:22px 5%}header,.line,nav{display:flex;align-items:center;gap:14px;flex-wrap:wrap}header,.line{justify-content:space-between}header{border-bottom:1px solid #ccd6ce}header a:first-child{font: bold 23px Georgia}h1,h2{font:normal clamp(34px,5vw,58px)/1.08 Georgia;margin:16px 0 26px}h2{font-size:26px;margin:8px 0 16px}a{color:inherit;text-underline-offset:4px}header a,nav a{text-decoration:none}section,article,.choice{background:white;border:1px solid #d6dfd8;border-radius:16px;padding:22px;margin:14px 0}article,.selected{background:#123e36;color:white}small{letter-spacing:2px;text-transform:uppercase;font-weight:600}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(210px,100%),1fr));gap:14px}input,select,button,.button{font:inherit;color:inherit;padding:11px;border:1px solid #bfcec4;border-radius:9px;background:white;width:100%;margin:5px 0 12px}button,.button{background:#145747;color:white;border:0;font-weight:600;cursor:pointer;width:auto;padding:11px 20px;display:inline-block;text-decoration:none}label{display:block;font-weight:550}input[type=radio]{width:auto;accent-color:#145747}.choice{cursor:pointer;margin:0;padding:14px}.choice:has(:checked){outline:2px solid #156850;background:#ecf6eb}img{width:100%;height:148px;object-fit:contain}nav a{padding:8px;border-radius:7px}p{overflow-wrap:anywhere}.notice{background:#fff0cd;padding:14px;border-radius:9px;color:#733b12}.muted{color:#516960}.danger{background:#8b3629}hr{border:0;border-top:1px solid #d6dfd8}button:hover{filter:brightness(1.2)}@media print{header,button,.button,.screen,nav{display:none}article{color:black;background:white}}
</style>
<header><a href="/">All Seasons / Car Rental</a>
@if(session('staff'))
<a href="/admin">Dashboard</a><form method="post" action="/logout">@csrf<button>Sign out</button></form>
@else
<a href="/login">Staff login</a>
@endif
</header><main>
@if($errors->any())<p class="notice">{{ $errors->first() }}</p>@endif
@if(session('saved'))<p class="notice">{{ session('saved') }}</p>@endif
@yield('body')
</main></html>


<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>{{ $title ?? 'GazaEdu' }}</title>
<style>
:root{--bg:#0e0f13;--card:#161823;--txt:#f2f5f7;--muted:#9aa3b2;--pri:#4f46e5;--ok:#16a34a;--bad:#ef4444;}
*{box-sizing:border-box} body{margin:0;background:var(--bg);color:var(--txt);font-family:system-ui,-apple-system,Segoe UI,Roboto}
a{color:inherit;text-decoration:none}
.container{max-width:1100px;margin:24px auto;padding:0 16px}
.nav{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.btn{background:var(--pri);padding:8px 12px;border-radius:10px;border:none;color:#fff;cursor:pointer;display:inline-block}
.btn.ghost{background:transparent;border:1px solid #3b3f53}
.badge{display:inline-block;background:#24273a;border:1px solid #303449;color:#cdd3e0;border-radius:999px;padding:4px 10px;margin-inline-end:6px}
.card{background:var(--card);border:1px solid #262a40;border-radius:16px;padding:16px;margin-bottom:12px;box-shadow:0 10px 30px rgba(0,0,0,.25)}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:8px;border-bottom:1px solid #2a2f46}
input,select,textarea{width:100%;background:#0e1120;border:1px solid #2a2f46;border-radius:10px;color:#e6ebf2;padding:8px}
.grid{display:grid;gap:10px}
.cols-2{grid-template-columns:1fr 1fr}
.cols-3{grid-template-columns:1fr 1fr 1fr}
.cols-4{grid-template-columns:1fr 1fr 1fr 1fr}
.alert{background:#111423;border:1px solid #2a2f46;color:#e6ebf2;border-radius:12px;padding:10px}
.mono{font-family:ui-monospace,Consolas,monospace}
.pill{display:inline-block;background:#0f1324;padding:4px 10px;border-radius:999px;border:1px solid #263056;color:#9db4ff}
.icon-admin{position:fixed;inset-inline-end:14px;inset-block-start:14px;font-size:22px}
</style>
</head>
<body>
<div class="container">
  <div class="nav">
    <div><a href="/my"><strong>GazaEdu</strong></a></div>
    <div>
      <a href="/admin" title="لوحة الإدمن" class="icon-admin">⚙️</a>
      @auth
      <form action="/logout" method="post" style="display:inline">@csrf<button class="btn" style="margin-inline-start:8px">خروج</button></form>
      @else
      <a class="btn" href="/login-pin">دخول</a>
      @endauth
    </div>
  </div>
  {{ $slot }}
</div>
</body>
</html>

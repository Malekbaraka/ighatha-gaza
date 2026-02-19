
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>دخول الأدمن</title>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.card{max-width:380px;margin:60px auto;background:#fff;padding:24px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}input{width:100%;padding:10px;border:1px solid #ddd;border-radius:12px}label{display:block;margin:.5rem 0}.btn{width:100%;padding:10px;border:none;background:#000;color:#fff;border-radius:12px;cursor:pointer}</style></head>
<body><div class="card"><h2 style="margin:0 0 12px">تسجيل دخول الأدمن</h2>
@if ($errors->any()) <div style="color:#b91c1c">{{ $errors->first() }}</div> @endif
<form method="post" action="/admin/login">@csrf
  <label>البريد الإلكتروني <input type="email" name="email" required></label>
  <label>كلمة المرور <input type="password" name="password" required></label>
  <button class="btn">دخول</button>
</form>
<div style="margin-top:10px"><a href="/admin/setup">إنشاء أدمن</a></div>
</div></body></html>

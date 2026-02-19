<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>تسجيل الدخول - PIN</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>body{font-family:system-ui; background:#0b0d12; color:#eaeaea; display:flex; align-items:center; justify-content:center; height:100vh; margin:0}
.card{background:#111826;border:1px solid #1f2a3a;border-radius:14px;padding:20px; width:360px}
input,button{width:100%;padding:10px;border-radius:8px;border:1px solid #334; background:#0f172a; color:#eaeaea;margin:8px 0}
button{background:#2563eb; border:none; cursor:pointer}
a{color:#93c5fd}
.small{opacity:.8}
</style></head><body>
<div class="card">
  <h2>تسجيل الدخول بالهوية + PIN</h2>
  @if(session('error'))<div class="small" style="color:#fca5a5">{{ session('error') }}</div>@endif
  <form method="post" action="/login-pin">@csrf
    <label>رقم الهوية</label>
    <input name="id_number" value="{{ old('id_number') }}" required>
    <label>PIN (أربع خانات)</label>
    <input name="pin" minlength="4" maxlength="4" required inputmode="numeric" pattern="\d{4}">
    <button>دخول</button>
  </form>
  <div class="small">ليس لديك حساب؟ <a href="/register">تسجيل طالب جديد</a></div>
</div>
</body></html>

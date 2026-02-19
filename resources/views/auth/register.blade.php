<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>تسجيل طالب</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>body{font-family:system-ui; background:#0b0d12; color:#eaeaea; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0}
.card{background:#111826;border:1px solid #1f2a3a;border-radius:14px;padding:20px; width:420px}
input,select,button{width:100%;padding:10px;border-radius:8px;border:1px solid #334; background:#0f172a; color:#eaeaea;margin:8px 0}
button{background:#2563eb; border:none; cursor:pointer}
.small{opacity:.8}
</style></head><body>
<div class="card">
  <h2>تسجيل طالب جديد</h2>
  @if($errors->any())<div class="small" style="color:#fca5a5">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <form method="post" action="/register">@csrf
    <label>الاسم الكامل</label>
    <input name="full_name" value="{{ old('full_name') }}" required>
    <label>رقم الهوية (9 أرقام)</label>
    <input name="id_number" value="{{ old('id_number') }}" required minlength="9" maxlength="9" inputmode="numeric" pattern="\d{9}">
    <label>PIN (أربع خانات)</label>
    <input name="pin" minlength="4" maxlength="4" required inputmode="numeric" pattern="\d{4}">
    <label>الصف</label>
    <select name="grade_id">
      <option value="">— لاحقًا —</option>
      @foreach($grades as $g)
        <option value="{{ $g->id }}">{{ $g->name ?? $g->number }}</option>
      @endforeach
    </select>
    <label>الفرع (اختياري)</label>
    <input name="stream" value="{{ old('stream') }}">
    <button>تسجيل</button>
  </form>
  <div class="small">لديك حساب؟ <a href="/login-pin">تسجيل الدخول</a></div>
</div>
</body></html>

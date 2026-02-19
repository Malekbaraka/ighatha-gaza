@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
    --ink: #0f172a;
    --muted: #64748b;
    --glass: rgba(255, 255, 255, .7);
  }

  body {
    background:
      radial-gradient(1200px 520px at 110% -10%, rgba(44, 116, 221, .12), transparent 60%),
      radial-gradient(900px 420px at -10% 110%, rgba(44, 116, 221, .08), transparent 55%),
      linear-gradient(180deg, #f7f9ff 0%, #eef3ff 100%);
    min-height: 100vh;
  }

  .hero {
    display: grid;
    place-items: center;
    padding: 48px 16px;
  }

  .brand {
    display: flex;
    align-items: center;
    gap: 12px;
    justify-content: center;
    margin-bottom: 18px;
  }

  .brand .logo {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary), #6aa0ff);
    box-shadow: 0 8px 24px rgba(44, 116, 221, .35);
  }

  .brand .title {
    font-weight: 900;
    font-size: 1.6rem;
    color: var(--primary);
    letter-spacing: .3px;
  }

  .cardx {
    width: min(720px, 100%);
    background: var(--glass);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(44, 116, 221, .12);
    border-radius: 20px;
    box-shadow: 0 24px 60px rgba(44, 116, 221, .18);
    padding: 22px;
  }

  .cardx h1 {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--ink);
    margin-bottom: 8px;
  }

  .sub {
    color: var(--muted);
    margin-bottom: 18px;
  }

  .hint {
    color: #0b3a9e;
    font-size: .95rem;
  }

  .form-label {
    font-weight: 700;
    color: var(--ink);
  }

  .form-control {
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(15, 23, 42, .12);
  }

  .form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 .2rem rgba(44, 116, 221, .15);
  }

  .btn-primary {
    background: var(--primary);
    border-color: var(--primary);
    border-radius: 12px;
    padding: 12px 16px;
    font-weight: 700;
    box-shadow: 0 8px 18px rgba(44, 116, 221, .25);
  }

  .btn-primary:disabled {
    opacity: .65;
  }

  .meta-line {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
    color: var(--muted);
    font-size: .9rem;
  }

  .chip {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    background: #e9f2ff;
    border: 1px solid #cfe2ff;
    color: #0b3a9e;
    padding: .25rem .6rem;
    border-radius: 999px;
    font-weight: 700;
  }

  @media (max-width:576px) {
    .brand .title {
      font-size: 1.3rem;
    }

    .cardx {
      padding: 18px;
    }
  }

  /* للطباعة */
  @media print {

    nav,
    .hero .brand,
    .meta-line,
    .note,
    .btn-primary {
      display: none !important;
    }

    body {
      background: #fff !important;
    }

    .cardx {
      box-shadow: none;
      border: 1px solid #ddd;
    }
  }
</style>

<div class="hero" dir="rtl">
  {{-- العلامة --}}
  <div class="brand">
    <div class="logo"></div>
    <div class="title">بوابة الاستعلام عن الطلب</div>
  </div>

  {{-- البطاقة --}}
  <div class="cardx">
    <h1>أدخل رقم الهوية للاستعلام</h1>
    <div class="sub">تحقّق سريع لحالة طلبك وإجمالي مرات الاستلام لكل نوع مساعدة.</div>

    {{-- تنبيهات --}}
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('beneficiaries.inquiry') }}" class="d-grid gap-3" novalidate>
      @csrf

      <div>
        <label for="nid" class="form-label">رقم الهوية</label>
        <input
          id="nid"
          name="national_id"
          type="text"
          inputmode="numeric"
          pattern="\d*"
          dir="ltr"
          maxlength="10"
          class="form-control @error('national_id') is-invalid @enderror"
          placeholder="مثال: 0123456789"
          value="{{ old('national_id') }}"
          autocomplete="off"
          required>
        <div class="form-text hint mt-1">
          • يُسمح بـ <strong>9 أو 10 أرقام</strong> — سنحوّل الأرقام العربية (٠١٢…) إلى إنجليزية تلقائيًا.<br>
          • الرجاء إدخال رقمك بدقّة لتجنّب رفض الاستعلام.
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
        <div class="meta-line">
          <span class="chip">⚡ فوري</span>
          <span>التحقّق محدود بـ <strong>12</strong> محاولة لكل دقيقة.</span>
        </div>
        <button class="btn btn-primary" id="submitBtn" type="submit">
          🔎 تحقّق الآن
        </button>
      </div>
    </form>

    {{-- ملاحظة خصوصية --}}
    <div class="note mt-3" style="color:#475569; font-size:.9rem;">
      * تُستخدم بياناتك حصريًا لأغراض التحقق من أهلية المساعدات وتوزيعها.
    </div>
  </div>
</div>

<script>
  (function() {
    const arabicToEn = s => s.replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d))
      .replace(/\D+/g, '');
    const $nid = document.getElementById('nid');
    const $btn = document.getElementById('submitBtn');

    function validate() {
      // طبيع الأرقام + قصّ على 10 خانات
      const norm = arabicToEn($nid.value).slice(0, 10);
      $nid.value = norm;

      // صالح إذا 9 أو 10 أرقام
      const ok = /^\d{9,10}$/.test(norm);
      $btn.disabled = !ok;

      // نمط مظهر بسيط
      $nid.classList.toggle('is-invalid', !ok && norm.length > 0);
      $nid.classList.toggle('is-valid', ok);
    }

    $nid.addEventListener('input', validate);
    $nid.addEventListener('blur', validate);
    document.addEventListener('DOMContentLoaded', validate);
  })();
</script>
@endsection
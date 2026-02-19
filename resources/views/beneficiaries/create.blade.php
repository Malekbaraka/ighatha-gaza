@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
    --ink: #0f172a;
    --muted: #64748b;
    --glass: rgba(255, 255, 255, .75);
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
    width: min(860px, 100%);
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
    margin-bottom: 10px;
  }

  .sub {
    color: var(--muted);
    margin-bottom: 18px;
  }

  .form-label {
    font-weight: 700;
    color: var(--ink);
  }

  .form-control,
  .form-select {
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(15, 23, 42, .12);
  }

  .form-control:focus,
  .form-select:focus {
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

  .hint {
    color: #0b3a9e;
    font-size: .95rem;
  }

  .muted {
    color: var(--muted);
  }

  @media (max-width:576px) {
    .brand .title {
      font-size: 1.3rem;
    }

    .cardx {
      padding: 18px;
    }
  }

  @media print {

    nav,
    .brand,
    .note {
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
    <div class="title">تسجيل مستفيد جديد</div>
  </div>

  {{-- البطاقة --}}
  <div class="cardx">
    <h1>املأ بياناتك بدقّة</h1>
    <div class="sub">سنستخدم هذه البيانات للتحقق من الأهلية وتحديث سجلات الاستلام.</div>

    {{-- تنبيهات --}}
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ route('beneficiaries.store') }}" class="needs-validation" novalidate>
      @csrf

      <div class="row g-3">
        {{-- الاسم الكامل (بدون شروط خاصة) --}}
        <div class="col-12">
          <label class="form-label" for="full_name">الاسم الكامل</label>
          <input type="text" class="form-control @error('full_name') is-invalid @enderror"
            id="full_name" name="full_name" placeholder="مثال: أحمد محمد علي يوسف"
            value="{{ old('full_name') }}" required>
          @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- رقم الهوية (9 أرقام) --}}
        <div class="col-md-6">
          <label class="form-label" for="national_id">رقم الهوية (9 أرقام)</label>
          <input type="text" inputmode="numeric" pattern="\d*" dir="ltr" maxlength="9"
            class="form-control @error('national_id') is-invalid @enderror"
            id="national_id" name="national_id" placeholder="012345678"
            value="{{ old('national_id') }}" required>
          <div class="form-text hint mt-1">• سنحوّل الأرقام العربية (٠١٢…) إلى إنجليزية تلقائيًا • يجب أن تكون 9 أرقام.</div>
          @error('national_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- الجوال --}}
        <div class="col-md-6">
          <label class="form-label" for="phone">رقم الجوال (10 أرقام)</label>
          <input type="text" inputmode="numeric" pattern="\d*" dir="ltr" maxlength="10"
            class="form-control @error('phone') is-invalid @enderror"
            id="phone" name="phone" placeholder="059XXXXXXXX"
            value="{{ old('phone') }}" required>
          <div class="form-text hint mt-1">• 10 أرقام تبدأ عادة بـ 059/056 • سنحذف أي مسافات.</div>
          @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- تاريخ الميلاد --}}
        <div class="col-md-6">
          <label class="form-label" for="birth_date">تاريخ الميلاد</label>
          <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
            id="birth_date" name="birth_date" max="{{ now()->format('Y-m-d') }}"
            value="{{ old('birth_date') }}" required>
          <div class="form-text muted">يجب أن يكون قبل تاريخ اليوم.</div>
          @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- المحافظة --}}
        <div class="col-md-6">
          <label class="form-label" for="governorate">المحافظة</label>
          <select class="form-select @error('governorate') is-invalid @enderror"
            id="governorate" name="governorate" required>
            <option value="">اختر المحافظة</option>
            @foreach (['غزة','الشمال','الوسطى','خانيونس','رفح'] as $g)
            <option value="{{ $g }}" @selected(old('governorate')==$g)>{{ $g }}</option>
            @endforeach
          </select>
          @error('governorate') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- المنطقة (اختياري) --}}
        <div class="col-md-6">
          <label class="form-label" for="area">المنطقة (اختياري)</label>
          <input type="text" class="form-control @error('area') is-invalid @enderror"
            id="area" name="area" placeholder="مثال: الرمال الجنوبي"
            value="{{ old('area') }}">
          @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- عدد الأفراد --}}
        <div class="col-md-6">
          <label class="form-label" for="family_members">عدد الأفراد</label>
          <input type="number" min="1" max="11"
            class="form-control @error('family_members') is-invalid @enderror"
            id="family_members" name="family_members" placeholder="من 1 إلى 11"
            value="{{ old('family_members') }}" required>
          <div class="form-text muted">الحد الأقصى: 11.</div>
          @error('family_members') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-between mt-4 flex-wrap gap-2">
        <div class="muted note">* باستخدامك هذه الصفحة، فأنت توافق على استخدام بياناتك لأغراض الإغاثة فقط.</div>
        <button class="btn btn-primary" id="submitBtn" type="submit">⬅︎ إرسال الطلب</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function() {
    const arDigits = '٠١٢٣٤٥٦٧٨٩';
    const arabicToEn = s => s.replace(/[٠-٩]/g, d => arDigits.indexOf(d)).replace(/\D+/g, '');
    const trimSpacesOnce = s => (s || '').toString().replace(/\s{2,}/g, ' ').trim(); // دمج المسافات المتتالية فقط عند الانتهاء

    const $name = document.getElementById('full_name');
    const $id = document.getElementById('national_id');
    const $ph = document.getElementById('phone');
    const $fm = document.getElementById('family_members');
    const $bd = document.getElementById('birth_date');
    const $gov = document.getElementById('governorate');
    const $btn = document.getElementById('submitBtn');

    function normInputs() {
      // ⚠️ لا نلمس الاسم أثناء الكتابة حتى لا نحذف المسافة التي يكتبها المستخدم
      $id.value = arabicToEn($id.value).slice(0, 9); // 9 أرقام فقط
      $ph.value = arabicToEn($ph.value).slice(0, 10); // الجوال 10

      if ($fm.value !== '') {
        let n = parseInt($fm.value, 10);
        if (isNaN(n) || n < 1) n = 1;
        if (n > 11) n = 11;
        $fm.value = n;
      }
    }

    function valid() {
      const idOk = /^\d{9}$/.test($id.value); // 9 أرقام
      const phOk = /^\d{10}$/.test($ph.value); // 10 للجوال
      const fmOk = /^\d+$/.test($fm.value) && +$fm.value >= 1 && +$fm.value <= 11;
      const bdOk = !!$bd.value && new Date($bd.value) <= new Date();
      const govOk = !!$gov.value;
      const nameOk = ($name.value || '').trim().length > 0; // الاسم مطلوب فقط

      $id.classList.toggle('is-invalid', !idOk && $id.value.length > 0);
      $ph.classList.toggle('is-invalid', !phOk && $ph.value.length > 0);
      $fm.classList.toggle('is-invalid', !fmOk && $fm.value !== '');
      $bd.classList.toggle('is-invalid', !bdOk && $bd.value !== '');
      $gov.classList.toggle('is-invalid', !govOk);

      return idOk && phOk && fmOk && bdOk && govOk && nameOk;
    }

    function onInput() {
      normInputs();
      $btn.disabled = !valid();
    }

    // ✅ اسم المستخدم: لا ننظّفه أثناء الكتابة، فقط عند الخروج من الحقل
    $name.addEventListener('blur', () => {
      $name.value = trimSpacesOnce($name.value);
      $btn.disabled = !valid();
    });

    [$id, $ph, $fm, $bd, $gov, $name].forEach(el => {
      el.addEventListener('input', onInput);
    });

    document.addEventListener('DOMContentLoaded', onInput);
  })();
</script>
@endsection
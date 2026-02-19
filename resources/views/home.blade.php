@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
    --ink: #0f172a;
    --muted: #667085;
    --bg: #0b1a37;
    --glass: #0d1f45cc;
  }

  body {
    background: #0f1f41;
  }

  /* ===== HERO ===== */
  .hero {
    position: relative;
    overflow: hidden;
    color: #fff;
    background:
      radial-gradient(1200px 600px at 120% -10%, rgba(44, 116, 221, .35), transparent 60%),
      radial-gradient(900px 480px at -20% 120%, rgba(44, 116, 221, .25), transparent 55%),
      linear-gradient(135deg, #132758 0%, #0b1a37 100%);
    padding: clamp(36px, 6vw, 80px) 0;
    border-bottom: 1px solid rgba(255, 255, 255, .08);
  }

  .pattern {
    position: absolute;
    inset: 0;
    opacity: .08;
    pointer-events: none;
    background-image:
      linear-gradient(90deg, rgba(255, 255, 255, .7) 1px, transparent 1px),
      linear-gradient(0deg, rgba(255, 255, 255, .7) 1px, transparent 1px);
    background-size: 28px 28px;
  }

  .brand-mark {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    flex: 0 0 56px;
    background: linear-gradient(135deg, var(--primary), #6aa0ff);
    box-shadow: 0 10px 28px rgba(44, 116, 221, .5);
  }

  .hero-title {
    font-weight: 900;
    letter-spacing: .2px;
    line-height: 1.15;
  }

  .hero-sub {
    opacity: .9;
  }

  /* CTA cards */
  .cta-grid {
    display: grid;
    gap: 12px;
    grid-template-columns: 1fr;
  }

  @media(min-width:768px) {
    .cta-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  .card-cta {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
    padding: 18px;
    border-radius: 16px;
    text-decoration: none;
    background: linear-gradient(180deg, #162c5f 0%, #0f224d 100%);
    border: 1px solid rgba(255, 255, 255, .08);
    color: #eaf1ff;
    box-shadow: 0 14px 40px rgba(44, 116, 221, .18);
    transition: .2s ease;
    position: relative;
    overflow: hidden;
  }

  .card-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 60px rgba(44, 116, 221, .25);
  }

  .card-cta .icon {
    font-size: 1.2rem;
    background: #e9f2ff1a;
    border: 1px solid #ffffff26;
    color: #cfe2ff;
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 10px;
  }

  .card-cta .title {
    font-weight: 800;
    color: #ffffff;
    margin: 0;
  }

  .card-cta .text {
    color: #b9c7ee;
    margin: 0;
  }

  .card-cta .arrow {
    position: absolute;
    inset-inline-end: 16px;
    inset-block-end: 14px;
    opacity: .7;
  }

  /* quick stats */
  .qstats {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 10px;
  }

  .qstat {
    background: #0f224d;
    border: 1px solid rgba(255, 255, 255, .1);
    color: #dfe8ff;
    border-radius: 12px;
    padding: 10px 12px;
    min-width: 120px;
    text-align: center;
  }

  .qstat .val {
    font-weight: 900;
    font-size: 1.25rem;
    color: #ffffff;
  }

  .qstat .lbl {
    font-size: .85rem;
    color: #b9c7ee;
  }

  /* ===== CONTENT SECTIONS ===== */
  .section {
    padding: clamp(28px, 5vw, 56px) 0;
    background: #f7f9ff;
  }

  /* features */
  .feature {
    background: #ffffff;
    border: 1px solid rgba(44, 116, 221, .12);
    border-radius: 16px;
    padding: 18px;
    height: 100%;
    box-shadow: 0 10px 26px rgba(44, 116, 221, .08);
    transition: .2s ease;
  }

  .feature:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 40px rgba(44, 116, 221, .12);
  }

  .feat-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    color: #0b3a9e;
    background: #eef4ff;
    border: 1px solid #d8e5ff;
  }

  .feat-title {
    font-weight: 800;
    color: #0b3a9e;
    margin: 10px 0 6px;
  }

  .feat-text {
    color: #667085;
  }

  /* vertical timeline */
  .timeline {
    position: relative;
    padding-inline-start: 18px;
  }

  .timeline::before {
    content: "";
    position: absolute;
    inset-block: 0;
    inset-inline-start: 8px;
    width: 2px;
    background: linear-gradient(#cfe2ff, #9fbaf7);
  }

  .step {
    position: relative;
    padding: 12px 12px 12px 0;
    margin-bottom: 10px;
    background: #ffffff;
    border: 1px solid rgba(44, 116, 221, .12);
    border-radius: 14px;
    box-shadow: 0 8px 18px rgba(44, 116, 221, .08);
  }

  .step::before {
    content: attr(data-step);
    position: absolute;
    inset-inline-start: -3px;
    inset-block-start: 12px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #2c74dd;
    color: #fff;
    font-size: .8rem;
    font-weight: 900;
    box-shadow: 0 0 0 4px #eaf0ff;
  }

  .step h6 {
    margin: 0;
    font-weight: 800;
    color: #0f172a;
  }

  .step p {
    margin: 4px 0 0;
    color: #667085;
    font-size: .95rem;
  }

  /* admin link */
  .admin-entry {
    position: fixed;
    z-index: 50;
    bottom: 14px;
    inset-inline-start: 14px;
    opacity: .5;
  }

  .admin-entry a {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    text-decoration: none;
    padding: .3rem .55rem;
    border-radius: 10px;
    font-size: .88rem;
    color: #3b5db0;
    background: #eaf1ff;
    border: 1px solid #cfe2ff;
  }

  .admin-entry:hover {
    opacity: 1;
  }
</style>

<div dir="rtl">
  {{-- ===== HERO ===== --}}
  <section class="hero">
    <div class="pattern"></div>
    <div class="container position-relative">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="d-flex align-items-center gap-3 mb-2">
            <div class="brand-mark"></div>
            <div style="font-weight:900; letter-spacing:.3px;">منصّة <span style="color:#cfe2ff">إغاثة غزة</span></div>
          </div>

          <h1 class="hero-title mb-2">
            إدارة المساعدات الإنسانية بأسلوب <span style="color:#cfe2ff">منظّم وشفّاف</span>
          </h1>
          <p class="hero-sub mb-3">
            سجّل كمستفيد أو تحقّق من حالتك، واعرف آخر تاريخ استلام لكل نوع مساعدة — بسهولة تامة.
          </p>

          <div class="cta-grid">
            <a class="card-cta" href="{{ route('beneficiaries.create') }}">
              <div class="icon">✍️</div>
              <h5 class="title">تسجيل مستفيد</h5>
              <p class="text">أدخل بياناتك بدقّة (اسم رباعي، هوية 9 أرقام، جوال 10، محافظة…).</p>
              <div class="arrow">⬅︎</div>
            </a>
            <a class="card-cta" href="{{ route('beneficiaries.inquiry.form') }}">
              <div class="icon">🔎</div>
              <h5 class="title">الاستعلام عن الطلب</h5>
              <p class="text">اعرف الحالة (مقبول/مرفوض/قيد المراجعة) وآخر تاريخ استلام لكل نوع.</p>
              <div class="arrow">⬅︎</div>
            </a>
          </div>

          <div class="qstats">
            <div class="qstat">
              <div class="val">{{ isset($stats['beneficiaries']) ? number_format($stats['beneficiaries']) : '—' }}</div>
              <div class="lbl">إجمالي المستفيدين</div>
            </div>
            <div class="qstat">
              <div class="val">{{ isset($stats['accepted']) ? number_format($stats['accepted']) : '—' }}</div>
              <div class="lbl">مقبولون</div>
            </div>
            <div class="qstat">
              <div class="val">{{ isset($stats['deliveries']) ? number_format($stats['deliveries']) : '—' }}</div>
              <div class="lbl">مرّات تسليم</div>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="text-white">
            <div class="mb-3" style="font-weight:800;">لماذا هذه المنصة؟</div>
            <div class="row g-2">
              <div class="col-12">
                <div class="d-flex align-items-start gap-2">
                  <div class="badge bg-light text-dark">1</div>
                  <div>التسجيل للحصول على المساعدة بسهولة من اغاثة غزه</div>
                </div>
              </div>
              <div class="col-12">
                <div class="d-flex align-items-start gap-2">
                  <div class="badge bg-light text-dark">2</div>
                  <div>سهولة الاستعلام عن طلبي</div>
                </div>
              </div>
              <div class="col-12">
                <div class="d-flex align-items-start gap-2">
                  <div class="badge bg-light text-dark">3</div>
                  <div>مؤسسة تعمل بشفافية ومصداقية تامة</div>
                </div>
              </div>
            </div>
          </div>
        </div> {{-- col --}}
      </div> {{-- row --}}
    </div> {{-- container --}}
  </section>

  {{-- ===== FEATURES ===== --}}
  <section class="section">
    <div class="container">
      <div class="text-center mb-4">
        <h2 style="font-weight:900; color:#0f172a;">ماذا يقدّم الموقع؟</h2>
        <div class="text-muted">تجربة مبسّطة للمستفيد وإدارة مرنة للفريق</div>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <div class="feature h-100">
            <div class="feat-icon">📝</div>
            <div class="feat-title">تسجيل موحّد ودقيق</div>
            <div class="feat-text">اسم رباعي، هوية 9 أرقام، جوال 10، ميلاد قبل اليوم، محافظة من قائمة جاهزة.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature h-100">
            <div class="feat-icon">🔎</div>
            <div class="feat-title">استعلام شفاف</div>
            <div class="feat-text">حالتك وإجمالي المرّات وتاريخ آخر استلام لكل نوع — بواجهة RTL أنيقة.</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature h-100">
            <div class="feat-icon">⚙️</div>
            <div class="feat-title">إدارة المساعدات</div>
            <div class="feat-text">أنواع مساعدة قابلة للإضافة، فلاتر، وزيادة/تعيين مرّات الاستلام فرديًا وجماعيًا.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===== TIMELINE ===== --}}
  <section class="section" style="padding-top:0;">
    <div class="container">
      <div class="row g-3">
        <div class="col-lg-6">
          <h4 style="font-weight:900; color:#0f172a;" class="mb-2">خطوات العمل</h4>
          <div class="timeline">
            <div class="step" data-step="1">
              <h6>تسجيل مستفيد</h6>
              <p>أدخل بياناتك بدقة؛ نطبّع الأرقام ونتحقق من الأطوال والشروط.</p>
            </div>
            <div class="step" data-step="2">
              <h6>مراجعة الطلب</h6>
              <p>الإدارة تحدّث الحالة (مقبول/مرفوض/قيد المراجعة) وتتابع السجلات.</p>
            </div>
            <div class="step" data-step="3">
              <h6>الاستعلام والاستلام</h6>
              <p>تحقّق من حالتك وآخر تاريخ استلام لكل نوع مساعدة بسهولة.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6 d-grid align-content-center">
          <div class="p-3" style="background:#ffffff; border:1px solid rgba(44,116,221,.12); border-radius:16px;">
            <h5 class="mb-2" style="font-weight:800; color:#0f172a;">جاهز للبدء؟</h5>
            <p class="text-muted mb-3">اضغط على الخيار المناسب وانطلق الآن.</p>
            <div class="d-flex gap-2 flex-wrap">
              <a href="{{ route('beneficiaries.create') }}" class="btn btn-primary">✍️ تسجيل مستفيد</a>
              <a href="{{ route('beneficiaries.inquiry.form') }}" class="btn btn-outline-primary">🔎 الاستعلام</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Admin (صغير وخفي) --}}
  <div class="admin-entry">
    <a href="{{ route('login') }}" title="دخول الإدارة">🔒 دخول الإدارة</a>
  </div>
</div>
@endsection
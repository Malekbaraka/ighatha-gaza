@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
    --ink: #101828;
    --muted: #667085;
    --ring: rgba(44, 116, 221, .15);
    --card: #ffffff;
    --bg1: #f7f9ff;
    --bg2: #eef3ff;
  }

  body {
    background:
      radial-gradient(1200px 500px at 110% -10%, rgba(44, 116, 221, .10), transparent 60%),
      radial-gradient(900px 420px at -10% 110%, rgba(44, 116, 221, .08), transparent 55%),
      linear-gradient(180deg, var(--bg1) 0%, var(--bg2) 100%);
  }

  .page-title {
    color: var(--primary);
    font-weight: 800;
    letter-spacing: .2px;
  }

  .sub {
    color: var(--muted);
  }

  .card {
    border: 1px solid rgba(44, 116, 221, .10);
    border-radius: 18px;
    box-shadow: 0 16px 40px rgba(44, 116, 221, .10);
    overflow: hidden;
    background: var(--card);
  }

  .section-title {
    color: var(--ink);
    font-weight: 700;
  }

  .stat-chip {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    background: rgba(44, 116, 221, .08);
    color: #0b3a9e;
    padding: .35rem .7rem;
    border-radius: 999px;
    font-weight: 700;
  }

  .badge {
    font-size: .95rem;
  }

  .sep {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(44, 116, 221, .2), transparent);
    margin: .75rem 0 1rem;
  }

  /* بطاقات المساعدات */
  .aid-grid {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    gap: 12px;
  }

  @media(min-width:576px) {
    .aid-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media(min-width:992px) {
    .aid-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  .aid-card {
    border: 1px solid rgba(44, 116, 221, .15);
    border-radius: 14px;
    padding: 14px;
    transition: .2s ease;
    background: #fff;
  }

  .aid-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(44, 116, 221, .12);
  }

  .aid-title {
    font-weight: 700;
    color: #0b3a9e;
    margin: 0;
  }

  .aid-meta {
    color: var(--muted);
    font-size: .9rem;
  }

  /* شارات الحالة */
  .state-accepted {
    background: #e8f7ee;
    color: #0f7a3b;
    border: 1px solid #bfe9cd;
  }

  .state-rejected {
    background: #fdecec;
    color: #aa1e1e;
    border: 1px solid #f4c4c4;
  }

  .state-pending {
    background: #fff7e6;
    color: #9a6a00;
    border: 1px solid #f6e0b6;
  }

  .actions .btn {
    border-radius: 10px;
  }

  .btn-primary {
    background: var(--primary);
    border-color: var(--primary);
  }

  .btn-outline-primary {
    border-color: var(--primary);
    color: var(--primary);
  }

  .btn-outline-primary:hover {
    background: var(--primary);
    color: #fff;
  }

  @media print {

    nav,
    .actions,
    .alert,
    .back-link {
      display: none !important;
    }

    body {
      background: #fff !important;
    }

    .card {
      box-shadow: none;
      border: 1px solid #ddd;
    }
  }
</style>

<div class="container py-4" dir="rtl">
  {{-- تنبيهات --}}
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
  @endif

  {{-- رأس الصفحة --}}
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
      <h2 class="page-title mb-1">نتيجة الاستعلام</h2>
      <div class="sub">تحديث: {{ now()->format('Y-m-d H:i') }}</div>
    </div>
    <div class="actions d-flex gap-2">
      <button class="btn btn-outline-primary" onclick="window.print()">🖨️ طباعة</button>
      <a href="{{ route('beneficiaries.inquiry.form') }}" class="btn btn-primary">⬅︎ رجوع</a>
    </div>
  </div>

  {{-- بطاقة بيانات المستفيد (أولاً) --}}
  <div class="card p-3 mb-3">
    <div class="d-flex align-items-center justify-content-between">
      <h5 class="section-title mb-0">بيانات المستفيد</h5>
      <span class="stat-chip">
        @if($beneficiary->status==='accepted') ✅ مقبول
        @elseif($beneficiary->status==='rejected') ⛔️ مرفوض
        @else ⏳ قيد المراجعة @endif
      </span>
    </div>
    <div class="sep"></div>

    <div class="d-grid gap-2">
      <div><span class="text-muted">الاسم:</span> <strong>{{ $beneficiary->full_name }}</strong></div>
      <div><span class="text-muted">رقم الهوية:</span> <strong dir="ltr">{{ $beneficiary->national_id }}</strong></div>
      <div><span class="text-muted">الجوال:</span> <strong dir="ltr">{{ $beneficiary->phone }}</strong></div>
      <div><span class="text-muted">المحافظة:</span> <strong>{{ $beneficiary->governorate }}</strong></div>
      <div><span class="text-muted">عدد الأفراد:</span> <strong>{{ $beneficiary->family_members }}</strong></div>
    </div>

    <div class="sep"></div>
    <div class="d-flex align-items-center justify-content-between">
      <div class="text-muted">إجمالي مرات الاستلام</div>
      <span class="badge bg-info text-dark" style="font-size:1rem">{{ $totalTimes }}</span>
    </div>
    88uuh9
    {{-- شريط حالة --}}
    <div class="mt-3">
      @if($beneficiary->status==='accepted')
      <div class="p-2 rounded state-accepted">تم قبول طلبك. يرجى متابعة إشعارات التوزيع.</div>
      @elseif($beneficiary->status==='rejected')
      <div class="p-2 rounded state-rejected">نأسف، طلبك غير مستوفٍ للشروط حاليًا.</div>
      @else
      <div class="p-2 rounded state-pending">طلبك قيد المراجعة. يرجى المراجعة لاحقًا.</div>
      @endif
    </div>
  </div>

  {{-- بطاقة تفاصيل المساعدات (ثانيًا وتحتها) --}}
  <div class="card p-3">
    <h5 class="section-title mb-2">تفاصيل المساعدات حسب النوع</h5>
    <div class="sub mb-2">يُعرض “آخر تاريخ استلام” من تاريخ آخر تحديث للسجل الخاص بالنوع.</div>

    @php
    $rows = $aidByType ?? $byType ?? collect();
    @endphp

    @if(($rows instanceof \Illuminate\Support\Collection ? $rows->count() : count($rows)) === 0)
    <div class="text-center text-muted py-3">لا توجد أنواع مساعدة مسجّلة.</div>
    @else
    <div class="aid-grid">
      @foreach($rows as $row)
      @php
      $typeName = $row->name ?? $row->type ?? '—';
      $times = (int)($row->times ?? $row->times_received ?? 0);
      $last = $row->last_update ?? null;
      @endphp
      <div class="aid-card">
        <div class="d-flex align-items-center justify-content-between mb-1">
          <h6 class="aid-title mb-0">{{ $typeName }}</h6>
          <span class="badge bg-info text-dark">مرات الاستلام: {{ $times }}</span>
        </div>
        <div class="aid-meta">
          @if($times > 0 && $last)
          📅 آخر استلام: {{ \Illuminate\Support\Carbon::parse($last)->format('Y-m-d H:i') }}
          @else
          — لا يوجد تاريخ استلام بعد
          @endif
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</div>
@endsection
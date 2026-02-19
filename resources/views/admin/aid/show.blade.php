@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
  }

  .btn-primary {
    background: var(--primary);
    border-color: var(--primary);
  }

  .badge {
    font-size: .85rem;
  }
</style>

<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <h3 class="mb-0" style="color:#2c74dd;">{{ $aidType->name }}</h3>
    <a href="{{ route('admin.aid.index') }}" class="btn btn-outline-secondary btn-sm">رجوع للأنواع</a>
  </div>

  @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
  @endif

  {{-- فلاتر --}}
  <form class="row g-2 align-items-end mb-3" method="GET">
    <div class="col-md-3">
      <label class="form-label">المحافظة</label>
      <select name="governorate" class="form-select">
        <option value="">الكل</option>
        @foreach (['غزة','الشمال','الوسطى','خانيونس','رفح'] as $g)
        <option value="{{ $g }}" @selected(request('governorate')==$g)>{{ $g }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label">أفراد (من)</label>
      <input type="number" name="family_min" class="form-control" value="{{ request('family_min') }}" min="1" max="11">
    </div>
    <div class="col-md-2">
      <label class="form-label">أفراد (إلى)</label>
      <input type="number" name="family_max" class="form-control" value="{{ request('family_max') }}" min="1" max="11">
    </div>
    <div class="col-md-2">
      <label class="form-label">استلام (≥)</label>
      <input type="number" name="received_min" class="form-control" value="{{ request('received_min') }}" min="0">
    </div>
    <div class="col-md-2">
      <label class="form-label">استلام (≤)</label>
      <input type="number" name="received_max" class="form-control" value="{{ request('received_max') }}" min="0">
    </div>
    <div class="col-md-1 d-grid">
      <button class="btn btn-primary">تطبيق</button>
    </div>
  </form>

  {{-- زر الزيادة الجماعية حسب الفلاتر الحالية --}}
  <form method="POST" action="{{ route('admin.aid.bulkIncrement', $aidType) }}"
    onsubmit="return confirm('سيتم زيادة مرّة استلام واحدة لكل النتائج الحالية. هل أنت متأكد؟');">
    @csrf
    @foreach(request()->query() as $k=>$v)
    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
    @endforeach
    <button class="btn btn-outline-primary mb-3">إضافة مساعدة للجميع (حسب التصفية)</button>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>الهوية</th>
          <th>المحافظة</th>
          <th>الأفراد</th>
          <th>مرات الاستلام</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($beneficiaries as $b)
        @php $times = $timesByBen[$b->id] ?? 0; @endphp
        <tr>
          <td>{{ $b->id }}</td>
          <td>{{ $b->full_name }}</td>
          <td>{{ $b->national_id }}</td>
          <td>{{ $b->governorate }}</td>
          <td>{{ $b->family_members }}</td>
          <td><span class="badge bg-info text-dark">{{ $times }}</span></td>
          <td class="d-flex gap-1 flex-wrap">
            {{-- زيادة مرة واحدة --}}
            <form method="POST" action="{{ route('admin.aid.increment', [$aidType, $b]) }}">@csrf
              <button class="btn btn-sm btn-success">+1</button>
            </form>
            {{-- ضبط عدد محدد --}}
            <form method="POST" action="{{ route('admin.aid.setTimes', [$aidType, $b]) }}" class="d-flex align-items-center gap-1">@csrf
              <input type="number" name="times" min="0" class="form-control form-control-sm" style="width:90px" value="{{ $times }}">
              <button class="btn btn-sm btn-outline-primary">تحديث</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-muted">لا توجد نتائج مطابقة.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $beneficiaries->links() }}
  </div>
</div>
@endsection
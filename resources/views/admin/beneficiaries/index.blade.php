@extends('layouts.app')

@section('content')
<style>
  :root{ --primary:#2c74dd; }
  .btn-primary{ background:var(--primary); border-color:var(--primary); }
  .badge-status{ font-size:.85rem; }
</style>
<div class="container py-4">
  <h2 class="mb-3" style="color:#2c74dd;">المستفيدون</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form id="filtersForm" class="row g-2 mb-3" method="GET" action="{{ route('admin.beneficiaries.index') }}">
    <div class="col-md-3">
      <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="بحث بالاسم/الهوية">
    </div>
    <div class="col-md-2">
      <select name="governorate" class="form-select">
        <option value="">كل المحافظات</option>
        @foreach(['غزة','الشمال','الوسطى','خانيونس','رفح'] as $g)
          <option value="{{ $g }}" @selected(request('governorate')==$g)>{{ $g }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <input type="number" name="family_max" class="form-control" value="{{ request('family_max') }}" placeholder="أفراد ≤">
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="">كل الحالات</option>
        @foreach(['pending'=>'قيد المراجعة','accepted'=>'مقبول','rejected'=>'مرفوض'] as $k=>$v)
          <option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button class="btn btn-primary flex-fill">تصفية</button>
      <a href="{{ route('admin.beneficiaries.export', request()->query()) }}" class="btn btn-outline-primary" style="border-color:#2c74dd;color:#2c74dd;">تصدير CSV</a>
      <button id="resetFilters" type="button" class="btn btn-outline-secondary">إعادة ضبط</button>
    </div>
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
          <th>الحالة</th>
          <th>مرّات الاستلام</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($beneficiaries as $b)
          <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->full_name }}</td>
            <td>{{ $b->national_id }}</td>
            <td>{{ $b->governorate }}</td>
            <td>{{ $b->family_members }}</td>
            <td>
              @php $statusMap = ['pending'=>'warning','accepted'=>'success','rejected'=>'danger']; @endphp
              <span class="badge bg-{{ $statusMap[$b->status] ?? 'secondary' }} badge-status">
                {{ ['pending'=>'قيد المراجعة','accepted'=>'مقبول','rejected'=>'مرفوض'][$b->status] ?? $b->status }}
              </span>
            </td>
            <td>{{ $timesTotals[$b->id] ?? 0 }}</td>
            <td class="d-flex gap-1 flex-wrap">
              <form method="POST" action="{{ route('admin.beneficiaries.updateStatus',$b) }}">
                @csrf
                <input type="hidden" name="status" value="accepted">
                <button class="btn btn-sm btn-success">قبول</button>
              </form>
              <form method="POST" action="{{ route('admin.beneficiaries.updateStatus',$b) }}">
                @csrf
                <input type="hidden" name="status" value="rejected">
                <button class="btn btn-sm btn-outline-danger">رفض</button>
              </form>
              <form method="POST" action="{{ route('admin.beneficiaries.updateStatus',$b) }}">
                @csrf
                <input type="hidden" name="status" value="pending">
                <button class="btn btn-sm btn-outline-secondary">قيد المراجعة</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center text-muted">لا توجد بيانات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $beneficiaries->links() }}
</div>

<script>
(function(){
  const form = document.getElementById('filtersForm');
  const key = 'admin_beneficiaries_filters_v1';
  try { const saved = JSON.parse(localStorage.getItem(key) || '{}'); for (const k in saved) { const el = form.querySelector(`[name="${k}"]`); if (el) el.value = saved[k]; } } catch(e){}
  form.addEventListener('submit', function(){ const data = Object.fromEntries(new FormData(form).entries()); localStorage.setItem(key, JSON.stringify(data)); });
  document.getElementById('resetFilters').addEventListener('click', function(){ localStorage.removeItem(key); window.location = '{{ route('admin.beneficiaries.index') }}'; });
})();
</script>
@endsection

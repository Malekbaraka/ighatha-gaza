@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
    --glass: rgba(255, 255, 255, .22);
    --glass-b: rgba(255, 255, 255, .35);
  }

  body {
    background:
      radial-gradient(1200px 600px at 110% -10%, rgba(44, 116, 221, .18), transparent 60%),
      radial-gradient(1000px 500px at -10% 110%, rgba(44, 116, 221, .12), transparent 55%),
      linear-gradient(180deg, #f6f9ff 0%, #eef3ff 100%);
  }

  .dash-hero {
    padding: 36px 0 16px;
  }

  .dash-title {
    color: #0f1c40;
    font-weight: 800;
    font-size: clamp(24px, 3.5vw, 36px);
  }

  .dash-sub {
    color: #5f6b85;
  }

  .stat-card {
    border: 0;
    border-radius: 20px;
    background: #fff;
    padding: 18px;
    box-shadow: 0 14px 40px rgba(44, 116, 221, .12);
    transition: .25s;
  }

  .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 48px rgba(44, 116, 221, .16);
  }

  .stat-icon {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    background: linear-gradient(135deg, #2c74dd, #5a96ff);
    color: #fff;
    font-size: 22px;
    box-shadow: 0 10px 24px rgba(44, 116, 221, .35);
  }

  .stat-label {
    color: #6c7a95;
    font-weight: 600;
  }

  .stat-value {
    color: #0f1c40;
    font-weight: 800;
    font-size: 28px;
  }

  .glass {
    background: var(--glass);
    border: 1px solid var(--glass-b);
    border-radius: 22px;
    backdrop-filter: blur(10px);
    box-shadow: 0 18px 48px rgba(44, 116, 221, .16);
  }

  .quick-card {
    border-radius: 18px;
    padding: 16px;
    background: #fff;
    border: 1px solid rgba(44, 116, 221, .12);
    transition: .25s;
    height: 100%;
  }

  .quick-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 40px rgba(44, 116, 221, .18);
  }

  .btn-cta {
    background: linear-gradient(135deg, #2c74dd, #5a96ff);
    border: 0;
    font-weight: 700;
  }

  .btn-outline-primary {
    border-color: #2c74dd;
    color: #2c74dd;
  }

  .table thead th {
    background: #f3f6ff;
  }

  .badge-status {
    font-size: .85rem;
  }
</style>

<div class="container dash-hero">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
      <h2 class="dash-title">لوحة التحكم</h2>
      <div class="dash-sub">مرحبًا بك 👋 — تابع الطلبات ونظّم توزيع المساعدات بسهولة.</div>
    </div>
    <form class="d-flex gap-2" method="GET" action="{{ route('admin.beneficiaries.index') }}">
      <input class="form-control" name="q" placeholder="بحث سريع بالاسم/الهوية">
      <button class="btn btn-outline-primary">بحث</button>
    </form>
  </div>

  {{-- الإحصائيات --}}
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="stat-card h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon">🟡</div>
          <div>
            <div class="stat-label">الطلبات الجديدة</div>
            <div class="stat-value">{{ $pendingCount }}</div>
          </div>
        </div>
        <div class="mt-3">
          <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.beneficiaries.index',['status'=>'pending']) }}">عرض</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon">🟢</div>
          <div>
            <div class="stat-label">المقبولون</div>
            <div class="stat-value">{{ $acceptedCount }}</div>
          </div>
        </div>
        <div class="mt-3">
          <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.beneficiaries.index',['status'=>'accepted']) }}">عرض</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon">🔴</div>
          <div>
            <div class="stat-label">المرفوضون</div>
            <div class="stat-value">{{ $rejectedCount }}</div>
          </div>
        </div>
        <div class="mt-3">
          <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.beneficiaries.index',['status'=>'rejected']) }}">عرض</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="stat-card h-100">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon">📊</div>
          <div>
            <div class="stat-label">إجمالي المستفيدين</div>
            <div class="stat-value">{{ $totalCount }}</div>
          </div>
        </div>
        <div class="mt-3">
          <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.beneficiaries.index') }}">كل المستفيدين</a>
        </div>
      </div>
    </div>
  </div>

  {{-- إجراءات سريعة --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <a href="{{ route('admin.beneficiaries.index',['status'=>'pending']) }}" class="text-reset text-decoration-none">
        <div class="quick-card">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon">✅</div>
            <div>
              <h5 class="mb-1" style="color:#2c74dd;">مراجعة الطلبات الجديدة</h5>
              <div class="text-muted small">قبول/رفض سريع مع فلاتر متقدمة.</div>
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-cta btn-sm">اذهب الآن</button>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="{{ route('admin.beneficiaries.index',['status'=>'accepted']) }}" class="text-reset text-decoration-none">
        <div class="quick-card">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon">👥</div>
            <div>
              <h5 class="mb-1" style="color:#2c74dd;">إدارة المستفيدين المقبولين</h5>
              <div class="text-muted small">تصدير CSV، فلاتر المحافظة والأفراد والحالة.</div>
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-cta btn-sm">عرض المقبولين</button>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="{{ route('admin.aid.index') }}" class="text-reset text-decoration-none">
        <div class="quick-card">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon">🎯</div>
            <div>
              <h5 class="mb-1" style="color:#2c74dd;">إدارة المساعدات</h5>
              <div class="text-muted small">الأنواع + العدّادات + التوزيع حسب المحافظة.</div>
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-outline-primary btn-sm" style="border-color:#2c74dd;color:#2c74dd;">فتح الصفحة</button>
          </div>
        </div>
      </a>
    </div>
  </div>

  {{-- أحدث الطلبات --}}
  <div class="row g-3">
    <div class="col-lg-6">
      <div class="glass p-3 p-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <h5 class="mb-0" style="color:#2c74dd;">أحدث الطلبات الجديدة</h5>
          <a href="{{ route('admin.beneficiaries.index',['status'=>'pending']) }}" class="btn btn-sm btn-outline-primary">عرض الكل</a>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered align-middle mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الهوية</th>
                <th>المحافظة</th>
                <th>إجراء</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentPending as $b)
              <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->full_name }}</td>
                <td>{{ $b->national_id }}</td>
                <td>{{ $b->governorate }}</td>
                <td class="d-flex gap-1 flex-wrap">
                  <form method="POST" action="{{ route('admin.beneficiaries.updateStatus',$b) }}">@csrf
                    <input type="hidden" name="status" value="accepted">
                    <button class="btn btn-sm btn-success">قبول</button>
                  </form>
                  <form method="POST" action="{{ route('admin.beneficiaries.updateStatus',$b) }}">@csrf
                    <input type="hidden" name="status" value="rejected">
                    <button class="btn btn-sm btn-outline-danger">رفض</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted">لا يوجد طلبات جديدة</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="glass p-3 p-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <h5 class="mb-0" style="color:#2c74dd;">أحدث المقبولين</h5>
          <a href="{{ route('admin.beneficiaries.index',['status'=>'accepted']) }}" class="btn btn-sm btn-outline-primary">عرض الكل</a>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered align-middle mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الهوية</th>
                <th>المحافظة</th>
                <th>الحالة</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentAccepted as $b)
              <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->full_name }}</td>
                <td>{{ $b->national_id }}</td>
                <td>{{ $b->governorate }}</td>
                <td>
                  <span class="badge bg-success badge-status">مقبول</span>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted">لا يوجد سجلات</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
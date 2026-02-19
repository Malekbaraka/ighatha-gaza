@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #2c74dd;
  }

  .card-type {
    border-radius: 16px;
    border: 1px solid rgba(44, 116, 221, .12);
    transition: .25s;
  }

  .card-type:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 36px rgba(44, 116, 221, .15);
  }

  .type-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    background: linear-gradient(135deg, #2c74dd, #5a96ff);
    color: #fff;
  }
</style>

<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h3 style="color:#2c74dd;">إدارة المساعدات</h3>
  </div>

  @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
  @endif

  <div class="row g-3 mb-4">
    @forelse($types as $t)
    <div class="col-md-4">
      <a href="{{ route('admin.aid.show', $t) }}" class="text-reset text-decoration-none">
        <div class="card card-type">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="type-icon">🎯</div>
            <div>
              <div class="fw-bold" style="color:#2c74dd;">{{ $t->name }}</div>
              <div class="text-muted small">{{ $t->slug }}</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    @empty
    <div class="col-12 text-muted">لا توجد أنواع حتى الآن.</div>
    @endforelse
  </div>

  <div class="card">
    <div class="card-body">
      <h5 class="mb-3" style="color:#2c74dd;">إضافة نوع مساعدة جديد</h5>
      <form method="POST" action="{{ route('admin.aid.types.store') }}" class="row g-3">
        @csrf
        <div class="col-md-5">
          <label class="form-label">الاسم (سيظهر للمستخدمين)</label>
          <input type="text" name="name" class="form-control" required placeholder="مثال: طرود غذائية">
        </div>
        <div class="col-md-5">
          <label class="form-label">المعرّف (slug) اختياري</label>
          <input type="text" name="slug" class="form-control" placeholder="مثال: food_parcel">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button class="btn btn-primary w-100" style="background:#2c74dd;border-color:#2c74dd;">إضافة</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
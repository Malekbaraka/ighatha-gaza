<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'الإغاثة - غزة') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body{ background:#f7f8fb; }
      a{ text-decoration:none; }
      :root{ --primary:#2c74dd; }
      .navbar{ background:#fff; border-bottom:1px solid #eee; }
      .navbar-brand{ color:#2c74dd; font-weight:700; }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">الإغاثة - غزة</a>
        <div class="d-flex gap-2 ms-auto">
          @auth
            <form method="POST" action="{{ route('logout') }}">@csrf
              <button class="btn btn-sm btn-outline-danger">خروج</button>
            </form>
          @else
            <a class="btn btn-sm btn-outline-primary" href="{{ url('/login') }}">دخول</a>
          @endauth
        </div>
      </div>
    </nav>
    <main>
      @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

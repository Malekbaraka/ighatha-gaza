
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>المستفيدون</title>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.wrap{max-width:1000px;margin:20px auto}.card{background:#fff;padding:16px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}table{width:100%;border-collapse:collapse}th,td{border:1px solid #eee;padding:8px;text-align:right}th{background:#f3f4f6}</style></head>
<body><div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <h2>المستفيدون</h2>
    <div><a href="/admin/dashboard">اللوحة</a> • <a href="/admin/registrations">الطلبات</a> • <a href="/admin/logout">خروج</a></div>
  </div>
  <div class="card">
    <form method="get" style="display:flex;gap:8px;margin-bottom:10px">
      <input name="q" value="{{ $q }}" placeholder="بحث بالاسم">
      <select name="gov">
        <option value="">المحافظة</option>
        @foreach ($govs as $g) <option value="{{ $g }}" {{ $gov===$g?'selected':'' }}>{{ $g }}</option> @endforeach
      </select>
      <button>تصفية</button>
    </form>
    <table>
      <thead><tr><th>#</th><th>الاسم</th><th>المحافظة</th><th>المنطقة</th><th>حجم الأسرة</th></tr></thead>
      <tbody>
        @foreach ($rows as $b)
          <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->full_name }}</td>
            <td>{{ $b->governorate }}</td>
            <td>{{ $b->area }}</td>
            <td>{{ $b->household_size }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <div style="margin-top:10px">{{ $rows->links() }}</div>
  </div>
</div></body></html>

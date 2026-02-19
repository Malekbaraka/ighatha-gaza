
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>لوحة الأدمن</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.wrap{max-width:1100px;margin:20px auto}.card{background:#fff;padding:16px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}.grid{display:grid;gap:12px}.grid-5{grid-template-columns:repeat(5,1fr)}</style></head>
<body><div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <h2>لوحة إغاثة غزة</h2>
    <div><a href="/admin/registrations">الطلبات</a> • <a href="/admin/beneficiaries">المستفيدون</a> • <a href="/admin/logout">خروج</a></div>
  </div>
  <div class="grid grid-5">
    @foreach (['total_regs'=>'إجمالي الطلبات','submitted'=>'قيد المراجعة','approved'=>'مقبول','rejected'=>'مرفوض','beneficiaries'=>'المستفيدون'] as $k=>$label)
      <div class="card"><div style="color:#6b7280;font-size:.9rem">{{ $label }}</div><div style="font-size:1.4rem;font-weight:700">{{ $counts[$k] }}</div></div>
    @endforeach
  </div>
  <div class="grid" style="grid-template-columns:1fr 1fr; margin-top:12px">
    <div class="card"><h3>حسب المحافظة</h3><canvas id="byGov"></canvas></div>
    <div class="card"><h3>طلبات حسب اليوم</h3><canvas id="byDay"></canvas></div>
  </div>
</div>
<script>
const byGov = @json($byGov);
new Chart(document.getElementById('byGov'), { type:'bar', data:{ labels: byGov.map(x=>x.governorate), datasets:[{ label:'عدد', data: byGov.map(x=>x.c) }] } });
const byDay = @json($byDay);
new Chart(document.getElementById('byDay'), { type:'line', data:{ labels: byDay.map(x=>x.d), datasets:[{ label:'طلبات', data: byDay.map(x=>x.c) }] } });
</script></body></html>

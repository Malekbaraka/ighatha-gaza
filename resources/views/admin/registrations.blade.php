<?php
$pdo = db();

$status = $_GET['status'] ?? '';
$gov    = $_GET['gov'] ?? '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$per    = 20;
$offset = ($page-1)*$per;

$where = "1=1";
$params = [];
if ($status) { $where .= " AND r.status=?"; $params[] = $status; }
if ($gov)    { $where .= " AND b.governorate=?"; $params[] = $gov; }

$total = $pdo->prepare("SELECT COUNT(*) FROM registrations r JOIN beneficiaries b ON b.id=r.beneficiary_id WHERE $where");
$total->execute($params);
$total = (int)$total->fetchColumn();

$stmt = $pdo->prepare("SELECT r.*, b.full_name, b.governorate FROM registrations r JOIN beneficiaries b ON b.id=r.beneficiary_id WHERE $where ORDER BY r.submitted_at DESC LIMIT $per OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$govs = ['غزة','شمال غزة','دير البلح','خانيونس','رفح'];
$pages = (int)ceil($total/$per);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>الطلبات</title>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.wrap{max-width:1000px;margin:20px auto}.card{background:#fff;padding:16px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}table{width:100%;border-collapse:collapse}th,td{border:1px solid #eee;padding:8px;text-align:right}th{background:#f3f4f6}</style>
</head>
<body>
<div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <h2>الطلبات</h2>
    <div><a href="/admin/dashboard.php">اللوحة</a> • <a href="/admin/beneficiaries.php">المستفيدون</a> • <a href="/admin/logout.php">خروج</a></div>
  </div>
  <div class="card">
    <form method="get" style="display:flex;gap:8px;margin-bottom:10px">
      <select name="status">
        <option value="">الحالة</option>
        <?php foreach (['submitted'=>'قيد المراجعة','approved'=>'مقبول','rejected'=>'مرفوض'] as $k=>$v): ?>
          <option value="<?= $k ?>" <?= $status===$k?'selected':'' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
      <select name="gov">
        <option value="">المحافظة</option>
        <?php foreach ($govs as $g): ?>
          <option value="<?= $g ?>" <?= $gov===$g?'selected':'' ?>><?= $g ?></option>
        <?php endforeach; ?>
      </select>
      <button>تصفية</button>
      <a href="/admin/export/registrations" style="margin-right:auto">تصدير CSV</a>
    </form>
    <table>
      <thead><tr><th>#</th><th>الاسم</th><th>المحافظة</th><th>الحالة</th><th>التاريخ</th><th>تعديل</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['governorate']) ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td><?= htmlspecialchars($r['submitted_at']) ?></td>
            <td>
              <form method="post" action="/admin/update_status" style="display:flex;gap:6px">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <select name="status">
                  <?php foreach (['submitted','approved','rejected'] as $s): ?>
                    <option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option>
                  <?php endforeach; ?>
                </select>
                <button>حفظ</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div style="margin-top:10px">
      <?php for($i=1;$i<=$pages;$i++): ?>
        <a href="?<?= http_build_query(['status'=>$status,'gov'=>$gov,'page'=>$i]) ?>" style="margin:0 4px;<?= $i===$page?'font-weight:700':'' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>
</body></html>

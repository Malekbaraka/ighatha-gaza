<?php
$pdo = db();

$q   = trim($_GET['q'] ?? '');
$gov = $_GET['gov'] ?? '';
$page= max(1,(int)($_GET['page'] ?? 1));
$per = 20;
$offset = ($page-1)*$per;
$where="1=1"; $params=[];
if ($q!==''){ $where.=" AND full_name LIKE ?"; $params[]='%'.$q.'%'; }
if ($gov!==''){ $where.=" AND governorate=?"; $params[]=$gov; }

$total = $pdo->prepare("SELECT COUNT(*) FROM beneficiaries WHERE $where");
$total->execute($params); $total=(int)$total->fetchColumn();
$stmt  = $pdo->prepare("SELECT * FROM beneficiaries WHERE $where ORDER BY id DESC LIMIT $per OFFSET $offset");
$stmt->execute($params); $rows=$stmt->fetchAll();

$govs = ['غزة','شمال غزة','دير البلح','خانيونس','رفح'];
$pages=(int)ceil($total/$per);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>المستفيدون</title>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.wrap{max-width:1000px;margin:20px auto}.card{background:#fff;padding:16px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}table{width:100%;border-collapse:collapse}th,td{border:1px solid #eee;padding:8px;text-align:right}th{background:#f3f4f6}</style>
</head>
<body>
<div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
    <h2>المستفيدون</h2>
    <div><a href="/admin/dashboard.php">اللوحة</a> • <a href="/admin/registrations">الطلبات</a> • <a href="/admin/logout.php">خروج</a></div>
  </div>
  <div class="card">
    <form method="get" style="display:flex;gap:8px;margin-bottom:10px">
      <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="بحث بالاسم">
      <select name="gov">
        <option value="">المحافظة</option>
        <?php foreach ($govs as $g): ?>
          <option value="<?= $g ?>" <?= $gov===$g?'selected':'' ?>><?= $g ?></option>
        <?php endforeach; ?>
      </select>
      <button>تصفية</button>
    </form>

    <table>
      <thead><tr><th>#</th><th>الاسم</th><th>المحافظة</th><th>المنطقة</th><th>حجم الأسرة</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $b): ?>
          <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['full_name']) ?></td>
            <td><?= htmlspecialchars($b['governorate']) ?></td>
            <td><?= htmlspecialchars($b['area']) ?></td>
            <td><?= htmlspecialchars($b['household_size']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div style="margin-top:10px">
      <?php for($i=1;$i<=$pages;$i++): ?>
        <a href="?<?= http_build_query(['q'=>$q,'gov'=>$gov,'page'=>$i]) ?>" style="margin:0 4px;<?= $i===$page?'font-weight:700':'' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>
</body></html>

<?php
$pdo = db();
// If no admin users -> show setup link
$exists = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 1")->fetchColumn();

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email = $_POST['email'] ?? '';
  $pass  = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT id,email,password_hash,is_admin FROM users WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  $u = $stmt->fetch();
  if ($u && $u['is_admin'] && password_verify($pass, $u['password_hash'])) {
    $_SESSION['admin_id'] = $u['id'];
    $_SESSION['admin_email'] = $u['email'];
} else {
    $error = 'بيانات تسجيل الدخول غير صحيحة';
  }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>دخول الأدمن</title>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.card{max-width:380px;margin:60px auto;background:#fff;padding:24px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}input{width:100%;padding:10px;border:1px solid #ddd;border-radius:12px}label{display:block;margin:.5rem 0}.btn{width:100%;padding:10px;border:none;background:#000;color:#fff;border-radius:12px;cursor:pointer}</style>
</head>
<body>
<div class="card">
  <h2 style="margin:0 0 12px">تسجيل دخول الأدمن</h2>
  <?php if(!$exists): ?>
    <div style="background:#fffbeb;border:1px solid #fcd34d;padding:10px;border-radius:10px;margin-bottom:10px">
      لا يوجد حساب أدمن بعد. <a href="/admin/setup_admin">إنشاء أدمن الآن</a>.
    </div>
  <?php endif; ?>
  <?php if(!empty($error)): ?><div style="color:#b91c1c;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <label>البريد الإلكتروني <input type="email" name="email" required></label>
    <label>كلمة المرور <input type="password" name="password" required></label>
    <button class="btn">دخول</button>
  </form>
</div>
</body></html>

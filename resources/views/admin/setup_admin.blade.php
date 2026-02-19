<?php
$pdo = db();
$exists = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin=1")->fetchColumn();

$msg = null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email = $_POST['email'] ?? 'admin@example.com';
  $pass  = $_POST['password'] ?? 'Admin#1234';
  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO users (email,password_hash,is_admin,created_at,updated_at) VALUES (?,?,1,NOW(),NOW()) ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), is_admin=1, updated_at=NOW()");
  $stmt->execute([$email, $hash]);
  $msg = "تم إنشاء/تحديث حساب الأدمن: $email";
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>تهيئة الأدمن</title>
<style>body{background:#f6f8f9;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Noto Sans Arabic",Arial}.card{max-width:520px;margin:60px auto;background:#fff;padding:24px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.06)}input{width:100%;padding:10px;border:1px solid #ddd;border-radius:12px}label{display:block;margin:.5rem 0}.btn{padding:10px 16px;border:none;background:#000;color:#fff;border-radius:12px;cursor:pointer}</style>
</head>
<body>
<div class="card">
  <h2>تهيئة حساب الأدمن</h2>
  <?php if($msg): ?><div style="color:#065f46;background:#ecfdf5;border:1px solid #a7f3d0;padding:10px;border-radius:10px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <p>استخدم هذه الصفحة لإنشاء حساب الأدمن لأول مرة. ننصح بحذف هذا الملف بعد الانتهاء.</p>
  <form method="post">
    <label>البريد الإلكتروني <input type="email" name="email" value="admin@example.com" required></label>
    <label>كلمة المرور <input type="text" name="password" value="Admin#1234" required></label>
    <button class="btn">إنشاء/تحديث</button>
    <a class="btn" style="background:#6b7280" href="/admin/login">رجوع للدخول</a>
  </form>
</div>
</body></html>


# Ighatha Gaza — Laravel Add-on

هذا الأرشيف يحتوي فقط على الملفات اللازمة لإضافة بوابة "إغاثة غزة" إلى مشروع Laravel الذي أنشأته عبر:
`composer create-project laravel/laravel ighatha-gaza`

## ماذا أفعل؟
1) فك الضغط داخل مجلد مشروع Laravel لديك، مثلاً:
   `C:\xampp\htdocs\ighatha-gaza\`
   واسمح بالاستبدال عند الحاجة.
2) نفّذ الأوامر:
   ```bash
   php artisan migrate
   ```
3) (اختياري) أنشئ أدمن أول مرة بزيارة:  
   `http://localhost:8000/admin/setup`
4) الواجهة العامة: `http://localhost:8000/`
   لوحة الأدمن: `http://localhost:8000/admin`

## قواعد البيانات
- تستخدم هذه الإضافة نفس جدول `users` الموجود افتراضيًا مع حقل إضافي is_admin.
- جداول: consents, beneficiaries, registrations, audit_logs
- ملف التهيئة `.env` يجب أن يشير إلى MySQL/XAMPP (أو SQLite) حسب اختيارك.

## ملخص المسارات
- الزوار:
  - GET `/` : بوابة التسجيل (واجهة Alpine.js RTL)
  - POST `/api/consent` : قبول الموافقة
  - POST `/api/register` : إرسال الطلب
- الأدمن:
  - GET `/admin` (أو `/admin/login`) : تسجيل دخول
  - POST `/admin/login`
  - GET `/admin/setup` : إنشاء/تحديث أدمن أول مرة
  - GET `/admin/dashboard`
  - GET `/admin/registrations`
  - POST `/admin/registrations/status`
  - GET `/admin/beneficiaries`
  - GET `/admin/export/registrations` : CSV
  - GET `/admin/logout`

**ملاحظة أمنية:** صفحة `/admin/setup` يُفضّل حذفها بعد إنشاء الأدمن.

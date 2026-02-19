
GazaEdu — Overlay Package (v3)
==============================
هذا الأرشيف يحتوي "كامل" ملفات التطبيق التي تعدّل سلوك المنصة (app/, database/, resources/, routes/).
يُفترض أن عندك مشروع Laravel 12 مُنشأ مسبقًا. المطلوب فقط تفريغ هذا الأرشيف فوق المشروع.

خطوات التركيب (Windows/XAMPP):
1) فك الضغط فوق: C:\xampp\htdocs\edu-platform  (وافق على الاستبدال).
2) تأكد من ملف .env الذي أرسلته سابقًا (MySQL و SESSION_DRIVER=database و FILESYSTEM_DISK=public).
3) أوامر التحضير:
   php artisan optimize:clear
   php artisan migrate
   php artisan db:seed --class=DatabaseSeeder
   php artisan serve

بيانات الإدمن:
   الهوية: 000000000
   PIN:    1234

روابط مهمة:
  - طالب:
      /my          => اختيار الفصل
      /my/first    => مواد الفصل الأول
      /my/second   => مواد الفصل الثاني
      /subject/{id}
      /results
  - إدمن:
      /admin
      /admin/grades/{id}                 (اختيار الفرع لصفّي 11/12)
      /admin/subjects                    (CRUD)
      /admin/assessments                 (قائمة الاختبارات)
      /admin/assessments/create
      /admin/assessments/{id}/edit       (+ إضافة أسئلة)
      /admin/assessments/{id}/results    (نتائج وتعديل)
      /admin/grades/{id}/students?stream=scientific
      /admin/grades/{id}/export?stream=scientific

ملاحظة: لا يشمل vendor/ أو إطار Laravel نفسه — لأنك أنشأته أصلاً.

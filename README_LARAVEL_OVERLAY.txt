Laravel overlay for ighatha-gaza

How to use:
1) Backup your Laravel project, then extract this zip into the project root (allow overwrite for routes, etc.).
2) Register middleware alias in app/Http/Kernel.php:
   protected $routeMiddleware = [
       // ...
       'admin' => \App\Http\Middleware\AdminAuth::class,
   ];
3) Ensure .env is set to MySQL and FILE-based session/cache (or create tables):
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ighatha_gaza
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync

4) If your DB is empty, import ighatha_gaza_schema.sql from this package (or the link provided).
5) Run:
   php artisan config:clear
   php artisan optimize:clear
   php artisan serve

Admin:
- First time: /admin/setup_admin  -> create admin
- Login: /admin/login
- Dashboard: /admin/dashboard
- Registrations: /admin/registrations
- Export CSV: /admin/export/registrations

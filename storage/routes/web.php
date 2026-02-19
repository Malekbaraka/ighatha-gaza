
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\AdminController;

// Portal
Route::get('/', [PortalController::class, 'portal'])->name('portal');

// API (use routes/api.php for stateless, but simple here with CSRF disabled on these endpoints via middleware if needed)
// الأفضل استخدام api.php لتجنب CSRF، فنضيف نفس المسارات هناك أيضاً.
// هنا نضيف فقط توجيهات العرض.

// Admin Auth & Setup
Route::get('/admin', [AdminController::class, 'loginForm'])->name('admin.login');
Route::get('/admin/login', [AdminController::class, 'loginForm']);
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/setup', [AdminController::class, 'setupForm']);
Route::post('/admin/setup', [AdminController::class, 'setup']);
Route::get('/admin/logout', [AdminController::class, 'logout']);

// Admin dashboard & lists
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('admin.session');
Route::get('/admin/registrations', [AdminController::class, 'registrations'])->middleware('admin.session');
Route::post('/admin/registrations/status', [AdminController::class, 'updateRegistrationStatus'])->middleware('admin.session');
Route::get('/admin/beneficiaries', [AdminController::class, 'beneficiaries'])->middleware('admin.session');
Route::get('/admin/export/registrations', [AdminController::class, 'exportRegistrations'])->middleware('admin.session');

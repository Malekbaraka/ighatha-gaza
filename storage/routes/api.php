
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;

Route::post('/consent', [PortalController::class, 'acceptConsent']);
Route::post('/register', [PortalController::class, 'register']);

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ConsentController;
use App\Http\Controllers\Api\RegisterController;

Route::post('/consent', [ConsentController::class, 'store']);
Route::post('/register', [RegisterController::class, 'store']);

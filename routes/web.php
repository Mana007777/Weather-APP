<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WeatherController::class , 'show']);
// Route::get('/weather', [WeatherController::class, 'fetchByCoords']);
Route::middleware('guest')->group(function(){
Route::get('/login', [SessionController::class , 'index'])->name('login');
Route::post('/login', [SessionController::class , 'store']);
Route::get('/register', [RegisterController::class , 'index'])->name('register');
Route::post('/register', [RegisterController::class , 'store']);
});
Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])
    ->middleware('auth');
    Route::post('/logout', [SessionController::class , 'destroy'])->name('logout');

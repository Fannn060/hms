<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;

// Halaman utama (bisa kamu isi landing page nantinya)
Route::get('/', function () {
    return view('welcome');
});


// ROUTE AUTHENTICATION (LOGIN & LOGOUT)

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ROUTE DASHBOARD ADMIN (DILINDUNGI MIDDLEWARE)

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('auth');

// Route untuk memproses mulai billing
Route::post('/admin/billing/start', [DashboardController::class, 'startBilling'])
    ->name('billing.start')
    ->middleware('auth');

// Route untuk Matikan PC
Route::post('/admin/billing/stop', [DashboardController::class, 'stopBilling'])->name('billing.stop')->middleware('auth');

Route::post('/admin/order/store', [DashboardController::class, 'storeOrder'])->name('order.store')->middleware('auth');

Route::get('/client/dashboard', function () {
    return view('client.dashboard');
})->middleware('auth')->name('client.dashboard');

Route::post('/admin/topup', [App\Http\Controllers\Admin\DashboardController::class, 'topUp'])->name('admin.topup')->middleware('auth');

Route::get('/admin/history', [App\Http\Controllers\Admin\DashboardController::class, 'history'])->name('admin.history')->middleware('auth');

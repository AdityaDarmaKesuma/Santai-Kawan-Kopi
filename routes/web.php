<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InboundController;
use App\Http\Controllers\OutboundController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Registrasi publik & reset sandi via email dimatikan: akun dan sandi dikelola Owner lewat menu Kelola Pengguna
Auth::routes(['register' => false, 'reset' => false, 'confirm' => false, 'verify' => false]);

// Grup Rute yang membutuhkan Login (Untuk Owner & Staf)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('inbounds', InboundController::class)->only(['index', 'create', 'store']);
    Route::resource('outbounds', OutboundController::class)->only(['index', 'create', 'store']);

    // Rute Profil (Bisa diakses Owner & Staf)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // KELOMPOK RUTE KHUSUS OWNER (Staf akan diblokir jika mencoba mengakses URL ini)
    Route::middleware(['can:isOwner'])->group(function () {
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        Route::post('/reports/excel', [ReportController::class, 'excel'])->name('reports.excel');
    });
});

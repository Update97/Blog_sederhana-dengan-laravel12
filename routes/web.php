<?php

use App\Http\Controllers\AboutmeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// 1. GUEST ROUTES (Bisa diakses tanpa login)
Route::get('/', function () {
    return view('welcome');
});

Route::controller(AuthController::class)->group(function(){
    Route::get('/login', fn() => view('Auth.login'))->name('login');
    Route::post('/login', 'login');
    Route::get('/register', fn()=> view('Auth.register'))->name('register');
    Route::post('/register', 'register');
    Route::get('/verify-otp', 'showVerifyForm')->name('verify.otp');
    Route::post('/verify-otp', 'verifyOtp')->name('verify.otp.process');
});


Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // --- BISA DIAKSES KEDUANYA (Admin & Pengunjung) ---
    Route::middleware(['role:superadmin,pengunjung'])->group(function () {
        Route::get('/home', [DashboardController::class, 'index'])->name('index');
        Route::get('/pengunjung', [PengunjungController::class, 'UserIndex'])->name('UserIndex');
        
        Route::prefix('blog')->group(function (){
            Route::get('/', [BlogController::class, 'index'])->name('blog.index');
            Route::get('/create', [BlogController::class, 'create'])->name('blog.create');
            Route::post('/', [BlogController::class, 'store'])->name('blog.store');
            Route::get('/detail/{id}', [BlogController::class, 'show'])->name('blog.show');
        });
    });

    // --- KHUSUS SUPERADMIN (Fitur Manajemen) ---
    Route::middleware(['role:superadmin'])->group(function (){
        Route::get('/portofolio', [PortfolioController::class, 'portofolio'])->name('portofolio');
        Route::get('/aboutme', [AboutmeController::class, 'Aboutme'])->name('Aboutme');
        
        //fitur edit/hapus blog hanya untuk admin di sini
        Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
        Route::put('/blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
        Route::delete('/blog/detail/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');
    });
});

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DraftController;
use App\Http\Controllers\HeroController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Saran draft pick + Build Item
Route::get('/draft', [DraftController::class, 'index']);
Route::get('/draft/heroes', [DraftController::class, 'heroes']);
Route::get('/draft/items', [DraftController::class, 'items']);
Route::get('/draft/builds', [DraftController::class, 'builds']);
Route::post('/draft/analyze', [DraftController::class, 'analyze']);

// Hero Encyclopedia
Route::get('/heroes', [HeroController::class, 'index'])->name('heroes.index');
Route::get('/heroes/{id}', [HeroController::class, 'show'])->whereNumber('id')->name('heroes.show');

// Login & Register dengan OTP
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::get('/otp', [AuthController::class, 'showOtp'])->name('otp.show');
    Route::post('/otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('otp.verify');
    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('otp.resend');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

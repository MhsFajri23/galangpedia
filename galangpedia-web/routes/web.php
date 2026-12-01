<?php

use App\Http\Controllers\DraftController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Halaman utama: tab Saran Draft Pick, Build Item, dan Hero Encyclopedia
Route::get('/draft', [DraftController::class, 'index']);
Route::get('/draft/heroes', [DraftController::class, 'heroes']);
Route::get('/draft/items', [DraftController::class, 'items']);
Route::get('/draft/builds', [DraftController::class, 'builds']);
Route::get('/draft/encyclopedia', [DraftController::class, 'encyclopedia']);
Route::get('/draft/encyclopedia/{id}', [DraftController::class, 'encyclopediaHero'])->whereNumber('id');
Route::post('/draft/analyze', [DraftController::class, 'analyze']);


// Alamat lama Hero Encyclopedia diarahkan ke tab barunya
Route::get('/heroes', fn () => redirect('/draft#ensiklopedia'))->name('heroes.index');
Route::get('/heroes/{id}', fn (int $id) => redirect('/draft#hero-' . $id))->whereNumber('id')->name('heroes.show');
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
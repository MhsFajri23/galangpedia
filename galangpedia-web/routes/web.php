<?php

use App\Http\Controllers\DraftController;
use App\Http\Controllers\DaftarHeroController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HeroAdminController;
use App\Http\Controllers\ItemAdminController;
use App\Http\Controllers\JokiAdminController;
use App\Http\Controllers\JokiController;
use App\Http\Controllers\WinrateController;
use App\Http\Middleware\AdminOnly;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman utama: tab Saran Draft Pick, Build Item, dan Hero Encyclopedia
Route::get('/draft', [DraftController::class, 'index']);
Route::get('/draft/heroes', [DraftController::class, 'heroes']);
Route::get('/draft/items', [DraftController::class, 'items']);
Route::get('/draft/builds', [DraftController::class, 'builds']);
Route::get('/draft/encyclopedia', [DraftController::class, 'encyclopedia']);
Route::get('/draft/encyclopedia/{id}', [DraftController::class, 'encyclopediaHero'])->whereNumber('id');
Route::post('/draft/analyze', [DraftController::class, 'analyze']);
Route::post('/chat', [ChatController::class, 'send'])->middleware('throttle:20,1')->name('chat.send');

// Alamat lama Hero Encyclopedia diarahkan ke tab barunya
// Hero Encyclopedia: halaman sendiri (dibuka dari card di beranda)
Route::get('/heroes', [DaftarHeroController::class, 'index'])->name('heroes.index');
Route::get('/heroes/{id}', fn(int $id) => redirect('/heroes#hero-' . $id))->whereNumber('id')->name('heroes.show');
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::get('/otp', [AuthController::class, 'showOtp'])->name('otp.show');
    Route::post('/otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('otp.verify');
    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('otp.resend');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot.show');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->middleware('throttle:5,1')->name('forgot.send');
    Route::get('/reset-password', [AuthController::class, 'showReset'])->name('reset.show');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('reset.update');
});

// ===== Joki Rank =====
Route::get('/joki', [JokiController::class, 'index'])->name('joki.index');
Route::get('/joki/ulasan', [JokiController::class, 'reviews'])->middleware('throttle:60,1')->name('joki.reviews');
// Webhook Midtrans (tanpa login & tanpa CSRF)
Route::post('/midtrans/notification', [JokiController::class, 'notification'])->name('midtrans.notification');

Route::middleware('auth')->prefix('joki')->name('joki.')->group(function () {
    Route::post('/', [JokiController::class, 'store'])->middleware('throttle:10,1')->name('store');
    Route::get('/pesanan', [JokiController::class, 'myOrders'])->name('orders');
    Route::get('/pesanan/{order}', [JokiController::class, 'show'])->name('show');
    Route::post('/pesanan/{order}/bayar', [JokiController::class, 'pay'])->middleware('throttle:20,1')->name('pay');
    Route::post('/pesanan/{order}/sinkron', [JokiController::class, 'sync'])->middleware('throttle:30,1')->name('sync');
    Route::post('/pesanan/{order}/batal', [JokiController::class, 'cancel'])->name('cancel');
    Route::post('/pesanan/{order}/ulasan', [JokiController::class, 'review'])->middleware('throttle:10,1')->name('review');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/builds', [BuildController::class, 'index'])->name('builds.index');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('favorites.index'))->name('dashboard');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{hero}', [FavoriteController::class, 'toggle'])->whereNumber('hero')->name('favorites.toggle');

    Route::post('/builds', [BuildController::class, 'store'])->name('builds.store');
    Route::post('/builds/{build}/vote', [BuildController::class, 'vote'])->middleware('throttle:60,1')->name('builds.vote');
    Route::delete('/builds/{build}', [BuildController::class, 'destroy'])->name('builds.destroy');

    Route::get('/winrate', [WinrateController::class, 'index'])->name('winrate.index');
    Route::get('/winrate/{hero}/history', [WinrateController::class, 'history'])->whereNumber('hero')->name('winrate.history');
    Route::post('/winrate', [WinrateController::class, 'store'])->name('winrate.store');
    Route::delete('/winrate/{log}', [WinrateController::class, 'destroy'])->whereNumber('log')->name('winrate.destroy');
});

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->whereNumber('user')->name('users.role');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->whereNumber('user')->name('users.destroy');

    // Kelola hero & item (data untuk simulasi draft, daftar hero, hero favorit, build item)
    Route::get('/heroes', [HeroAdminController::class, 'index'])->name('heroes.index');
    Route::get('/heroes/create', [HeroAdminController::class, 'create'])->name('heroes.create');
    Route::post('/heroes', [HeroAdminController::class, 'store'])->name('heroes.store');
    Route::get('/heroes/{hero}/edit', [HeroAdminController::class, 'edit'])->whereNumber('hero')->name('heroes.edit');
    Route::put('/heroes/{hero}', [HeroAdminController::class, 'update'])->whereNumber('hero')->name('heroes.update');
    Route::delete('/heroes/{hero}', [HeroAdminController::class, 'destroy'])->whereNumber('hero')->name('heroes.destroy');
    Route::post('/draft-sync', [HeroAdminController::class, 'sync'])->name('draft.sync');

    Route::get('/items', [ItemAdminController::class, 'index'])->name('items.index');
    Route::get('/items/create', [ItemAdminController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemAdminController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit', [ItemAdminController::class, 'edit'])->whereNumber('item')->name('items.edit');
    Route::put('/items/{item}', [ItemAdminController::class, 'update'])->whereNumber('item')->name('items.update');
    Route::delete('/items/{item}', [ItemAdminController::class, 'destroy'])->whereNumber('item')->name('items.destroy');

    Route::get('/joki', [JokiAdminController::class, 'index'])->name('joki.index');
    Route::patch('/joki/{order}', [JokiAdminController::class, 'update'])->name('joki.update');
    Route::delete('/joki/ulasan/{review}', [JokiAdminController::class, 'destroyReview'])->whereNumber('review')->name('joki.reviews.destroy');
});

Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');
Route::get('/players/{user}', [ProfileController::class, 'show'])->whereNumber('user')->name('players.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::put('/profile/password', [AuthController::class, 'changePassword'])->middleware('throttle:5,1')->name('password.update');
});
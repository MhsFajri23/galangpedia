<?php

use App\Http\Controllers\DraftController;
use Illuminate\Support\Facades\Route;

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

<?php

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

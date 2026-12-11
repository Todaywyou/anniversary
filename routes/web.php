<?php

use App\Http\Controllers\AnniversaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnniversaryController::class, 'welcome'])->name('home');
Route::get('/beginning', [AnniversaryController::class, 'beginning'])->name('beginning');
Route::get('/journey', [AnniversaryController::class, 'journey'])->name('journey');
Route::get('/memories', [AnniversaryController::class, 'memories'])->name('memories');
Route::get('/our-time', [AnniversaryController::class, 'ourTime'])->name('our-time');
Route::get('/games', [AnniversaryController::class, 'games'])->name('games');
Route::get('/games/{game}', [AnniversaryController::class, 'game'])
    ->whereIn('game', ['quiz', 'memory', 'catch', 'puzzle'])
    ->name('games.show');
Route::get('/letter', [AnniversaryController::class, 'letter'])->name('letter');
Route::get('/surprise', [AnniversaryController::class, 'surprise'])->name('surprise');

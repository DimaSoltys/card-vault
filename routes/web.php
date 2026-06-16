<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminCardController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\CollectionController;
use Illuminate\Support\Facades\Route;

// ---------------------
// ГЛАВНАЯ
// ---------------------
Route::get('/', [HomeController::class, 'index'])->name('home');


// ---------------------
// ГОСТИ
// ---------------------
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


// ---------------------
// АВТОРИЗОВАННЫЕ ПОЛЬЗОВАТЕЛИ
// ---------------------
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // коллекция пользователя
    Route::post('/collection', [CollectionController::class, 'store'])
        ->name('collection.store');
    // уменьшить количество картки в коллекции
    Route::post('/collection/decrement', [CollectionController::class, 'decrement'])
        ->name('collection.decrement');

    // трейды
    Route::get('/trades', [TradeController::class, 'index'])->name('trades.index');
    Route::get('/trades/create', [TradeController::class, 'create'])->name('trades.create');
    Route::post('/trades', [TradeController::class, 'store'])->name('trades.store');

    Route::delete('/trades/{trade}', [TradeController::class, 'cancel'])->name('trades.cancel');

    Route::post('/trades/{trade}/accept', [TradeController::class, 'accept'])->name('trades.accept');
    Route::post('/trades/{trade}/decline', [TradeController::class, 'decline'])->name('trades.decline');
});



Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/cards', [AdminCardController::class, 'index'])
        ->name('cards.index');

    Route::get('/cards/create', [AdminCardController::class, 'create'])
        ->name('cards.create');

    Route::post('/cards', [AdminCardController::class, 'store'])
        ->name('cards.store');

    Route::get('/cards/{card}/edit', [AdminCardController::class, 'edit'])
        ->name('cards.edit');

    Route::match(['put', 'patch'], '/cards/{card}', [AdminCardController::class, 'update'])
        ->name('cards.update');

    Route::delete('/cards/{card}', [AdminCardController::class, 'destroy'])
        ->name('cards.destroy');
});
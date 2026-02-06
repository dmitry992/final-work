<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/**
 * Приветствие
 */
Route::get('/', fn() => inertia('Page/Home'))->middleware('auth');

/**
 * Пользователи
 */
Route::get('/login/', [UserController::class, 'login'])->name('login');
Route::post('/login/', [UserController::class, 'loginPost']);
Route::middleware('auth')->group(function () {
    Route::post('/logout/', [UserController::class, 'logout']);
    Route::resource('users', UserController::class)->scoped(['user' => 'username']);
})->where(['user' => '[a-zA-Z0-9]+']);

Route::patch('/books/reset-ratings', [BookController::class, 'resetRatings'])->name('books.resetRatings');
Route::resource('books', BookController::class);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/my-books', [BookController::class, 'myBooks'])->name('books.my');
});

Route::post('/books/{book}/rate', [BookController::class, 'rate'])->middleware('auth');


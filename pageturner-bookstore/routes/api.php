<?php

use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/books', [BookController::class, 'index'])->name('api.books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('api.books.show');

// AI routes live in routes/web.php (session + CSRF) for browser-based Lab 8 UI.

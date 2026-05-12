<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('book.index');
});

Route::resource('/book', BookController::class);

// Route::get('/book', [BookController::class, 'index']);
// Route::post('/book', [BookController::class, 'store']);
// Route::get('/book/{book}/edit', [BookController::class, 'edit']);
// Route::put('/book/{book}/update', [BookController::class, 'update']);
// Route::delete('/book/{book}', [BookController::class, 'delete']);
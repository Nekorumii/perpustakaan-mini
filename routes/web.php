<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'])->name('home');
Route::resource('books', BookController::class);

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::post('/books/{book}/borrow', [LoanController::class, 'store'])->name('loans.store');
Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
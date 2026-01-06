<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Models\Book;
use App\Models\BookRent;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('register', [UserController::class, 'register'])->name('register');
Route::get('/register', function () {
    return view('register');
})->name('register.form');


Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/login', function () {
    return view('login');
})->name('login.form');

Route::get('logout', [UserController::class, 'logout'])->name('logout');

Route::get('book', function () {
   return view('create-book');
})->name('book.form');
Route::post('/book', [BookController::class, 'createBook'])->name('book');

Route::get('/books', function () {
    $books = Book::all();
    $rents = BookRent::all();
    return view('books', compact('books', 'rents'));
})->name('books');

Route::post('/rentBook/{book}', [BookController::class, 'rentBook'])->name('rentBook');
Route::get('/rentBook/{book}', function (Book $book) {
    return view('rent-book', ['book' => $book, 'users' => User::get()]);
})->name('rent-book.form');

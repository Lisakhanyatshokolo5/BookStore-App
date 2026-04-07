<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/books', [BookController::class, 'index'])->name('books.index');


Route::get('/books/{id}/{category?}', [BookController::class, 'show'])->name('books.show');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');


Route::get('/restricted', function () {
    return view('restricted');
})->middleware('check.age');


Route::get('/check-age', function () {
    return view('check-age');
});
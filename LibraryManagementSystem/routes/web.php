<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryController;

// Login
Route::get('/', [LibraryController::class, 'showLogin'])->name('login');
Route::post('/login', [LibraryController::class, 'login']);

// Dashboard
Route::get('/dashboard', [LibraryController::class, 'dashboard'])->name('dashboard');

// Books
Route::get('/books', [LibraryController::class, 'books'])->name('books');
Route::post('/books/add', [LibraryController::class, 'addBook'])->name('books.add');
Route::post('/books/edit/{id}', [LibraryController::class, 'editBook'])->name('books.edit');
Route::get('/books/delete/{id}', [LibraryController::class, 'deleteBook'])->name('books.delete');


// Students
Route::get('/students', [LibraryController::class, 'students'])->name('students');
Route::post('/students/add', [LibraryController::class, 'addStudent'])->name('students.add');
Route::post('/students/edit/{id}', [LibraryController::class, 'editStudent'])->name('students.edit');
Route::get('/students/delete/{id}', [LibraryController::class, 'deleteStudent'])->name('students.delete');

// Borrow & Return
Route::get('/borrow_return', [LibraryController::class, 'borrowReturn'])->name('borrowReturn');

// Reports
Route::get('/reports', [LibraryController::class, 'reports'])->name('reports');

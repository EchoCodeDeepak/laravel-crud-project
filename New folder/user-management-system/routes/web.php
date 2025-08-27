<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// // User Management Routes
// Route::get('/users', [UserController::class, 'index'])->name('users.index');
// Route::post('/users', [UserController::class, 'store'])->name('users.store');
// Route::get('/users/all', [UserController::class, 'getAllUsers'])->name('users.all');
// Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
// Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
// Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\UserController;

// Root route will now show users list
Route::get('/', [UserController::class, 'index'])->name('users.index');

// User Management Routes
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/all', [UserController::class, 'getAllUsers'])->name('users.all');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

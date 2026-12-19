<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// User dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard',        [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users/create',     [AdminController::class, 'create'])->name('users.create');
    Route::post('/users',           [AdminController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit',  [AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}',       [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}',    [AdminController::class, 'destroy'])->name('users.destroy');
});

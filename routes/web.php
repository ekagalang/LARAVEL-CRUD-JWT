<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('users.index');
    }
    return redirect()->route('login');
});

// Auth Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['admin.auth'])->group(function () {
    Route::get('dashboard', function () {
        return redirect()->route('users.index');
    })->name('dashboard');
    
    // User CRUD Routes
    Route::resource('users', UserController::class);
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;

// Home route - redirect to login or dashboard
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('student.dashboard');
    }
    return redirect('/login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/aspirations', [AdminDashboardController::class, 'aspirations'])->name('aspirations');
    Route::get('/aspirations/{aspiration}', [AdminDashboardController::class, 'show'])->name('show');
    Route::put('/aspirations/{aspiration}/status', [AdminDashboardController::class, 'updateStatus'])->name('update-status');
    Route::get('/aspirations-by-category', [AdminDashboardController::class, 'byCategory'])->name('by-category');
    Route::get('/statistics', [AdminDashboardController::class, 'statistics'])->name('statistics');
});

// Student routes
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/aspirations', [StudentDashboardController::class, 'aspirations'])->name('aspirations');
    Route::get('/aspirations/create', [StudentDashboardController::class, 'create'])->name('create');
    Route::post('/aspirations', [StudentDashboardController::class, 'store'])->name('store');
    Route::get('/aspirations/{aspiration}', [StudentDashboardController::class, 'show'])->name('show');
    Route::get('/history', [StudentDashboardController::class, 'history'])->name('history');
    Route::get('/progress', [StudentDashboardController::class, 'progress'])->name('progress');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('student.dashboard');
})->middleware('auth')->name('dashboard');

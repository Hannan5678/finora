<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExportController;

// Halaman awal: kalau sudah login → dashboard, kalau belum → login
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')->name('dashboard');

// Categories
Route::resource('categories', CategoryController::class)
    ->except(['show'])
    ->middleware('auth');

// Transactions
Route::resource('transactions', TransactionController::class)
    ->except(['show'])
    ->middleware('auth');

// Savings
Route::resource('savings', SavingController::class)
    ->except(['show'])
    ->middleware('auth');
Route::post('savings/{saving}/add-money', [SavingController::class, 'addMoney'])
    ->name('savings.add-money')->middleware('auth');

// Financial Goals
Route::resource('goals', GoalController::class)
    ->except(['show'])
    ->middleware('auth');
Route::post('goals/{goal}/add-money', [GoalController::class, 'addMoney'])
    ->name('goals.add-money')->middleware('auth');

// Reports
Route::get('/reports', [ReportController::class, 'index'])
    ->middleware('auth')->name('reports.index');

// Export
Route::get('/export/excel', [ExportController::class, 'excel'])
    ->middleware('auth')->name('export.excel');
Route::get('/export/pdf', [ExportController::class, 'pdf'])
    ->middleware('auth')->name('export.pdf');

// Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
});

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
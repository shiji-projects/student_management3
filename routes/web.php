
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;

// Redirect home page to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin dashboard
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware('auth','admin')
    ->name('admin.dashboard');

// Staff dashboard
Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])
    ->middleware('auth','staff')
    ->name('staff.dashboard');

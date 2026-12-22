
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Admin\StaffController;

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

// Staff management routes
Route::get('admin/staff',[StaffController::class,'index'])->name('admin.staff.index')->middleware(['auth','admin']); 
Route::get('admin/staff/create',[StaffController::class,'create'])->name('admin.staff.create')->middleware(['auth','admin']);
Route::post('admin/staff/store',[StaffController::class,'store'])->name('admin.staff.store')->middleware(['auth','admin']);
Route::get('admin/staff/{id}',[StaffController::class,'show'])->name('admin.staff.show')->middleware('auth','admin');
Route::get('admin/staff/edit/{id}',[StaffController::class,'edit'])->name('admin.staff.edit')->middleware('auth','admin');
Route::put('admin/staff/update/{id}',[StaffController::class,'update'])->name('admin.staff.update')->middleware('auth','admin');
Route::delete('admin/staff/delete/{id}',[StaffController::class,'destroy'])->name('admin.staff.destroy')->middleware('auth','admin');

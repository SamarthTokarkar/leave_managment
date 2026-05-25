<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Employee\LeaveController;
use App\Http\Controllers\Admin\LeaveController as AdminLeaveController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Employee Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Leave Management (Employee)
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::get('/leaves/{id}', [LeaveController::class, 'show'])->name('leaves.show');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/leaves', [AdminLeaveController::class, 'index'])->name('admin.leaves.index');
    Route::get('/leaves/{id}', [AdminLeaveController::class, 'show'])->name('admin.leaves.show');
    Route::post('/leaves/{id}/approve', [AdminLeaveController::class, 'approve'])->name('admin.leaves.approve');
    Route::post('/leaves/{id}/reject', [AdminLeaveController::class, 'reject'])->name('admin.leaves.reject');
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'create', 'store'])->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
    ]);
});

require __DIR__.'/auth.php';

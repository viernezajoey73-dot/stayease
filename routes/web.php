<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\MaintenanceRequestController;

// Public homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth routes — from Breeze
require __DIR__.'/auth.php';

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

// Admin pages — all protected by auth middleware
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    Route::resource('rooms', RoomController::class);
    Route::resource('tenants', TenantController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('maintenance-requests', MaintenanceRequestController::class);
});

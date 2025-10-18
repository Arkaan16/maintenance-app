<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AssetController as AdminAssetController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AssetStatusController;
use App\Http\Controllers\Admin\ManufacturerController;
use App\Http\Controllers\Admin\DeviceModelController;
use App\Http\Controllers\Employee\AssetController as EmployeeAssetController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function () {
    return view('welcome');
});



// Auth routes group
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Main dashboard - redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        if ($user->isEmployee()) {
            return redirect()->route('employee.assets.index');
        }
        
        return view('dashboard');
    })->name('dashboard');
    
    // Home redirect (alias for dashboard)
    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->name('home');
    
    // Profile routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
    
    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Asset management
        Route::resource('assets', AdminAssetController::class);
        Route::get('assets/{asset}/qrcode', [AdminAssetController::class, 'generateQrCode'])
            ->name('assets.qrcode');
        Route::get('assets/{asset}/qrcode/download', [AdminAssetController::class, 'downloadQrCode'])
            ->name('assets.qrcode.download');
        Route::get('assets/{asset}/qrcode/pdf', [AdminAssetController::class, 'downloadQrCodePdf'])
            ->name('assets.qrcode.pdf');
        Route::post('assets/qrcodes/pdf', [AdminAssetController::class, 'downloadMultipleQrCodesPdf'])
            ->name('assets.qrcodes.pdf');
        
        // User management
        Route::resource('users', UserController::class);
        
        // Master data
        Route::resource('locations', LocationController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('statuses', AssetStatusController::class);
        Route::resource('manufacturers', ManufacturerController::class);
        Route::resource('device-models', DeviceModelController::class);
    });
    
    // Employee routes
    Route::middleware(['role:karyawan'])->prefix('employee')->name('employee.')->group(function () {
        Route::get('/assets', [EmployeeAssetController::class, 'index'])->name('assets.index');
        Route::get('/assets/{asset}', [EmployeeAssetController::class, 'show'])->name('assets.show');
        Route::get('/assets/{asset}/qrcode', [EmployeeAssetController::class, 'generateQrCode'])
            ->name('assets.qrcode');
        Route::get('/assets/{asset}/qrcode/download', [EmployeeAssetController::class, 'downloadQrCode'])
            ->name('assets.qrcode.download');
        Route::get('/assets/{asset}/qrcode/pdf', [EmployeeAssetController::class, 'downloadQrCodePdf'])
            ->name('assets.qrcode.pdf');
        Route::post('/assets/qrcodes/pdf', [EmployeeAssetController::class, 'downloadMultipleQrCodesPdf'])
            ->name('assets.qrcodes.pdf');
        Route::get('/scan', [EmployeeAssetController::class, 'scan'])->name('assets.scan');
    });
});

require __DIR__.'/auth.php';
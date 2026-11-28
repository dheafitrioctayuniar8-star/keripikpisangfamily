<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/products/create', [InventoryController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [InventoryController::class, 'storeProduct'])->name('products.store');

    Route::get('/movements/create/{type}', [InventoryController::class, 'createMovement'])
        ->whereIn('type', ['masuk', 'keluar'])
        ->name('movements.create');
    Route::post('/movements', [InventoryController::class, 'storeMovement'])->name('movements.store');
    Route::get('/movements', [InventoryController::class, 'movements'])->name('movements.index');

    Route::get('/reports', [InventoryController::class, 'report'])->name('reports.index');
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

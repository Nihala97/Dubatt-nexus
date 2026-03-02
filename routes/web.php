<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Mes\ReceivingController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class , 'showLogin'])->name('login');
Route::post('/login', [AuthController::class , 'login'])->name('login.post');
Route::get('/register', [AuthController::class , 'showRegister'])->name('register');
Route::post('/register', [AuthController::class , 'register'])->name('register.post');
Route::post('/logout', [AuthController::class , 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class , 'index'])->name('dashboard');

    // Suppliers
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
            Route::get('/', [SupplierController::class , 'index'])->name('index');
            Route::get('/create', [SupplierController::class , 'create'])->name('create');
            Route::post('/', [SupplierController::class , 'store'])->name('store');
            Route::get('/{id}/edit', [SupplierController::class , 'edit'])->name('edit');
            Route::put('/{id}', [SupplierController::class , 'update'])->name('update');
            Route::delete('/{id}', [SupplierController::class , 'destroy'])->name('destroy');
        }
        );

        Route::prefix('mes')->name('mes.')->group(function () {
            Route::get('receiving', [ReceivingController::class , 'index'])->name('receiving.index');
            Route::get('receiving/create', [ReceivingController::class , 'create'])->name('receiving.create');
            Route::post('receiving', [ReceivingController::class , 'store'])->name('receiving.store');
            Route::get('receiving/{id}/edit', [ReceivingController::class , 'edit'])->name('receiving.edit');
            Route::put('receiving/{id}', [ReceivingController::class , 'update'])->name('receiving.update');
            Route::post('receiving/{id}/autosave', [ReceivingController::class , 'autosave'])->name('receiving.autosave');
            Route::post('receiving/{id}/submit', [ReceivingController::class , 'submit'])->name('receiving.submit');
            Route::delete('receiving/{id}', [ReceivingController::class , 'destroy'])->name('receiving.destroy');
        // Route::get('receiving/export', [ReceivingController::class , 'export'])->name('receiving.export');
        // Route::get('receiving/print', [ReceivingController::class , 'print'])->name('receiving.print');
        }
        );
    });

Route::get('/', fn() => redirect()->route('admin.dashboard'));
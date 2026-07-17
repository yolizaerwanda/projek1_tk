<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReturController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {

    Route::get('/admin/dashboard', [ReturController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/retur', [ReturController::class, 'index'])
        ->name('admin.retur');

    Route::post('/admin/retur', [ReturController::class,'store'])
        ->name('admin.retur.store');

    Route::get('/admin/retur/search', [ReturController::class, 'search'])
        ->name('admin.retur.search');

    Route::get('/admin/retur/{id}/edit', [ReturController::class, 'edit'])
        ->name('admin.retur.edit');

    Route::put('/admin/retur/{id}', [ReturController::class, 'update'])
        ->name('admin.retur.update');

    Route::put('/admin/retur/{id}/selesai', [ReturController::class, 'selesai'])
        ->name('admin.retur.selesai');

});

Route::middleware('sales')->group(function () {

    Route::get('/sales/dashboard', [ReturController::class,'dashboardSales'])
        ->name('sales.dashboard');

    Route::get('/sales/retur', [ReturController::class,'indexSales'])
        ->name('sales.retur');

    Route::get('/sales/retur', [ReturController::class, 'salesRetur'])
        ->name('sales.retur');

    Route::get('/sales/retur/search', [ReturController::class, 'salesSearch'])
        ->name('sales.retur.search');

});
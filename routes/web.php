<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;

// PUBLIK
Route::get('/', [PortfolioController::class, 'index'])->name('publik.index');

// ADMIN LOGIN (tanpa middleware)
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// ADMIN (dengan middleware)
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/', [PortfolioController::class, 'adminIndex'])->name('portfolio.index');
    Route::get('/create', [PortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/', [PortfolioController::class, 'store'])->name('portfolio.store');
    Route::get('/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('portfolio.edit');
    Route::put('/{portfolio}', [PortfolioController::class, 'update'])->name('portfolio.update');
    Route::delete('/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');
});
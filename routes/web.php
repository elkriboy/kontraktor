<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// ===================== PUBLIK =====================
Route::get('/', [PortfolioController::class, 'index'])->name('publik.index');

// ===================== ADMIN =====================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.portfolio.index');
    });

    Route::get('/portfolio', [PortfolioController::class, 'adminIndex'])->name('portfolio.index');
    Route::get('/portfolio/create', [PortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/portfolio', [PortfolioController::class, 'store'])->name('portfolio.store');
    Route::get('/portfolio/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('portfolio.edit');
    Route::put('/portfolio/{portfolio}', [PortfolioController::class, 'update'])->name('portfolio.update');
    Route::delete('/portfolio/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');
});

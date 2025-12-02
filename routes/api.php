<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\TenderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')
    ->prefix('tenders')
    ->group(function () {
        Route::get('/', [TenderController::class, 'index'])->name('tenders.index');
        Route::get('/{tender}', [TenderController::class, 'show'])->name('tenders.show');
        Route::post('/', [TenderController::class, 'store'])->name('tenders.store');
    });

Route::post('login', [LoginController::class, 'login'])->name('login');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScanController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Scan Routes
Route::prefix('scans')->group(function () {
    Route::get('/', [ScanController::class, 'index'])->name('scan.form');
    Route::post('/start', [ScanController::class, 'startScan'])->name('scan.start');
    Route::get('/{scanId}/status', [ScanController::class, 'getStatus'])->name('scan.status');
    Route::get('/{scanId}/results', [ScanController::class, 'showResults'])->name('scan.results');
    Route::get('/{scanId}/poll', [ScanController::class, 'pollStatus'])->name('scan.poll');
});

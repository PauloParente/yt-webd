<?php

use App\Http\Controllers\DownloadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DownloadController::class, 'index'])->name('home');

Route::prefix('downloads')->name('downloads.')->group(function () {
    Route::post('/preview', [DownloadController::class, 'preview'])
        ->middleware('throttle:10,1')
        ->name('preview');
    Route::post('/', [DownloadController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('store');
    Route::get('/{download}', [DownloadController::class, 'show'])->name('show');
    Route::get('/{download}/status', [DownloadController::class, 'status'])->name('status');
    Route::get('/{download}/file', [DownloadController::class, 'file'])->name('file');
});

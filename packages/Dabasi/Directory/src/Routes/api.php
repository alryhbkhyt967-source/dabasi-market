<?php

use Dabasi\Directory\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::prefix('dabasi')->name('dabasi.')->group(function () {
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/categories', [ListingController::class, 'categories'])->name('categories.index');
        Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
        Route::get('/listings/{publicId}', [ListingController::class, 'show'])->name('listings.show');
    });

    Route::middleware(['auth:customer', 'throttle:10,1'])
        ->post('/listings', [ListingController::class, 'store'])
        ->name('listings.store');

    Route::middleware(['auth:admin', 'throttle:30,1'])
        ->patch('/admin/listings/{publicId}/moderation', [ListingController::class, 'moderate'])
        ->name('listings.moderate');
});

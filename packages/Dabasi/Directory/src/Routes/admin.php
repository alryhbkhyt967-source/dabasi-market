<?php

use Dabasi\\Directory\\Http\\Controllers\\Admin\\ListingController;
use Illuminate\\Support\\Facades\\Route;

Route::controller(ListingController::class)->prefix('dabasi/listings')->group(function () {
    Route::get('', 'index')->name('admin.dabasi.listings.index');
    Route::patch('{publicId}/moderation', 'moderate')->name('admin.dabasi.listings.moderate');
});

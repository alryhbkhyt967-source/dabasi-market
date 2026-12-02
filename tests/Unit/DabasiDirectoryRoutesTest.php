<?php

use Illuminate\\Support\\Facades\\Route;
use Tests\\TestCase;

uses(TestCase::class);

it('registers the public Dabasi directory endpoints', function () {
    expect(Route::has('dabasi.categories.index'))->toBeTrue()
        ->and(Route::has('dabasi.listings.index'))->toBeTrue()
        ->and(Route::has('dabasi.listings.show'))->toBeTrue();
});

it('requires a customer session before accepting a new directory listing', function () {
    $route = Route::getRoutes()->getByName('dabasi.listings.store');

    expect($route)->not->toBeNull()
        ->and($route->gatherMiddleware())->toContain('auth:customer');
});

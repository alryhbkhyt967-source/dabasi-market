<?php

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

uses(TestCase::class);

it('registers the public Dabasi directory endpoints', function () {
    expect(Route::has('dabasi.categories.index'))->toBeTrue()
        ->and(Route::has('dabasi.listings.index'))->toBeTrue()
        ->and(Route::has('dabasi.listings.show'))->toBeTrue();
});

it('rate limits public directory endpoints', function () {
    foreach (['dabasi.categories.index', 'dabasi.listings.index', 'dabasi.listings.show'] as $name) {
        $route = Route::getRoutes()->getByName($name);

        expect($route)->not->toBeNull()
            ->and($route->gatherMiddleware())->toContain('throttle:60,1');
    }
});

it('requires a customer session and applies a stricter limit to submissions', function () {
    $route = Route::getRoutes()->getByName('dabasi.listings.store');

    expect($route)->not->toBeNull()
        ->and($route->gatherMiddleware())->toContain('auth:customer')
        ->and($route->gatherMiddleware())->toContain('throttle:10,1');
});

it('protects listing moderation with the admin guard', function () {
    $route = Route::getRoutes()->getByName('dabasi.listings.moderate');

    expect($route)->not->toBeNull()
        ->and($route->methods())->toContain('PATCH')
        ->and($route->gatherMiddleware())->toContain('auth:admin')
        ->and($route->gatherMiddleware())->toContain('throttle:30,1');
});

it('registers the protected Dabasi admin moderation screen', function () {
    $route = Route::getRoutes()->getByName('admin.dabasi.listings.index');

    expect($route)->not->toBeNull()
        ->and($route->methods())->toContain('GET')
        ->and($route->gatherMiddleware())->toContain('admin');
});

it('registers the admin listing moderation action as a PATCH route', function () {
    $route = Route::getRoutes()->getByName('admin.dabasi.listings.moderate');

    expect($route)->not->toBeNull()
        ->and($route->methods())->toContain('PATCH')
        ->and($route->gatherMiddleware())->toContain('admin');
});

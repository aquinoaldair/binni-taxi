<?php

use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

test('#7 CA-1: /dashboard responde 200', function () {
    $this->get('/dashboard')->assertOk();
});

test('#7 CA-2: /dashboard usa el componente Dashboard/Inicio', function () {
    $this->get('/dashboard')
        ->assertInertia(fn (Assert $page) => $page->component('Dashboard/Inicio'));
});

test('#7 CA-3: la ruta dashboard apunta a /dashboard', function () {
    expect(route('dashboard', absolute: false))->toBe('/dashboard');
});

<?php

use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

test('#9 CA-1: /municipios responde 200', function () {
    $this->get('/municipios')->assertOk();
});

test('#9 CA-2: /municipios usa el componente Dashboard/Municipios', function () {
    $this->get('/municipios')
        ->assertInertia(fn (Assert $page) => $page->component('Dashboard/Municipios'));
});

test('#9 CA-3: la ruta municipios apunta a /municipios', function () {
    expect(route('municipios', absolute: false))->toBe('/municipios');
});

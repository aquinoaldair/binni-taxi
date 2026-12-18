<?php

use App\Models\Estado;
use App\Models\Municipio;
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

test('#13 CA-9: /municipios entrega todos los municipios, activos e inactivos', function () {
    $oaxaca = Estado::where('nombre', 'Oaxaca')->firstOrFail();
    Municipio::create(['estado_id' => $oaxaca->id, 'nombre' => 'Salina Cruz', 'activo' => true]);
    Municipio::create(['estado_id' => $oaxaca->id, 'nombre' => 'Juchitán de Zaragoza', 'activo' => false]);

    $this->get('/municipios')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/Municipios')
            ->has('municipios', 2)
            ->has('municipios.0', fn (Assert $municipio) => $municipio
                ->has('id')
                ->where('nombre', 'Juchitán de Zaragoza')
                ->where('estado', 'Oaxaca')
                ->where('activo', false))
            ->has('municipios.1', fn (Assert $municipio) => $municipio
                ->has('id')
                ->where('nombre', 'Salina Cruz')
                ->where('estado', 'Oaxaca')
                ->where('activo', true)));
});

test('#13 CA-10: /municipios entrega los municipios ordenados por estado y nombre', function () {
    $oaxaca = Estado::where('nombre', 'Oaxaca')->firstOrFail();
    $chiapas = Estado::where('nombre', 'Chiapas')->firstOrFail();
    Municipio::create(['estado_id' => $oaxaca->id, 'nombre' => 'Salina Cruz']);
    Municipio::create(['estado_id' => $chiapas->id, 'nombre' => 'Tuxtla Gutiérrez']);
    Municipio::create(['estado_id' => $oaxaca->id, 'nombre' => 'Juchitán de Zaragoza']);

    $this->get('/municipios')
        ->assertInertia(fn (Assert $page) => $page
            ->has('municipios', 3)
            ->where('municipios.0.nombre', 'Tuxtla Gutiérrez')
            ->where('municipios.0.estado', 'Chiapas')
            ->where('municipios.1.nombre', 'Juchitán de Zaragoza')
            ->where('municipios.2.nombre', 'Salina Cruz'));
});

<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Http\Request;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

test('#1 CA-6: la primera visita a /inertia trae data-page con el componente y el mensaje', function () {
    $respuesta = $this->get('/inertia');

    $respuesta->assertOk()->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    expect(preg_match('/data-page="([^"]*)"/', $respuesta->getContent(), $coincidencia))->toBe(1);

    $pagina = json_decode(html_entity_decode($coincidencia[1], ENT_QUOTES | ENT_HTML5), true);

    expect($pagina['component'])->toBe('InertiaPrueba')
        ->and($pagina['props']['mensaje'])->toBe('Hola desde Laravel');
});

test('#1 CA-7: una visita de Inertia a /inertia responde JSON con el componente y el mensaje', function () {
    $version = app(HandleInertiaRequests::class)->version(Request::create('/inertia'));

    $this->get('/inertia', [
        'X-Inertia' => 'true',
        'X-Inertia-Version' => (string) $version,
    ])
        ->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'InertiaPrueba')
        ->assertJsonPath('props.mensaje', 'Hola desde Laravel');
});

test('#1 CA-11: /inertia responde 200', function () {
    $this->get('/inertia')->assertOk();
});

test('#1 CA-12: /inertia usa el componente InertiaPrueba', function () {
    $this->get('/inertia')
        ->assertInertia(fn (Assert $page) => $page->component('InertiaPrueba'));
});

test('#1 CA-13: /inertia envía el mensaje como prop', function () {
    $this->get('/inertia')
        ->assertInertia(fn (Assert $page) => $page
            ->component('InertiaPrueba')
            ->where('mensaje', 'Hola desde Laravel'));
});

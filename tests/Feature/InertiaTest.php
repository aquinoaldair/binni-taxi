<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Contracts\Http\Kernel;
use Inertia\Middleware;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

test('#1 CA-8: el middleware de Inertia existe y extiende Inertia\Middleware', function () {
    expect(class_exists(HandleInertiaRequests::class))->toBeTrue()
        ->and(is_subclass_of(HandleInertiaRequests::class, Middleware::class))->toBeTrue();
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

test('#1 CA-1: composer requiere inertiajs/inertia-laravel y el lock lo contiene', function () {
    $composer = json_decode(file_get_contents(base_path('composer.json')), true);
    $lock = json_decode(file_get_contents(base_path('composer.lock')), true);

    expect($composer['require'])->toHaveKey('inertiajs/inertia-laravel')
        ->and(array_column($lock['packages'], 'name'))->toContain('inertiajs/inertia-laravel');
});

test('#1 CA-2: package.json y package-lock.json incluyen vue, @inertiajs/vue3 y @vitejs/plugin-vue', function () {
    $package = json_decode(file_get_contents(base_path('package.json')), true);
    $lock = json_decode(file_get_contents(base_path('package-lock.json')), true);
    $dependencias = array_merge($package['dependencies'] ?? [], $package['devDependencies'] ?? []);

    foreach (['vue', '@inertiajs/vue3', '@vitejs/plugin-vue'] as $paquete) {
        expect($dependencias)->toHaveKey($paquete)
            ->and($lock['packages'])->toHaveKey("node_modules/{$paquete}");
    }
});

test('#1 CA-3: no hay TypeScript', function () {
    $package = json_decode(file_get_contents(base_path('package.json')), true);
    $dependencias = array_merge($package['dependencies'] ?? [], $package['devDependencies'] ?? []);
    $archivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('js'), FilesystemIterator::SKIP_DOTS));

    expect($dependencias)->not->toHaveKey('typescript')
        ->and(file_exists(base_path('vite.config.ts')))->toBeFalse();

    foreach ($archivos as $archivo) {
        expect($archivo->getExtension())->not->toBe('ts')
            ->and(file_get_contents($archivo->getPathname()))->not->toContain('lang="ts"');
    }
});

test('#1 CA-4: vite.config.js usa el complemento de Vue junto al de Laravel', function () {
    $config = file_get_contents(base_path('vite.config.js'));

    expect($config)->toContain("from '@vitejs/plugin-vue'")
        ->toContain('vue()')
        ->toContain("laravel({ input: ['resources/css/app.css', 'resources/js/app.js']");
});

test('#1 CA-5: app.js inicializa Inertia y resuelve páginas desde ./Pages/', function () {
    $app = file_get_contents(resource_path('js/app.js'));

    expect($app)->toContain("import { createInertiaApp } from '@inertiajs/vue3'")
        ->toContain('createInertiaApp(')
        ->toContain("import.meta.glob('./Pages/**/*.vue'");
});

test('#1 CA-6: la vista raíz tiene @inertia y @vite con app.js', function () {
    $vista = file_get_contents(resource_path('views/app.blade.php'));

    expect($vista)->toContain('@inertia')
        ->toMatch("/@vite\(.*'resources\/js\/app\.js'.*\)/");
});

test('#1 CA-7: el middleware de Inertia está en el grupo web', function () {
    $grupoWeb = app(Kernel::class)->getMiddlewareGroups()['web'];

    expect($grupoWeb)->toContain(HandleInertiaRequests::class);
});

test('#1 CA-9: el componente muestra un título fijo en un h1', function () {
    $componente = file_get_contents(resource_path('js/Pages/InertiaPrueba.vue'));

    expect($componente)->toContain('<h1>Prueba de Inertia</h1>');
});

test('#1 CA-10: el componente declara e interpola la prop mensaje', function () {
    $componente = file_get_contents(resource_path('js/Pages/InertiaPrueba.vue'));

    expect($componente)->toContain('<script setup>')
        ->toMatch('/defineProps\(\{\s*mensaje:/')
        ->toContain('{{ mensaje }}');
});

test('#1 CA-15: la ruta / sigue devolviendo BinniTaxi', function () {
    expect(file_get_contents(base_path('routes/web.php')))
        ->toContain("Route::get('/', fn () => 'BinniTaxi');");

    $this->get('/')->assertOk()->assertSee('BinniTaxi');
});

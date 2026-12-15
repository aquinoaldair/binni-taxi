# Reemplazar las pruebas que leen archivos del proyecto por pruebas de comportamiento HTTP

## Problema

Varias pruebas de `tests/` abren archivos del proyecto (`file_get_contents`, recorridos de carpetas) y buscan texto exacto en ellos. Son frágiles: fallan si cambia el formato (comillas, espacios, orden) aunque la app funcione igual, y no detectan cuando algo se rompe de verdad. Nexa las generó en tasks anteriores (#1 y #3). La regla para no volver a generarlas ya está en nexa v0.9.1; este encargo solo limpia las pruebas que ya existen.

## Qué debe hacer

Cambiar solo archivos dentro de `tests/`. No se toca el código de la app.

**Borrar:**
- `tests/Unit/NpmNameTest.php` completo (pruebas `#3 CA-1`, `#3 CA-2`, `#3 CA-3`). `tests/Unit/.gitkeep` se conserva, para que la suite `Unit` de `phpunit.xml` siga teniendo carpeta.
- De `tests/Feature/InertiaTest.php`, las pruebas:
  - `#1 CA-1` (lee `composer.json` y `composer.lock`).
  - `#1 CA-2` (lee `package.json` y `package-lock.json`).
  - `#1 CA-3` (busca TypeScript en `resources/js`).
  - `#1 CA-4` (busca texto en `vite.config.js`).
  - `#1 CA-5` (busca texto en `app.js`; ya lo cubre `npm run build`).
  - `#1 CA-8` (revisa que exista la clase del middleware; si no existiera, `/inertia` fallaría).
  - `#1 CA-9` y `#1 CA-10` (buscan texto en `InertiaPrueba.vue`; pasan a revisión manual).
  - `#1 CA-15` (sin la lectura de `routes/web.php` sería idéntica a `tests/Feature/HomeTest.php`).

**Reescribir como pruebas HTTP** en `tests/Feature/InertiaTest.php`, conservando el prefijo `#1 CA-N` en el nombre:
- `#1 CA-6`: sustituye a la que leía `app.blade.php`. Hace un GET a `/inertia` sin encabezados de Inertia y comprueba que el HTML trae el atributo `data-page` con el componente y el mensaje (ver CA-1 de este spec).
- `#1 CA-7`: sustituye a la que revisaba el grupo de middleware `web`. Hace una visita de Inertia (`X-Inertia: true` y `X-Inertia-Version` con la versión actual) y comprueba que responde JSON con el componente y el mensaje (ver CA-2 de este spec). La versión actual no se escribe a mano: se obtiene del propio middleware, con `app(HandleInertiaRequests::class)->version($request)` o equivalente.

**Se quedan igual:** `#1 CA-11`, `#1 CA-12` y `#1 CA-13` de `InertiaTest.php`, `tests/Feature/HomeTest.php` y `tests/Feature/DatabaseTest.php`.

Quitar de `InertiaTest.php` los `use` que dejen de usarse (`Illuminate\Contracts\Http\Kernel`, `Inertia\Middleware`). `App\Http\Middleware\HandleInertiaRequests` se sigue usando en `#1 CA-7`.

## Criterios de aceptación

### CA-1 — La primera visita a /inertia trae la página de Inertia en el HTML
- Dado la app con la ruta `/inertia` tal como está hoy
- Cuando se hace un GET a `/inertia` sin encabezados de Inertia
- Entonces responde 200 con HTML que tiene un atributo `data-page` cuyo valor, decodificado como JSON, tiene `component` igual a `"InertiaPrueba"` y `props.mensaje` igual a `"Hola desde Laravel"`

### CA-2 — Una visita de Inertia a /inertia responde JSON
- Dado la app con la ruta `/inertia` tal como está hoy, con o sin `public/build/manifest.json`
- Cuando se hace un GET a `/inertia` con los encabezados `X-Inertia: true` y `X-Inertia-Version` igual a la versión que devuelve `HandleInertiaRequests::version()`
- Entonces responde 200 con el encabezado `X-Inertia: true` y un cuerpo JSON con `component` igual a `"InertiaPrueba"` y `props.mensaje` igual a `"Hola desde Laravel"`

### CA-3 — Ninguna prueba lee archivos del proyecto
- Dado los archivos que quedan en `tests/`
- Cuando se buscan lecturas de archivos o recorridos de carpetas (`file_get_contents`, `file_exists`, `RecursiveDirectoryIterator`, `glob`, `fopen`)
- Entonces no aparece ninguna

### CA-4 — Solo quedan las pruebas acordadas
- Dado la suite de pruebas después del cambio
- Cuando se listan las pruebas que ejecuta `php artisan test`
- Entonces son exactamente: `#1 CA-6`, `#1 CA-7`, `#1 CA-11`, `#1 CA-12` y `#1 CA-13` de `tests/Feature/InertiaTest.php`, la de `tests/Feature/HomeTest.php` y la de `tests/Feature/DatabaseTest.php`; `tests/Unit/NpmNameTest.php` ya no existe y `tests/Unit/.gitkeep` sigue existiendo

### CA-5 — El código de la app no cambia
- Dado la rama del encargo comparada con `main`
- Cuando se listan los archivos modificados (`git diff --name-only main`), sin contar `.nexa/`
- Entonces todos están dentro de `tests/`

## Fuera de alcance

- Agregar reglas al proyecto (`CLAUDE.md`, configuración de nexa u otras). La regla ya vive en nexa v0.9.1.
- Cambiar el código de la app: rutas, middleware, vistas, componentes, `vite.config.js`, `resources/js/app.js`, `bootstrap/app.php`.
- Agregar Vitest u otro runner de JS para probar el componente Vue.
- Modificar los specs históricos (`specs/1-inertia/`, `specs/3-nombre-npm/`).
- Agregar pruebas de comportamiento nuevas fuera de las que sustituyen a `#1 CA-6` y `#1 CA-7` (por ejemplo, la visita con versión distinta que responde 409).

## Contexto del código

- `tests/Feature/InertiaTest.php`: tiene `beforeEach` con `$this->withoutVite()` (se conserva; evita que `@vite` exija el manifest). Contiene las pruebas `#1 CA-1` a `#1 CA-13` y `#1 CA-15`; `#1 CA-11/12/13` ya son HTTP y usan `Inertia\Testing\AssertableInertia`.
- `tests/Unit/NpmNameTest.php`: define la función `leerJson()` y las tres pruebas `#3 CA-N`; se borra entero.
- `tests/Unit/.gitkeep`: se conserva.
- `tests/Pest.php`: aplica `Tests\TestCase` y `RefreshDatabase` solo a `Feature`.
- `tests/Feature/HomeTest.php`: GET a `/` con `assertOk()` y `assertSee('BinniTaxi')`; cubre lo que hacía `#1 CA-15`.
- `tests/Feature/DatabaseTest.php`: verifica la conexión PostgreSQL de pruebas; no se toca.
- `routes/web.php`: `/inertia` hace `Inertia::render('InertiaPrueba', ['mensaje' => 'Hola desde Laravel'])`.
- `bootstrap/app.php`: registra `HandleInertiaRequests` en el grupo `web` con `$middleware->web(append: [...])`.
- `app/Http/Middleware/HandleInertiaRequests.php`: `version(Request $request): ?string` delega en `Inertia\Middleware::version()`, que devuelve el hash `xxh128` de `public/build/manifest.json` si existe, o `null` si no (también usa `app.asset_url` si está configurado).
- `resources/views/app.blade.php`: tiene `@vite([...])`, `@inertiaHead` y `@inertia` en el `body`.
- `vendor/inertiajs/inertia-laravel/src/Directive.php` (inertia-laravel v2.0.28): con la opción por defecto `inertia.use_script_element_for_initial_page = false`, `@inertia` genera `<div id="app" data-page="{{ json_encode($page) }}"></div>`; el JSON va escapado como HTML dentro del atributo.
- `resources/js/Pages/InertiaPrueba.vue`: `<h1>Prueba de Inertia</h1>` y `<p>{{ mensaje }}</p>`; lo que antes cubrían `#1 CA-9` y `#1 CA-10`.
- `phpunit.xml`: suites `Unit` (`tests/Unit`) y `Feature` (`tests/Feature`); no se toca.

## Supuestos

- Las pruebas reescritas conservan los nombres `#1 CA-6` y `#1 CA-7` (decisión de la entrevista). CA-1 de este spec corresponde a la prueba `#1 CA-6` y CA-2 a `#1 CA-7`.
- Para leer `data-page` en CA-1, el valor del atributo se extrae del HTML y se decodifica de entidades HTML antes de `json_decode` (por ejemplo con `html_entity_decode` o un parser DOM). Se asume la opción por defecto de inertia-laravel (atributo en un `div`, no un `<script>`).
- Si `HandleInertiaRequests::version()` devuelve `null` (no hay build), se envía `X-Inertia-Version` vacío; Inertia lo compara como cadena y no responde 409.
- La suite `Unit` queda sin pruebas (solo `.gitkeep`); se asume que `php artisan test` no falla por eso, como acordó la persona.
- CA-3 incluye `file_exists` y `glob` en la búsqueda, además de `file_get_contents` y recorridos de carpetas, porque la prueba `#1 CA-3` actual usa `file_exists` para leer el proyecto.
- CA-5 excluye `.nexa/` porque ahí vive este spec y el resumen de la entrevista.

## Revisión manual

- Abrir `/inertia` en el navegador y ver el título "Prueba de Inertia" en un `h1` y, debajo, el mensaje "Hola desde Laravel" (antes lo cubrían `#1 CA-9` y `#1 CA-10`).

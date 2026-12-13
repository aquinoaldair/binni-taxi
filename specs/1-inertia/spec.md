# Integrar Inertia con Vue 3 (JavaScript) y una página de prueba en `/inertia`

## Problema

BinniTaxi es hoy una base mínima de Laravel 12 + Vite sin frontend: no hay vistas Blade, ni controladores, ni carpeta `app/`, ni framework de JavaScript (`resources/js/app.js` solo tiene un comentario). Antes de construir las pantallas reales se quiere dejar Inertia instalado como base, comprobado con una página de prueba sencilla.

## Qué debe hacer

- Instalar el paquete de servidor de Inertia para Laravel (Composer).
- Instalar en el navegador Vue 3, el adaptador `@inertiajs/vue3` y el complemento de Vue para Vite (npm). Todo en **JavaScript, sin TypeScript**.
- Seguir la instalación oficial de Inertia:
  - Vista Blade raíz `resources/views/app.blade.php` que carga los recursos con `@vite` e incluye el punto de montaje de Inertia (`@inertia`).
  - Middleware `app/Http/Middleware/HandleInertiaRequests.php`, registrado en el grupo `web` dentro de `bootstrap/app.php`.
  - `resources/js/app.js` inicializa la app de Inertia + Vue (`createInertiaApp`) y resuelve las páginas desde `resources/js/Pages/`.
- Agregar el complemento de Vue en `vite.config.js`, manteniendo el complemento de Laravel y la configuración existentes.
- Agregar una ruta `GET /inertia` en `routes/web.php` que renderice con Inertia un componente de Vue nuevo en `resources/js/Pages/` y le pase como prop un mensaje escrito en Laravel (por ejemplo, "Hola desde Laravel").
- El componente de Vue muestra solo:
  - un título fijo escrito en el propio componente, y
  - el mensaje recibido como prop.
- Agregar una prueba de Pest en `tests/Feature/` para `/inertia`.
- No modificar la ruta `/`, que sigue devolviendo el texto `BinniTaxi`.

## Criterios de aceptación

### CA-1 — Paquete de Inertia para Laravel instalado
- Dado `composer.json`
- Cuando se lee su sección `require`
- Entonces incluye `inertiajs/inertia-laravel`, y `composer.lock` contiene ese paquete

### CA-2 — Dependencias de Vue e Inertia en npm
- Dado `package.json`
- Cuando se leen sus dependencias
- Entonces incluye `vue`, `@inertiajs/vue3` y `@vitejs/plugin-vue`, y `package-lock.json` contiene esos tres paquetes

### CA-3 — Sin TypeScript
- Dado el código agregado por este encargo
- Cuando se revisan `resources/js/`, `vite.config.js` y `package.json`
- Entonces no hay archivos `.ts`, ni bloques `<script lang="ts">`, ni la dependencia `typescript`

### CA-4 — Complemento de Vue en Vite
- Dado `vite.config.js`
- Cuando se lee la lista `plugins`
- Entonces contiene el complemento de Vue (`@vitejs/plugin-vue`) además del complemento `laravel(...)` con las entradas `resources/css/app.css` y `resources/js/app.js`

### CA-5 — Inicialización de Inertia en el navegador
- Dado `resources/js/app.js`
- Cuando se lee su contenido
- Entonces llama a `createInertiaApp` de `@inertiajs/vue3` y resuelve los componentes de página desde `./Pages/` (por ejemplo con `import.meta.glob('./Pages/**/*.vue')`)

### CA-6 — Vista Blade raíz
- Dado `resources/views/app.blade.php`
- Cuando se lee su contenido
- Entonces contiene la directiva `@inertia` y una directiva `@vite` que incluye `resources/js/app.js`

### CA-7 — Middleware registrado en el grupo `web`
- Dado `bootstrap/app.php`
- Cuando se lee la configuración de `withMiddleware`
- Entonces agrega `App\Http\Middleware\HandleInertiaRequests` al grupo `web` (por ejemplo con `$middleware->web(append: [...])`)

### CA-8 — El middleware se puede cargar
- Dado `app/Http/Middleware/HandleInertiaRequests.php` y el autoload de `composer.json`
- Cuando se ejecuta la suite de pruebas
- Entonces la clase `App\Http\Middleware\HandleInertiaRequests` existe, extiende `Inertia\Middleware` y se carga sin error de clase no encontrada

### CA-9 — El componente muestra un título fijo
- Dado el componente de Vue de la página de prueba en `resources/js/Pages/`
- Cuando se lee su `<template>`
- Entonces contiene un título con texto fijo escrito en el propio componente, dentro de un `<h1>`

### CA-10 — El componente muestra el mensaje recibido como prop
- Dado el componente de Vue de la página de prueba en `resources/js/Pages/`
- Cuando se leen su `<script setup>` y su `<template>`
- Entonces declara la prop del mensaje con `defineProps` y la interpola en la plantilla, con el mismo nombre de prop que envía la ruta `/inertia`

### CA-11 — `/inertia` responde 200
- Dado el conjunto de pruebas del proyecto
- Cuando la nueva prueba de Pest hace `GET /inertia`
- Entonces comprueba que la respuesta tiene código HTTP 200, y pasa

### CA-12 — `/inertia` usa el componente de Vue esperado
- Dado el conjunto de pruebas del proyecto
- Cuando la nueva prueba de Pest hace `GET /inertia`
- Entonces comprueba con `assertInertia` que el componente de la respuesta es el de la página de prueba, y pasa

### CA-13 — `/inertia` envía el mensaje como prop
- Dado el conjunto de pruebas del proyecto
- Cuando la nueva prueba de Pest hace `GET /inertia`
- Entonces comprueba con `assertInertia` que la prop del mensaje tiene el texto exacto definido en la ruta, y pasa

### CA-14 — El build de producción compila
- Dado que las dependencias de npm están instaladas (`npm ci`)
- Cuando se ejecuta `npm run build`
- Entonces el comando termina con código de salida 0

### CA-15 — La ruta `/` no cambia
- Dado `routes/web.php`
- Cuando se lee la definición de la ruta `/`
- Entonces sigue siendo `Route::get('/', fn () => 'BinniTaxi');`, sin cambios

### CA-16 — Las pruebas existentes no se modifican
- Dado el diff del encargo
- Cuando se revisan `tests/Feature/HomeTest.php` y `tests/Feature/DatabaseTest.php`
- Entonces ninguno de los dos archivos tiene cambios

### CA-17 — La suite completa pasa
- Dado que los contenedores están encendidos y existe la base `binnitaxi_test`
- Cuando se ejecuta el comando `test` de `.nexa.yml` (`php artisan test` en la imagen `binnitaxi-app`)
- Entonces todas las pruebas pasan, incluidas `HomeTest`, `DatabaseTest` y la nueva prueba de `/inertia`

## Fuera de alcance

- Renderizado en servidor (SSR) de Inertia.
- Estilos, CSS o Tailwind.
- Layouts compartidos entre páginas.
- Ziggy (rutas de Laravel en JavaScript).
- Autenticación.
- Cualquier pantalla real de BinniTaxi.
- TypeScript.
- Cambios a la ruta `/` o a las pruebas existentes.

## Contexto del código

- `composer.json`: solo requiere `php ^8.2` y `laravel/framework` `12.55.1`; las versiones están fijadas exactas (sin `^`). **No tiene sección `autoload` para `App\`** (solo `autoload-dev` con `Tests\` → `tests/`), así que hay que agregar `"App\\": "app/"` para que cargue el middleware nuevo. Su script `post-autoload-dump` corre `package:discover`, por lo que el service provider de Inertia se descubre solo.
- `composer.lock`: se actualiza junto con `composer.json`.
- `package.json`: `"type": "module"`, scripts `dev` (`vite`) y `build` (`vite build`); devDependencies fijadas exactas: `laravel-vite-plugin` `1.3.0`, `vite` `6.4.6`.
- `package-lock.json`: se actualiza junto con `package.json` (el `setup` de `.nexa.yml` usa `npm ci`).
- `vite.config.js`: `laravel({ input: ['resources/css/app.css', 'resources/js/app.js'], refresh: true })` y `server: { hmr: { host: 'localhost' } }`.
- `resources/js/app.js`: solo el comentario `// JavaScript de BinniTaxi.`.
- `resources/css/app.css`: solo un comentario.
- `resources/views/`: no existe; se crea con `app.blade.php`.
- `app/`: no existe; se crea `app/Http/Middleware/HandleInertiaRequests.php`.
- `config/`: no existe; Inertia usará su configuración por defecto (vista raíz `app`, páginas en `resources/js/Pages`).
- `bootstrap/app.php`: `Application::configure(...)->withRouting(web: ...)->withMiddleware()->withExceptions()->create()`. `withMiddleware()` se llama sin callback; hay que pasarle uno que agregue el middleware de Inertia al grupo `web`.
- `bootstrap/providers.php`: devuelve `[]`.
- `routes/web.php`: solo `Route::get('/', fn () => 'BinniTaxi');`.
- `tests/Pest.php`: extiende `Tests\TestCase` y usa `RefreshDatabase` en `Feature`, así que las pruebas de Feature necesitan PostgreSQL (`binnitaxi_test`) en Docker.
- `tests/Feature/HomeTest.php`: `GET /` → `assertOk()` y `assertSee('BinniTaxi')`.
- `tests/Feature/DatabaseTest.php`: verifica conexión `pgsql`, base `binnitaxi_test` y PostgreSQL 17.4.
- `phpunit.xml`: ya incluye `app` en `<source>`.
- `compose.yaml`: servicios `app` (`php artisan serve`, puerto 8000), `vite` (Node 22.14.0, puerto 5173) y `db` (PostgreSQL 17.4).
- `.gitignore`: ignora `/public/build` y `/public/hot`.
- `.nexa.yml`: `build` = `npm run build`; `test` = `php artisan test` en la imagen `binnitaxi-app`, red `binnitaxi_default`.

## Supuestos

- El texto del título, el del mensaje, el nombre de la prop y el nombre del componente de Vue quedan a criterio de quien implemente (la entrevista lo dejó abierto). "Hola desde Laravel" es solo un ejemplo.
- El título va en un `<h1>`: la entrevista solo pide "un título fijo"; `<h1>` es la forma más directa de comprobarlo leyendo el código.
- Se agrega la sección `autoload` con `"App\\": "app/"` en `composer.json`: la entrevista no lo menciona, pero sin ella el middleware no se puede cargar.
- Siguiendo la convención del proyecto, las dependencias nuevas de Composer y npm se fijan con versión exacta (sin `^` ni `~`) y se actualizan los archivos de bloqueo. Se usan las versiones estables compatibles con Laravel 12.55.1, Vite 6.4.6 y Node 22.14.0.
- La ruta `/inertia` puede definirse con un closure o con `Route::inertia` en `routes/web.php`; no se exige un controlador.
- No se publica el archivo de configuración de Inertia; se usan sus valores por defecto.
- La prueba de `/inertia` puede usar `withoutVite()` (o equivalente) para no depender de que exista el manifiesto de build ni el servidor de Vite. Si la comprobación de páginas de Inertia (`ensure_pages_exist`) está activa, el componente debe existir en `resources/js/Pages/` para que la prueba pase.
- Las comprobaciones de CA-11, CA-12 y CA-13 pueden estar en una sola prueba de Pest o en varias.
- La vista raíz puede seguir cargando `resources/css/app.css` además de `app.js`; no se agregan estilos.
- Las rutas citadas en la entrevista existen o son archivos nuevos que la entrevista marca como tales; no hubo rutas inexistentes que descartar.

## Revisión manual

- Con `docker compose up -d` (servicios `app`, `vite` y `db`), abrir `http://localhost:8000/inertia` y ver el título fijo y el mensaje enviado por Laravel.
- En esa misma página, revisar que la consola del navegador no muestre errores.

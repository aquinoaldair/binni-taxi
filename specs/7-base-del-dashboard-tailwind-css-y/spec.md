# Instalar Tailwind CSS v4 y crear el layout del dashboard con la página Inicio en `/dashboard`

## Problema

BinniTaxi ya tiene Laravel 12 + Inertia + Vue 3 (JavaScript), pero no tiene estilos ni layouts: `resources/css/app.css` solo tiene un comentario, Tailwind no está instalado y la única página es la de prueba de Inertia (`/inertia`). En el task #1 se dejaron fuera a propósito "Estilos o Tailwind" y "Layouts compartidos". Antes de construir pantallas reales hace falta una base: Tailwind instalado, un layout de dashboard con menú lateral y barra superior, y una primera página (Inicio) que lo use.

## Qué debe hacer

- **Tailwind CSS v4** con su complemento oficial para Vite:
  - Instalar `tailwindcss` y `@tailwindcss/vite` como dependencias de desarrollo, con versión exacta (sin `^`), igual que el resto de `package.json`, y actualizar `package-lock.json`. Las dos en la misma versión 4.x, compatible con Vite `6.4.6`.
  - Agregar el complemento de Tailwind en `vite.config.js`, junto a `laravel(...)` y `vue()`, sin cambiar lo demás (entradas, `refresh`, `server.hmr`).
  - Importar Tailwind en `resources/css/app.css` (`@import "tailwindcss";`).
  - Sin `tailwind.config.js` ni configuración de PostCSS.
- **Layout del dashboard** en `resources/js/Layouts/DashboardLayout.vue` (carpeta nueva), usado como **layout persistente** de Inertia, para que el menú no se vuelva a dibujar al cambiar de página cuando haya más. El layout se asigna desde la página Inicio (por ejemplo con `defineOptions({ layout: DashboardLayout })`), no como layout por defecto de todas las páginas, para que `/inertia` no lo use.
- **Menú lateral** (mínimo):
  - el nombre "BinniTaxi" arriba;
  - un solo enlace, "Inicio", que lleva a `/dashboard` (con el componente `Link` de Inertia) y se ve marcado como activo cuando la página actual es `/dashboard`.
- **Barra superior**: muestra el título de la página actual ("Inicio"). Sin usuario ni botón de salir.
- **Estilo visual** (la persona pidió que "se vea padre"):
  - menú lateral oscuro (gris carbón) con acento **amarillo taxi**: el nombre "BinniTaxi" y el enlace activo en amarillo;
  - barra superior blanca con una línea o sombra suave abajo;
  - área de contenido en gris muy claro;
  - esquinas redondeadas y transiciones suaves al pasar el mouse sobre los enlaces;
  - tipografía por defecto de Tailwind (fuentes del sistema), sin fuentes externas.
- **En celular**: el menú lateral se esconde y en la barra superior aparece un botón de hamburguesa que lo abre y lo cierra. El ícono es un SVG escrito a mano, sin librerías de íconos.
- **Ruta** `GET /dashboard` en `routes/web.php`, con el nombre `dashboard`, que renderiza con Inertia el componente `Dashboard/Inicio`. Las rutas `/` e `/inertia` no se tocan.
- **Página Inicio** en `resources/js/Pages/Dashboard/Inicio.vue` (carpeta nueva): vacía, solo usa el layout y define su título.
- **Título de la pestaña**: en `/dashboard` la pestaña dice "Inicio - BinniTaxi".
  - En `resources/js/app.js`, agregar a `createInertiaApp` la opción `title` que arme `"<página> - BinniTaxi"`.
  - La página Inicio pone su título con el componente `Head` de `@inertiajs/vue3` (`<Head title="Inicio" />`).
  - Ajustar el `<title>BinniTaxi</title>` fijo de `resources/views/app.blade.php` para que Inertia lo reemplace en vez de duplicarlo (por ejemplo, `<title inertia>BinniTaxi</title>`).
- **Prueba nueva** en `tests/Feature/` (por ejemplo `DashboardTest.php`) que cubra CA-1, CA-2 y CA-3 por HTTP o llamando a `route()`, sin leer archivos del proyecto. Debe usar `$this->withoutVite()`, como `InertiaTest.php`.

## Criterios de aceptación

### CA-1 — `/dashboard` responde
- Dado el proyecto con la ruta nueva
- Cuando se hace `GET /dashboard`
- Entonces la respuesta tiene estado 200

### CA-2 — `/dashboard` muestra la página Inicio
- Dado el proyecto con la ruta nueva y la verificación de páginas de Inertia de las pruebas (`testing.ensure_pages_exist`, activa por defecto)
- Cuando se hace `GET /dashboard`
- Entonces la página de Inertia indica el componente `Dashboard/Inicio` (comprobable con `assertInertia(fn ($page) => $page->component('Dashboard/Inicio'))`, que falla si no existe `resources/js/Pages/Dashboard/Inicio.vue`)

### CA-3 — La ruta se llama `dashboard`
- Dado el proyecto con la ruta nueva
- Cuando se llama `route('dashboard', absolute: false)`
- Entonces devuelve `/dashboard`

### CA-4 — `/` no cambia
- Dado el proyecto con Tailwind y el layout nuevos
- Cuando se hace `GET /`
- Entonces responde 200 con el texto `BinniTaxi` (lo comprueba `tests/Feature/HomeTest.php`, sin modificarlo)

### CA-5 — `/inertia` no cambia
- Dado el proyecto con Tailwind y el layout nuevos
- Cuando se hace `GET /inertia`
- Entonces la página de Inertia indica el componente `InertiaPrueba` con la prop `mensaje` igual a `"Hola desde Laravel"` (lo comprueba `tests/Feature/InertiaTest.php`, sin modificarlo)

### CA-6 — Tailwind genera los estilos del layout
- Dadas las dependencias instaladas con `npm ci`
- Cuando se ejecuta `npm run build`
- Entonces el archivo CSS que se genera en `public/build/assets/` contiene las reglas de las clases de Tailwind que usa `DashboardLayout.vue` (por ejemplo, la del color de fondo oscuro del menú lateral)

## Fuera de alcance

- Login, usuarios y proteger `/dashboard` (por ahora cualquiera puede entrar).
- Más enlaces en el menú y otras páginas.
- Contenido dentro de Inicio (tarjetas, números, mapas).
- Modo oscuro.
- Librerías de íconos y fuentes externas.
- Cambios a `/`, a `/inertia` (ruta y componente `InertiaPrueba.vue`) o a las pruebas que ya existen (`HomeTest`, `InertiaTest`, `DatabaseTest`).
- Redirigir `/` a `/dashboard`.
- Dar estilos propios a `/inertia` o sacarla de Tailwind.
- Pruebas de JavaScript (Vitest) para el layout.

## Contexto del código

- `package.json`: `"name": "binnitaxi"`, `"type": "module"`, scripts `dev` (`vite`) y `build` (`vite build`). Dependencias en versión exacta: `@vitejs/plugin-vue` `6.1.1`, `laravel-vite-plugin` `1.3.0`, `vite` `6.4.6` (desarrollo); `@inertiajs/vue3` `2.3.29`, `vue` `3.5.47`.
- `package-lock.json`: `lockfileVersion` 3, con `"name": "binnitaxi"`. Se actualiza con las dos dependencias nuevas; el `setup` de nexa corre `npm ci`, así que debe quedar consistente con `package.json`.
- `vite.config.js`: `plugins: [laravel({ input: ['resources/css/app.css', 'resources/js/app.js'], refresh: true }), vue()]` y `server: { hmr: { host: 'localhost' } }`. `app.css` ya es entrada de Vite.
- `resources/css/app.css`: solo tiene el comentario `/* Estilos de BinniTaxi. */`.
- `resources/views/app.blade.php`: vista raíz de Inertia. Tiene `<title>BinniTaxi</title>` fijo, `@vite(['resources/css/app.css', 'resources/js/app.js'])`, `@inertiaHead` e `@inertia`.
- `resources/js/app.js`: `createInertiaApp` con `resolve` sobre `import.meta.glob('./Pages/**/*.vue', { eager: true })` y `setup` que monta la app. No tiene opción `title`. `Dashboard/Inicio` resuelve a `./Pages/Dashboard/Inicio.vue` con ese mismo `resolve`.
- `resources/js/Pages/InertiaPrueba.vue`: `<h1>` fijo y la prop `mensaje`; no usa layout ni `Head`. No se toca.
- `resources/js/Layouts/` y `resources/js/Pages/Dashboard/`: no existen; se crean.
- `routes/web.php`: `Route::get('/', fn () => 'BinniTaxi');` y `Route::get('/inertia', fn () => Inertia::render('InertiaPrueba', [...]))`. Ahí se agrega `/dashboard` (por ejemplo `Route::inertia('/dashboard', 'Dashboard/Inicio')->name('dashboard')` o un closure con `Inertia::render`).
- `app/Http/Middleware/HandleInertiaRequests.php`: vista raíz `app`, sin props compartidas extra. No hace falta cambiarlo.
- No existe la carpeta `config/`: Inertia usa su configuración por defecto (`vendor/inertiajs/inertia-laravel/config/inertia.php`), donde `testing.ensure_pages_exist` es `true` y busca las páginas en `resources/js/Pages`.
- `tests/Pest.php`: las pruebas de `Feature` extienden `Tests\TestCase` y usan `RefreshDatabase`, así que la prueba nueva necesita la base `binnitaxi_test` de Docker, como las demás.
- `tests/Feature/InertiaTest.php`: ejemplo del estilo de las pruebas (`beforeEach` con `$this->withoutVite()`, `test('#N CA-M: ...', ...)`, `assertInertia` con `Inertia\Testing\AssertableInertia`). En las pruebas no hay `public/build/manifest.json`, por eso hace falta `withoutVite()`.
- `tests/Feature/HomeTest.php` y `tests/Feature/DatabaseTest.php`: pruebas existentes de `/` y de la base de datos; no se tocan.
- `.nexa.yml`: `build` es `npm run build`; `test` corre `php artisan test` en un contenedor `binnitaxi-app` en la red `binnitaxi_default`. No hay comando de lint.
- `.gitignore`: ignora `/public/build`, así que el CSS compilado de CA-6 no se versiona.
- `compose.yaml`: el servicio `vite` usa `node:22.14.0` y corre `npm run dev -- --host 0.0.0.0` sobre la misma carpeta; Tailwind v4 necesita Node 20 o más nuevo.

## Supuestos

- El resumen no fija el tamaño de pantalla donde el menú lateral se esconde. Se toma el punto `md` de Tailwind: por debajo de 768 px el menú se esconde y aparece la hamburguesa; desde 768 px el menú se ve fijo y la hamburguesa no aparece.
- Los colores exactos (tono de gris carbón, de amarillo taxi y de gris claro) quedan a criterio de quien implemente, dentro de la paleta por defecto de Tailwind.
- El título "Inicio" de la barra superior puede llegar al layout como quiera quien implemente (por ejemplo, desde la página o fijo mientras solo existe Inicio), siempre que se vea "Inicio" en `/dashboard`.
- El título de la pestaña ("Inicio - BinniTaxi") se arma en el navegador con JavaScript; sin renderizado en servidor, una prueba HTTP no lo puede ver. Por eso no es criterio y queda en "Revisión manual".
- Que el menú se vea, que el enlace activo esté marcado, la hamburguesa y que `/inertia` no use el layout pasan en el navegador; no se pueden comprobar con pruebas HTTP y quedan en "Revisión manual". CA-5 solo cubre que la respuesta de `/inertia` no cambia.
- CA-6 se agrega para comprobar que Tailwind de verdad procesa las clases: un `npm run build` que termina bien no basta, porque hoy también termina bien sin Tailwind. Se comprueba revisando el CSS que deja el build, sin una prueba de Pest nueva.
- Se acepta que `/inertia` se vea más plana que antes por el reset de estilos de Tailwind (decisión de la entrevista).
- Las rutas que cita el resumen existen todas, salvo las nuevas (`resources/js/Layouts/DashboardLayout.vue`, `resources/js/Pages/Dashboard/Inicio.vue` y la prueba en `tests/Feature/`), que se crean en este encargo.

## Revisión manual

- En escritorio, en `/dashboard`: menú lateral oscuro con "BinniTaxi" en amarillo y el enlace "Inicio" marcado en amarillo; barra superior blanca con el título "Inicio" y una línea o sombra suave abajo; contenido en gris claro y vacío.
- Los enlaces del menú tienen una transición suave al pasar el mouse.
- La pestaña del navegador en `/dashboard` dice "Inicio - BinniTaxi" (un solo título, sin duplicar).
- En una pantalla chica, el menú lateral está escondido; el botón de hamburguesa lo abre y lo vuelve a cerrar.
- `/inertia` sigue mostrando el título y el mensaje, sin el menú lateral ni la barra superior (se ve más plana que antes por el reset de Tailwind).

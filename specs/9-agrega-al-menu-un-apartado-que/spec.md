# Agregar al menú del dashboard la sección "Municipios", con una página vacía en `/municipios`

## Problema

Más adelante BinniTaxi tendrá un catálogo de municipios. Hoy el menú lateral del dashboard solo tiene el enlace "Inicio" (`/dashboard`) y no hay dónde poner ese catálogo. Hace falta preparar el lugar: un enlace "Municipios" en el menú y una página vacía (un cascarón) que use el mismo layout del dashboard. Además, hoy el enlace activo del menú solo se distingue por colores y clases, así que una prueba no puede saber cuál está activo sin revisar estilos.

## Qué debe hacer

- **Ruta** `GET /municipios` en `routes/web.php`, con el nombre `municipios`, que renderiza con Inertia el componente `Dashboard/Municipios`. Mismo estilo que la de `/dashboard`: `Route::inertia('/municipios', 'Dashboard/Municipios')->name('municipios')`. Las rutas `/`, `/inertia` y `/dashboard` no cambian.
- **Página nueva** `resources/js/Pages/Dashboard/Municipios.vue`: un cascarón vacío igual que `Inicio.vue`. Usa `DashboardLayout` como layout persistente (`defineOptions({ layout: DashboardLayout })`) y pone su título con `<Head title="Municipios" />`. No lleva contenido ni encabezado propio dentro del `<main>`.
- **Enlace nuevo en el menú lateral** (`resources/js/Layouts/DashboardLayout.vue`): "Municipios", que lleva a `/municipios`, en el arreglo `enlaces` justo debajo de "Inicio". Se escribe "Municipios" (solo la M en mayúscula).
- **Título en la barra superior**: en `/municipios` el `<h1>` de la barra superior dice "Municipios". Sale solo del arreglo `enlaces` (el `titulo` calculado ya toma el nombre del enlace activo), igual que "Inicio".
- **Título de la pestaña**: en `/municipios` dice "Municipios - BinniTaxi" (lo arma la opción `title` que ya tiene `createInertiaApp` en `resources/js/app.js` con el `<Head>` de la página).
- **Enlace activo con `aria-current="page"`**: en el menú, el enlace de la página actual lleva `aria-current="page"` y los demás no lo llevan. Aplica a todos los enlaces del menú, también a "Inicio". En `/municipios` se marca "Municipios" (atributo y estilo de activo) y "Inicio" deja de estarlo. Los estilos de activo/inactivo que ya existen se conservan.
- **Pruebas** que cubren los criterios (acordadas en la entrevista):
  - Laravel: archivo nuevo `tests/Feature/MunicipiosTest.php`, con `beforeEach` que llama a `$this->withoutVite()` y el estilo de `tests/Feature/DashboardTest.php`. Cubre CA-1, CA-2 y CA-3.
  - Front (Vitest): casos nuevos en `tests/js/DashboardLayout.test.js` para el título de la barra con la URL `/municipios` (CA-5) y para `aria-current` con las URL `/municipios` y `/dashboard` (CA-7 y CA-8).
  - Navegador (Playwright): casos nuevos en `tests/e2e/dashboard.spec.js`, uno de escritorio (CA-4, CA-5, CA-6, CA-7 y CA-9) y uno de celular (CA-5, CA-10 y CA-11).

## Criterios de aceptación

### CA-1 — `/municipios` responde
- Dado el proyecto con la ruta nueva
- Cuando se hace `GET /municipios`
- Entonces la respuesta tiene estado 200

### CA-2 — `/municipios` muestra la página Municipios
- Dado el proyecto con la ruta nueva y la verificación de páginas de Inertia en las pruebas (`testing.ensure_pages_exist`, activa por defecto)
- Cuando se hace `GET /municipios`
- Entonces la página de Inertia indica el componente `Dashboard/Municipios` (comprobable con `assertInertia(fn ($page) => $page->component('Dashboard/Municipios'))`, que falla si no existe `resources/js/Pages/Dashboard/Municipios.vue`)

### CA-3 — La ruta se llama `municipios`
- Dado el proyecto con la ruta nueva
- Cuando se llama `route('municipios', absolute: false)`
- Entonces devuelve `/municipios`

### CA-4 — El enlace "Municipios" del menú lleva a `/municipios`
- Dado que entro a `/dashboard` desde una computadora (escritorio)
- Cuando doy clic en el enlace "Municipios" del menú lateral
- Entonces la URL de la página queda en `/municipios`

### CA-5 — La barra superior dice "Municipios"
- Dado que entro a `/dashboard`, en escritorio o en el celular (en el celular, después de abrir el menú con el botón "Abrir o cerrar el menú")
- Cuando llego a Municipios con el enlace "Municipios" del menú
- Entonces el encabezado de nivel 1 de la barra superior dice "Municipios"

### CA-6 — La pestaña dice "Municipios - BinniTaxi"
- Dado que entro a `/dashboard` desde una computadora (escritorio)
- Cuando doy clic en el enlace "Municipios" del menú lateral
- Entonces el título de la pestaña del navegador es exactamente "Municipios - BinniTaxi"

### CA-7 — En Municipios, el enlace activo es "Municipios"
- Dado que estoy en `/municipios` (abierta directo o después de dar clic en "Municipios" desde `/dashboard`)
- Cuando reviso los enlaces del menú lateral
- Entonces el único enlace con `aria-current="page"` es "Municipios"

### CA-8 — En Inicio, el enlace activo es "Inicio"
- Dado que estoy en `/dashboard`
- Cuando reviso los enlaces del menú lateral
- Entonces el único enlace con `aria-current="page"` es "Inicio"

### CA-9 — Ir a Municipios no deja errores en la consola
- Dado que entro a `/dashboard` desde una computadora (escritorio), vigilando la consola del navegador
- Cuando doy clic en el enlace "Municipios" y la página Municipios termina de mostrarse
- Entonces no hubo ningún mensaje de error en la consola ni ninguna excepción de JavaScript sin atrapar

### CA-10 — En el celular, el menú lleva a Municipios
- Dado que entro a `/dashboard` desde un celular y abro el menú con el botón "Abrir o cerrar el menú"
- Cuando toco el enlace "Municipios"
- Entonces la URL de la página queda en `/municipios`

### CA-11 — En el celular, el menú se cierra solo al llegar a Municipios
- Dado que entro a `/dashboard` desde un celular y abro el menú con el botón "Abrir o cerrar el menú"
- Cuando toco el enlace "Municipios" y la página Municipios se muestra
- Entonces el botón "Abrir o cerrar el menú" queda con `aria-expanded="false"`

## Fuera de alcance

- Datos de municipios: tabla en la base, migración, modelo, listado, alta, edición o borrado.
- Contenido dentro de la página Municipios, incluido un encabezado aparte del de la barra superior.
- Login o protección de `/dashboard` y `/municipios`.
- Íconos en el menú.
- Cambios a `/`, a `/inertia` y a la página Inicio (`resources/js/Pages/Dashboard/Inicio.vue`). Lo único que cambia para Inicio es que su enlace del menú también lleva `aria-current="page"` cuando está activo.
- Cambiar las pruebas existentes de `tests/Feature/` (`DashboardTest.php`, `HomeTest.php`, `InertiaTest.php`, `DatabaseTest.php`).
- Usar `/dashboard/municipios` como dirección: la sección va en `/municipios`.

## Contexto del código

- `routes/web.php`: tiene `Route::get('/', fn () => 'BinniTaxi')`, `/inertia` con `Inertia::render('InertiaPrueba', [...])` y `Route::inertia('/dashboard', 'Dashboard/Inicio')->name('dashboard')`. Aquí se agrega `/municipios`.
- `resources/js/Layouts/DashboardLayout.vue`:
  - `enlaces` es un arreglo de `{ nombre, href }`; hoy solo `{ nombre: 'Inicio', href: '/dashboard' }`.
  - `rutaActual` es `page.url` sin la parte de `?…`; `esActivo(href)` compara `rutaActual` con el `href`.
  - `titulo` es el `nombre` del enlace activo (o `''`), y se muestra en el `<h1>` de la barra superior.
  - Los enlaces se dibujan con `<Link v-for="enlace in enlaces">` de Inertia; el activo usa `bg-yellow-400/10 text-yellow-400` y un punto `bg-yellow-400`. Ahí se agrega `aria-current`.
  - Un `watch(rutaActual, …)` cierra el menú del celular (`menuAbierto = false`) al cambiar de página; eso es lo que cubre CA-11.
  - El botón de hamburguesa tiene `aria-label="Abrir o cerrar el menú"` y `:aria-expanded="menuAbierto"`; se esconde desde `md` (768 px).
- `resources/js/Pages/Dashboard/Inicio.vue`: modelo de la página nueva. Importa `Head` de `@inertiajs/vue3` y `DashboardLayout`, usa `defineOptions({ layout: DashboardLayout })` y su plantilla solo tiene `<Head title="Inicio" />`. No se modifica.
- `resources/js/app.js`: `createInertiaApp` con `title: (title) => (title ? \`${title} - BinniTaxi\` : 'BinniTaxi')` y `resolve` sobre `import.meta.glob('./Pages/**/*.vue', { eager: true })`; `Dashboard/Municipios` resuelve a `./Pages/Dashboard/Municipios.vue` sin cambios aquí.
- `tests/Feature/DashboardTest.php`: ejemplo del estilo de las pruebas de Laravel (`beforeEach` con `$this->withoutVite()`, nombres `#N CA-M: …`, `assertOk()`, `assertInertia` con `Inertia\Testing\AssertableInertia`, `route(..., absolute: false)`). No se modifica.
- `tests/Pest.php`: las pruebas de `Feature` extienden `Tests\TestCase` y usan `RefreshDatabase`, así que la prueba nueva corre contra la base de pruebas de Docker como las demás.
- No existe la carpeta `config/`: Inertia usa `vendor/inertiajs/inertia-laravel/config/inertia.php`, donde `testing.ensure_pages_exist` es `true` y busca las páginas en `resources/js/Pages` (por eso CA-2 falla si falta `Municipios.vue`).
- `tests/js/DashboardLayout.test.js` (Vitest + Testing Library, `npm test`): simula `@inertiajs/vue3` con una página reactiva cuya URL se cambia con `mostrar(url)`. El `Link` simulado declara solo la prop `href` y dibuja un `<a>`; los demás atributos (como `aria-current`) le llegan al `<a>` por la herencia de atributos de Vue. Ya prueba el título con `getByRole('heading', { level: 1 })`.
- `tests/e2e/dashboard.spec.js` (Playwright, `npm run e2e`): tiene `vigilarErrores(page)`, que junta mensajes `console` de tipo `error` y `pageerror`. Las pruebas de solo escritorio usan `test.skip(isMobile, 'solo escritorio')` y las de solo celular `test.skip(!isMobile, 'solo celular')`. En el celular, el menú está fuera de la pantalla hasta que se abre con el botón.
- `playwright.config.js`: dos proyectos, `escritorio` (Desktop Chrome) y `movil` (Pixel 7); cada prueba corre en los dos salvo que se salte con `test.skip`.
- `scripts/e2e.sh`: lo que corre `npm run e2e`; compila con `npm run build` y levanta la app en Docker con el código de la carpeta.
- `.nexa.yml`: `build` es `npm run build`; `test` corre `php artisan test` en Docker y luego `npm test`; `e2e` es `npm run e2e`. No hay lint.

## Supuestos

- Todas las rutas que cita el resumen existen, salvo las que se crean en este encargo: `resources/js/Pages/Dashboard/Municipios.vue` y `tests/Feature/MunicipiosTest.php`.
- "Los demás no llevan `aria-current`" se comprueba como "el único enlace con `aria-current="page"` es el activo". Lo recomendable es no poner el atributo en los inactivos (por ejemplo, valor `undefined`); si quedara como `aria-current="false"`, los criterios siguen cumpliéndose porque en ARIA eso significa "no es la página actual".
- CA-7 y CA-8 se pueden comprobar tanto en las pruebas del front (cambiando la URL simulada) como en las de navegador; el resumen pide los dos casos en Vitest y el de `/municipios` también en escritorio con Playwright. No se pide una prueba de navegador para CA-8 en `/dashboard`.
- El resumen pide el título de la pestaña (CA-6) y la revisión de la consola (CA-9) solo en escritorio; no se exigen en el celular.
- En el celular, el resumen pide comprobar la URL, el encabezado y que el menú se cierre; por eso CA-5 incluye el celular y CA-10 y CA-11 son solo del celular.
- Se mantiene la decisión de la entrevista de que la prueba de Laravel vaya en un archivo nuevo (`tests/Feature/MunicipiosTest.php`) y no en `DashboardTest.php`.

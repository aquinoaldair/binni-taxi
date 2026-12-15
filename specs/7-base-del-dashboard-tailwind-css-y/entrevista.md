# Resumen de la entrevista: Base del dashboard con Tailwind y layout

## Idea original

> Base del dashboard: Tailwind CSS y un layout con menú lateral y barra superior, con una página Inicio vacía en /dashboard

## Problema

BinniTaxi tiene Laravel 12 + Inertia + Vue 3 (JavaScript), pero no tiene estilos ni layouts. `resources/css/app.css` solo tiene un comentario, Tailwind no está instalado y la única página es la de prueba de Inertia (`/inertia`). En el task #1 se dejaron fuera, a propósito, "Estilos o Tailwind" y "Layouts compartidos". Antes de construir pantallas reales hace falta una base: Tailwind instalado, un layout de dashboard con menú lateral y barra superior, y una primera página (Inicio) que lo use.

## Qué debe hacer

- Instalar **Tailwind CSS v4** con su complemento oficial para Vite (`@tailwindcss/vite`), configurado desde `resources/css/app.css`. Sin `tailwind.config.js` ni PostCSS.
- Crear un layout de dashboard en `resources/js/Layouts/DashboardLayout.vue`, aplicado como **layout persistente** de Inertia, para que el menú no se vuelva a dibujar al cambiar de página cuando haya más.
- **Menú lateral** (mínimo):
  - el nombre "BinniTaxi" arriba;
  - un solo enlace, "Inicio", que lleva a `/dashboard` y se ve marcado como activo.
- **Barra superior**: el título de la página actual ("Inicio"). Sin usuario ni botón de salir.
- **Estilo visual**, que se vea bien ("que se vea padre"):
  - menú lateral oscuro (gris carbón) con acento **amarillo taxi**: el nombre "BinniTaxi" y el enlace activo en amarillo;
  - barra superior blanca con una línea o sombra suave abajo;
  - área de contenido en gris muy claro;
  - esquinas redondeadas y transiciones suaves al pasar el mouse sobre los enlaces;
  - tipografía por defecto de Tailwind (fuentes del sistema).
- **En celular**: el menú lateral se esconde y en la barra superior aparece un botón de hamburguesa que lo abre y lo cierra. El ícono es un SVG escrito a mano.
- Ruta `GET /dashboard` con el nombre `dashboard`, que renderiza con Inertia el componente `Dashboard/Inicio` (`resources/js/Pages/Dashboard/Inicio.vue`). La página está vacía: solo usa el layout.
- La pestaña del navegador en `/dashboard` dice "Inicio - BinniTaxi".
- `/` y `/inertia` no cambian, y `/inertia` no usa el layout nuevo.

## Cómo sabremos que funciona

Pruebas automáticas (HTTP, ninguna lee archivos del proyecto):

- Al hacer `GET /dashboard`, responde 200 y usa el componente de Inertia `Dashboard/Inicio`.
- `route('dashboard')` devuelve la URL de `/dashboard`.
- Las pruebas que ya existen pasan sin cambios: `HomeTest` (`/` responde "BinniTaxi"), `InertiaTest` (`/inertia`) y `DatabaseTest`.

Que Tailwind compile lo cubre el `npm run build` que nexa corre en cada intento.

Revisión manual (al revisar el PR):

- En escritorio, en `/dashboard`: menú lateral oscuro con "BinniTaxi" en amarillo y el enlace "Inicio" marcado en amarillo; barra superior blanca con el título "Inicio"; contenido en gris claro y vacío.
- Los enlaces del menú tienen transición suave al pasar el mouse.
- La pestaña del navegador dice "Inicio - BinniTaxi".
- En una pantalla chica, el menú lateral está escondido; el botón de hamburguesa lo abre y lo vuelve a cerrar.
- `/inertia` sigue mostrando el título y el mensaje, sin el layout. Se espera que se vea más plano que antes, por el reset de estilos de Tailwind.

## Fuera de alcance

- Login, usuarios y proteger `/dashboard` (por ahora cualquiera puede entrar).
- Más enlaces en el menú y otras páginas.
- Contenido dentro de Inicio (tarjetas, números, mapas).
- Modo oscuro.
- Librerías de íconos y fuentes externas.
- Cambios a `/`, a `/inertia` (ruta y componente) o a las pruebas que ya existen.
- Redirigir `/` a `/dashboard`.
- Dar estilos propios a `/inertia` o sacarla de Tailwind.
- Pruebas de JavaScript (Vitest) para el layout.

## Archivos relevantes

- `package.json` y `package-lock.json`: aquí se agregan `tailwindcss` y `@tailwindcss/vite`. El proyecto fija las versiones exactas (sin `^`).
- `vite.config.js`: se agrega el complemento de Tailwind junto a `laravel(...)` y `vue()`.
- `resources/css/app.css`: hoy solo tiene un comentario; aquí se importa Tailwind. Ya está como entrada en `vite.config.js` y en `@vite` de la vista raíz.
- `resources/views/app.blade.php`: ya carga `app.css` con `@vite` y tiene `@inertiaHead`. Tiene un `<title>BinniTaxi</title>` fijo, que puede necesitar un ajuste para que Inertia ponga el título "Inicio - BinniTaxi" sin duplicarlo.
- `resources/js/app.js`: aquí se inicializa Inertia; es el lugar donde se puede armar el formato del título ("<página> - BinniTaxi").
- `resources/js/Layouts/DashboardLayout.vue` (nuevo): layout con menú lateral, barra superior y hamburguesa.
- `resources/js/Pages/Dashboard/Inicio.vue` (nuevo): página Inicio vacía que usa el layout.
- `routes/web.php`: se agrega `GET /dashboard` con el nombre `dashboard`. Las rutas `/` y `/inertia` no se tocan.
- `tests/Feature/` (archivo nuevo, por ejemplo `DashboardTest.php`): pruebas de `/dashboard` y de `route('dashboard')`. Las pruebas de Feature usan `RefreshDatabase` y `InertiaTest` usa `withoutVite()` para no depender del build.
- `resources/js/Pages/InertiaPrueba.vue`, `tests/Feature/HomeTest.php`, `tests/Feature/InertiaTest.php` y `tests/Feature/DatabaseTest.php`: no se tocan.

## Decisiones tomadas

- Tailwind v4 con `@tailwindcss/vite` (recomendación aceptada).
- Menú mínimo: "BinniTaxi" y un solo enlace "Inicio" marcado como activo; la barra superior lleva el título de la página, sin usuario (recomendación aceptada).
- Que se vea bien, con la dirección visual de menú oscuro y acento amarillo taxi (la persona pidió que "se vea padre" y eligió el amarillo taxi de la propuesta).
- En celular, el menú se esconde y se abre con hamburguesa (la persona).
- `/` y `/inertia` no cambian y `/inertia` no usa el layout (recomendación aceptada).
- Pruebas: `/dashboard` responde 200 con `Dashboard/Inicio`, `route('dashboard')` da `/dashboard` y las pruebas existentes siguen pasando. Lo visual queda como revisión manual (recomendación aceptada).
- El layout va en `resources/js/Layouts/DashboardLayout.vue` como layout persistente de Inertia (recomendación aceptada; la persona no se opuso).
- Lista de fuera de alcance (recomendación aceptada).
- Se acepta que `/inertia` se vea más plano por el reset de Tailwind; la revisión manual solo pide que siga mostrando el título y el mensaje sin el layout (recomendación aceptada).

## Dudas abiertas

Ninguna.

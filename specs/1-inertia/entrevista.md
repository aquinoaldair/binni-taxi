# Resumen de la entrevista: Integrar Inertia (Vue 3) con página de prueba

## Idea original
Integrar Inertia con una página de prueba.

## Problema
El proyecto es una base mínima de Laravel 12 + Vite sin frontend: no hay vistas, ni controladores, ni framework de JavaScript. Se quiere dejar Inertia listo como base antes de construir pantallas reales de BinniTaxi.

## Qué debe hacer
- Instalar y configurar Inertia en Laravel (paquete de servidor) y en el navegador con el adaptador de **Vue 3 en JavaScript** (sin TypeScript).
- Seguir la instalación oficial de Inertia: vista Blade raíz (`app.blade.php`) y middleware `HandleInertiaRequests` registrado en `bootstrap/app.php`.
- Agregar una ruta nueva `/inertia` que muestre una página de Vue con:
  - un título fijo escrito en el componente de Vue, y
  - un mensaje que llega desde Laravel como prop (por ejemplo, "Hola desde Laravel").
- No modificar la ruta `/`, que sigue devolviendo el texto `BinniTaxi`.

## Cómo sabremos que funciona
1. Con Docker y Vite encendidos, al abrir `http://localhost:8000/inertia` se ve el título y el mensaje enviado por el servidor (por ejemplo, "Hola desde Laravel"), sin errores en la consola del navegador.
2. Una prueba de Pest verifica que `/inertia` responde 200, usa el componente de Vue esperado y recibe el mensaje como prop.
3. `npm run build` termina sin errores.
4. `/` sigue respondiendo `BinniTaxi`, y las pruebas existentes (`tests/Feature/HomeTest.php`, `tests/Feature/DatabaseTest.php`) siguen pasando.

## Fuera de alcance
- Renderizado en servidor (SSR).
- Estilos o Tailwind.
- Layouts compartidos.
- Ziggy (rutas de Laravel en JavaScript).
- Autenticación.
- Cualquier pantalla real de BinniTaxi.

## Archivos relevantes
- `composer.json` / `composer.lock`: agregar el paquete de Inertia para Laravel.
- `package.json` / `package-lock.json`: agregar Vue 3, `@inertiajs/vue3` y el complemento de Vue para Vite.
- `vite.config.js`: agregar el complemento de Vue.
- `resources/js/app.js`: hoy vacío; aquí se inicializa la app de Inertia + Vue.
- `resources/js/Pages/…` (nuevo): componente de Vue de la página de prueba.
- `resources/views/app.blade.php` (nuevo): vista Blade raíz que exige Inertia.
- `app/Http/Middleware/HandleInertiaRequests.php` (nuevo): middleware de Inertia. La carpeta `app/` no existe aún.
- `bootstrap/app.php`: registrar el middleware de Inertia en el grupo `web`.
- `routes/web.php`: agregar la ruta `/inertia` sin tocar `/`.
- `tests/Feature/` (nueva prueba): prueba de Pest para `/inertia`.
- `tests/Feature/HomeTest.php`: debe seguir pasando sin cambios.

## Decisiones tomadas
- Adaptador Vue 3 (recomendación aceptada por la persona).
- JavaScript, sin TypeScript (decidido por la persona).
- El encargo es solo para dejar la base lista (decidido por la persona).
- Ruta aparte `/inertia`, sin tocar `/` (recomendación aceptada).
- La página muestra un título fijo y un mensaje enviado por el servidor, sin contador ni otros elementos (recomendación aceptada).
- Criterios de verificación y lista de fuera de alcance (propuestos por mí, aceptados por la persona).
- Seguir la instalación oficial: `app.blade.php` y middleware `HandleInertiaRequests` en `bootstrap/app.php` (recomendación aceptada).

## Dudas abiertas
- El texto exacto del título y del mensaje, y el nombre del componente de Vue, quedan a criterio de quien implemente. "Hola desde Laravel" es solo un ejemplo.

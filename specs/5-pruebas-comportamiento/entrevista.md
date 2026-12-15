# Resumen de la entrevista: Reemplazar pruebas que leen archivos por pruebas de comportamiento

## Idea original

> Reemplazar las pruebas que leen archivos por pruebas de comportamiento

## Problema

Varias pruebas abren archivos del proyecto (`file_get_contents`) y buscan texto exacto en ellos. Eso las hace frágiles: fallan si cambia el formato (comillas, espacios, orden) aunque la app siga funcionando igual. Además, no detectan si algo se rompe de verdad. Nexa las generaba en tasks anteriores. La regla para no volver a generarlas ya está en nexa (v0.9.1), así que este encargo solo limpia las pruebas que ya existen.

## Qué debe hacer

Cambiar solo archivos de `tests/`:

**Borrar:**
- `tests/Unit/NpmNameTest.php` completo (CA-1, CA-2 y CA-3 del task #3). `tests/Unit/.gitkeep` se queda, para que la suite `Unit` de `phpunit.xml` siga teniendo carpeta.
- De `tests/Feature/InertiaTest.php`:
  - CA-1: lee `composer.json` y `composer.lock`.
  - CA-2: lee `package.json` y `package-lock.json`.
  - CA-3: busca TypeScript en `resources/js`.
  - CA-4: busca texto en `vite.config.js`.
  - CA-5: busca texto en `app.js`. Ya la cubre `npm run build`, que compila `app.js`.
  - CA-8: revisa que la clase del middleware exista. Si no existiera, las peticiones a `/inertia` fallarían.
  - CA-9 y CA-10: buscan texto en `InertiaPrueba.vue`. Pasan a revisión manual.
  - CA-15: después de quitarle la lectura de `routes/web.php`, sería idéntica a `HomeTest`.

**Cambiar por pruebas HTTP** (en `tests/Feature/InertiaTest.php`, conservando el prefijo `#1 CA-N`):
- **#1 CA-6:** sustituye a la que leía `app.blade.php`. Comprueba que el HTML de `/inertia` trae `data-page` con el componente y el mensaje.
- **#1 CA-7:** sustituye a la que revisaba el grupo de middleware `web`. Comprueba que una visita de Inertia (`X-Inertia`) responde JSON con el componente. Eso demuestra que el middleware funciona.

**Se quedan igual:** CA-11, CA-12 y CA-13 de `InertiaTest`, `HomeTest` y `DatabaseTest`.

No se toca el código de la app.

## Cómo sabremos que funciona

Pruebas automáticas:

- **#1 CA-6:** con un GET a `/inertia` sin encabezados de Inertia:
  - responde 200 con HTML;
  - el HTML tiene un atributo `data-page`;
  - ese atributo, convertido de JSON, tiene `component` = `"InertiaPrueba"` y `props.mensaje` = `"Hola desde Laravel"`.
- **#1 CA-7:** con un GET a `/inertia` con los encabezados `X-Inertia: true` y `X-Inertia-Version` igual a la versión actual:
  - responde 200 y trae el encabezado `X-Inertia: true`;
  - el cuerpo es un JSON con `component` = `"InertiaPrueba"` y `props.mensaje` = `"Hola desde Laravel"`.
  - La versión actual no se escribe a mano: se obtiene del propio middleware (`HandleInertiaRequests::version()`). Inertia la calcula con el hash de `public/build/manifest.json` si ese archivo existe, y si no existe devuelve vacío. Según el intento, puede haber build o no.
- Ninguna prueba que quede en `tests/` lee archivos del proyecto (no hay `file_get_contents` ni recorridos de carpetas sobre el código).
- `php artisan test` pasa completo: CA-6, CA-7, CA-11, CA-12, CA-13, `HomeTest` y `DatabaseTest`.

Revisión manual (al revisar el PR):
- Abrir `/inertia` en el navegador y ver el título "Prueba de Inertia" en un `h1` y, debajo, el mensaje "Hola desde Laravel". Antes lo cubrían CA-9 y CA-10.

## Fuera de alcance

- Agregar reglas al proyecto (`CLAUDE.md`, configuración de nexa u otras). La regla ya vive en nexa v0.9.1.
- Cambiar el código de la app (rutas, middleware, vistas, componentes, `vite.config.js`, `app.js`).
- Agregar Vitest u otro runner de JS para probar el componente Vue. Si algún día hace falta, será otro encargo.
- Modificar los specs históricos (`specs/1-inertia/`, `specs/3-nombre-npm/`).
- Agregar pruebas de comportamiento nuevas fuera de las que sustituyen a CA-6 y CA-7 (por ejemplo, el caso de versión distinta que responde 409).

## Archivos relevantes

- `tests/Feature/InertiaTest.php`: aquí se borran pruebas y se reescriben CA-6 y CA-7. Hay que quitar los imports que dejen de usarse (`Illuminate\Contracts\Http\Kernel`, `Inertia\Middleware`).
- `tests/Unit/NpmNameTest.php`: se borra.
- `tests/Unit/.gitkeep`: se conserva.
- `tests/Feature/HomeTest.php`: ya cubre el GET a `/` con "BinniTaxi". Por eso se borra CA-15. No se toca.
- `app/Http/Middleware/HandleInertiaRequests.php`: de aquí se obtiene la versión para CA-7. No se toca.
- `resources/views/app.blade.php`: tiene `@inertia`, que genera el `data-page` que comprueba CA-6. No se toca.
- `routes/web.php`: ruta `/inertia` con `InertiaPrueba` y el mensaje `"Hola desde Laravel"`. No se toca.
- `phpunit.xml`: define las suites `Unit` y `Feature`. No se toca.

## Decisiones tomadas

- Solo se limpian las pruebas existentes; no se agrega ninguna regla al proyecto (la persona).
- Se borran NpmNameTest y CA-1, CA-2, CA-3, CA-4 y CA-5 (la persona; CA-5 se añadió a la recomendación).
- CA-7 pasa a ser una prueba de una visita con `X-Inertia` que responde JSON (la persona).
- Se borra CA-8 (la persona).
- CA-6 pasa a ser una prueba HTTP que revisa `data-page` (recomendación aceptada).
- CA-9 y CA-10 se borran y pasan a revisión manual, sin Vitest (recomendación aceptada; la persona descartó Vitest).
- No se toca el código de la app (la persona).
- Se borra CA-15 porque duplica `HomeTest` (recomendación aceptada).
- Las pruebas reescritas conservan su prefijo `#1 CA-N`. `specs/1-inertia/` no se toca (recomendación aceptada).
- En CA-7, la versión se obtiene del middleware en lugar de fijarla a mano (recomendación aceptada).

## Dudas abiertas

Ninguna.

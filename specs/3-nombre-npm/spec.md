# Fijar el nombre del proyecto npm como "binnitaxi" en package.json y package-lock.json

## Problema

`package.json` no tiene campo `"name"`. Cuando falta, npm usa el nombre de la carpeta donde se corre la instalación y lo escribe en `package-lock.json`. En el historial ese nombre ya cambió varias veces: `"html"` (dentro de Docker, carpeta `/var/www/html`), `"1-inertia"` (mesa de trabajo de nexa del task #1) y `"BinniTaxi"` (carpeta local). Por eso el lockfile cambia según dónde se instale, y esos cambios no aportan nada.

## Qué debe hacer

- Agregar `"name": "binnitaxi"` a `package.json`, en minúsculas (npm no acepta mayúsculas en el nombre; coincide con `binnitaxi/app` de `composer.json`).
- Dejar `package-lock.json` con ese mismo nombre en dos lugares: el `"name"` de la raíz y `packages[""].name`.
- Agregar una prueba Pest nueva en `tests/Unit/` que lea los dos archivos JSON y compruebe los tres valores.

## Criterios de aceptación

### CA-1 — package.json tiene nombre fijo
- Dado el archivo `package.json` en la raíz del proyecto
- Cuando se lee y se decodifica como JSON
- Entonces su campo `"name"` es exactamente `"binnitaxi"`

### CA-2 — nombre de la raíz del lockfile
- Dado el archivo `package-lock.json` en la raíz del proyecto
- Cuando se lee y se decodifica como JSON
- Entonces su campo `"name"` de nivel superior es exactamente `"binnitaxi"`

### CA-3 — nombre del paquete raíz en el lockfile
- Dado el archivo `package-lock.json` en la raíz del proyecto
- Cuando se lee y se decodifica como JSON
- Entonces `packages[""].name` es exactamente `"binnitaxi"`

### CA-4 — la suite de pruebas pasa
- Dado el proyecto con los cambios aplicados
- Cuando se ejecuta `php artisan test` (o `./vendor/bin/pest`)
- Entonces todas las pruebas pasan, incluidas las nuevas de `tests/Unit/` que cubren CA-1, CA-2 y CA-3

## Fuera de alcance

- Agregar `"version"` u otros campos a `package.json`.
- Cambiar dependencias (versiones en `dependencies`/`devDependencies` y entradas `node_modules/...` del lockfile quedan igual).
- Tocar `composer.json` o `APP_NAME`.

## Contexto del código

- `package.json`: hoy tiene `"private": true`, `"type": "module"`, `scripts`, `devDependencies` y `dependencies`, pero no `"name"`.
- `package-lock.json`: `lockfileVersion` 3. El `"name"` de la raíz está en `"BinniTaxi"` en el árbol de trabajo (en el último commit dice `"1-inertia"`; hay un cambio sin commit). `packages[""]` hoy solo tiene `dependencies` y `devDependencies`, sin `name`.
- `composer.json`: `"name": "binnitaxi/app"`; es la referencia para el nombre en minúsculas. No se toca.
- `tests/Pest.php`: extiende `Tests\TestCase` con `RefreshDatabase` solo en `Feature`; las pruebas en `tests/Unit` corren con el `TestCase` base de Pest, sin la app de Laravel. Para encontrar los archivos, usar una ruta relativa al archivo de prueba (por ejemplo `dirname(__DIR__, 2) . '/package.json'`), no `base_path()`.
- `tests/Unit/`: solo tiene `.gitkeep`; la prueba nueva es el primer archivo aquí.
- `phpunit.xml`: ya define la suite `Unit` apuntando a `tests/Unit`.
- `tests/Feature/InertiaTest.php`: ejemplo del estilo de las pruebas existentes (`test('#1 CA-N: ...', fn)` con `expect(...)`).

## Supuestos

- La forma más simple de actualizar el lockfile es correr `npm install` después de agregar el nombre a `package.json`; npm escribe `"name"` en la raíz y en `packages[""]`. Si al hacerlo cambia algo más del lockfile (versiones, entradas `node_modules/...`), se descarta ese cambio y se editan a mano solo los dos campos de nombre.
- El cambio sin commit que hay en `package-lock.json` (`"1-inertia"` → `"BinniTaxi"`) queda reemplazado por `"binnitaxi"` como parte de este encargo.
- Los nombres de las pruebas siguen el estilo del repo, con prefijo de criterio (por ejemplo `CA-1: ...`).

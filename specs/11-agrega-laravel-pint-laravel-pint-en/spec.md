# Agregar Laravel Pint, formatear todo el PHP del proyecto y revisar el estilo en el `lint` de nexa

## Problema

El proyecto no tiene una herramienta que dé formato al PHP, y nexa no tiene un paso de `lint`: en `.nexa.yml` la línea está comentada (`# lint: ""   # no detectado`). Por eso el estilo del PHP depende de quién lo escriba, y nexa acepta un intento aunque el código quede mal formateado. Se quiere que todo el PHP siga un solo estilo (el de Laravel) y que nexa rechace un intento si el PHP no lo cumple.

## Qué debe hacer

- **Instalar Pint**: agregar `laravel/pint` a `require-dev` de `composer.json` con **versión exacta** (sin `^`, `~` ni `*`), la estable más reciente al momento de instalar, igual que las demás dependencias de desarrollo. Actualizar `composer.lock` para que la incluya.
- **Sin `pint.json`**: Pint usa sus reglas por defecto (el preset de Laravel).
- **Formatear una sola vez** todo el PHP del proyecto con Pint, sin cambiar comportamiento. Solo cambian espacios y estilo; las pruebas que ya existen (`test` y `e2e` de `.nexa.yml`, que nexa corre en cada intento) siguen pasando igual que antes.
- **Commits separados**: el formateo va en un commit propio, distinto del de la instalación, para que al revisarlo se vea que solo cambia el estilo. El commit de formateo no toca `composer.json`, `composer.lock`, `.nexa.yml` ni `README.md`.
- **`lint` en nexa**: en `.nexa.yml`, dentro de `commands`, reemplazar la línea `# lint: ""   # no detectado` por `lint: "{docker} vendor/bin/pint --test"`. El resto de `.nexa.yml` no cambia.
- **README**: agregar una sección corta `## Estilo de código` con dos comandos para correr con Docker, en el mismo formato que las demás secciones (una frase de qué hace y un bloque `sh`): uno que formatea el PHP (`vendor/bin/pint`) y otro que solo lo revisa sin modificar nada (`vendor/bin/pint --test`, el mismo que usa nexa).
- **No se escriben pruebas nuevas**. Cómo se comprueba cada criterio:
  - CA-1: corriendo el comando `lint` de `.nexa.yml` (nexa ya lo corre en cada intento).
  - CA-2: corriendo el comando `lint` con un error de estilo puesto a propósito en un archivo PHP, y deshaciéndolo después.
  - CA-3: leyendo `composer.json` y `composer.lock`.
  - CA-4 y CA-5: corriendo los comandos de la sección "Estilo de código" del README sobre un archivo con un error de estilo puesto a propósito, y deshaciéndolo después.

## Criterios de aceptación

### CA-1 — Todo el PHP del proyecto cumple el estilo de Laravel
- Dado una mesa del task preparada con el `setup` de `.nexa.yml`
- Cuando se corre el comando `lint` de `.nexa.yml` desde la raíz del proyecto
- Entonces termina con código de salida 0 sin reportar ningún archivo por corregir

### CA-2 — nexa rechaza PHP mal formateado
- Dado un archivo PHP del proyecto (por ejemplo `routes/web.php`) con un error de estilo de Laravel, como espacios de más antes de un `;`
- Cuando se corre el comando `lint` de `.nexa.yml`
- Entonces termina con un código de salida distinto de 0 y nombra ese archivo en su salida

### CA-3 — Pint queda fijo en una versión exacta
- Dado `composer.json` y `composer.lock` del proyecto
- Cuando se lee la versión que pide `composer.json` para `laravel/pint` en `require-dev`
- Entonces es una versión exacta (sin `^`, `~`, `*` ni rangos), la misma que registra `composer.lock` para `laravel/pint`

### CA-4 — El comando para formatear del README corrige el estilo
- Dado un archivo PHP del proyecto con un error de estilo de Laravel
- Cuando se corre, desde la raíz del proyecto, el comando para formatear de la sección "Estilo de código" del `README.md`
- Entonces después el comando `lint` de `.nexa.yml` termina con código de salida 0

### CA-5 — El comando para revisar del README no modifica archivos
- Dado un archivo PHP del proyecto con un error de estilo de Laravel
- Cuando se corre, desde la raíz del proyecto, el comando para revisar de la sección "Estilo de código" del `README.md`
- Entonces termina con un código de salida distinto de 0 y el archivo queda igual que antes de correrlo

## Fuera de alcance

- Crear `pint.json` o cambiar alguna regla de Pint.
- Formatear Blade, JavaScript o Vue (Pint no los toca; sería Prettier o ESLint, en otro encargo).
- Correr Pint en GitHub Actions o con un hook de git antes de cada commit.
- Análisis estático del PHP (por ejemplo Larastan).
- Cualquier cambio de comportamiento de la app.
- Pruebas nuevas.
- Los cambios pendientes de `.nexa.yml` (bloque `docker:`, `forge:` y el uso de `{docker}` en `setup` y `test`): la persona los sube a `main` antes de empezar. El task solo agrega la línea `lint:`.

## Contexto del código

- `composer.json`: `require-dev` tiene todas sus versiones exactas (`mockery/mockery` `1.6.15`, `nunomaduro/collision` `8.9.6`, `pestphp/pest` `4.7.8`, `pestphp/pest-plugin-laravel` `4.1.0`) y `config.sort-packages` es `true`, así que `composer require --dev laravel/pint:<versión exacta>` (corrido con la imagen de Docker) lo deja en orden alfabético y actualiza `composer.lock`. Hoy no hay `laravel/pint` en `composer.json`, `composer.lock` ni `vendor/bin`.
- `composer.lock`: fija las dependencias; el `setup` de nexa corre `{docker} composer install`, así que Pint llega a cada mesa desde aquí.
- `.nexa.yml`: bloque `commands` con `setup`, `build`, `# lint: ""   # no detectado`, `test` y `e2e`. `{docker}` se cambia por un `docker run` con la imagen `binnitaxi-app` (bloque `docker:`, `workdir: /var/www/html`).
- `Dockerfile`: la imagen `binnitaxi-app` (PHP 8.4.28 CLI con Composer 2.8.12). Pint corre ahí con `vendor/bin/pint`.
- `README.md`: las secciones `## Pruebas`, `## Pruebas del front` y `## Pruebas de navegador (e2e)` tienen una frase corta y un bloque `sh`. La de Pruebas usa `docker run --rm --network binnitaxi_default -v "$PWD":/var/www/html -w /var/www/html -u "$(id -u):$(id -g)" -e HOME=/tmp binnitaxi-app php artisan test` desde la carpeta del código. Pint no necesita la base de datos, así que no hace falta `--network`.
- PHP del proyecto que revisa Pint (ya sigue casi todo el estilo de Laravel; se espera poco cambio): `app/Http/Middleware/HandleInertiaRequests.php`, `bootstrap/app.php`, `bootstrap/providers.php`, `public/index.php`, `routes/web.php`, `tests/Pest.php`, `tests/TestCase.php` y `tests/Feature/` (`DashboardTest.php`, `DatabaseTest.php`, `HomeTest.php`, `InertiaTest.php`, `MunicipiosTest.php`).
- Sin `pint.json`, Pint solo mira archivos `*.php`, se salta `*.blade.php` y excluye `vendor`, `node_modules`, `storage`, `bootstrap/cache` y las carpetas ocultas (como `.nexa/`). Por eso no revisa `artisan` ni `resources/views/app.blade.php`.
- `pint --test` no modifica archivos: lista los que no cumplen el estilo y termina con código distinto de 0 si hay alguno.

## Supuestos

- Al escribir este plano, el bloque `docker:` y el uso de `{docker}` en `.nexa.yml` solo están en la copia local, sin commit (en `main` todavía no existen). Se asume que la persona los sube a `main` antes de empezar; sin eso, `{docker}` no funciona en el `lint`.
- Los comandos del README usan `docker run ... binnitaxi-app vendor/bin/pint` (como la sección Pruebas, sin `--network`), para que funcionen desde cualquier carpeta del código, también las mesas de los tasks.
- Si Pint no encuentra nada que cambiar al formatear, no hay commit de formateo: solo el de la instalación.

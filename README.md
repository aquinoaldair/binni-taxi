# BinniTaxi

Base mínima de Laravel para desarrollo local con Docker Compose.

Necesitas Docker con Compose y conexión a Internet para descargar las imágenes y dependencias. Desde esta carpeta:

```sh
export DOCKER_UID=$(id -u) DOCKER_GID=$(id -g)
cp .env.example .env
docker compose build app
docker compose run --rm --no-deps app composer install
docker compose run --rm --no-deps app php artisan key:generate
docker compose run --rm --no-deps vite npm ci
docker compose up -d
docker compose exec db createdb -U binnitaxi binnitaxi_test
```

Abre http://localhost:8000. Vite estará disponible en el puerto 5173. PostgreSQL solo es accesible desde la red de Docker y guarda sus datos en un volumen persistente.

Si el puerto 8000 está ocupado, cambia `APP_PORT` y `APP_URL` en `.env` y vuelve a ejecutar `docker compose up -d`.

En Linux, exporta `DOCKER_UID` y `DOCKER_GID` también en las sesiones posteriores si tu usuario no usa el identificador 1000; así los archivos generados serán de tu usuario.

Para detener los servicios usa `docker compose down`. Para volver a iniciarlos usa `docker compose up -d`. No uses `docker compose down -v` si deseas conservar los datos.

Para compilar los recursos: `docker compose run --rm --no-deps vite npm run build`.

Las versiones de PHP, Composer, Node y PostgreSQL están indicadas en `Dockerfile` y `compose.yaml`; Laravel, Vite y su complemento están fijados en los archivos de dependencias. Los archivos de bloqueo de Composer y npm fijan las dependencias transitivas.

## Estilo de código

El PHP sigue el estilo de Laravel con [Pint](https://laravel.com/docs/pint), con sus reglas por defecto. Desde la carpeta del código, para formatear el PHP:

```sh
docker run --rm -v "$PWD":/var/www/html -w /var/www/html -u "$(id -u):$(id -g)" -e HOME=/tmp binnitaxi-app vendor/bin/pint
```

Para solo revisarlo sin modificar nada (es el mismo que corre nexa en `lint`; termina con error y nombra los archivos que no cumplen):

```sh
docker run --rm -v "$PWD":/var/www/html -w /var/www/html -u "$(id -u):$(id -g)" -e HOME=/tmp binnitaxi-app vendor/bin/pint --test
```

## Pruebas

Desde la carpeta del código que deseas probar:

```sh
docker run --rm --network binnitaxi_default -v "$PWD":/var/www/html -w /var/www/html -u "$(id -u):$(id -g)" -e HOME=/tmp binnitaxi-app php artisan test
```

- Los contenedores deben estar encendidos (`docker compose up -d`) y la base `binnitaxi_test` creada.
- La imagen `binnitaxi-app` debe existir; si cambia el Dockerfile, ejecuta `docker compose build app`.
- La red `binnitaxi_default` toma su nombre de la carpeta del proyecto principal.

Dos corridas simultáneas comparten `binnitaxi_test` y pueden pisarse.

En la carpeta principal también puedes usar `docker compose exec app php artisan test`.

## Pruebas del front

Prueban la lógica de JavaScript y de los componentes de Vue por separado, sin servidor ni navegador, con [Vitest](https://vitest.dev) y [Testing Library](https://testing-library.com/docs/vue-testing-library/intro). Viven en `tests/js/` y tardan menos de un segundo:

```sh
npm test
```

- Buscan los elementos como lo haría una persona (`getByRole('button', { name: 'Crear' })`), no por clases de CSS ni por el código interno del componente.
- Inertia se reemplaza por una página falsa: ver `tests/js/DashboardLayout.test.js`.
- Mientras programas, `npx vitest` las vuelve a correr cada vez que guardas un archivo.

## Pruebas de navegador (e2e)

Comprueban lo que ve y hace una persona en la página, con un navegador real (Chromium) y [Playwright](https://playwright.dev). Viven en `tests/e2e/` y se escriben en JavaScript. Desde la carpeta del código que deseas probar:

```sh
npm run e2e
```

- Compila los estilos y el JavaScript, levanta la app **con el código de esa carpeta** en un contenedor propio y corre las pruebas en la imagen oficial de Playwright. Al terminar borra el contenedor.
- Usa su propia base, `binnitaxi_e2e`, que crea si no existe y limpia en cada corrida cuando haya migraciones. Nunca toca `binnitaxi` ni `binnitaxi_test`.
- Cada prueba corre en escritorio y en celular (proyectos `escritorio` y `movil`).
- Los contenedores deben estar encendidos (`docker compose up -d`). La primera vez descarga la imagen de Playwright (unos 2 GB).
- Para correr solo una parte: `npm run e2e -- tests/e2e/dashboard.spec.js --project movil`.
- Si una prueba falla, deja una captura y una traza en `test-results/`. El reporte completo queda en `playwright-report/`: ábrelo con `npx playwright show-report`.
- Para grabar una prueba haciendo clics tú mismo: `npx playwright codegen http://localhost:8002/dashboard` (necesita el navegador en tu máquina: `npx playwright install chromium`).

La versión de la imagen de Playwright sale de la instalada en `node_modules`, así que siempre coinciden.

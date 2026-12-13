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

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
```

Abre http://localhost:8000. Vite estará disponible en el puerto 5173. PostgreSQL solo es accesible desde la red de Docker y guarda sus datos en un volumen persistente.

Si el puerto 8000 está ocupado, cambia `APP_PORT` y `APP_URL` en `.env` y vuelve a ejecutar `docker compose up -d`.

En Linux, exporta `DOCKER_UID` y `DOCKER_GID` también en las sesiones posteriores si tu usuario no usa el identificador 1000; así los archivos generados serán de tu usuario.

Para detener los servicios usa `docker compose down`. Para volver a iniciarlos usa `docker compose up -d`. No uses `docker compose down -v` si deseas conservar los datos.

Para compilar los recursos: `docker compose run --rm --no-deps vite npm run build`.

Las versiones de PHP, Composer, Node y PostgreSQL están indicadas en `Dockerfile` y `compose.yaml`; Laravel, Vite y su complemento están fijados en los archivos de dependencias. Los archivos de bloqueo de Composer y npm fijan las dependencias transitivas.

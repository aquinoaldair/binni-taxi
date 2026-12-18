#!/bin/sh
# Pruebas de navegador (e2e) de BinniTaxi: `npm run e2e` desde la carpeta del código a probar.
# Argumentos extra van a Playwright, p. ej.: npm run e2e -- tests/e2e/dashboard.spec.js
#
# Qué hace:
#   1. Compila los estilos y el JavaScript (npm run build).
#   2. Levanta la app con el código de ESTA carpeta (no la de tus contenedores, que sirve
#      tu carpeta principal), en un contenedor propio, contra la base binnitaxi_e2e.
#   3. Corre Playwright en su imagen oficial (trae Chromium) contra esa app.
#   4. Borra el contenedor de la app al terminar, pase lo que pase.
# Usa la red y la base de tus contenedores (docker compose up -d). Desde nexa, la copia de la
# base de cada task: su red llega en $NEXA_DOCKER_NETWORK.
set -eu

RED="${NEXA_DOCKER_NETWORK:-binnitaxi_default}"
NOMBRE="binnitaxi-e2e-$$"
VERSION=$(node -p "require('@playwright/test/package.json').version")

npm run build

# La base propia de las pruebas de navegador: nunca la de desarrollo ni la de php artisan test.
docker run --rm --network "$RED" -e PGPASSWORD=binnitaxi postgres:17.4-bookworm \
    sh -c 'psql -h db -U binnitaxi -d binnitaxi -tAc "select 1 from pg_database where datname = '"'binnitaxi_e2e'"'" | grep -q 1 || createdb -h db -U binnitaxi binnitaxi_e2e'

# Si Vite está corriendo en esta carpeta, public/hot haría que la app pida los archivos al
# servidor de desarrollo; aquí se tapa para que use los compilados.
TAPAR_HOT=""
[ -f public/hot ] && TAPAR_HOT="-v /dev/null:/var/www/html/public/hot:ro"

trap 'docker rm -f "$NOMBRE" >/dev/null 2>&1 || true' EXIT INT TERM

# El servidor integrado de PHP se arranca directo y no con `php artisan serve`: serve le quita
# a la app las variables del contenedor (como DB_DATABASE) y la app tomaría la base del .env,
# que es la de desarrollo. Así la app usa de verdad binnitaxi_e2e.

# shellcheck disable=SC2086
docker run -d --name "$NOMBRE" --network "$RED" \
    -v "$PWD":/var/www/html -w /var/www/html $TAPAR_HOT \
    -u "$(id -u):$(id -g)" -e HOME=/tmp \
    -e APP_ENV=testing -e DB_DATABASE=binnitaxi_e2e -e PHP_CLI_SERVER_WORKERS=4 \
    binnitaxi-app sh -c 'cd public && exec php -S 0.0.0.0:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php' >/dev/null

# Base limpia en cada corrida (cuando el proyecto ya tenga migraciones y datos de prueba).
if [ -d database/migrations ]; then
    SEED=""
    [ -f database/seeders/DatabaseSeeder.php ] && SEED="--seed"
    docker exec "$NOMBRE" php artisan migrate:fresh --force $SEED
fi

# Espera a que la app responda (hasta 30 s).
i=0
until docker exec "$NOMBRE" php -r 'exit(@fsockopen("127.0.0.1", 8000) ? 0 : 1);'; do
    i=$((i + 1))
    [ "$i" -ge 30 ] && { echo "La app de pruebas no arrancó:"; docker logs "$NOMBRE"; exit 1; }
    sleep 1
done

docker run --rm --init --ipc=host --network "$RED" \
    -v "$PWD":/work -w /work -u "$(id -u):$(id -g)" -e HOME=/tmp \
    -e E2E_BASE_URL="http://$NOMBRE:8000" \
    "mcr.microsoft.com/playwright:v$VERSION-noble" \
    npx playwright test "$@"

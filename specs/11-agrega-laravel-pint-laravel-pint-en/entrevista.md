# Resumen de la entrevista: Laravel Pint y formato único del PHP

## Idea original
Agrega Laravel Pint (laravel/pint en require-dev; sirve para cualquier proyecto de PHP) y formatea todo el proyecto una sola vez, sin cambiar comportamiento. Pon "{docker} vendor/bin/pint --test" en lint: de .nexa.yml.

## Problema
El proyecto no tiene una herramienta de formato para PHP ni un paso de `lint` en nexa (en `.nexa.yml` está comentado: `# lint: ""   # no detectado`). Se quiere que todo el PHP siga un solo estilo, sin importar quién escriba el código, y que nexa rechace un intento si el código queda mal formateado.

## Qué debe hacer
- Agregar `laravel/pint` a `require-dev` de `composer.json` con **versión exacta** (sin `^`), la estable más reciente, igual que las demás dependencias. Actualizar `composer.lock`.
- **No** crear `pint.json`: Pint usa sus reglas por defecto (las de Laravel).
- Formatear con Pint todo el PHP del proyecto una sola vez, sin cambiar comportamiento.
- El formateo va en un **commit aparte** de la instalación, para que al revisarlo se vea que solo cambia espacios y estilo.
- En `.nexa.yml`, reemplazar la línea comentada de `lint` por `lint: "{docker} vendor/bin/pint --test"`.
- Agregar al `README.md` una sección corta "Estilo de código" con dos comandos para correr con Docker, como las demás secciones: uno que formatea y otro que solo revisa (el mismo que usa nexa).

## Cómo sabremos que funciona
- Al correr la revisión de Pint (`pint --test`) sobre el proyecto, termina bien y no reporta ningún archivo por corregir.
- Todas las pruebas que ya existen (servidor, front y navegador) siguen pasando igual que antes. Eso confirma que el formato no cambió comportamiento.
- `composer.json` tiene `laravel/pint` en `require-dev` con versión exacta, y `composer.lock` está actualizado (basta con leer los archivos).
- `.nexa.yml` tiene `lint: "{docker} vendor/bin/pint --test"` (basta con leer el archivo).
- El README explica cómo formatear y cómo revisar el estilo (basta con leer el archivo).

No se escriben pruebas nuevas: el cambio es de configuración y de formato.

Revisión manual: ninguna.

## Fuera de alcance
- Formatear Blade, JavaScript o Vue (Pint no los toca; eso sería Prettier o ESLint, en otro encargo).
- Correr Pint en GitHub Actions o con un hook de git antes de cada commit.
- Análisis estático del PHP (por ejemplo Larastan).
- Cualquier cambio de comportamiento de la app.
- Los cambios pendientes de `.nexa.yml` (bloque `docker:`, `forge:` y uso de `{docker}` en `setup` y `test`): la persona los sube a `main` antes de empezar.

## Archivos relevantes
- `composer.json`: se agrega `laravel/pint` a `require-dev` con versión exacta.
- `composer.lock`: debe quedar actualizado con Pint.
- `.nexa.yml`: se agrega la línea `lint:` en `commands`, sobre la versión que ya trae el bloque `docker:`.
- `README.md`: nueva sección "Estilo de código".
- PHP que Pint puede reformatear (ya siguen casi todo el estilo de Laravel, se espera poco cambio): `app/Http/Middleware/HandleInertiaRequests.php`, `bootstrap/app.php`, `bootstrap/providers.php`, `public/index.php`, `routes/web.php`, `tests/Pest.php`, `tests/TestCase.php` y `tests/Feature/*.php`.

## Decisiones tomadas
- El problema es tener un solo estilo de PHP y que nexa rechace intentos mal formateados. Lo propuse y la persona lo confirmó.
- Requisito previo: la persona sube a `main` los cambios pendientes de `.nexa.yml` antes de empezar, para que el task tenga el bloque `docker:` y solo agregue `lint:`. Recomendación aceptada.
- Pint con versión exacta, la estable más reciente, para que una actualización no haga fallar `pint --test` sin que nadie toque el código. Recomendación aceptada.
- Sin `pint.json`, con las reglas por defecto de Laravel; se agrega solo si algún día se quiere cambiar una regla. Recomendación aceptada.
- Sección "Estilo de código" en el README con un comando para formatear y otro para revisar. Recomendación aceptada.
- Lista de lo que queda fuera de alcance. Recomendación aceptada.
- Resultados esperados sin pruebas nuevas. Recomendación aceptada.
- El formateo va en un commit separado de la instalación. Recomendación aceptada.

## Dudas abiertas
Ninguna.

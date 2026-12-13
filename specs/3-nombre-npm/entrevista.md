# Resumen de la entrevista: Nombre fijo del proyecto en package.json

## Idea original
Darle un nombre fijo al proyecto en package.json.

## Problema
`package.json` no tiene campo `"name"`. Cuando falta, npm toma el nombre de la carpeta donde se corre la instalación y lo escribe en `package-lock.json`. En el historial ese nombre ya cambió varias veces: `"html"` (dentro de Docker, carpeta `/var/www/html`), `"1-inertia"` (mesa de trabajo de nexa del task #1) y `"BinniTaxi"` (carpeta local). Eso genera cambios basura en el lockfile según dónde se instale.

## Qué debe hacer
- Agregar `"name": "binnitaxi"` a `package.json`.
- Dejar `package-lock.json` con ese mismo nombre: en el `"name"` de la raíz y en `packages[""].name`.

## Cómo sabremos que funciona
Una prueba Pest en `tests/Unit` que lea los archivos y compruebe:
1. `package.json` tiene `"name"` igual a `"binnitaxi"`.
2. En `package-lock.json`, el `"name"` de la raíz es `"binnitaxi"`.
3. En `package-lock.json`, `packages[""].name` es `"binnitaxi"`.

Revisión manual: ninguna.

## Fuera de alcance
- Agregar `"version"` u otros campos a `package.json`.
- Cambiar dependencias.
- Tocar `composer.json` o `APP_NAME`.

## Archivos relevantes
- `package.json`: se le agrega el campo `"name"`.
- `package-lock.json`: el nombre de la raíz y de `packages[""]` debe quedar en `"binnitaxi"`.
- `tests/Unit/` (archivo nuevo): la prueba de las tres comprobaciones.

## Decisiones tomadas
- Nombre `"binnitaxi"` en minúsculas (npm no acepta mayúsculas; va en línea con `binnitaxi/app` de `composer.json`). Recomendación aceptada por la persona.
- Actualizar también `package-lock.json` con ese nombre. Recomendación aceptada por la persona.
- Las tres comprobaciones automáticas en `tests/Unit`. Recomendación aceptada por la persona.
- Lo que queda fuera de alcance. Recomendación aceptada por la persona.

## Dudas abiertas
Ninguna.

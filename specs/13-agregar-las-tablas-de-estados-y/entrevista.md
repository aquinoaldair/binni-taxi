# Resumen de la entrevista: Tablas de estados y municipios, y lista de municipios en /municipios

## Idea original

> Agregar las tablas de estados y municipios y mostrar la lista de municipios en /municipios

## Problema

El apartado Municipios del dashboard (`/municipios`) es hoy un cascarón vacío: el task #9 lo dejó listo para el futuro catálogo de municipios, pero no hay datos detrás. El proyecto todavía no tiene base de datos de negocio (no existen la carpeta `database/` ni `app/Models`). BinniTaxi empieza en Oaxaca, pero debe quedar listo para operar en otros estados sin cambiar la estructura. Los municipios se van a capturar a mano.

La idea completa (catálogo con alta, edición y desactivar) se partió en dos encargos. **Este encargo es la primera parte: la base de datos y la lista.** Agregar, editar y desactivar desde la página va en otro task.

## Qué debe hacer

- **Tabla `estados`**:
  - `id`, `nombre` (único), `activo` (sí/no), `created_at` y `updated_at`.
  - La misma migración carga los 32 estados de México, con su nombre común (como se dicen normalmente, no el oficial completo): Aguascalientes, Baja California, Baja California Sur, Campeche, Chiapas, Chihuahua, Ciudad de México, Coahuila, Colima, Durango, Estado de México, Guanajuato, Guerrero, Hidalgo, Jalisco, Michoacán, Morelos, Nayarit, Nuevo León, Oaxaca, Puebla, Querétaro, Quintana Roo, San Luis Potosí, Sinaloa, Sonora, Tabasco, Tamaulipas, Tlaxcala, Veracruz, Yucatán y Zacatecas.
  - Solo Oaxaca queda activo; los otros 31, inactivos.
  - Al estar en la migración, los estados existen en cualquier base que se migre, sin correr un seeder.
- **Tabla `municipios`**:
  - `id`, `estado_id` (obligatorio, llave foránea a `estados`), `nombre` (texto de unos 150 caracteres, obligatorio), `activo` (sí/no, por defecto sí), `created_at` y `updated_at`.
  - No se puede borrar un estado que todavía tenga municipios.
  - El nombre es único **dentro de cada estado**, sin importar mayúsculas: no puede haber "Juchitán de Zaragoza" y "JUCHITÁN DE ZARAGOZA" en el mismo estado. El mismo nombre en estados distintos sí se permite.
  - El nombre se guarda sin espacios en las orillas.
  - Sin clave INEGI: la captura es manual.
- **Modelos** de Estado y Municipio, con su relación (un estado tiene muchos municipios; un municipio pertenece a un estado).
- **Municipios de ejemplo** en un seeder, que solo se carga cuando se corre a mano: cinco municipios de Oaxaca, todos activos: Juchitán de Zaragoza, Santo Domingo Tehuantepec, Salina Cruz, Matías Romero Avendaño y Oaxaca de Juárez. Sirven para ver la lista con datos mientras no existe el alta.
- **Lista en la página Municipios** (`/municipios`, mismo layout del dashboard):
  - Tabla con tres columnas: **Municipio**, **Estado** y **Activo** (la situación se llama "Activo", no "Estado", para no confundirla con la entidad).
  - Cada fila muestra el nombre del municipio, el nombre de su estado y "Sí" o "No".
  - Muestra todos los municipios, activos e inactivos.
  - Orden: por nombre del estado y, dentro de cada estado, por nombre del municipio, de la A a la Z.
  - Sin paginación.
  - Si no hay municipios, en lugar de la tabla se ve el mensaje "Aún no hay municipios registrados".

## Cómo sabremos que funciona

**Datos**

1. Con la base recién creada (solo migraciones) hay 32 estados y solo Oaxaca está activo.
2. Al guardar un municipio con nombre " Juchitán de Zaragoza " (con espacios en las orillas), queda guardado como "Juchitán de Zaragoza".
3. Si ya existe "Juchitán de Zaragoza" en Oaxaca, guardar "JUCHITÁN DE ZARAGOZA" en Oaxaca se rechaza.
4. Si ya existe "Juchitán de Zaragoza" en Oaxaca, guardar "Juchitán de Zaragoza" en otro estado sí se acepta.
5. Un municipio nuevo, guardado sin indicar si está activo, queda activo.
6. Un municipio sin estado no se puede guardar.
7. Un estado que tiene municipios no se puede borrar.

**Página `/municipios`**

8. Con municipios registrados, se ve una tabla con las columnas Municipio, Estado y Activo; cada fila muestra el nombre del municipio, el nombre de su estado y "Sí" o "No".
9. Un municipio inactivo también aparece en la lista, con "No" en la columna Activo.
10. El orden es por estado y luego por nombre: por ejemplo, un municipio de Chiapas aparece antes que los de Oaxaca, y dentro de Oaxaca los municipios van de la A a la Z.
11. Sin municipios registrados, se ve el mensaje "Aún no hay municipios registrados" y no aparece la tabla.
12. Con los municipios de ejemplo cargados, la lista muestra los cinco municipios de Oaxaca: Juchitán de Zaragoza, Matías Romero Avendaño, Oaxaca de Juárez, Salina Cruz y Santo Domingo Tehuantepec, en ese orden y todos con "Sí".
13. En el celular, la tabla cabe en la pantalla sin desplazarse de lado.
14. Abrir la página Municipios no deja errores en la consola.

**Revisión manual:** ninguna.

## Fuera de alcance

- Agregar, editar, desactivar o borrar municipios desde la página (va en el siguiente task).
- Paginación, filtros y búsqueda en la lista.
- Una pantalla para administrar los estados.
- Clave INEGI de estados o municipios.
- Cargar el catálogo oficial completo de municipios.
- Login o protección de `/dashboard` y `/municipios`.
- Cambios al menú lateral, a la página Inicio, a `/` y a `/inertia`.

## Archivos relevantes

- `routes/web.php`: hoy `/municipios` es `Route::inertia('/municipios', 'Dashboard/Municipios')->name('municipios')`, sin datos. Tendrá que entregar la lista de municipios a la página; la ruta, su nombre y el componente `Dashboard/Municipios` se conservan.
- `resources/js/Pages/Dashboard/Municipios.vue`: cascarón vacío con `DashboardLayout` y `<Head title="Municipios" />`. Aquí va la tabla y el mensaje de lista vacía.
- `resources/js/Layouts/DashboardLayout.vue`: layout del dashboard (menú y barra superior con el título). No debería cambiar.
- `app/`: hoy solo tiene `Http/Middleware`. No existe `app/Models`; aquí van los modelos nuevos.
- `database/`: no existe. Aquí van las migraciones, el seeder de los municipios de ejemplo y, si se usan, las factories.
- `tests/Feature/MunicipiosTest.php`: pruebas actuales de `/municipios` (responde 200, usa `Dashboard/Municipios`, la ruta se llama `municipios`). Deben seguir pasando.
- `tests/Pest.php`: las pruebas de `Feature` ya usan `RefreshDatabase`.
- `phpunit.xml`: fuerza la base `binnitaxi_test` para las pruebas PHP. `tests/Feature/DatabaseTest.php` comprueba que sea esa base.
- `scripts/e2e.sh`: las pruebas de navegador usan la base `binnitaxi_e2e` y, en cuanto existe `database/migrations`, corren `php artisan migrate:fresh --force` (con `--seed` si existe `database/seeders/DatabaseSeeder.php`).
- `tests/e2e/dashboard.spec.js`: pruebas de navegador del dashboard; tiene `vigilarErrores(page)` para los errores de consola.
- `composer.json`: no trae `fakerphp/faker` en `require-dev`; hay que tenerlo en cuenta si las factories usan datos falsos.

## Decisiones tomadas

- Dos tablas, `estados` y `municipios`, para que el proyecto quede listo para otros estados. Lo pidió la persona (empezar en Oaxaca, listo para crecer); el diseño con tabla de estados fue mi recomendación aceptada.
- Captura manual de municipios y sin clave INEGI. La persona dijo que se capturan a mano; quitar la clave fue mi recomendación aceptada.
- Los 32 estados se cargan en la misma migración, con solo Oaxaca activo, para que existan en cualquier base sin correr un seeder. Mi recomendación, aceptada.
- Nombres comunes de los estados, no los oficiales completos. Mi recomendación, aceptada.
- Nombre de municipio único por estado sin importar mayúsculas, y guardado sin espacios en las orillas. Mi recomendación, aceptada. Los acentos ("Juchitan" contra "Juchitán") no se controlan.
- Un municipio no se borra: se desactiva (`activo`). Un estado con municipios no se puede borrar. Mi recomendación, aceptada.
- Partir la idea en dos tasks: primero base y lista (este), luego alta, edición y desactivar. Mi recomendación; la persona la eligió.
- Columnas Municipio, Estado y Activo; orden por estado y luego por nombre; inactivos visibles; sin paginación. Mi recomendación, aceptada.
- Seeder con cinco municipios reales de Oaxaca como ejemplo, que no se carga solo en la base de desarrollo. La persona lo eligió entre dos opciones (era mi recomendación).
- Las pruebas PHP usan `binnitaxi_test` y las de navegador `binnitaxi_e2e`; nada corre migraciones ni pruebas contra la base de desarrollo `binnitaxi`. Regla del proyecto (`AGENTS.md`).

## Dudas abiertas

Ninguna.

# Agregar las tablas de estados y municipios, y mostrar la lista de municipios en `/municipios`

## Problema

El apartado Municipios del dashboard (`/municipios`) es hoy un cascarón vacío: el task #9 lo preparó para el futuro catálogo de municipios, pero no tiene datos detrás. El proyecto todavía no tiene base de datos de negocio: no existen la carpeta `database/` ni `app/Models`. BinniTaxi empieza en Oaxaca, pero debe quedar listo para operar en otros estados sin cambiar la estructura. Los municipios se van a capturar a mano.

El catálogo completo (alta, edición y desactivar) se partió en dos encargos. Este es el primero: crear las tablas `estados` y `municipios` con sus reglas, y mostrar la lista de municipios en la página. Agregar, editar y desactivar desde la página va en otro task.

## Qué debe hacer

- **Tabla `estados`** (migración nueva en `database/migrations/`):
  - Columnas: `id`, `nombre` (texto, obligatorio y único), `activo` (booleano, obligatorio), `created_at` y `updated_at`.
  - La misma migración, después de crear la tabla, inserta los 32 estados con su nombre común: Aguascalientes, Baja California, Baja California Sur, Campeche, Chiapas, Chihuahua, Ciudad de México, Coahuila, Colima, Durango, Estado de México, Guanajuato, Guerrero, Hidalgo, Jalisco, Michoacán, Morelos, Nayarit, Nuevo León, Oaxaca, Puebla, Querétaro, Quintana Roo, San Luis Potosí, Sinaloa, Sonora, Tabasco, Tamaulipas, Tlaxcala, Veracruz, Yucatán y Zacatecas.
  - Solo Oaxaca queda con `activo` en sí; los otros 31 quedan inactivos.
  - Como los carga la migración, los estados existen en cualquier base que se migre, sin correr ningún seeder.
- **Tabla `municipios`** (otra migración, que corre después de la de `estados`):
  - Columnas: `id`, `estado_id` (obligatorio, llave foránea a `estados.id`), `nombre` (texto de hasta 150 caracteres, obligatorio), `activo` (booleano, obligatorio, por defecto sí), `created_at` y `updated_at`.
  - La llave foránea no deja borrar un estado que todavía tenga municipios (restringir al borrar; nada de borrado en cascada).
  - El nombre es único dentro de cada estado sin importar mayúsculas: índice único sobre `(estado_id, lower(nombre))`. El mismo nombre en estados distintos sí se permite. Los acentos no se igualan ("Juchitan" y "Juchitán" son nombres distintos).
  - Sin clave INEGI.
- **Modelos** en `app/Models/`:
  - `App\Models\Estado` (tabla `estados`): relación `municipios()`, un estado tiene muchos municipios.
  - `App\Models\Municipio` (tabla `municipios`): relación `estado()`, un municipio pertenece a un estado.
  - En los dos, `activo` se convierte a booleano, y `nombre`, `estado_id` y `activo` se pueden asignar en bloque (`create([...])`).
  - `Municipio` guarda el nombre sin espacios en las orillas: lo recorta al asignarlo, antes de guardarlo. Así el índice único compara el nombre ya recortado.
- **Municipios de ejemplo** en un seeder nuevo de `database/seeders/` (por ejemplo `MunicipiosDeEjemploSeeder`): cinco municipios de Oaxaca, todos activos: Juchitán de Zaragoza, Santo Domingo Tehuantepec, Salina Cruz, Matías Romero Avendaño y Oaxaca de Juárez. Busca a Oaxaca por su nombre.
  - `database/seeders/DatabaseSeeder.php` llama a ese seeder. Así se carga solo cuando alguien lo corre a mano (`php artisan db:seed` o `migrate --seed`), nunca con un `migrate` normal. Las pruebas de navegador sí lo cargan, porque `scripts/e2e.sh` corre `migrate:fresh --seed` cuando existe `DatabaseSeeder.php`.
  - En `composer.json`, `autoload.psr-4` suma `"Database\\Seeders\\": "database/seeders/"` (y `"Database\\Factories\\": "database/factories/"` si se usan factories). Sin eso, `db:seed` no encuentra las clases.
- **Ruta `/municipios`** (`routes/web.php`): deja de ser `Route::inertia(...)` porque ahora entrega datos. Sigue respondiendo `GET /municipios`, sigue llamándose `municipios` y sigue renderizando el componente `Dashboard/Municipios`. Le pasa la prop `municipios`:
  - una lista con **todos** los municipios, activos e inactivos, sin paginar;
  - cada elemento es `{ id, nombre, estado, activo }`: `estado` es el nombre del estado (texto) y `activo` es booleano;
  - ordenada por el nombre del estado y, dentro de cada estado, por el nombre del municipio, de la A a la Z.
- **Página Municipios** (`resources/js/Pages/Dashboard/Municipios.vue`): conserva `DashboardLayout` como layout y `<Head title="Municipios" />`. Recibe la prop `municipios` y:
  - si la lista trae municipios, muestra una tabla HTML (`<table>`, con los encabezados en `<th>`) con tres columnas, en este orden: **Municipio**, **Estado** y **Activo**. Cada fila muestra el nombre del municipio, el nombre de su estado y "Sí" si está activo o "No" si no lo está. Las filas van en el orden en que llegan;
  - si la lista está vacía, en lugar de la tabla muestra el texto "Aún no hay municipios registrados";
  - en el celular la tabla cabe a lo ancho de la pantalla, sin desplazamiento horizontal.
- **Bases de datos**: nada de este encargo corre migraciones, seeders ni pruebas contra la base de desarrollo `binnitaxi`. Las pruebas PHP siguen en `binnitaxi_test` (`phpunit.xml`) y las de navegador en `binnitaxi_e2e` (`scripts/e2e.sh`).
- **Pruebas existentes**: las de `tests/Feature/MunicipiosTest.php` (#9 CA-1, CA-2 y CA-3) y las de `tests/e2e/dashboard.spec.js` siguen pasando sin cambios.
- **Cómo se cubre cada criterio** (nombres de prueba con el estilo `#<número del task> CA-M: …`):
  - Pest, archivo nuevo `tests/Feature/EstadosYMunicipiosTest.php`: CA-1 a CA-8.
  - Pest, casos nuevos en `tests/Feature/MunicipiosTest.php` con `assertInertia`: CA-9 y CA-10.
  - Vitest, archivo nuevo `tests/js/Municipios.test.js`, que monta `Municipios.vue` con la prop `municipios` simulada: CA-11, CA-12 y CA-13.
  - Playwright, casos nuevos en `tests/e2e/dashboard.spec.js`, contra la base de las pruebas de navegador con los municipios de ejemplo: CA-14 (escritorio y celular), CA-15 (solo celular) y CA-16 (escritorio y celular).

## Criterios de aceptación

### CA-1 — La base trae los 32 estados
- Dado una base recién migrada, solo con migraciones y sin correr seeders
- Cuando se consultan los estados
- Entonces hay exactamente 32, y sus nombres son exactamente los de la lista de "Qué debe hacer"

### CA-2 — Solo Oaxaca está activo
- Dado una base recién migrada, solo con migraciones y sin correr seeders
- Cuando se consultan los estados activos
- Entonces el único estado con `activo` en sí es Oaxaca

### CA-3 — El nombre del municipio se guarda sin espacios en las orillas
- Dado el estado Oaxaca
- Cuando se guarda con el modelo `Municipio` un municipio de Oaxaca con nombre `" Juchitán de Zaragoza "`
- Entonces en la base el nombre queda como `"Juchitán de Zaragoza"`

### CA-4 — No se repite un nombre en el mismo estado, sin importar mayúsculas
- Dado que ya existe "Juchitán de Zaragoza" en Oaxaca
- Cuando se intenta guardar "JUCHITÁN DE ZARAGOZA" en Oaxaca
- Entonces el guardado se rechaza con un error de base de datos (`Illuminate\Database\QueryException`) y Oaxaca sigue con un solo municipio

### CA-5 — El mismo nombre sí se permite en otro estado
- Dado que ya existe "Juchitán de Zaragoza" en Oaxaca
- Cuando se guarda "Juchitán de Zaragoza" en Chiapas
- Entonces el guardado se acepta: hay dos municipios con ese nombre, uno en cada estado

### CA-6 — Un municipio nuevo queda activo por defecto
- Dado el estado Oaxaca
- Cuando se guarda un municipio de Oaxaca sin indicar `activo`
- Entonces al leerlo de nuevo desde la base tiene `activo` en sí

### CA-7 — Un municipio sin estado no se guarda
- Dado una base recién migrada, sin municipios
- Cuando se intenta guardar un municipio con nombre pero sin `estado_id`
- Entonces el guardado se rechaza con un error de base de datos (`Illuminate\Database\QueryException`) y no queda ningún municipio

### CA-8 — Un estado con municipios no se puede borrar
- Dado Oaxaca con el municipio "Salina Cruz"
- Cuando se intenta borrar Oaxaca
- Entonces el borrado se rechaza con un error de base de datos (`Illuminate\Database\QueryException`) y Oaxaca y "Salina Cruz" siguen en la base

### CA-9 — `/municipios` entrega todos los municipios, activos e inactivos
- Dado "Salina Cruz" activo y "Juchitán de Zaragoza" inactivo, los dos en Oaxaca
- Cuando se hace `GET /municipios`
- Entonces la página `Dashboard/Municipios` recibe en la prop `municipios` los dos municipios, cada uno con su `nombre`, `estado` igual a "Oaxaca" y `activo` en `true` para Salina Cruz y en `false` para Juchitán de Zaragoza

### CA-10 — `/municipios` entrega los municipios ordenados por estado y nombre
- Dado "Salina Cruz" (Oaxaca), "Tuxtla Gutiérrez" (Chiapas) y "Juchitán de Zaragoza" (Oaxaca), guardados en ese orden
- Cuando se hace `GET /municipios`
- Entonces la prop `municipios` llega en este orden: Tuxtla Gutiérrez, Juchitán de Zaragoza, Salina Cruz

### CA-11 — Con municipios, la página muestra una tabla con las columnas Municipio, Estado y Activo
- Dado que la página Municipios recibe en `municipios` a "Salina Cruz" (Oaxaca, activo) y a "Juchitán de Zaragoza" (Oaxaca, inactivo)
- Cuando se muestra la página
- Entonces hay una tabla cuyos encabezados de columna son, en este orden, "Municipio", "Estado" y "Activo"

### CA-12 — Cada fila muestra el municipio, su estado y "Sí" o "No"
- Dado que la página Municipios recibe en `municipios` a "Salina Cruz" (Oaxaca, activo) y a "Juchitán de Zaragoza" (Oaxaca, inactivo), en ese orden
- Cuando se muestra la página
- Entonces la tabla tiene dos filas de datos, en ese orden: la primera con las celdas "Salina Cruz", "Oaxaca" y "Sí", y la segunda con "Juchitán de Zaragoza", "Oaxaca" y "No"

### CA-13 — Sin municipios, se ve el mensaje en lugar de la tabla
- Dado que la página Municipios recibe `municipios` como lista vacía
- Cuando se muestra la página
- Entonces se ve el texto "Aún no hay municipios registrados" y en la página no hay ninguna tabla

### CA-14 — Con los municipios de ejemplo, la página muestra los cinco en orden
- Dado que la base de las pruebas de navegador tiene cargados solo los municipios de ejemplo (`npm run e2e` corre `migrate:fresh --seed`)
- Cuando entro a `/municipios`
- Entonces la tabla muestra exactamente cinco filas de datos, en este orden: Juchitán de Zaragoza, Matías Romero Avendaño, Oaxaca de Juárez, Salina Cruz y Santo Domingo Tehuantepec, todas con "Oaxaca" en Estado y "Sí" en Activo

### CA-15 — En el celular, la tabla cabe a lo ancho de la pantalla
- Dado que entro a `/municipios` desde un celular, con los municipios de ejemplo cargados
- Cuando se muestra la tabla
- Entonces la tabla entera queda dentro del ancho de la pantalla (su borde derecho no pasa del ancho de la ventana) y la página no tiene desplazamiento horizontal (el `scrollWidth` del documento no es mayor que su ancho visible)

### CA-16 — Abrir Municipios no deja errores en la consola
- Dado que entro directo a `/municipios`, en escritorio o en el celular, con los municipios de ejemplo cargados y vigilando la consola del navegador
- Cuando la tabla termina de mostrarse
- Entonces no hubo ningún mensaje de error en la consola ni ninguna excepción de JavaScript sin atrapar

## Fuera de alcance

- Agregar, editar, desactivar o borrar municipios desde la página (va en el siguiente task).
- Paginación, filtros y búsqueda en la lista.
- Una pantalla para administrar los estados.
- Clave INEGI de estados o municipios.
- Cargar el catálogo oficial completo de municipios.
- Login o protección de `/dashboard` y `/municipios`.
- Cambios al menú lateral (`resources/js/Layouts/DashboardLayout.vue`), a la página Inicio, a `/` y a `/inertia`.
- Cambiar el nombre de la ruta `municipios`, su dirección `/municipios` o el componente `Dashboard/Municipios`.
- Igualar nombres que solo difieren en acentos ("Juchitan" contra "Juchitán").

## Contexto del código

- `routes/web.php`: hoy `/municipios` es `Route::inertia('/municipios', 'Dashboard/Municipios')->name('municipios')`, sin datos. `/inertia` ya usa `Inertia::render(...)` con props dentro de un closure: ese es el estilo para entregar `municipios` (closure o controlador; no existe `app/Http/Controllers`). El orden por nombre del estado necesita unir con `estados` (`join` u `orderBy` sobre una subconsulta); ordenar por `estado_id` no es lo mismo.
- `resources/js/Pages/Dashboard/Municipios.vue`: cascarón con `import { Head } from '@inertiajs/vue3'`, `defineOptions({ layout: DashboardLayout })` y solo `<Head title="Municipios" />`. Aquí van `defineProps`, la tabla y el mensaje de lista vacía. El `<h1>` "Municipios" ya lo pone la barra superior del layout; la página no necesita otro.
- `resources/js/Layouts/DashboardLayout.vue`: el contenido de la página va en `<main class="flex-1 p-4 md:p-8">`, que en el celular deja 16 px de margen a cada lado (Pixel 7: 412 px de ancho). En el celular el menú está fuera de la pantalla con `-translate-x-full`. No se modifica.
- `app/`: hoy solo tiene `Http/Middleware/HandleInertiaRequests.php` (sin props compartidas). `app/Models/` no existe; ahí van `Estado.php` y `Municipio.php`. Conviene fijar los nombres de tabla (`estados`, `municipios`) con `protected $table`, para no depender del pluralizador en inglés.
- `database/`: no existe. Laravel busca las migraciones en `database/migrations/` y `db:seed` usa por defecto `Database\Seeders\DatabaseSeeder`. No hay carpeta `config/`: la conexión sale de las variables `DB_*` con la configuración por defecto del framework.
- Índice sin mayúsculas: el constructor de esquemas no arma índices únicos sobre expresiones; se crea con `DB::statement('CREATE UNIQUE INDEX … ON municipios (estado_id, lower(nombre))')` en la migración. `lower()` de PostgreSQL convierte bien "Á" en "á" porque la imagen `postgres:17.4-bookworm` inicia las bases con locale `en_US.utf8`. Al violar el índice, Laravel lanza `Illuminate\Database\UniqueConstraintViolationException`, que hereda de `QueryException`.
- `composer.json`: `autoload.psr-4` solo tiene `App\\` y `Tests\\`; hay que sumar `Database\\Seeders\\` y correr `composer dump-autoload` en el contenedor. Cambiar `autoload` no cambia `composer.lock`. No trae `fakerphp/faker` (tampoco está en `vendor/`): si se usan factories, con valores fijos. `Factory::withFaker()` de Laravel 12 no falla si falta faker.
- Seeder de ejemplo: con `firstOrCreate` se puede correr dos veces sin chocar con el índice único.
- `tests/Pest.php`: las pruebas de `Feature` usan `RefreshDatabase`, que corre `migrate:fresh` sin seeders una vez y envuelve cada prueba en una transacción. Por eso, en las pruebas PHP, los 32 estados existen y no hay municipios.
  - En PostgreSQL, un error dentro de esa transacción la deja abortada y las consultas siguientes de la prueba fallan. Para CA-4, CA-7 y CA-8, la operación que debe fallar va dentro de `DB::transaction(fn () => …)`: así usa un savepoint, se revierte solo ese paso y luego se pueden contar los registros.
- `tests/Feature/MunicipiosTest.php`: `beforeEach` con `$this->withoutVite()`, pruebas `#9 CA-1..3` (200, componente `Dashboard/Municipios`, `route('municipios', absolute: false)`). Con `Inertia\Testing\AssertableInertia` se revisan las props: `->has('municipios', 2)->where('municipios.0.nombre', '…')`. `testing.ensure_pages_exist` está en `true` (`vendor/inertiajs/inertia-laravel/config/inertia.php`).
- `phpunit.xml`: fuerza `DB_DATABASE=binnitaxi_test` con `force="true"`. `tests/Feature/DatabaseTest.php` lo comprueba.
- `tests/js/DashboardLayout.test.js` y `tests/js/setup.js` (Vitest + Testing Library, `npm test`): ejemplo de cómo simular `@inertiajs/vue3` con `vi.mock`. Para `Municipios.vue`, el mock tiene que dar `Head` (un componente que no dibuja nada) y también `Link` y `usePage`, porque el archivo importa `DashboardLayout`. Al montar la página directo, el layout de `defineOptions` no se dibuja. Con `getByRole('table')`, `getAllByRole('columnheader')`, `getAllByRole('row')` y `queryByRole('table')` se revisan CA-11 a CA-13.
- `tests/e2e/dashboard.spec.js` (Playwright): tiene `vigilarErrores(page)` (errores de `console` y `pageerror`) para CA-16. Las pruebas de solo celular usan `test.skip(!isMobile, 'solo celular')`. `playwright.config.js` corre cada prueba en `escritorio` (Desktop Chrome) y `movil` (Pixel 7), en paralelo con 2 workers: las pruebas nuevas solo leen datos.
- `scripts/e2e.sh`: crea `binnitaxi_e2e` si falta, levanta la app con `DB_DATABASE=binnitaxi_e2e` y, si existe `database/migrations`, corre `php artisan migrate:fresh --force`, con `--seed` si existe `database/seeders/DatabaseSeeder.php`. Con este encargo, esa base queda con los 32 estados y los cinco municipios de ejemplo en cada corrida.
- `.nexa.yml`: `lint` es `vendor/bin/pint --test` (preset de Laravel, sin `pint.json`), así que las migraciones, modelos y seeders nuevos tienen que pasar Pint. `test` corre `php artisan test` y luego `npm test`; `e2e` es `npm run e2e`.

## Supuestos

- `DatabaseSeeder` llama al seeder de ejemplo. Así `php artisan db:seed` lo carga a mano y las pruebas de navegador tienen datos; un `migrate` normal no lo carga.
- Como todavía no hay formulario, "se rechaza" significa que la base lanza un error al guardar o borrar. No hay mensaje para la persona.
- El recorte de espacios lo hace el modelo `Municipio`: un `insert` directo con `DB::table` no recorta.
- No se agrega `fakerphp/faker`.

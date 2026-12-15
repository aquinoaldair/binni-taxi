# Resumen de la entrevista: Sección Municipios en el menú del dashboard

## Idea original

> Agrega al menu un apartado que se llama Municipios, y que el darle click se visualice unicamente un cascaro con un titulo que diga MUnicipios pero que use el mismo template del dashboard

## Problema

Más adelante BinniTaxi tendrá un catálogo de municipios. Hoy el menú del dashboard solo tiene "Inicio". Hace falta preparar el lugar donde vivirá ese catálogo: un enlace en el menú y una página vacía que use el mismo layout del dashboard.

## Qué debe hacer

- **Enlace nuevo en el menú lateral** (`DashboardLayout.vue`): "Municipios", debajo de "Inicio", que lleva a `/municipios`.
- **Ruta** `GET /municipios` en `routes/web.php`, con el nombre `municipios`, que renderiza con Inertia el componente `Dashboard/Municipios`. Sigue el mismo estilo que `/dashboard`.
- **Página nueva** `resources/js/Pages/Dashboard/Municipios.vue`: un cascarón vacío como `Inicio.vue`. Usa `DashboardLayout` como layout persistente y define su título con `<Head title="Municipios" />`.
- **Título**: solo en la barra superior del layout, que dice "Municipios" (igual que Inicio). No lleva encabezado aparte dentro del contenido. La pestaña del navegador dice "Municipios - BinniTaxi".
- **Enlace activo**: en `/municipios`, "Municipios" se marca como activo y "Inicio" deja de estarlo.
- **`aria-current="page"`**: el enlace activo del menú lleva este atributo y los demás no. Aplica a todos los enlaces del menú, también a "Inicio". Así una prueba puede saber cuál está activo sin revisar colores ni clases.
- El nombre se escribe "Municipios", con mayúscula solo en la M (la idea original decía "MUnicipios" por error de dedo).

## Cómo sabremos que funciona

**Pruebas de Laravel** (nuevo `tests/Feature/MunicipiosTest.php`, con `$this->withoutVite()` como las demás):
- `GET /municipios` responde 200.
- `GET /municipios` muestra la página de Inertia `Dashboard/Municipios`.
- `route('municipios', absolute: false)` devuelve `/municipios`.

**Pruebas del front** (`tests/js/DashboardLayout.test.js`):
- Con la URL `/municipios`, el encabezado de la barra superior dice "Municipios".
- Con la URL `/municipios`, el enlace "Municipios" tiene `aria-current="page"` y el de "Inicio" no.
- Con la URL `/dashboard`, el enlace "Inicio" tiene `aria-current="page"` y el de "Municipios" no.

**Pruebas de navegador** (`tests/e2e/dashboard.spec.js`):
- En escritorio, desde `/dashboard`, al dar clic en "Municipios":
  - la URL queda en `/municipios`;
  - el encabezado de la barra superior dice "Municipios";
  - la pestaña dice "Municipios - BinniTaxi";
  - el enlace "Municipios" tiene `aria-current="page"` y el de "Inicio" no;
  - no hay errores en la consola.
- En el celular, en `/dashboard`, se abre el menú con el botón "Abrir o cerrar el menú" y se toca "Municipios":
  - la URL queda en `/municipios`;
  - el encabezado de la barra superior dice "Municipios";
  - el menú se cierra solo (el botón queda con `aria-expanded="false"`).

**Revisión manual:** ninguna.

## Fuera de alcance

- Datos de municipios: tabla en la base, migración, modelo, listado, alta, edición o borrado.
- Contenido dentro de la página Municipios, incluido un encabezado aparte del de la barra superior.
- Login o protección de `/dashboard` y `/municipios`.
- Íconos en el menú.
- Cambios a `/`, a `/inertia` y a la página Inicio. Lo único que cambia de Inicio es que su enlace también lleva `aria-current` cuando está activo.

## Archivos relevantes

- `routes/web.php`: aquí se agrega la ruta `/municipios`. Hoy tiene `Route::inertia('/dashboard', 'Dashboard/Inicio')->name('dashboard')`.
- `resources/js/Layouts/DashboardLayout.vue`: el menú (arreglo `enlaces`), la marca del enlace activo (`esActivo`) y el título de la barra superior (`titulo`, que sale del enlace activo). Aquí se agrega el enlace y `aria-current`.
- `resources/js/Pages/Dashboard/Inicio.vue`: el modelo que sigue la página nueva. No se modifica.
- `resources/js/Pages/Dashboard/Municipios.vue`: la página nueva, que se crea.
- `tests/Feature/DashboardTest.php`: ejemplo del estilo de las pruebas de Laravel para la página nueva. No se modifica.
- `tests/Feature/MunicipiosTest.php`: la prueba nueva de Laravel, que se crea.
- `tests/js/DashboardLayout.test.js`: pruebas del layout, donde van los casos nuevos del front. Ya simula Inertia con una URL que se cambia a mano.
- `tests/e2e/dashboard.spec.js`: pruebas de navegador del dashboard, donde van los casos nuevos (escritorio y celular). Ya tiene la función `vigilarErrores`.

## Decisiones tomadas

- La dirección es `/municipios` y no `/dashboard/municipios`. Lo decidió la persona; también era mi recomendación.
- El título va solo en la barra superior, igual que Inicio, sin encabezado en el contenido. Lo decidió la persona; también era mi recomendación.
- El enlace activo se marca con `aria-current="page"` en todos los enlaces del menú. Fue mi recomendación y la persona la aceptó.
- La sección es el lugar del futuro catálogo de municipios. Lo dijo la persona.
- Recomendaciones mías que la persona aceptó al aprobar el resumen:
  - "Municipios" va debajo de "Inicio" en el menú;
  - la ruta se llama `municipios`;
  - la página es `Dashboard/Municipios`;
  - la prueba de Laravel va en un archivo nuevo, `tests/Feature/MunicipiosTest.php`.

## Dudas abiertas

Ninguna.

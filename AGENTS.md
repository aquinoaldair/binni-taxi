## Code Review Rules

- Señala los cambios que puedan ejecutar pruebas destructivas o migraciones de prueba contra la base de desarrollo `binnitaxi`. Las pruebas PHP usan `binnitaxi_test` y las de navegador usan `binnitaxi_e2e`; conserva ese aislamiento.
- Señala las incompatibilidades entre las rutas de Laravel, los nombres de páginas de Inertia y los componentes Vue que impidan abrir una página existente. Cuando se renombre una página o ruta, actualiza también sus referencias y las pruebas de comportamiento correspondientes.

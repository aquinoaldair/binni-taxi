// Pruebas de navegador (e2e) de BinniTaxi con Playwright.
// No las corras con `npx playwright test` directo: usa `npm run e2e`, que levanta la app
// con el código de esta carpeta, su propia base de datos y el navegador, todo en Docker.
import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
    testDir: 'tests/e2e',
    fullyParallel: true,
    forbidOnly: true,
    retries: 0,
    workers: 2,
    reporter: [['list'], ['html', { open: 'never' }]],
    use: {
        baseURL: process.env.E2E_BASE_URL,
        // Si una prueba falla, guarda captura y traza para ver qué pasó (npx playwright show-trace).
        screenshot: 'only-on-failure',
        trace: 'retain-on-failure',
    },
    projects: [
        { name: 'escritorio', use: { ...devices['Desktop Chrome'] } },
        { name: 'movil', use: { ...devices['Pixel 7'] } },
    ],
});

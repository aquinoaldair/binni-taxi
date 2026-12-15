// Pruebas de la lógica del front (Vitest + Testing Library): funciones, composables y componentes
// de Vue, sin servidor ni navegador. Van en tests/js/ y se corren con `npm test`.
// Config aparte de vite.config.js a propósito: el plugin de Laravel no hace falta aquí, y al
// arrancar escribiría public/hot como si fuera el servidor de desarrollo.
import { defineConfig } from 'vitest/config';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [vue()],
    test: {
        environment: 'jsdom',
        include: ['tests/js/**/*.test.js'],
        setupFiles: ['tests/js/setup.js'],
    },
});

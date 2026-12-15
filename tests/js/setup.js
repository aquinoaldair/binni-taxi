// Se carga antes de cada archivo de pruebas del front.
import '@testing-library/jest-dom/vitest'; // expect(...).toBeVisible(), toHaveAttribute(), etc.
import { cleanup } from '@testing-library/vue';
import { afterEach } from 'vitest';

// Desmonta lo que dejó cada prueba, para que la siguiente empiece limpia.
afterEach(() => cleanup());

// El dashboard: lo que ve y puede hacer quien entra a /dashboard.
import { test, expect } from '@playwright/test';

// Errores de JavaScript en la página (consola o excepciones sin atrapar).
function vigilarErrores(page) {
    const errores = [];
    page.on('console', (m) => m.type() === 'error' && errores.push(m.text()));
    page.on('pageerror', (e) => errores.push(e.message));
    return errores;
}

test('el dashboard abre en Inicio, con la marca y el menú, sin errores', async ({ page }) => {
    const errores = vigilarErrores(page);
    await page.goto('/dashboard');

    await expect(page).toHaveTitle('Inicio - BinniTaxi');
    await expect(page.getByText('BinniTaxi', { exact: true })).toBeVisible();
    await expect(page.getByRole('heading', { level: 1, name: 'Inicio' })).toBeVisible();
    expect(errores).toEqual([]);
});

test('en escritorio el menú está siempre a la vista', async ({ page, isMobile }) => {
    test.skip(isMobile, 'solo escritorio');
    await page.goto('/dashboard');

    await expect(page.getByRole('link', { name: 'Inicio' })).toBeInViewport();
    await expect(page.getByRole('button', { name: 'Abrir o cerrar el menú' })).toBeHidden();
});

test('en el celular el menú se abre con el botón y se cierra tocando afuera', async ({ page, isMobile }) => {
    test.skip(!isMobile, 'solo celular');
    await page.goto('/dashboard');
    const boton = page.getByRole('button', { name: 'Abrir o cerrar el menú' });
    const inicio = page.getByRole('link', { name: 'Inicio' });

    await expect(inicio).not.toBeInViewport();

    await boton.click();
    await expect(boton).toHaveAttribute('aria-expanded', 'true');
    await expect(inicio).toBeInViewport();

    // Tocar el fondo oscuro, a la derecha del menú, lo cierra.
    await page.mouse.click(350, 400);
    await expect(boton).toHaveAttribute('aria-expanded', 'false');
    await expect(inicio).not.toBeInViewport();
});

test('#9 CA-4, CA-5, CA-6, CA-7, CA-9: en escritorio el menú lleva a Municipios', async ({ page, isMobile }) => {
    test.skip(isMobile, 'solo escritorio');
    const errores = vigilarErrores(page);
    await page.goto('/dashboard');

    await page.getByRole('link', { name: 'Municipios' }).click();

    await expect(page).toHaveURL(/\/municipios$/);
    await expect(page.getByRole('heading', { level: 1 })).toHaveText('Municipios');
    await expect(page).toHaveTitle('Municipios - BinniTaxi');
    await expect(page.getByRole('link', { name: 'Municipios' })).toHaveAttribute('aria-current', 'page');
    await expect(page.getByRole('link', { name: 'Inicio' })).not.toHaveAttribute('aria-current');
    expect(errores).toEqual([]);
});

test('#9 CA-5, CA-10, CA-11: en el celular el menú lleva a Municipios y se cierra solo', async ({ page, isMobile }) => {
    test.skip(!isMobile, 'solo celular');
    await page.goto('/dashboard');
    const boton = page.getByRole('button', { name: 'Abrir o cerrar el menú' });

    await boton.click();
    await expect(boton).toHaveAttribute('aria-expanded', 'true');
    await page.getByRole('link', { name: 'Municipios' }).click();

    await expect(page).toHaveURL(/\/municipios$/);
    await expect(page.getByRole('heading', { level: 1 })).toHaveText('Municipios');
    await expect(boton).toHaveAttribute('aria-expanded', 'false');
});

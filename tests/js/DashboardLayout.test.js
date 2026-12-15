// La lógica del layout del dashboard: el título de la barra y el menú del celular.
import { defineComponent, h, nextTick } from 'vue';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { render, screen } from '@testing-library/vue';
import userEvent from '@testing-library/user-event';
import DashboardLayout from '../../resources/js/Layouts/DashboardLayout.vue';

// Inertia necesita un servidor detrás; aquí se reemplaza por una página falsa cuya URL
// cambiamos a mano, y un Link que es un <a> simple.
const page = vi.hoisted(() => ({ url: '/dashboard' }));
vi.mock('@inertiajs/vue3', async () => {
    const { reactive } = await import('vue');
    const reactivePage = reactive(page);
    return {
        usePage: () => reactivePage,
        Link: defineComponent({
            props: ['href'],
            setup: (props, { slots }) => () => h('a', { href: props.href }, slots.default?.()),
        }),
        __page: reactivePage,
    };
});
const inertia = await import('@inertiajs/vue3');

function mostrar(url = '/dashboard') {
    inertia.__page.url = url;
    return render(DashboardLayout, { slots: { default: 'contenido' } });
}

describe('DashboardLayout', () => {
    beforeEach(() => {
        inertia.__page.url = '/dashboard';
    });

    it('la barra superior muestra el nombre de la página actual', () => {
        mostrar('/dashboard');
        expect(screen.getByRole('heading', { level: 1 })).toHaveTextContent('Inicio');
    });

    it('reconoce la página aunque la URL traiga parámetros', () => {
        mostrar('/dashboard?pagina=2');
        expect(screen.getByRole('heading', { level: 1 })).toHaveTextContent('Inicio');
    });

    it('#9 CA-5: con la URL /municipios la barra superior dice Municipios', () => {
        mostrar('/municipios');
        expect(screen.getByRole('heading', { level: 1 })).toHaveTextContent('Municipios');
    });

    it('#9 CA-7: en /municipios el único enlace activo es Municipios', () => {
        mostrar('/municipios');
        expect(screen.getByRole('link', { name: 'Municipios' })).toHaveAttribute('aria-current', 'page');
        expect(screen.getByRole('link', { name: 'Inicio' })).not.toHaveAttribute('aria-current');
    });

    it('#9 CA-8: en /dashboard el único enlace activo es Inicio', () => {
        mostrar('/dashboard');
        expect(screen.getByRole('link', { name: 'Inicio' })).toHaveAttribute('aria-current', 'page');
        expect(screen.getByRole('link', { name: 'Municipios' })).not.toHaveAttribute('aria-current');
    });

    it('muestra el contenido de la página dentro del layout', () => {
        mostrar();
        expect(screen.getByRole('main')).toHaveTextContent('contenido');
    });

    it('el botón del menú lo abre y lo vuelve a cerrar', async () => {
        mostrar();
        const boton = screen.getByRole('button', { name: 'Abrir o cerrar el menú' });

        expect(boton).toHaveAttribute('aria-expanded', 'false');
        await userEvent.click(boton);
        expect(boton).toHaveAttribute('aria-expanded', 'true');
        await userEvent.click(boton);
        expect(boton).toHaveAttribute('aria-expanded', 'false');
    });

    it('al cambiar de página, el menú abierto se cierra solo', async () => {
        mostrar();
        const boton = screen.getByRole('button', { name: 'Abrir o cerrar el menú' });
        await userEvent.click(boton);

        inertia.__page.url = '/conductores';
        await nextTick();

        expect(boton).toHaveAttribute('aria-expanded', 'false');
    });
});

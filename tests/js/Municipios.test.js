// La página Municipios: la tabla con la lista y el mensaje cuando no hay ninguno.
import { defineComponent, h } from 'vue';
import { describe, expect, it, vi } from 'vitest';
import { render, screen, within } from '@testing-library/vue';
import Municipios from '../../resources/js/Pages/Dashboard/Municipios.vue';

// Inertia necesita un servidor detrás; aquí Head no dibuja nada y Link es un <a> simple.
// usePage hace falta porque la página importa DashboardLayout.
vi.mock('@inertiajs/vue3', () => ({
    Head: defineComponent({ render: () => null }),
    Link: defineComponent({
        props: ['href'],
        setup: (props, { slots }) => () => h('a', { href: props.href }, slots.default?.()),
    }),
    usePage: () => ({ url: '/municipios' }),
}));

const ejemplo = [
    { id: 1, nombre: 'Salina Cruz', estado: 'Oaxaca', activo: true },
    { id: 2, nombre: 'Juchitán de Zaragoza', estado: 'Oaxaca', activo: false },
];

const mostrar = (municipios) => render(Municipios, { props: { municipios } });

describe('Municipios', () => {
    it('#13 CA-11: con municipios muestra una tabla con las columnas Municipio, Estado y Activo', () => {
        mostrar(ejemplo);

        const tabla = screen.getByRole('table');
        const encabezados = within(tabla).getAllByRole('columnheader').map((th) => th.textContent.trim());
        expect(encabezados).toEqual(['Municipio', 'Estado', 'Activo']);
    });

    it('#13 CA-12: cada fila muestra el municipio, su estado y Sí o No, en el orden recibido', () => {
        mostrar(ejemplo);

        const [, ...filas] = within(screen.getByRole('table')).getAllByRole('row');
        const celdas = filas.map((fila) =>
            within(fila).getAllByRole('cell').map((td) => td.textContent.trim()),
        );
        expect(celdas).toEqual([
            ['Salina Cruz', 'Oaxaca', 'Sí'],
            ['Juchitán de Zaragoza', 'Oaxaca', 'No'],
        ]);
    });

    it('#13 CA-13: sin municipios se ve el mensaje y no hay tabla', () => {
        mostrar([]);

        expect(screen.getByText('Aún no hay municipios registrados')).toBeInTheDocument();
        expect(screen.queryByRole('table')).not.toBeInTheDocument();
    });
});

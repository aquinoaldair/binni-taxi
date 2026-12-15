<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const enlaces = [
    { nombre: 'Inicio', href: '/dashboard' },
    { nombre: 'Municipios', href: '/municipios' },
];

const page = usePage();
const menuAbierto = ref(false);

const rutaActual = computed(() => page.url.split('?')[0]);

const esActivo = (href) => rutaActual.value === href;

const titulo = computed(() => enlaces.find((enlace) => esActivo(enlace.href))?.nombre ?? '');

watch(rutaActual, () => {
    menuAbierto.value = false;
});
</script>

<template>
    <div class="min-h-screen bg-gray-100 text-gray-900">
        <div
            v-if="menuAbierto"
            class="fixed inset-0 z-30 bg-black/40 md:hidden"
            @click="menuAbierto = false"
        ></div>

        <aside
            :class="menuAbierto ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-zinc-900 shadow-xl transition-transform duration-300 ease-in-out md:translate-x-0 md:shadow-none"
        >
            <div class="flex h-16 items-center px-6">
                <span class="text-2xl font-extrabold tracking-tight text-yellow-400">BinniTaxi</span>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-4">
                <Link
                    v-for="enlace in enlaces"
                    :key="enlace.href"
                    :href="enlace.href"
                    :aria-current="esActivo(enlace.href) ? 'page' : undefined"
                    :class="esActivo(enlace.href)
                        ? 'bg-yellow-400/10 text-yellow-400'
                        : 'text-zinc-300 hover:bg-zinc-800 hover:text-white'"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-200"
                >
                    <span
                        :class="esActivo(enlace.href) ? 'bg-yellow-400' : 'bg-zinc-600'"
                        class="h-2 w-2 rounded-full transition-colors duration-200"
                    ></span>
                    {{ enlace.nombre }}
                </Link>
            </nav>
        </aside>

        <div class="flex min-h-screen flex-col md:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-gray-200 bg-white px-4 shadow-sm md:px-8">
                <button
                    type="button"
                    class="rounded-lg p-2 text-gray-600 transition-colors duration-200 hover:bg-gray-100 hover:text-gray-900 md:hidden"
                    :aria-expanded="menuAbierto"
                    aria-label="Abrir o cerrar el menú"
                    @click="menuAbierto = !menuAbierto"
                >
                    <svg
                        class="h-6 w-6"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        aria-hidden="true"
                    >
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <h1 class="text-lg font-semibold text-gray-800">{{ titulo }}</h1>
            </header>

            <main class="flex-1 p-4 md:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '../../Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

defineProps({
    municipios: { type: Array, required: true },
});
</script>

<template>
    <Head title="Municipios" />

    <div v-if="municipios.length" class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full table-fixed text-left text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500">
                <tr>
                    <th scope="col" class="w-[45%] px-3 py-3 md:px-6">Municipio</th>
                    <th scope="col" class="w-[35%] px-3 py-3 md:px-6">Estado</th>
                    <th scope="col" class="w-[20%] px-3 py-3 md:px-6">Activo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr v-for="municipio in municipios" :key="municipio.id">
                    <td class="break-words px-3 py-3 font-medium text-gray-900 md:px-6">{{ municipio.nombre }}</td>
                    <td class="break-words px-3 py-3 text-gray-700 md:px-6">{{ municipio.estado }}</td>
                    <td class="px-3 py-3 md:px-6">
                        <span
                            :class="municipio.activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'"
                            class="inline-block rounded-full px-2 py-0.5 text-xs font-medium"
                        >{{ municipio.activo ? 'Sí' : 'No' }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <p v-else class="rounded-lg border border-dashed border-gray-300 bg-white p-6 text-center text-gray-600">
        Aún no hay municipios registrados
    </p>
</template>

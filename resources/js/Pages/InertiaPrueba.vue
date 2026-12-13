<script setup>
defineProps({
    mensaje: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <h1>Prueba de Inertia</h1>
    <p>{{ mensaje }}</p>
</template>

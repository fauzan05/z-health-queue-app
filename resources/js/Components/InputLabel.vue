<script setup>
defineProps({
    value: {
        type: String,
    },
    customClass: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <label :class="['block text-sm font-medium', customClass || 'text-gray-700']">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>

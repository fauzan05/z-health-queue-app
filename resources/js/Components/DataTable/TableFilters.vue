<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({}),
    },
    searchPlaceholder: {
        type: String,
        default: 'Cari...',
    },
    filters: {
        type: Array,
        default: () => [],
    },
    perPageOptions: {
        type: Array,
        default: () => [5, 10, 25, 50, 100],
    },
});

const emit = defineEmits(['update:modelValue', 'apply']);

const localFilters = ref({ ...props.modelValue });

let searchTimeout = null;
watch(() => localFilters.value.search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        emitUpdate();
    }, 500);
});

watch(() => [
    localFilters.value.perPage,
    ...props.filters.map(f => localFilters.value[f.key])
], () => {
    emitUpdate();
}, { deep: true });

const emitUpdate = () => {
    emit('update:modelValue', localFilters.value);
    emit('apply', localFilters.value);
};

const reset = () => {
    localFilters.value = {
        search: '',
        perPage: 10,
        ...props.filters.reduce((acc, filter) => {
            acc[filter.key] = '';
            return acc;
        }, {})
    };
    emitUpdate();
};

defineExpose({ reset });
</script>

<template>
    <div class="bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Search -->
            <div :class="filters.length > 2 ? 'lg:col-span-2' : ''">
                <label class="block text-sm font-medium text-white mb-2">
                    <slot name="search-label">Pencarian</slot>
                </label>
                <input
                    v-model="localFilters.search"
                    type="text"
                    :placeholder="searchPlaceholder"
                    class="w-full rounded-lg bg-white/10 border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-blue-400"
                />
            </div>

            <!-- Dynamic Filters -->
            <div v-for="filter in filters" :key="filter.key">
                <label class="block text-sm font-medium text-white mb-2">
                    {{ filter.label }}
                </label>
                <select
                    v-model="localFilters[filter.key]"
                    class="w-full rounded-lg bg-white/10 border-white/20 text-white focus:border-blue-400 focus:ring-blue-400"
                >
                    <option value="" class="bg-gray-800">{{ filter.allLabel || 'Semua' }}</option>
                    <option 
                        v-for="option in filter.options" 
                        :key="option.value" 
                        :value="option.value"
                        class="bg-gray-800"
                    >
                        {{ option.label }}
                    </option>
                </select>
            </div>

            <!-- Per Page -->
            <div>
                <label class="block text-sm font-medium text-white mb-2">Per Halaman</label>
                <select
                    v-model="localFilters.perPage"
                    class="w-full rounded-lg bg-white/10 border-white/20 text-white focus:border-blue-400 focus:ring-blue-400"
                >
                    <option 
                        v-for="option in perPageOptions" 
                        :key="option" 
                        :value="option"
                        class="bg-gray-800"
                    >
                        {{ option }}
                    </option>
                </select>
            </div>
        </div>

        <!-- Reset Button -->
        <div class="mt-4 flex justify-end">
            <button
                @click="reset"
                class="px-4 py-2 text-sm text-white/70 hover:text-white transition"
            >
                <slot name="reset-text">Reset Filter</slot>
            </button>
        </div>
    </div>
</template>

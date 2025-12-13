<script setup>
import { ref } from 'vue';

const props = defineProps({
    columns: {
        type: Array,
        required: true,
    },
    data: {
        type: Array,
        required: true,
    },
    sortField: {
        type: String,
        default: null,
    },
    sortDirection: {
        type: String,
        default: 'asc',
    },
    from: {
        type: Number,
        default: 1,
    },
    emptyMessage: {
        type: String,
        default: 'Tidak ada data',
    },
});

const emit = defineEmits(['sort']);

const handleSort = (column) => {
    if (column.sortable !== false) {
        emit('sort', column.key);
    }
};
</script>

<template>
    <div class="bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-white/10">
                    <tr>
                        <th 
                            v-for="column in columns" 
                            :key="column.key"
                            @click="column.sortable !== false ? handleSort(column) : null"
                            :class="[
                                'px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider',
                                column.sortable !== false ? 'cursor-pointer hover:bg-white/10 transition' : ''
                            ]"
                        >
                            <div class="flex items-center space-x-1">
                                <span>{{ column.label }}</span>
                                <svg 
                                    v-if="sortField === column.key && column.sortable !== false" 
                                    class="w-4 h-4" 
                                    fill="currentColor" 
                                    viewBox="0 0 20 20"
                                >
                                    <path 
                                        v-if="sortDirection === 'asc'" 
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    />
                                    <path 
                                        v-else 
                                        d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"
                                    />
                                </svg>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    <tr v-if="data.length === 0">
                        <td :colspan="columns.length" class="px-6 py-8 text-center text-white/70">
                            {{ emptyMessage }}
                        </td>
                    </tr>
                    <tr 
                        v-for="(item, index) in data" 
                        :key="item.id || index" 
                        class="hover:bg-white/5 transition"
                    >
                        <td 
                            v-for="column in columns" 
                            :key="column.key"
                            class="px-6 py-4 whitespace-nowrap"
                        >
                            <slot :name="`cell-${column.key}`" :item="item" :index="index" :from="from">
                                <span class="text-white">{{ item[column.key] || '-' }}</span>
                            </slot>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

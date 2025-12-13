<script setup>
import { router } from '@inertiajs/vue3';

const props = defineProps({
    pagination: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div v-if="pagination.data && pagination.data.length > 0" class="px-6 py-4 border-t border-white/10">
        <div class="flex flex-col sm:flex-row items-center justify-between space-y-3 sm:space-y-0">
            <!-- Info -->
            <div class="text-sm text-white/70">
                Menampilkan 
                <span class="font-medium text-white">{{ pagination.from }}</span> 
                sampai 
                <span class="font-medium text-white">{{ pagination.to }}</span> 
                dari 
                <span class="font-medium text-white">{{ pagination.total }}</span> 
                &nbsp;<slot name="label">data</slot>
            </div>

            <!-- Pagination Links -->
            <div class="flex items-center space-x-2">
                <!-- Previous -->
                <button
                    @click="router.get(pagination.prev_page_url)"
                    :disabled="!pagination.prev_page_url"
                    class="px-3 py-2 text-sm rounded-lg bg-white/10 text-white hover:bg-white/20 disabled:opacity-50 disabled:cursor-not-allowed transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Page Numbers -->
                <template v-for="(link, index) in pagination.links" :key="index">
                    <button
                        v-if="link.label !== 'pagination.previous' && link.label !== 'pagination.next' && link.url"
                        @click="router.get(link.url)"
                        :class="[
                            'px-4 py-2 text-sm rounded-lg transition',
                            link.active 
                                ? 'bg-blue-500 text-white font-semibold' 
                                : 'bg-white/10 text-white hover:bg-white/20'
                        ]"
                        v-html="link.label"
                    />
                </template>

                <!-- Next -->
                <button
                    @click="router.get(pagination.next_page_url)"
                    :disabled="!pagination.next_page_url"
                    class="px-3 py-2 text-sm rounded-lg bg-white/10 text-white hover:bg-white/20 disabled:opacity-50 disabled:cursor-not-allowed transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

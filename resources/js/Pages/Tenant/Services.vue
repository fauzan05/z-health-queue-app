<script setup>
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    tenant: Object,
    services: Array,
});

const selectedService = ref(null);

const selectService = (service) => {
    selectedService.value = service;
    // TODO: Call API to generate ticket
    console.log('Selected service:', service);
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-emerald-500 to-emerald-600">
        <Head :title="`Pilih Layanan - ${tenant.name}`" />

        <!-- Header -->
        <header class="bg-white/10 backdrop-blur-sm border-b border-white/20 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl font-bold text-white mb-2">{{ tenant.name }}</h1>
                <p class="text-xl text-emerald-100">Silakan Pilih Layanan</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Service Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <button
                    v-for="service in services"
                    :key="service.id_service"
                    @click="selectService(service)"
                    class="group bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20 hover:border-white/60 hover:bg-white/20 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl"
                >
                    <div class="text-center">
                        <!-- Service Icon -->
                        <div class="mb-6 flex justify-center">
                            <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl p-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Service Letter Code -->
                        <div class="mb-3">
                            <span class="inline-block bg-white/20 text-white font-bold text-2xl px-4 py-2 rounded-lg">
                                {{ service.letter_code }}
                            </span>
                        </div>
                        
                        <!-- Service Name -->
                        <h3 class="text-2xl font-bold text-white mb-2">{{ service.name }}</h3>
                        
                        <!-- Flow Type Badge -->
                        <span 
                            v-if="service.flow_type === 'via_registration'" 
                            class="inline-block bg-yellow-500/30 text-yellow-100 text-xs font-semibold px-3 py-1 rounded-full"
                        >
                            Via Pendaftaran
                        </span>
                    </div>
                </button>
            </div>

            <!-- Empty State -->
            <div v-if="!services || services.length === 0" class="text-center py-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-12 border border-white/20 max-w-md mx-auto">
                    <svg class="w-24 h-24 text-white/50 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="text-2xl font-bold text-white mb-2">Tidak Ada Layanan</h3>
                    <p class="text-emerald-100">Silakan hubungi administrator untuk menambahkan layanan.</p>
                </div>
            </div>

            <!-- Instructions -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 max-w-3xl mx-auto">
                <h3 class="text-white font-semibold text-lg mb-3">Petunjuk:</h3>
                <ul class="text-emerald-100 space-y-2">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Pilih layanan yang ingin Anda tuju dengan menekan tombol layanan</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Anda akan mendapatkan nomor antrian sesuai dengan layanan yang dipilih</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Perhatikan layar monitor untuk melihat nomor antrian yang sedang dipanggil</span>
                    </li>
                </ul>
            </div>
        </main>
    </div>
</template>

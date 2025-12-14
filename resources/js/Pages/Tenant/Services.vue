<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    tenant: Object,
    services: Array,
});

const selectedService = ref(null);
const showModal = ref(false);
const customerName = ref('');
const customerPhone = ref('');
const isGenerating = ref(false);

const selectService = (service) => {
    selectedService.value = service;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedService.value = null;
    customerName.value = '';
    customerPhone.value = '';
};

const generateTicket = () => {
    if (isGenerating.value) return;
    
    isGenerating.value = true;
    
    // Use Inertia to post - server will redirect to download
    router.post(
        route('tenant.kiosk.generate-ticket', { tenant: route().params.tenant }),
        {
            id_service: selectedService.value.id_service,
            customer_name: customerName.value || null,
            customer_phone: customerPhone.value || null,
        },
        {
            onSuccess: () => {
                closeModal();
            },
            onError: (errors) => {
                console.error('Error:', errors);
                alert(errors.error || 'Gagal membuat tiket. Silakan coba lagi.');
            },
            onFinish: () => {
                isGenerating.value = false;
            },
        }
    );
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

        <!-- Modal Konfirmasi -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @click="closeModal">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 transform transition-all" @click.stop>
                <!-- Close Button -->
                <button @click="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Header -->
                <div class="text-center mb-6">
                    <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl p-4 inline-block mb-4">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Konfirmasi Layanan</h3>
                    <p class="text-gray-600">{{ selectedService?.name }}</p>
                </div>

                <!-- Form -->
                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama (Opsional)</label>
                        <input
                            v-model="customerName"
                            type="text"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                            placeholder="Masukkan nama Anda"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon (Opsional)</label>
                        <input
                            v-model="customerPhone"
                            type="text"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                            placeholder="Masukkan nomor telepon"
                        />
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button
                        @click="closeModal"
                        class="flex-1 px-6 py-3 rounded-lg border-2 border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition"
                        :disabled="isGenerating"
                    >
                        Batal
                    </button>
                    <button
                        @click="generateTicket"
                        class="flex-1 px-6 py-3 rounded-lg bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold hover:from-emerald-600 hover:to-emerald-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="isGenerating"
                    >
                        <span v-if="isGenerating">
                            <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white inline-block" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Membuat Tiket...
                        </span>
                        <span v-else>Ambil Tiket</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

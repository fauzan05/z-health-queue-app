<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import ServiceModal from '@/Components/Services/ServiceModal.vue';

const props = defineProps({
    tenant: Object,
    services: Array,
});

const page = usePage();
const flash = computed(() => page.props.flash);

const showModal = ref(false);
const editingService = ref(null);

const openCreateModal = () => {
    editingService.value = null;
    showModal.value = true;
};

const openEditModal = (service) => {
    editingService.value = service;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingService.value = null;
};

const deleteService = (service) => {
    if (confirm('Apakah Anda yakin ingin menghapus layanan ini?')) {
        router.delete(route('tenant.services.destroy', { tenant: props.tenant.slug, service: service.id_service }));
    }
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const tenantSlug = computed(() => props.tenant.slug);
</script>

<template>
    <DashboardLayout title="Kelola Layanan">
        <Head title="Kelola Layanan" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Kelola Layanan</h1>
                    <p class="text-blue-100">Kelola layanan yang tersedia untuk antrian</p>
                </div>
                <PrimaryButton @click="openCreateModal">Tambah Layanan</PrimaryButton>
            </div>

            <!-- Flash Message -->
            <div v-if="flash?.success" class="bg-green-500/20 border border-green-500/50 text-white px-4 py-3 rounded-lg">
                {{ flash.success }}
            </div>

            <!-- Services Table -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-white/10">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Layanan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Tipe Alur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Tampil di Kiosk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Terakhir Diperbarui</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Diperbarui Oleh</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            <tr v-if="services.length === 0">
                                <td colspan="8" class="px-6 py-8 text-center text-white/70">
                                    Belum ada layanan. Klik "Tambah Layanan" untuk menambahkan.
                                </td>
                            </tr>
                            <tr v-for="(service, index) in services" :key="service.id_service" class="hover:bg-white/5 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-white">
                                    {{ index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block bg-blue-500/30 text-white font-bold px-3 py-1 rounded-lg">
                                        {{ service.letter_code }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-white font-medium">
                                    {{ service.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span 
                                        :class="[
                                            'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                                            service.flow_type === 'direct' 
                                                ? 'bg-green-500/30 text-green-100' 
                                                : 'bg-yellow-500/30 text-yellow-100'
                                        ]"
                                    >
                                        {{ service.flow_type === 'direct' ? 'Langsung' : 'Via Pendaftaran' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span 
                                        :class="[
                                            'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                                            service.is_kiosk_visible 
                                                ? 'bg-green-500/30 text-green-100' 
                                                : 'bg-gray-500/30 text-gray-100'
                                        ]"
                                    >
                                        {{ service.is_kiosk_visible ? 'Ya' : 'Tidak' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-white text-sm">
                                    {{ formatDate(service.updated_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-white text-sm">
                                    {{ service.updated_by?.name || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button
                                            @click="openEditModal(service)"
                                            class="text-blue-300 hover:text-blue-100 transition"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            @click="deleteService(service)"
                                            class="text-red-300 hover:text-red-100 transition"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Service Modal -->
        <ServiceModal
            :show="showModal"
            :tenant="tenant"
            :service="editingService"
            @close="closeModal"
        />
    </DashboardLayout>
</template>

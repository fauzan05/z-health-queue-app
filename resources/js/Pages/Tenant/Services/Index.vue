<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import ServiceModal from '@/Components/Services/ServiceModal.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';

const props = defineProps({
    tenant: Object,
    services: Object,
    filters: Object,
});

const page = usePage();
const flash = computed(() => page.props.flash);

const showModal = ref(false);
const editingService = ref(null);
const showDeleteDialog = ref(false);
const deletingService = ref(null);
const isDeleting = ref(false);

// Filter configuration
const filterConfig = ref({
    search: props.filters?.search || '',
    flow_type: props.filters?.flow_type || '',
    is_kiosk_visible: props.filters?.is_kiosk_visible ?? '',
    perPage: props.filters?.per_page || 10,
});

const filterOptions = [
    {
        key: 'flow_type',
        label: 'Tipe Alur',
        options: [
            { value: 'direct', label: 'Langsung' },
            { value: 'via_registration', label: 'Via Pendaftaran' },
        ],
    },
    {
        key: 'is_kiosk_visible',
        label: 'Tampil di Kiosk',
        options: [
            { value: true, label: 'Ya' },
            { value: false, label: 'Tidak' },
        ],
    },
];

const sortField = ref(props.filters?.sort || 'name');
const sortDirection = ref(props.filters?.direction || 'asc');

// Table columns configuration
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'letter_code', label: 'Kode' },
    { key: 'name', label: 'Layanan' },
    { key: 'flow_type', label: 'Tipe Alur' },
    { key: 'is_kiosk_visible', label: 'Tampil di Kiosk' },
    { key: 'updated_at', label: 'Terakhir Diperbarui' },
    { key: 'updated_by', label: 'Diperbarui Oleh', sortable: false },
    { key: 'actions', label: 'Aksi', sortable: false },
];

const applyFilters = (filters) => {
    router.get(route('tenant.dashboard.services.index', { tenant: props.tenant.slug }), {
        search: filters.search || undefined,
        flow_type: filters.flow_type || undefined,
        is_kiosk_visible: filters.is_kiosk_visible !== '' ? filters.is_kiosk_visible : undefined,
        sort: sortField.value,
        direction: sortDirection.value,
        per_page: filters.perPage,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['services', 'filters'],
    });
};

const handleSort = (field) => {
    if (sortField.value === field) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = field;
        sortDirection.value = 'asc';
    }
    applyFilters(filterConfig.value);
};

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

const openDeleteDialog = (service) => {
    deletingService.value = service;
    showDeleteDialog.value = true;
};

const closeDeleteDialog = () => {
    if (!isDeleting.value) {
        showDeleteDialog.value = false;
        deletingService.value = null;
    }
};

const confirmDelete = () => {
    if (deletingService.value && !isDeleting.value) {
        isDeleting.value = true;
        router.delete(
            route('tenant.dashboard.services.destroy', { 
                tenant: props.tenant.slug, 
                service: deletingService.value.id_service 
            }),
            {
                onFinish: () => {
                    isDeleting.value = false;
                    showDeleteDialog.value = false;
                    deletingService.value = null;
                },
            }
        );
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

            <!-- Filters & Search -->
            <TableFilters 
                v-model="filterConfig"
                :filters="filterOptions"
                search-placeholder="Cari layanan atau kode..."
                @update:modelValue="applyFilters"
            />

            <!-- Services Table -->
            <SortableTable
                :columns="columns"
                :data="services.data"
                :sort-field="sortField"
                :sort-direction="sortDirection"
                :from="services.from"
                empty-message="Belum ada layanan. Klik 'Tambah Layanan' untuk menambahkan."
                @sort="handleSort"
            >
                <!-- Number Column -->
                <template #cell-number="{ index, from }">
                    <span class="text-white">{{ from + index }}</span>
                </template>

                <!-- Letter Code Column -->
                <template #cell-letter_code="{ item }">
                    <span class="inline-block bg-blue-500/30 text-white font-bold px-3 py-1 rounded-lg">
                        {{ item.letter_code }}
                    </span>
                </template>

                <!-- Name Column -->
                <template #cell-name="{ item }">
                    <span class="text-white font-medium">{{ item.name }}</span>
                </template>

                <!-- Flow Type Column -->
                <template #cell-flow_type="{ item }">
                    <span 
                        v-if="item.flow_type"
                        :class="[
                            'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                            item.flow_type === 'direct' 
                                ? 'bg-green-500/30 text-green-100' 
                                : 'bg-yellow-500/30 text-yellow-100'
                        ]"
                    >
                        {{ item.flow_type === 'direct' ? 'Langsung' : 'Via Pendaftaran' }}
                    </span>
                    <span v-else class="text-white/50 text-sm italic">
                        Layanan Pendaftaran
                    </span>
                </template>

                <!-- Kiosk Visible Column -->
                <template #cell-is_kiosk_visible="{ item }">
                    <span 
                        :class="[
                            'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                            item.is_kiosk_visible 
                                ? 'bg-green-500/30 text-green-100' 
                                : 'bg-gray-500/30 text-gray-100'
                        ]"
                    >
                        {{ item.is_kiosk_visible ? 'Ya' : 'Tidak' }}
                    </span>
                </template>

                <!-- Updated At Column -->
                <template #cell-updated_at="{ item }">
                    <span class="text-white text-sm">{{ formatDate(item.updated_at) }}</span>
                </template>

                <!-- Updated By Column -->
                <template #cell-updated_by="{ item }">
                    <span class="text-white text-sm">{{ item.updated_by?.name || '-' }}</span>
                </template>

                <!-- Actions Column -->
                <template #cell-actions="{ item }">
                    <div class="flex space-x-2">
                        <button
                            @click="openEditModal(item)"
                            class="text-blue-300 hover:text-blue-100 transition"
                        >
                            Edit
                        </button>
                        <button
                            @click="openDeleteDialog(item)"
                            class="text-red-300 hover:text-red-100 transition"
                        >
                            Hapus
                        </button>
                    </div>
                </template>
            </SortableTable>

            <!-- Pagination -->
            <Pagination 
                v-if="services.data.length > 0"
                :pagination="services"
            >
                <template #label>layanan</template>
            </Pagination>
        </div>

        <!-- Service Modal -->
        <ServiceModal
            :show="showModal"
            :tenant="tenant"
            :service="editingService"
            @close="closeModal"
        />

        <!-- Delete Confirmation Dialog -->
        <ConfirmDialog
            :show="showDeleteDialog"
            :is-loading="isDeleting"
            title="Hapus Layanan"
            :message="`Apakah Anda yakin ingin menghapus layanan '${deletingService?.name}'? Tindakan ini tidak dapat dibatalkan.`"
            confirm-text="Ya, Hapus"
            cancel-text="Batal"
            @close="closeDeleteDialog"
            @confirm="confirmDelete"
        />
    </DashboardLayout>
</template>

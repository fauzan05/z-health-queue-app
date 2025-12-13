<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import CounterModal from '@/Components/Counters/CounterModal.vue';
import CounterSessionModal from '@/Components/Counters/CounterSessionModal.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';

const props = defineProps({
    tenant: Object,
    counters: Object,
    operators: Array,
    filters: Object,
});

const page = usePage();
const flash = computed(() => page.props.flash);

const showModal = ref(false);
const editingCounter = ref(null);
const showDeleteDialog = ref(false);
const deletingCounter = ref(null);
const isDeleting = ref(false);
const showSessionModal = ref(false);
const sessionCounter = ref(null);

// Filter configuration
const filterConfig = ref({
    search: props.filters?.search || '',
    is_active: props.filters?.is_active ?? '',
    perPage: props.filters?.per_page || 10,
});

const filterOptions = [
    {
        key: 'is_active',
        label: 'Status',
        options: [
            { value: true, label: 'Aktif' },
            { value: false, label: 'Tidak Aktif' },
        ],
    },
];

const sortField = ref(props.filters?.sort || 'name');
const sortDirection = ref(props.filters?.direction || 'asc');

// Computed for SortableTable
const sortFieldValue = computed(() => sortField.value);
const sortDirectionValue = computed(() => sortDirection.value);

// Table columns configuration
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'name', label: 'Nama Loket' },
    { key: 'is_active', label: 'Status' },
    { key: 'services', label: 'Layanan yang Dilayani', sortable: false },
    { key: 'updated_at', label: 'Terakhir Diperbarui' },
    { key: 'updated_by', label: 'Diperbarui Oleh', sortable: false },
    { key: 'actions', label: 'Aksi', sortable: false },
];

const applyFilters = (filters) => {
    router.get(route('tenant.dashboard.counters.index', { tenant: props.tenant.slug }), {
        search: filters.search || undefined,
        is_active: filters.is_active !== '' ? filters.is_active : undefined,
        sort: sortField.value,
        direction: sortDirection.value,
        per_page: filters.perPage,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['counters', 'filters'],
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
    editingCounter.value = null;
    showModal.value = true;
};

const openEditModal = (counter) => {
    editingCounter.value = counter;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingCounter.value = null;
};

const openDeleteDialog = (counter) => {
    deletingCounter.value = counter;
    showDeleteDialog.value = true;
};

const closeDeleteDialog = () => {
    if (!isDeleting.value) {
        showDeleteDialog.value = false;
        deletingCounter.value = null;
    }
};

const confirmDelete = () => {
    if (deletingCounter.value && !isDeleting.value) {
        isDeleting.value = true;
        router.delete(
            route('tenant.dashboard.counters.destroy', { 
                tenant: props.tenant.slug, 
                counter: deletingCounter.value.id_counter 
            }),
            {
                onFinish: () => {
                    isDeleting.value = false;
                    showDeleteDialog.value = false;
                    deletingCounter.value = null;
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

const openSessionModal = (counter) => {
    sessionCounter.value = counter;
    showSessionModal.value = true;
};

const closeSessionModal = () => {
    showSessionModal.value = false;
    sessionCounter.value = null;
};

const tenantSlug = computed(() => props.tenant.slug);
</script>

<template>
    <DashboardLayout title="Kelola Loket">
        <Head title="Kelola Loket" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Kelola Loket</h1>
                    <p class="text-blue-100">Kelola loket dan layanan yang dapat dilayani</p>
                </div>
                <PrimaryButton @click="openCreateModal">Tambah Loket</PrimaryButton>
            </div>

            <!-- Flash Message -->
            <div v-if="flash?.success" class="bg-green-500/20 border border-green-500/50 text-white px-4 py-3 rounded-lg">
                {{ flash.success }}
            </div>

            <!-- Filters & Search -->
            <TableFilters 
                v-model="filterConfig"
                :filters="filterOptions"
                search-placeholder="Cari nama loket..."
                @update:modelValue="applyFilters"
            />

            <!-- Counters Table -->
            <SortableTable
                :columns="columns"
                :data="counters.data"
                :sort-field="sortFieldValue"
                :sort-direction="sortDirectionValue"
                :from="counters.from"
                empty-message="Belum ada loket. Klik 'Tambah Loket' untuk menambahkan."
                @sort="handleSort"
            >
                <!-- Number Column -->
                <template #cell-number="{ index, from }">
                    <span class="text-white">{{ from + index }}</span>
                </template>

                <!-- Name Column -->
                <template #cell-name="{ item }">
                    <span class="text-white font-medium">{{ item.name }}</span>
                </template>

                <!-- Status Column -->
                <template #cell-is_active="{ item }">
                    <span 
                        :class="[
                            'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                            item.is_active 
                                ? 'bg-green-500/30 text-green-100' 
                                : 'bg-red-500/30 text-red-100'
                        ]"
                    >
                        {{ item.is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </template>

                <!-- Services Column -->
                <template #cell-services="{ item }">
                    <div class="flex flex-wrap gap-1">
                        <span 
                            v-if="item.services && item.services.length > 0"
                            v-for="service in item.services"
                            :key="service.id_service"
                            class="inline-block bg-blue-500/30 text-white text-xs font-bold px-2 py-1 rounded"
                        >
                            {{ service.letter_code }}
                        </span>
                        <span v-else class="text-white/50 text-sm italic">
                            Belum ada layanan
                        </span>
                    </div>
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
                            @click="openSessionModal(item)"
                            class="text-green-300 hover:text-green-100 transition"
                            title="Kelola Operator"
                        >
                            Operator
                        </button>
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
                v-if="counters.data.length > 0"
                :pagination="counters"
            >
                <template #label>loket</template>
            </Pagination>
        </div>

        <!-- Counter Modal -->
        <CounterModal
            :show="showModal"
            :tenant="tenant"
            :counter="editingCounter"
            @close="closeModal"
        />

        <!-- Counter Session Modal -->
        <CounterSessionModal
            :show="showSessionModal"
            :tenant="tenant"
            :counter="sessionCounter"
            :operators="operators"
            @close="closeSessionModal"
        />

        <!-- Delete Confirmation Dialog -->
        <ConfirmDialog
            :show="showDeleteDialog"
            :is-loading="isDeleting"
            title="Hapus Loket"
            :message="`Apakah Anda yakin ingin menghapus loket '${deletingCounter?.name}'? Tindakan ini tidak dapat dibatalkan.`"
            confirm-text="Ya, Hapus"
            cancel-text="Batal"
            @close="closeDeleteDialog"
            @confirm="confirmDelete"
        />
    </DashboardLayout>
</template>

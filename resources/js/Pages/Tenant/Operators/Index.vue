<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import OperatorModal from '@/Components/Operators/OperatorModal.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';

const props = defineProps({
    tenant: {
        type: Object,
        required: true,
    },
    operators: {
        type: Object,
        default: () => ({
            data: [],
            from: 1,
            to: 0,
            total: 0,
            current_page: 1,
            last_page: 1,
            per_page: 10,
        }),
    },
    counters: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const flash = computed(() => page.props.flash);

const showModal = ref(false);
const editingOperator = ref(null);
const showDeleteDialog = ref(false);
const deletingOperator = ref(null);
const isDeleting = ref(false);

// Filter configuration
const filterConfig = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    perPage: 10,
});

const filterOptions = [
    {
        key: 'status',
        label: 'Status',
        options: [
            { value: 'active', label: 'Aktif' },
            { value: 'inactive', label: 'Tidak Aktif' },
        ],
    },
];

const sortField = ref(props.filters?.sort || 'name');
const sortDirection = ref(props.filters?.direction || 'asc');

// Table columns configuration
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'name', label: 'Nama' },
    { key: 'email', label: 'Email' },
    { key: 'active_counter', label: 'Loket Aktif', sortable: false },
    { key: 'status', label: 'Status', sortable: false },
    { key: 'updated_at', label: 'Terakhir Diperbarui' },
    { key: 'actions', label: 'Aksi', sortable: false },
];

const applyFilters = (filters) => {
    router.get(route('tenant.dashboard.operators.index', { tenant: props.tenant.slug }), {
        search: filters.search || undefined,
        status: filters.status || undefined,
        sort: sortField.value,
        direction: sortDirection.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['operators', 'filters'],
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
    editingOperator.value = null;
    showModal.value = true;
};

const openEditModal = (operator) => {
    editingOperator.value = operator;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingOperator.value = null;
};

const openDeleteDialog = (operator) => {
    deletingOperator.value = operator;
    showDeleteDialog.value = true;
};

const closeDeleteDialog = () => {
    if (!isDeleting.value) {
        showDeleteDialog.value = false;
        deletingOperator.value = null;
    }
};

const confirmDelete = () => {
    if (deletingOperator.value && !isDeleting.value) {
        isDeleting.value = true;
        router.delete(
            route('tenant.dashboard.operators.destroy', {
                tenant: props.tenant.slug,
                operator: deletingOperator.value.id_user,
            }),
            {
                onFinish: () => {
                    isDeleting.value = false;
                    showDeleteDialog.value = false;
                    deletingOperator.value = null;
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

const getActiveCounter = (operator) => {
    const activeSession = operator.counter_sessions?.find(s => !s.closed_at);
    return activeSession?.counter?.name || '-';
};

const isActive = (operator) => {
    return operator.counter_sessions?.some(s => !s.closed_at);
};
</script>

<template>
    <DashboardLayout title="Kelola Operator">
        <Head title="Kelola Operator" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Kelola Operator</h1>
                    <p class="text-blue-100">Kelola akun operator loket</p>
                </div>
                <PrimaryButton @click="openCreateModal">Tambah Operator</PrimaryButton>
            </div>

            <!-- Flash Message -->
            <div v-if="flash?.success" class="bg-green-500/20 border border-green-500/50 text-white px-4 py-3 rounded-lg">
                {{ flash.success }}
            </div>

            <!-- Filters & Search -->
            <TableFilters 
                v-model="filterConfig"
                :filters="filterOptions"
                search-placeholder="Cari nama atau email..."
                @update:modelValue="applyFilters"
            />

            <!-- Operators Table -->
            <SortableTable
                :columns="columns"
                :data="operators.data"
                :sort-field="sortField"
                :sort-direction="sortDirection"
                :from="operators.from"
                empty-message="Belum ada operator. Klik 'Tambah Operator' untuk menambahkan."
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

                <!-- Email Column -->
                <template #cell-email="{ item }">
                    <span class="text-white">{{ item.email }}</span>
                </template>

                <!-- Active Counter Column -->
                <template #cell-active_counter="{ item }">
                    <span class="text-white">{{ getActiveCounter(item) }}</span>
                </template>

                <!-- Status Column -->
                <template #cell-status="{ item }">
                    <span 
                        :class="[
                            'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                            isActive(item)
                                ? 'bg-green-500/30 text-green-100' 
                                : 'bg-red-500/30 text-red-100'
                        ]"
                    >
                        {{ isActive(item) ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </template>

                <!-- Updated At Column -->
                <template #cell-updated_at="{ item }">
                    <span class="text-white text-sm">{{ formatDate(item.updated_at) }}</span>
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
                v-if="operators.data.length > 0"
                :pagination="operators"
            >
                <template #label>operator</template>
            </Pagination>
        </div>

        <!-- Operator Modal -->
        <OperatorModal
            :show="showModal"
            :operator="editingOperator"
            :counters="counters"
            @close="closeModal"
        />

        <!-- Delete Confirmation Dialog -->
        <ConfirmDialog
            :show="showDeleteDialog"
            :is-loading="isDeleting"
            title="Hapus Operator"
            :message="`Apakah Anda yakin ingin menghapus operator '${deletingOperator?.name}'? Tindakan ini tidak dapat dibatalkan.`"
            confirm-text="Ya, Hapus"
            cancel-text="Batal"
            @close="closeDeleteDialog"
            @confirm="confirmDelete"
        />
    </DashboardLayout>
</template>

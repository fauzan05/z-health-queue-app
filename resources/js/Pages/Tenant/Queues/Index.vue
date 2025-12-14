<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';

const props = defineProps({
    tenant: {
        type: Object,
        required: true,
    },
    queues: {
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
    stats: {
        type: Object,
        default: () => ({
            total: 0,
            waiting: 0,
            serving: 0,
            completed: 0,
        }),
    },
    services: {
        type: Array,
        default: () => [],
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

// Filter configuration
const filterConfig = ref({
    search: props.filters?.search || '',
    service: props.filters?.service || '',
    status: props.filters?.status || '',
    counter: props.filters?.counter || '',
    date: props.filters?.date || '',
    perPage: 10,
});

const filterOptions = computed(() => [
    {
        key: 'service',
        label: 'Layanan',
        options: (props.services || []).map(s => ({ value: s.id_service, label: s.name })),
    },
    {
        key: 'status',
        label: 'Status',
        options: [
            { value: 'waiting', label: 'Menunggu' },
            { value: 'called', label: 'Dipanggil' },
            { value: 'serving', label: 'Dilayani' },
            { value: 'completed', label: 'Selesai' },
            { value: 'skipped', label: 'Dilewati' },
            { value: 'transferred', label: 'Ditransfer' },
        ],
    },
    {
        key: 'counter',
        label: 'Loket',
        options: (props.counters || []).map(c => ({ value: c.id_counter, label: c.name })),
    },
    {
        key: 'date',
        label: 'Tanggal',
        type: 'date',
    },
]);

const sortField = ref(props.filters?.sort || 'check_in_at');
const sortDirection = ref(props.filters?.direction || 'desc');

// Table columns configuration
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'queue_number', label: 'Nomor Antrian', sortable: false },
    { key: 'service', label: 'Layanan', sortable: false },
    { key: 'counter', label: 'Loket', sortable: false },
    { key: 'status', label: 'Status' },
    { key: 'check_in_at', label: 'Check In' },
    { key: 'wait_time', label: 'Waktu Tunggu', sortable: false },
    { key: 'served_by', label: 'Operator', sortable: false },
];

const applyFilters = (filters) => {
    router.get(route('tenant.dashboard.queues.index', { tenant: props.tenant.slug }), {
        search: filters.search || undefined,
        service: filters.service || undefined,
        status: filters.status || undefined,
        counter: filters.counter || undefined,
        date: filters.date || undefined,
        sort: sortField.value,
        direction: sortDirection.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['queues', 'stats', 'filters'],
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

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const formatWaitTime = (checkInAt) => {
    if (!checkInAt) return '-';
    const checkIn = new Date(checkInAt);
    const now = new Date();
    const diff = Math.floor((now - checkIn) / 1000 / 60); // minutes
    if (diff < 60) return `${diff} menit`;
    const hours = Math.floor(diff / 60);
    const minutes = diff % 60;
    return `${hours} jam ${minutes} menit`;
};

const getStatusBadge = (status) => {
    const badges = {
        waiting: { class: 'bg-yellow-500/30 text-yellow-100', label: 'Menunggu' },
        called: { class: 'bg-blue-500/30 text-blue-100', label: 'Dipanggil' },
        serving: { class: 'bg-indigo-500/30 text-indigo-100', label: 'Dilayani' },
        completed: { class: 'bg-green-500/30 text-green-100', label: 'Selesai' },
        skipped: { class: 'bg-gray-500/30 text-gray-100', label: 'Dilewati' },
        transferred: { class: 'bg-purple-500/30 text-purple-100', label: 'Ditransfer' },
    };
    return badges[status] || { class: 'bg-gray-500/30 text-gray-100', label: status };
};
</script>

<template>
    <DashboardLayout title="Monitoring Antrian">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-white">Monitoring Antrian</h1>
            <p class="text-blue-100 text-sm mt-1">Pantau status antrian secara real-time</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Card 1: Total Hari Ini -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Hari Ini</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.total }}</p>
                        <p class="text-blue-300 text-xs mt-2">Total antrian</p>
                    </div>
                    <div class="bg-blue-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2: Menunggu -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Menunggu</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.waiting }}</p>
                        <p class="text-yellow-300 text-xs mt-2">Sedang menunggu</p>
                    </div>
                    <div class="bg-yellow-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3: Dilayani -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Dilayani</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.serving }}</p>
                        <p class="text-indigo-300 text-xs mt-2">Sedang dilayani</p>
                    </div>
                    <div class="bg-indigo-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4: Selesai -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Selesai</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ stats.completed }}</p>
                        <p class="text-green-300 text-xs mt-2">Sudah selesai</p>
                    </div>
                    <div class="bg-green-500/20 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <TableFilters
            v-model="filterConfig"
            :filters="filterOptions"
            search-placeholder="Cari nomor antrian..."
            @update:modelValue="applyFilters"
            class="mb-5"
        />

        <!-- Main Content Table -->
        <SortableTable
            :columns="columns"
            :data="queues.data || []"
            :sort-field="sortField"
            :sort-direction="sortDirection"
            :from="queues.from || 1"
            empty-message="Tidak ada data antrian"
            @sort="handleSort"
        >
            <!-- Number Column -->
            <template #cell-number="{ index, from }">
                <span class="text-white">{{ from + index }}</span>
            </template>

            <!-- Queue Number Column -->
            <template #cell-queue_number="{ item }">
                <span class="text-white font-bold">{{ item.ticket?.queue_number || '-' }}</span>
            </template>

            <!-- Service Column -->
            <template #cell-service="{ item }">
                <span class="text-white">{{ item.service?.name || '-' }}</span>
            </template>

            <!-- Counter Column -->
            <template #cell-counter="{ item }">
                <span class="text-white">{{ item.counter?.name || '-' }}</span>
            </template>

            <!-- Status Column -->
            <template #cell-status="{ item }">
                <span
                    :class="[
                        'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                        getStatusBadge(item.status).class,
                    ]"
                >
                    {{ getStatusBadge(item.status).label }}
                </span>
            </template>

            <!-- Check In Column -->
            <template #cell-check_in_at="{ item }">
                <span class="text-white text-sm">{{ formatDate(item.check_in_at) }}</span>
            </template>

            <!-- Wait Time Column -->
            <template #cell-wait_time="{ item }">
                <span class="text-white text-sm">
                    <span v-if="item.status === 'waiting' || item.status === 'called'">
                        {{ formatWaitTime(item.check_in_at) }}
                    </span>
                    <span v-else>-</span>
                </span>
            </template>

            <!-- Served By Column -->
            <template #cell-served_by="{ item }">
                <span class="text-white text-sm">{{ item.served_by?.name || '-' }}</span>
            </template>
        </SortableTable>

        <!-- Pagination -->
        <Pagination :pagination="queues" />
    </DashboardLayout>
</template>

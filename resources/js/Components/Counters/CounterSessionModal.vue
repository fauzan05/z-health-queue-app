<script setup>
import { ref, watch, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import axios from 'axios';

const props = defineProps({
    show: Boolean,
    counter: Object,
    operators: Array,
    tenant: Object,
});

const emit = defineEmits(['close']);

const selectedOperator = ref('');
const sessions = ref([]);
const loading = ref(false);

const closeModal = () => {
    emit('close');
    selectedOperator.value = '';
};

// Fetch sessions when modal opens
watch(() => props.show, (newVal) => {
    if (newVal && props.counter) {
        fetchSessions();
    }
});

const fetchSessions = async () => {
    loading.value = true;
    try {
        const response = await axios.get(
            route('tenant.dashboard.counters.sessions', {
                tenant: props.tenant.slug,
                counter: props.counter.id_counter,
            })
        );
        sessions.value = response.data.sessions || [];
    } catch (error) {
        console.error('Error fetching sessions:', error);
    } finally {
        loading.value = false;
    }
};

const openSession = async () => {
    if (!selectedOperator.value) return;

    try {
        const response = await axios.post(
            route('tenant.dashboard.counters.sessions.open', {
                tenant: props.tenant.slug,
                counter: props.counter.id_counter,
            }),
            {
                id_user: selectedOperator.value,
            }
        );
        
        sessions.value = response.data.sessions || [];
        selectedOperator.value = '';
        
        // Reload page data to update operators list
        router.reload({ only: ['operators', 'counters'] });
    } catch (error) {
        console.error('Error opening session:', error);
        alert(error.response?.data?.message || 'Gagal membuka sesi operator');
    }
};

const closeSession = async (sessionId) => {
    try {
        const response = await axios.post(
            route('tenant.dashboard.counters.sessions.close', {
                tenant: props.tenant.slug,
                counter: props.counter.id_counter,
                session: sessionId,
            })
        );
        
        sessions.value = response.data.sessions || [];
        
        // Reload page data to update operators list
        router.reload({ only: ['operators', 'counters'] });
    } catch (error) {
        console.error('Error closing session:', error);
        alert(error.response?.data?.message || 'Gagal menutup sesi operator');
    }
};

const formatDateTime = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const calculateDuration = (opened, closed) => {
    if (!opened) return '-';
    const start = new Date(opened);
    const end = closed ? new Date(closed) : new Date();
    const diff = Math.floor((end - start) / 1000 / 60); // minutes
    
    if (diff < 60) return `${diff} menit`;
    const hours = Math.floor(diff / 60);
    const minutes = diff % 60;
    return `${hours} jam ${minutes} menit`;
};

const activeSession = computed(() => {
    return sessions.value.find(s => !s.closed_at);
});

const availableOperators = computed(() => {
    return (props.operators || []).filter(op => !op.counter_sessions?.some(s => !s.closed_at));
});
</script>

<template>
    <TransitionRoot as="template" :show="show">
        <Dialog as="div" class="relative z-50" @close="closeModal">
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        enter-to="opacity-100 translate-y-0 sm:scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 translate-y-0 sm:scale-100"
                        leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    >
                        <DialogPanel class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-6 shadow-2xl transition-all">
                            <!-- Close Button -->
                            <button
                                @click="closeModal"
                                class="absolute right-4 top-4 text-white/80 hover:text-white transition"
                            >
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <!-- Header -->
                            <div class="mb-6">
                                <DialogTitle as="h3" class="text-2xl font-bold text-white">
                                    Kelola Operator - {{ counter?.name }}
                                </DialogTitle>
                                <p class="mt-1 text-sm text-blue-100">
                                    Buka/tutup sesi operator untuk loket ini
                                </p>
                            </div>

                            <!-- Active Session Alert -->
                            <div v-if="activeSession" class="mb-6 bg-green-500/20 border border-green-300/50 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-white font-semibold">Loket Sedang Aktif</p>
                                        <p class="text-green-100 text-sm">{{ activeSession.user?.name }}</p>
                                        <p class="text-green-200 text-xs mt-1">
                                            Dibuka: {{ formatDateTime(activeSession.opened_at) }}
                                            ({{ calculateDuration(activeSession.opened_at, null) }})
                                        </p>
                                    </div>
                                    <button
                                        @click="closeSession(activeSession.id_counter_session)"
                                        class="px-4 py-2 rounded-lg bg-red-500/80 hover:bg-red-500 text-white transition font-medium"
                                    >
                                        Tutup Sesi
                                    </button>
                                </div>
                            </div>

                            <!-- Open Session Form -->
                            <div v-else class="mb-6 bg-white/10 rounded-lg p-4">
                                <label class="block text-white font-medium mb-2">Buka Sesi Baru</label>
                                <div class="flex space-x-2">
                                    <select
                                        v-model="selectedOperator"
                                        class="flex-1 rounded-lg bg-white/20 border-white/30 text-white focus:border-white focus:ring-white"
                                    >
                                        <option value="" disabled>Pilih operator...</option>
                                        <option
                                            v-for="operator in availableOperators"
                                            :key="operator.id_user"
                                            :value="operator.id_user"
                                            class="text-gray-900"
                                        >
                                            {{ operator.name }}
                                        </option>
                                    </select>
                                    <button
                                        @click="openSession"
                                        :disabled="!selectedOperator"
                                        class="px-4 py-2 rounded-lg bg-white text-blue-600 hover:bg-blue-50 transition font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        Buka Sesi
                                    </button>
                                </div>
                                <p v-if="availableOperators.length === 0" class="text-yellow-200 text-sm mt-2">
                                    Semua operator sedang bertugas di loket lain
                                </p>
                            </div>

                            <!-- Sessions History -->
                            <div class="bg-white/10 rounded-lg p-4">
                                <h4 class="text-white font-semibold mb-3">Riwayat Sesi</h4>
                                <div v-if="loading" class="text-center py-8">
                                    <svg class="animate-spin h-8 w-8 text-white mx-auto" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                <div v-else-if="sessions.length === 0" class="text-center py-8 text-blue-100">
                                    Belum ada riwayat sesi
                                </div>
                                <div v-else class="space-y-2 max-h-64 overflow-y-auto">
                                    <div
                                        v-for="session in sessions"
                                        :key="session.id_counter_session"
                                        class="bg-white/10 rounded-lg p-3"
                                    >
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="text-white font-medium">{{ session.user?.name }}</p>
                                                <p class="text-blue-100 text-sm">
                                                    {{ formatDateTime(session.opened_at) }} - 
                                                    {{ session.closed_at ? formatDateTime(session.closed_at) : 'Aktif' }}
                                                </p>
                                                <p class="text-blue-200 text-xs">
                                                    Durasi: {{ calculateDuration(session.opened_at, session.closed_at) }}
                                                </p>
                                            </div>
                                            <span
                                                :class="[
                                                    'px-2 py-1 rounded text-xs font-semibold',
                                                    session.closed_at
                                                        ? 'bg-gray-500/30 text-gray-200'
                                                        : 'bg-green-500/30 text-green-200',
                                                ]"
                                            >
                                                {{ session.closed_at ? 'Selesai' : 'Aktif' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

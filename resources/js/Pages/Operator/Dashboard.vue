<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    user: Object,
    tenant: Object,
    activeSession: Object,
    currentQueue: Object,
    waitingQueues: Array,
    todayStats: Object,
});

const formatTimeAgo = (date) => {
    const now = new Date();
    const created = new Date(date);
    const diffMinutes = Math.floor((now - created) / 1000 / 60);
    
    if (diffMinutes < 1) return 'Baru saja';
    if (diffMinutes < 60) return `${diffMinutes} menit lalu`;
    const diffHours = Math.floor(diffMinutes / 60);
    return `${diffHours} jam lalu`;
};

const hasActiveSession = computed(() => !!props.activeSession);

// WebSocket Listener
let channel = null;

onMounted(() => {
    // Subscribe to queue updates for this tenant
    channel = window.Echo.channel(`queue.${props.tenant.slug}`)
        .listen('.queue.updated', (e) => {
            console.log('Queue Updated:', e);
            
            // Add small delay before reload to ensure database transaction is committed
            setTimeout(() => {
                router.reload({
                    only: ['currentQueue', 'waitingQueues', 'todayStats'],
                    preserveScroll: true,
                });
            }, 100);
            
            // Optional: Show toast notification
            if (e.action === 'created' && e.queueEntry) {
                // New queue added
                console.log('Antrian baru ditambahkan:', e.queueEntry.ticket?.ticket_code);
            } else if (e.action === 'called' && e.queueEntry) {
                // Queue called
                console.log('Antrian dipanggil:', e.queueEntry.ticket?.ticket_code);
            }
        });
});

onUnmounted(() => {
    // Unsubscribe when component is destroyed
    if (channel) {
        window.Echo.leave(`queue.${props.tenant.slug}`);
    }
});

const callNext = () => {
    // Jika ada antrian sedang dilayani, konfirmasi dulu
    if (props.currentQueue && props.waitingQueues.length > 0) {
        const currentTicket = props.currentQueue.ticket?.ticket_code || 'saat ini';
        const nextTicket = props.waitingQueues[0]?.ticket?.ticket_code || 'berikutnya';
        
        if (!confirm(`Yakin menyelesaikan antrian ${currentTicket} dan memanggil antrian ${nextTicket}?`)) {
            return;
        }
    }
    
    router.post(route('tenant.operator.call-next', { tenant: route().params.tenant }), {}, {
        preserveScroll: true,
        onError: (errors) => {
            alert(errors.error || 'Gagal memanggil antrian berikutnya');
        },
    });
};

const complete = () => {
    if (!confirm('Yakin antrian ini sudah selesai?')) return;
    
    router.post(route('tenant.operator.complete', { tenant: route().params.tenant }), {}, {
        preserveScroll: true,
        onError: (errors) => {
            alert(errors.error || 'Gagal menyelesaikan antrian');
        },
    });
};

const skip = () => {
    if (!confirm('Lewati antrian ini? Antrian akan dipindahkan ke posisi terakhir.')) return;
    
    router.post(route('tenant.operator.skip', { tenant: route().params.tenant }), {}, {
        preserveScroll: true,
        onError: (errors) => {
            alert(errors.error || 'Gagal melewati antrian');
        },
    });
};

const recall = () => {
    router.post(route('tenant.operator.recall', { tenant: route().params.tenant }), {}, {
        preserveScroll: true,
        onError: (errors) => {
            alert(errors.error || 'Gagal memanggil ulang antrian');
        },
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-indigo-500 to-indigo-600">
        <Head :title="`Operator Dashboard - ${tenant.name}`" />

        <!-- Navbar -->
        <nav class="bg-white/10 backdrop-blur-sm border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-white">Operator Panel - {{ tenant.name }}</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white">{{ user.name }}</span>
                        <Link :href="route('logout')" method="post" as="button" class="text-white hover:text-indigo-200">
                            Logout
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-white mb-2">Panel Operator</h2>
                <p class="text-indigo-100">Kelola antrian di loket Anda</p>
            </div>

            <!-- No Active Session Alert -->
            <div v-if="!hasActiveSession" class="bg-yellow-500/20 border border-yellow-300/50 rounded-xl p-6 mb-6">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-yellow-200 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <p class="text-white font-semibold">Tidak Ada Sesi Aktif</p>
                        <p class="text-yellow-100 text-sm">Anda belum ditugaskan ke loket mana pun. Silakan hubungi admin untuk membuka sesi.</p>
                    </div>
                </div>
            </div>

            <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Current Queue Card -->
                <div class="lg:col-span-2">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8 border border-white/20 mb-6">
                        <h3 class="text-white font-semibold text-xl mb-6">Antrian Saat Ini</h3>
                        
                        <!-- Current Ticket Display -->
                        <div v-if="currentQueue" class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl p-12 text-center mb-6">
                            <p class="text-white text-lg mb-2">Nomor Antrian</p>
                            <p class="text-white text-8xl font-bold mb-2">
                                {{ currentQueue.ticket.target_service.letter_code }}{{ String(currentQueue.ticket.ticket_number).padStart(tenant.ticket_padding_digits || 3, '0') }}
                            </p>
                            <p class="text-white text-xl">{{ currentQueue.ticket.target_service.name }}</p>
                        </div>
                        <div v-else class="bg-white/10 rounded-2xl p-12 text-center mb-6">
                            <svg class="w-16 h-16 text-white/50 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p class="text-white/70 text-lg">Tidak ada antrian saat ini</p>
                            <p class="text-white/50 text-sm mt-2">Klik "Panggil Berikutnya" untuk memanggil antrian</p>
                        </div>

                        <!-- Action Buttons -->
                        <div v-if="currentQueue" class="space-y-4">
                            <!-- Primary Actions -->
                            <div class="grid grid-cols-2 gap-4">
                                <button 
                                    @click="recall"
                                    class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg"
                                >
                                    <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                    </svg>
                                    Panggil Ulang
                                </button>
                                <button 
                                    @click="skip"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg"
                                >
                                    <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Lewati
                                </button>
                            </div>
                            
                            <!-- Call Next Button -->
                            <button 
                                @click="callNext"
                                :disabled="waitingQueues.length === 0"
                                :class="[
                                    'w-full font-bold py-4 px-6 rounded-xl transition-all duration-200 transform shadow-lg',
                                    waitingQueues.length === 0 
                                        ? 'bg-gray-400 cursor-not-allowed opacity-50' 
                                        : 'bg-blue-500 hover:bg-blue-600 text-white hover:scale-105'
                                ]"
                                :title="waitingQueues.length === 0 ? 'Tidak ada antrian menunggu' : `Panggil antrian ${waitingQueues[0]?.ticket?.ticket_code}`"
                            >
                                <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                </svg>
                                <span v-if="waitingQueues.length > 0">Panggil Antrian {{ waitingQueues[0]?.ticket?.ticket_code }}</span>
                                <span v-else>Tidak Ada Antrian</span>
                            </button>
                        </div>
                        <div v-else class="flex justify-center">
                            <button 
                                @click="callNext"
                                :disabled="waitingQueues.length === 0"
                                :class="[
                                    'font-bold py-4 px-8 rounded-xl transition-all duration-200 transform shadow-lg',
                                    waitingQueues.length === 0 
                                        ? 'bg-gray-400 cursor-not-allowed opacity-50' 
                                        : 'bg-blue-500 hover:bg-blue-600 text-white hover:scale-105'
                                ]"
                                :title="waitingQueues.length === 0 ? 'Tidak ada antrian menunggu' : `Panggil antrian ${waitingQueues[0]?.ticket?.ticket_code}`"
                            >
                                <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                </svg>
                                <span v-if="waitingQueues.length > 0">Panggil Antrian {{ waitingQueues[0]?.ticket?.ticket_code }}</span>
                                <span v-else>Tidak Ada Antrian</span>
                            </button>
                        </div>
                    </div>

                    <!-- Waiting Queue -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                        <h3 class="text-white font-semibold text-lg mb-4">Antrian Menunggu ({{ waitingQueues.length }})</h3>
                        <div v-if="waitingQueues.length > 0" class="space-y-3 max-h-96 overflow-y-auto">
                            <div 
                                v-for="queue in waitingQueues" 
                                :key="queue.id_queue_entry"
                                class="bg-white/10 rounded-lg p-4 flex justify-between items-center"
                            >
                                <div>
                                    <p class="text-white font-bold text-xl">
                                        {{ queue.ticket.target_service.letter_code }}{{ String(queue.ticket.ticket_number).padStart(tenant.ticket_padding_digits || 3, '0') }}
                                    </p>
                                    <p class="text-indigo-200 text-sm">{{ queue.ticket.target_service.name }}</p>
                                </div>
                                <span class="text-indigo-200 text-sm">{{ formatTimeAgo(queue.created_at) }}</span>
                            </div>
                        </div>
                        <div v-else class="text-center py-8">
                            <svg class="w-12 h-12 text-white/50 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-white/70">Tidak ada antrian menunggu</p>
                        </div>
                    </div>
                </div>

                <!-- Statistics Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Today's Stats -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                        <h3 class="text-white font-semibold text-lg mb-4">Statistik Hari Ini</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-indigo-200 text-sm mb-1">Total Dilayani</p>
                                <p class="text-white text-3xl font-bold">{{ todayStats.total_served }}</p>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm mb-1">Rata-rata Waktu</p>
                                <p class="text-white text-3xl font-bold">
                                    {{ todayStats.average_time }} <span class="text-lg">min</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm mb-1">Antrian Tersisa</p>
                                <p class="text-white text-3xl font-bold">{{ todayStats.remaining }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Counter Info -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                        <h3 class="text-white font-semibold text-lg mb-4">Info Loket</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-indigo-200 text-sm">Loket</p>
                                <p class="text-white font-semibold">{{ activeSession.counter.name }}</p>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm">Layanan</p>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <span 
                                        v-for="service in activeSession.counter.services" 
                                        :key="service.id_service"
                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-500/30 text-blue-200"
                                    >
                                        {{ service.letter_code }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm">Operator</p>
                                <p class="text-white font-semibold">{{ user.name }}</p>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm">Status</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500 text-white">
                                    <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                                    Aktif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

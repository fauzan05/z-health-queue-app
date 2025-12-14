<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import { 
    Clock, 
    Info, 
    Phone, 
    CheckCircle2, 
    Radio, 
    UserCog, 
    PartyPopper,
    Wifi,
    WifiOff,
    Users,
    Timer,
    Calendar,
    User,
    Building2
} from 'lucide-vue-next';
import dayjs from 'dayjs';
import 'dayjs/locale/id';

dayjs.locale('id');

const props = defineProps({
    tenant: Object,
    ticket: Object,
    currentQueue: Object,
    queueAhead: Number,
    completedQueues: Array,
});

const currentStatus = ref(props.currentQueue);
const queueAheadCount = ref(props.queueAhead);
const isConnected = ref(false);
const currentTime = ref(dayjs());
const echoChannel = ref(null);

// Update current time every second
const timeInterval = setInterval(() => {
    currentTime.value = dayjs();
}, 1000);

// Status configuration with Lucide icons
const statusConfig = {
    waiting: {
        title: 'Menunggu Giliran',
        color: 'text-yellow-600',
        bgColor: 'bg-yellow-50',
        borderColor: 'border-yellow-200',
        iconComponent: Clock,
        iconColor: 'text-yellow-500',
        description: 'Nomor Anda sedang dalam antrian',
    },
    called: {
        title: 'Dipanggil',
        color: 'text-blue-600',
        bgColor: 'bg-blue-50',
        borderColor: 'border-blue-200',
        iconComponent: Radio,
        iconColor: 'text-blue-500',
        description: 'Nomor Anda telah dipanggil, segera datang ke counter',
    },
    serving: {
        title: 'Sedang Dilayani',
        color: 'text-green-600',
        bgColor: 'bg-green-50',
        borderColor: 'border-green-200',
        iconComponent: UserCog,
        iconColor: 'text-green-500',
        description: 'Anda sedang dilayani',
    },
    completed: {
        title: 'Selesai',
        color: 'text-gray-600',
        bgColor: 'bg-gray-50',
        borderColor: 'border-gray-200',
        iconComponent: CheckCircle2,
        iconColor: 'text-gray-500',
        description: 'Layanan telah selesai',
    },
};

const currentStatusInfo = computed(() => {
    if (!currentStatus.value) {
        return statusConfig.completed;
    }
    return statusConfig[currentStatus.value.status] || statusConfig.waiting;
});

const estimatedWaitTime = computed(() => {
    if (!currentStatus.value || currentStatus.value.status !== 'waiting') {
        return 0;
    }
    return queueAheadCount.value * 5; // 5 minutes per queue
});

// Update queue status from WebSocket event
const updateQueueStatus = (queueEntry) => {
    if (queueEntry.status === 'completed' || queueEntry.status === 'cancelled' || queueEntry.status === 'no_show') {
        currentStatus.value = null;
        return;
    }

    currentStatus.value = {
        status: queueEntry.status,
        service: queueEntry.service,
        counter: queueEntry.counter,
        called_at: queueEntry.called_at,
    };

    // Recalculate queue ahead if status is waiting or called
    if (queueEntry.status === 'waiting' || queueEntry.status === 'called') {
        fetch(route('tenant.track.status', {
            tenant: props.tenant.slug,
            ticket: props.ticket.id_ticket,
        }))
        .then(res => res.json())
        .then(data => {
            queueAheadCount.value = data.queue_ahead || 0;
        })
        .catch(err => console.error('Error fetching queue ahead:', err));
    }
};

// Initialize WebSocket connection
const initializeWebSocket = () => {
    if (!window.Echo) {
        console.warn('Laravel Echo not initialized');
        return;
    }

    try {
        // Subscribe to tenant queue channel
        echoChannel.value = window.Echo.channel(`queue.${props.tenant.slug}`)
            .listen('QueueUpdated', (event) => {
                console.log('QueueUpdated event received:', event);
                
                // Check if the update is for this ticket
                if (event.queueEntry && event.queueEntry.id_ticket === props.ticket.id_ticket) {
                    updateQueueStatus(event.queueEntry);
                    
                    // Show notification based on action
                    if (event.action === 'called') {
                        showNotification('Nomor Anda Dipanggil!', 
                            `Silakan datang ke Counter ${event.queueEntry.counter?.counter_number}`);
                    }
                } else if (event.queueEntry && event.queueEntry.id_service === currentStatus.value?.service?.id_service) {
                    // Update queue ahead count for same service
                    if (currentStatus.value.status === 'waiting') {
                        fetch(route('tenant.track.status', {
                            tenant: props.tenant.slug,
                            ticket: props.ticket.id_ticket,
                        }))
                        .then(res => res.json())
                        .then(data => {
                            queueAheadCount.value = data.queue_ahead || 0;
                        })
                        .catch(err => console.error('Error fetching queue ahead:', err));
                    }
                }
            })
            .subscribed(() => {
                console.log('Successfully subscribed to queue channel');
                isConnected.value = true;
            })
            .error((error) => {
                console.error('WebSocket subscription error:', error);
                isConnected.value = false;
            });
    } catch (error) {
        console.error('Error initializing WebSocket:', error);
        isConnected.value = false;
    }
};

// Show browser notification
const showNotification = (title, body) => {
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(title, { body, icon: '/favicon.ico' });
    }
};

// Request notification permission
const requestNotificationPermission = () => {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
};

onMounted(() => {
    // Request notification permission
    requestNotificationPermission();
    
    // Initialize WebSocket connection
    initializeWebSocket();
});

onUnmounted(() => {
    // Clear time interval
    clearInterval(timeInterval);
    
    // Disconnect from WebSocket channel
    if (echoChannel.value) {
        window.Echo.leave(`queue.${props.tenant.slug}`);
        echoChannel.value = null;
    }
});

const formatTime = (datetime) => {
    return datetime ? dayjs(datetime).format('HH:mm') : '-';
};

const formatDate = (date) => {
    return date ? dayjs(date).format('DD MMMM YYYY') : '-';
};
</script>

<template>
    <Head :title="`Tracking Antrian - ${ticket.ticket_code}`" />

    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b">
            <div class="max-w-3xl mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div v-if="tenant.logo_path" class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                            <img :src="`/storage/${tenant.logo_path}`" :alt="tenant.name" class="w-full h-full object-contain">
                        </div>
                        <div v-else class="w-12 h-12 rounded-lg bg-blue-600 flex items-center justify-center">
                            <span class="text-white text-xl font-bold">{{ tenant.name.charAt(0) }}</span>
                        </div>
                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">{{ tenant.name }}</h1>
                            <p class="text-sm text-gray-500">Tracking Antrian</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div 
                            class="flex items-center gap-1.5 px-2 py-1 rounded-full text-xs"
                            :class="isConnected ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                        >
                            <Wifi v-if="isConnected" :size="14" />
                            <WifiOff v-else :size="14" />
                            <span>{{ isConnected ? 'Live' : 'Offline' }}</span>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500 flex items-center gap-1">
                                <Clock :size="14" />
                                {{ currentTime.format('HH:mm:ss') }}
                            </div>
                            <div class="text-xs text-gray-400 flex items-center gap-1">
                                <Calendar :size="12" />
                                {{ currentTime.format('DD MMM YYYY') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-3xl mx-auto px-4 py-6 space-y-4">
            <!-- Ticket Number Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-8 text-center">
                    <div class="text-white/80 text-sm font-medium mb-2">Nomor Antrian Anda</div>
                    <div class="text-white text-6xl font-bold tracking-wider mb-2">
                        {{ ticket.ticket_code }}
                    </div>
                    <div class="text-white/90 text-lg">
                        {{ ticket.target_service.name }}
                    </div>
                </div>
                
                <!-- Status Badge -->
                <div 
                    class="px-6 py-4 border-b"
                    :class="[currentStatusInfo.bgColor, currentStatusInfo.borderColor]"
                >
                    <div class="flex items-center justify-center gap-3">
                        <component 
                            :is="currentStatusInfo.iconComponent" 
                            :class="currentStatusInfo.iconColor"
                            :size="40"
                            :stroke-width="2"
                        />
                        <div class="text-center">
                            <div 
                                class="text-xl font-bold mb-1"
                                :class="currentStatusInfo.color"
                            >
                                {{ currentStatusInfo.title }}
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ currentStatusInfo.description }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Queue Info -->
                <div v-if="currentStatus" class="px-6 py-4 space-y-3">
                    <!-- Counter Info (if called or serving) -->
                    <div 
                        v-if="currentStatus.status === 'called' || currentStatus.status === 'serving'"
                        class="bg-blue-50 rounded-xl p-4 border-2 border-blue-200 animate-pulse"
                    >
                        <div class="text-center">
                            <div class="text-sm text-blue-600 font-medium mb-1">Silakan Datang ke</div>
                            <div class="text-4xl font-bold text-blue-700 mb-1">
                                Counter {{ currentStatus.counter?.counter_number || '-' }}
                            </div>
                            <div v-if="currentStatus.called_at" class="text-xs text-blue-500">
                                Dipanggil pada {{ currentStatus.called_at }}
                            </div>
                        </div>
                    </div>

                    <!-- Queue Ahead (if waiting) -->
                    <div 
                        v-if="currentStatus.status === 'waiting'"
                        class="grid grid-cols-2 gap-3"
                    >
                        <div class="bg-gray-50 rounded-xl p-4 text-center">
                            <Users :size="24" class="text-gray-400 mx-auto mb-2" />
                            <div class="text-3xl font-bold text-gray-700">{{ queueAheadCount }}</div>
                            <div class="text-xs text-gray-500 mt-1">Antrian di Depan</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 text-center">
                            <Timer :size="24" class="text-gray-400 mx-auto mb-2" />
                            <div class="text-3xl font-bold text-gray-700">{{ estimatedWaitTime }}</div>
                            <div class="text-xs text-gray-500 mt-1">Estimasi (menit)</div>
                        </div>
                    </div>

                    <!-- Service Info -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <Building2 :size="16" class="text-gray-400" />
                            <div class="text-xs text-gray-500">Layanan</div>
                        </div>
                        <div class="font-semibold text-gray-900">{{ currentStatus.service?.name }}</div>
                    </div>
                </div>

                <!-- No Active Queue -->
                <div v-else class="px-6 py-8 text-center">
                    <div class="flex justify-center mb-3">
                        <PartyPopper :size="64" class="text-green-500" />
                    </div>
                    <div class="text-lg font-semibold text-gray-900 mb-1">
                        Layanan Selesai
                    </div>
                    <div class="text-sm text-gray-500">
                        Terima kasih telah menggunakan layanan kami
                    </div>
                </div>

                <!-- Connection Status -->
                <div class="px-6 py-3 bg-gray-50 border-t flex items-center justify-center gap-2 text-xs">
                    <div 
                        class="w-2 h-2 rounded-full"
                        :class="isConnected ? 'bg-green-500' : 'bg-red-500'"
                    ></div>
                    <span :class="isConnected ? 'text-green-600' : 'text-red-600'">
                        {{ isConnected ? 'Terhubung (Real-time)' : 'Tidak Terhubung' }}
                    </span>
                </div>
            </div>

            <!-- Ticket Details -->
            <div class="bg-white rounded-2xl shadow-md p-6 space-y-3">
                <h3 class="font-semibold text-gray-900 mb-4">Detail Tiket</h3>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-gray-500 mb-1 flex items-center gap-1">
                            <Calendar :size="14" />
                            <span>Tanggal</span>
                        </div>
                        <div class="font-medium text-gray-900">
                            {{ formatDate(ticket.transaction_date) }}
                        </div>
                    </div>
                    <div>
                        <div class="text-gray-500 mb-1 flex items-center gap-1">
                            <Clock :size="14" />
                            <span>Waktu Check-in</span>
                        </div>
                        <div class="font-medium text-gray-900">
                            {{ formatTime(ticket.created_at) }} WIB
                        </div>
                    </div>
                    <div v-if="ticket.customer_name" class="col-span-2">
                        <div class="text-gray-500 mb-1 flex items-center gap-1">
                            <User :size="14" />
                            <span>Nama</span>
                        </div>
                        <div class="font-medium text-gray-900">{{ ticket.customer_name }}</div>
                    </div>
                </div>
            </div>

            <!-- History (if any) -->
            <div v-if="completedQueues && completedQueues.length > 0" class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Riwayat Layanan</h3>
                <div class="space-y-3">
                    <div 
                        v-for="queue in completedQueues" 
                        :key="queue.id_queue_entry"
                        class="flex items-center justify-between py-3 border-b last:border-b-0"
                    >
                        <div class="flex-1">
                            <div class="font-medium text-gray-900">{{ queue.service?.name }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                Counter {{ queue.counter?.counter_number || '-' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-green-600">Selesai</div>
                            <div class="text-xs text-gray-500">
                                {{ formatTime(queue.completed_at) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Notes -->
            <div class="bg-blue-50 rounded-2xl shadow-md p-6">
                <h3 class="font-semibold text-blue-900 mb-3 flex items-center gap-2">
                    <Info :size="20" class="text-blue-600" />
                    <span>Perhatian</span>
                </h3>
                <ul class="space-y-2 text-sm text-blue-800">
                    <li class="flex gap-2">
                        <CheckCircle2 :size="16" class="text-blue-600 flex-shrink-0 mt-0.5" />
                        <span>Status antrian diperbarui secara real-time melalui WebSocket</span>
                    </li>
                    <li class="flex gap-2">
                        <CheckCircle2 :size="16" class="text-blue-600 flex-shrink-0 mt-0.5" />
                        <span>Simpan halaman ini atau bookmark untuk tracking status Anda</span>
                    </li>
                    <li class="flex gap-2">
                        <CheckCircle2 :size="16" class="text-blue-600 flex-shrink-0 mt-0.5" />
                        <span>Anda akan mendapat notifikasi saat nomor dipanggil</span>
                    </li>
                    <li class="flex gap-2">
                        <CheckCircle2 :size="16" class="text-blue-600 flex-shrink-0 mt-0.5" />
                        <span>Segera datang ke counter saat nomor Anda dipanggil</span>
                    </li>
                    <li class="flex gap-2">
                        <CheckCircle2 :size="16" class="text-blue-600 flex-shrink-0 mt-0.5" />
                        <span>Harap tetap berada di area tunggu</span>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div v-if="tenant.phone" class="bg-white rounded-2xl shadow-md p-6 text-center">
                <div class="text-gray-500 text-sm mb-2">Butuh Bantuan?</div>
                <a 
                    :href="`tel:${tenant.phone}`"
                    class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors"
                >
                    <Phone :size="20" />
                    <span>{{ tenant.phone }}</span>
                </a>
            </div>
        </div>
    </div>
</template>

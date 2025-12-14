<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import { useQueueAudio } from '@/composables/useQueueAudio';

const props = defineProps({
    tenant: Object,
    currentQueue: Object,
    counterQueues: Array,
});

// Use data from props
const currentQueue = ref(props.currentQueue);
const counterQueues = ref(props.counterQueues || []);

// Audio setup
const { audioUnlocked, unlockAudio, playQueueCall, checkPreviousUnlock } = useQueueAudio();
const showAudioPrompt = ref(!checkPreviousUnlock());

// Convert YouTube URL to embed format with autoplay and loop
const getYouTubeEmbedUrl = (url) => {
    if (!url) return null;
    
    // Extract video ID from various YouTube URL formats
    let videoId = null;
    
    // Format: https://www.youtube.com/watch?v=VIDEO_ID
    const watchMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/);
    if (watchMatch) {
        videoId = watchMatch[1];
    }
    
    // Format: https://www.youtube.com/embed/VIDEO_ID
    const embedMatch = url.match(/youtube\.com\/embed\/([^&\n?#]+)/);
    if (embedMatch) {
        videoId = embedMatch[1];
    }
    
    if (!videoId) return null;
    
    // Use youtube-nocookie.com to reduce cookie warnings
    // Return embed URL with autoplay, loop, mute, and playlist (required for loop)
    return `https://www.youtube-nocookie.com/embed/${videoId}?autoplay=1&loop=1&playlist=${videoId}&mute=1&controls=0&modestbranding=1&rel=0`;
};

const videoEmbedUrl = computed(() => {
    return getYouTubeEmbedUrl(props.tenant?.video_link_path);
});

const handleUnlockAudio = async () => {
    const success = await unlockAudio();
    if (success) {
        showAudioPrompt.value = false;
        
        // Test audio after unlock
        const testLetterCode = 'A';
        const testNumber = '001';
        const testCounter = 'Loket 1';
        
        console.log('🎵 Playing test audio...');
        await playQueueCall(testLetterCode, testNumber, testCounter);
    }
};

onMounted(() => {
    // Setup WebSocket connection for real-time updates
    window.Echo.channel(`queue.${props.tenant.slug}`)
        .listen('.queue.updated', (e) => {
            console.log('Queue Updated Event:', e);
            
            // When queue is called, play audio and update display
            if (e.action === 'called' && e.queueEntry) {
                // Update current queue display (highlight utama)
                const letterCode = e.queueEntry.ticket?.target_service?.letter_code || 'A';
                const ticketNumber = String(e.queueEntry.ticket?.ticket_number || '000').padStart(props.tenant.ticket_padding_digits || 3, '0');
                const ticketCode = letterCode + ticketNumber;
                
                currentQueue.value = {
                    number: ticketCode,
                    service: e.queueEntry.service_name || e.queueEntry.ticket?.target_service?.name,
                    counter: e.counterName || 'Loket'
                };
                
                // Update counter queues - update the specific counter's queue
                const counterId = e.queueEntry.id_counter;
                const counterName = e.counterName || 'Loket';
                
                if (counterId) {
                    const existingIndex = counterQueues.value.findIndex(q => q.counter_id === counterId);
                    
                    if (existingIndex >= 0) {
                        counterQueues.value[existingIndex] = {
                            ...counterQueues.value[existingIndex],
                            number: ticketCode,
                            service: e.queueEntry.service_name || e.queueEntry.ticket?.target_service?.name,
                            status: 'called',
                            has_queue: true
                        };
                    }
                }
                
                // Play audio notification
                if (audioUnlocked.value) {
                    playQueueCall(letterCode, ticketNumber, counterName);
                }
            }
            
            // Update status when queue starts being served
            if (e.action === 'serving' && e.queueEntry) {
                const counterId = e.queueEntry.id_counter;
                
                if (counterId) {
                    const existingIndex = counterQueues.value.findIndex(q => q.counter_id === counterId);
                    
                    if (existingIndex >= 0) {
                        counterQueues.value[existingIndex].status = 'serving';
                    }
                }
            }
            
            // Clear counter queue when completed
            if ((e.action === 'completed' || e.action === 'transferred') && e.queueEntry) {
                const counterId = e.queueEntry.id_counter;
                
                if (counterId) {
                    const existingIndex = counterQueues.value.findIndex(q => q.counter_id === counterId);
                    
                    if (existingIndex >= 0) {
                        // Don't remove, just clear the queue data
                        counterQueues.value[existingIndex] = {
                            ...counterQueues.value[existingIndex],
                            number: null,
                            service: null,
                            status: null,
                            has_queue: false
                        };
                    }
                }
            }
        });
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-cyan-500 to-blue-600 flex flex-col">
        <Head :title="`Display Antrian - ${tenant.name}`" />

        <!-- Audio Unlock Overlay -->
        <div v-if="showAudioPrompt" class="fixed inset-0 bg-black/90 z-50 flex items-center justify-center backdrop-blur-sm">
            <div class="text-center max-w-md px-8">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-12 border-2 border-white/20">
                    <svg class="w-24 h-24 text-white mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                    </svg>
                    <h2 class="text-3xl font-bold text-white mb-4">Aktifkan Audio Display</h2>
                    <p class="text-cyan-100 mb-8 text-lg">
                        Klik tombol di bawah untuk mengaktifkan audio pemanggilan antrian.
                        <br><br>
                        <span class="text-sm text-cyan-200">Hanya perlu dilakukan sekali saat pertama kali membuka halaman.</span>
                    </p>
                    <button 
                        @click="handleUnlockAudio" 
                        class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white text-2xl font-bold py-6 px-12 rounded-xl shadow-2xl transform hover:scale-105 transition-all duration-200"
                    >
                        Aktifkan Audio
                    </button>
                </div>
            </div>
        </div>

        <!-- Header -->
        <header class="bg-white/10 backdrop-blur-sm border-b border-white/20 py-4 flex-shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <!-- Tenant Logo -->
                        <div v-if="tenant.logo_path" class="w-16 h-16">
                            <img :src="`/storage/${tenant.logo_path}`" :alt="tenant.name" class="w-full h-full object-contain rounded-lg" />
                        </div>
                        <h1 class="text-3xl font-bold text-white">{{ tenant.name }}</h1>
                    </div>
                    <div class="text-white text-xl">
                        {{ new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Display -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
            <!-- Top Section: Current Queue (Left) and Video (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Section: Current Queue - Large Display -->
                <div>
                    <h2 class="text-white text-2xl font-semibold mb-4 text-center">ANTRIAN SEKARANG</h2>
                    <div v-if="currentQueue" class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-3xl p-12 shadow-2xl border-4 border-white/30">
                        <div class="text-center">
                            <div class="mb-4">
                                <span class="text-white text-3xl font-semibold">{{ currentQueue.service }}</span>
                            </div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl py-8 px-12 mb-6 inline-block">
                                <p class="text-white text-9xl font-bold tracking-wider animate-pulse">
                                    {{ currentQueue.number }}
                                </p>
                            </div>
                            <div>
                                <span class="text-white text-4xl font-bold">{{ currentQueue.counter }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="bg-white/10 backdrop-blur-sm rounded-3xl p-12 shadow-2xl border-4 border-white/30">
                        <div class="text-center">
                            <p class="text-white text-4xl font-semibold">Tidak ada antrian yang sedang dilayani</p>
                        </div>
                    </div>
                </div>

                <!-- Right Section: Video -->
                <div class="flex items-center">
                    <div v-if="videoEmbedUrl" class="w-full pt-[40px]">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl overflow-hidden border-2 border-white/20">
                            <iframe
                                :src="videoEmbedUrl"
                                frameborder="0"
                                allow="autoplay; encrypted-media"
                                allowfullscreen
                                class="w-full aspect-video rounded-lg"
                            ></iframe>
                        </div>
                    </div>
                    <div v-else class="w-full bg-white/10 backdrop-blur-sm rounded-2xl p-12 border-2 border-white/20">
                        <div class="text-center">
                            <p class="text-white text-2xl font-semibold">Video tidak tersedia</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Counter Queues - Full Width -->
            <div>
                <!-- <h2 class="text-white text-2xl font-semibold mb-4 text-center">ANTRIAN PER LOKET</h2> -->
                <hr class="mb-5">
                <div v-if="counterQueues.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                    <div
                        v-for="queue in counterQueues"
                        :key="queue.counter_id"
                        :class="[
                            'bg-white/10 backdrop-blur-sm rounded-2xl p-4 border-2 transition-all',
                            queue.has_queue ? 'border-white/30 hover:bg-white/15 hover:scale-105' : 'border-white/10 opacity-60'
                        ]"
                    >
                        <div class="text-center">
                            <p class="text-white text-lg font-bold mb-2 truncate">{{ queue.counter }}</p>
                            <template v-if="queue.has_queue">
                                <p class="text-cyan-100 text-xs mb-2 truncate" :title="queue.service">{{ queue.service }}</p>
                                <p class="text-white text-2xl font-bold mb-2">{{ queue.number }}</p>
                                <span v-if="queue.status === 'serving'" class="inline-block px-2 py-1 bg-green-500/80 text-white text-xs font-semibold rounded-full">
                                    Sedang Dilayani
                                </span>
                                <span v-else-if="queue.status === 'called'" class="inline-block px-2 py-1 bg-yellow-500/80 text-white text-xs font-semibold rounded-full">
                                    Dipanggil
                                </span>
                            </template>
                            <template v-else>
                                <p class="text-cyan-200/70 text-sm mt-2">Tidak ada antrian</p>
                            </template>
                        </div>
                    </div>
                </div>
                <div v-else class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20">
                    <div class="text-center">
                        <p class="text-white text-xl font-semibold">Tidak ada loket aktif</p>
                    </div>
                </div>
            </div>

            <!-- Marquee Info -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20 overflow-hidden">
                <div class="marquee">
                    <p class="text-white text-xl inline-block animate-marquee whitespace-nowrap">
                        Selamat datang di {{ tenant.name }} • Mohon perhatikan nomor antrian Anda di layar • Harap tenang menunggu giliran dipanggil • Terima kasih atas kesabaran Anda
                    </p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white/5 backdrop-blur-sm py-4 flex-shrink-0 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-cyan-100 text-sm">
                    {{ new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                </p>
            </div>
        </footer>
    </div>
</template>

<style scoped>
@keyframes marquee {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}

.animate-marquee {
    animation: marquee 20s linear infinite;
}
</style>

<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import { useQueueAudio } from '@/composables/useQueueAudio';

const props = defineProps({
    tenant: Object,
    currentQueue: Object,
    upcomingQueues: Array,
});

// Use data from props
const currentQueue = ref(props.currentQueue);
const upcomingQueues = ref(props.upcomingQueues || []);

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
    
    // Return embed URL with autoplay, loop, mute, and playlist (required for loop)
    return `https://www.youtube.com/embed/${videoId}?autoplay=1&loop=1&playlist=${videoId}&mute=1&controls=0&modestbranding=1&rel=0`;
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
                // Update current queue display
                const letterCode = e.queueEntry.ticket?.target_service?.letter_code || 'A';
                const ticketNumber = String(e.queueEntry.ticket?.ticket_number || '000').padStart(props.tenant.ticket_padding_digits || 3, '0');
                const ticketCode = letterCode + ticketNumber;
                
                currentQueue.value = {
                    number: ticketCode,
                    service: e.queueEntry.service_name || e.queueEntry.ticket?.target_service?.name,
                    counter: e.counterName || 'Loket'
                };
                
                // Play audio notification
                if (audioUnlocked.value) {
                    playQueueCall(letterCode, ticketNumber, e.counterName || 'Loket');
                }
            }
            
            // Note: Current queue stays visible until next queue is called
            // Don't clear on 'completed' or 'transferred' - let it show until new 'called' event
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
                        🔊 Aktifkan Audio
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
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Two Column Layout: Queue (Left) and Video (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Left Section: Queue Display -->
                <div class="space-y-8">
                    <!-- Current Queue - Large Display -->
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

                    <!-- Upcoming Queues -->
                    <div>
                        <h2 class="text-white text-2xl font-semibold mb-4 text-center">ANTRIAN SELANJUTNYA</h2>
                        <div v-if="upcomingQueues.length > 0" class="grid grid-cols-1 gap-4">
                            <div
                                v-for="queue in upcomingQueues"
                                :key="queue.number"
                                class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border-2 border-white/20"
                            >
                                <div class="text-center">
                                    <p class="text-cyan-100 text-lg mb-2">{{ queue.service }}</p>
                                    <p class="text-white text-5xl font-bold mb-2">{{ queue.number }}</p>
                                    <p class="text-cyan-100 text-xl font-semibold">{{ queue.counter }}</p>
                                </div>
                            </div>
                        </div>
                        <div v-else class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20">
                            <div class="text-center">
                                <p class="text-white text-2xl font-semibold">Tidak ada antrian selanjutnya</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Section: Video -->
                <div class="flex items-center">
                    <div v-if="videoEmbedUrl" class="w-full">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border-2 border-white/20 overflow-hidden">
                            <div class="aspect-video w-full">
                                <iframe
                                    :src="videoEmbedUrl"
                                    frameborder="0"
                                    allow="autoplay; encrypted-media"
                                    allowfullscreen
                                    class="w-full h-full rounded-lg"
                                ></iframe>
                            </div>
                        </div>
                    </div>
                    <div v-else class="w-full bg-white/10 backdrop-blur-sm rounded-2xl p-12 border-2 border-white/20">
                        <div class="text-center">
                            <p class="text-white text-2xl font-semibold">Video tidak tersedia</p>
                        </div>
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

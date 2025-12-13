<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const props = defineProps({
    tenant: Object,
});

// Mock data - will be replaced with real-time data from API/WebSocket
const currentQueue = ref({
    number: 'A015',
    counter: 'Loket 1',
    service: 'Poli Umum'
});

const upcomingQueues = ref([
    { number: 'B008', counter: 'Loket 2', service: 'Poli Gigi' },
    { number: 'C012', counter: 'Loket 3', service: 'Farmasi' },
]);

onMounted(() => {
    // TODO: Setup WebSocket connection for real-time updates
    // Echo.channel(`tenant.${props.tenant.slug}.queue`)
    //     .listen('QueueUpdated', (e) => {
    //         currentQueue.value = e.queue;
    //     });
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-cyan-500 to-blue-600">
        <Head :title="`Display Antrian - ${tenant.name}`" />

        <!-- Header -->
        <header class="bg-white/10 backdrop-blur-sm border-b border-white/20 py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-white">{{ tenant.name }}</h1>
                    <div class="text-white text-xl">
                        {{ new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Display -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Current Queue - Large Display -->
            <div class="mb-8">
                <h2 class="text-white text-2xl font-semibold mb-4 text-center">ANTRIAN SEKARANG</h2>
                <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-3xl p-12 shadow-2xl border-4 border-white/30">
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
            </div>

            <!-- Upcoming Queues -->
            <div>
                <h2 class="text-white text-2xl font-semibold mb-4 text-center">ANTRIAN SELANJUTNYA</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div
                        v-for="queue in upcomingQueues"
                        :key="queue.number"
                        class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20"
                    >
                        <div class="text-center">
                            <p class="text-cyan-100 text-lg mb-2">{{ queue.service }}</p>
                            <p class="text-white text-6xl font-bold mb-3">{{ queue.number }}</p>
                            <p class="text-cyan-100 text-2xl font-semibold">{{ queue.counter }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marquee Info -->
            <div class="mt-8 bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20 overflow-hidden">
                <div class="marquee">
                    <p class="text-white text-xl inline-block animate-marquee whitespace-nowrap">
                        Selamat datang di {{ tenant.name }} • Mohon perhatikan nomor antrian Anda di layar • Harap tenang menunggu giliran dipanggil • Terima kasih atas kesabaran Anda
                    </p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="absolute bottom-0 w-full bg-white/5 backdrop-blur-sm py-4">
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

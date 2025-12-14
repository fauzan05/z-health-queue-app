<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    user: Object,
    tenant: Object,
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-500 to-blue-600">
        <Head :title="`Home - ${tenant.name}`" />

        <!-- Navbar -->
        <nav class="bg-white/10 backdrop-blur-sm border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <!-- Tenant Logo -->
                        <div v-if="tenant.logo_path" class="w-10 h-10">
                            <img :src="`/storage/${tenant.logo_path}`" :alt="tenant.name" class="w-full h-full object-contain rounded-lg" />
                        </div>
                        <h1 class="text-xl font-bold text-white">{{ tenant.name }}</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white">{{ user.name }}</span>
                        <Link href="/logout" method="post" as="button" class="text-white hover:text-blue-200">
                            Logout
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-white mb-3">Selamat Datang, Admin</h2>
                <p class="text-xl text-blue-100">Pilih menu yang ingin Anda akses</p>
            </div>

            <!-- Menu Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Dashboard Admin -->
                <Link 
                    :href="route('tenant.dashboard.index', { tenant: tenant.slug })"
                    class="group bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20 hover:border-white/40 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl"
                >
                    <div class="text-center">
                        <div class="mb-6 flex justify-center">
                            <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl p-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">Dashboard Admin</h3>
                        <p class="text-blue-100 mb-4">Kelola layanan, counter, operator, dan laporan</p>
                        <ul class="text-sm text-blue-200 space-y-1">
                            <li>• Kelola Layanan</li>
                            <li>• Kelola Counter</li>
                            <li>• Kelola Operator</li>
                            <li>• Laporan & Statistik</li>
                        </ul>
                    </div>
                </Link>

                <!-- Kiosk Layanan -->
                <Link 
                    :href="route('tenant.kiosk', { tenant: tenant.slug })"
                    class="group bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20 hover:border-white/40 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl"
                >
                    <div class="text-center">
                        <div class="mb-6 flex justify-center">
                            <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-2xl p-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">Kiosk Layanan</h3>
                        <p class="text-blue-100 mb-4">Ambil nomor antrian untuk pasien</p>
                        <ul class="text-sm text-blue-200 space-y-1">
                            <li>• Pilih Layanan</li>
                            <li>• Ambil Nomor Antrian</li>
                            <li>• Print Tiket</li>
                            <li>• Akses Public</li>
                        </ul>
                    </div>
                </Link>

                <!-- Display Monitor -->
                <Link 
                    :href="route('tenant.display', { tenant: tenant.slug })"
                    class="group bg-white/10 backdrop-blur-sm rounded-2xl p-8 border-2 border-white/20 hover:border-white/40 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl"
                >
                    <div class="text-center">
                        <div class="mb-6 flex justify-center">
                            <div class="bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl p-6 group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">Display Monitor</h3>
                        <p class="text-blue-100 mb-4">Lihat antrian yang sedang berjalan</p>
                        <ul class="text-sm text-blue-200 space-y-1">
                            <li>• Nomor Antrian Aktif</li>
                            <li>• Real-time Update</li>
                            <li>• Fullscreen Mode</li>
                            <li>• Akses Public</li>
                        </ul>
                    </div>
                </Link>
            </div>
        </main>
    </div>
</template>

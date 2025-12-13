<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    user: Object,
    tenant: Object,
});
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Current Queue Card -->
                <div class="lg:col-span-2">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8 border border-white/20 mb-6">
                        <h3 class="text-white font-semibold text-xl mb-6">Antrian Saat Ini</h3>
                        
                        <!-- Current Ticket Display -->
                        <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl p-12 text-center mb-6">
                            <p class="text-white text-lg mb-2">Nomor Antrian</p>
                            <p class="text-white text-8xl font-bold mb-2">A015</p>
                            <p class="text-white text-xl">Poli Umum</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-4">
                            <button class="bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                                <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Selesai
                            </button>
                            <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                                <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                </svg>
                                Panggil Berikutnya
                            </button>
                        </div>
                    </div>

                    <!-- Waiting Queue -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                        <h3 class="text-white font-semibold text-lg mb-4">Antrian Menunggu</h3>
                        <div class="space-y-3">
                            <div class="bg-white/10 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="text-white font-bold text-xl">A016</p>
                                    <p class="text-indigo-200 text-sm">Poli Umum</p>
                                </div>
                                <span class="text-indigo-200 text-sm">5 min ago</span>
                            </div>
                            <div class="bg-white/10 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="text-white font-bold text-xl">A017</p>
                                    <p class="text-indigo-200 text-sm">Poli Umum</p>
                                </div>
                                <span class="text-indigo-200 text-sm">8 min ago</span>
                            </div>
                            <div class="bg-white/10 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="text-white font-bold text-xl">A018</p>
                                    <p class="text-indigo-200 text-sm">Poli Umum</p>
                                </div>
                                <span class="text-indigo-200 text-sm">12 min ago</span>
                            </div>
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
                                <p class="text-white text-3xl font-bold">42</p>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm mb-1">Rata-rata Waktu</p>
                                <p class="text-white text-3xl font-bold">8 <span class="text-lg">min</span></p>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-sm mb-1">Antrian Tersisa</p>
                                <p class="text-white text-3xl font-bold">12</p>
                            </div>
                        </div>
                    </div>

                    <!-- Counter Info -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                        <h3 class="text-white font-semibold text-lg mb-4">Info Loket</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-indigo-200 text-sm">Loket</p>
                                <p class="text-white font-semibold">Loket 1</p>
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

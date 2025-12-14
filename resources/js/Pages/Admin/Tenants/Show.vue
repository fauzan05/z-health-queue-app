<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    tenant: Object,
    stats: Object,
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-purple-500 to-purple-600">
        <Head :title="`Detail Tenant - ${tenant.name}`" />

        <!-- Navbar -->
        <nav class="bg-white/10 backdrop-blur-sm border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <Link :href="route('admin.tenants.index')" class="text-white hover:text-purple-200">
                            ← Kembali
                        </Link>
                        <h1 class="text-xl font-bold text-white">Detail Tenant</h1>
                    </div>
                    <div class="flex items-center">
                        <Link :href="route('logout')" method="post" as="button" class="text-white hover:text-purple-200">
                            Logout
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-2">{{ tenant.name }}</h2>
                        <p class="text-purple-100">{{ tenant.slug }}</p>
                    </div>
                    <span 
                        :class="[
                            'px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2',
                            tenant.is_active ? 'bg-green-500/30 text-green-100' : 'bg-red-500/30 text-red-100'
                        ]"
                    >
                        <svg v-if="tenant.is_active" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <svg v-else class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        {{ tenant.is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-purple-200 text-sm font-medium mb-2">Total Antrian</h3>
                    <p class="text-4xl font-bold text-white">{{ stats.total_queues }}</p>
                    <p class="text-purple-300 text-xs mt-2">Semua waktu</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-purple-200 text-sm font-medium mb-2">Hari Ini</h3>
                    <p class="text-4xl font-bold text-white">{{ stats.today_queues }}</p>
                    <p class="text-purple-300 text-xs mt-2">{{ stats.today_completed }} selesai</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-purple-200 text-sm font-medium mb-2">Bulan Ini</h3>
                    <p class="text-4xl font-bold text-white">{{ stats.this_month_queues }}</p>
                    <p class="text-purple-300 text-xs mt-2">Total antrian</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-purple-200 text-sm font-medium mb-2">Users</h3>
                    <p class="text-4xl font-bold text-white">{{ tenant.users?.length || 0 }}</p>
                    <p class="text-purple-300 text-xs mt-2">Total pengguna</p>
                </div>
            </div>

            <!-- Tenant Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Basic Info -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-white font-semibold text-xl mb-4">Informasi Dasar</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-purple-200 text-sm">Nama Tenant</p>
                            <p class="text-white font-medium">{{ tenant.name }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Slug</p>
                            <p class="text-white font-medium">{{ tenant.slug }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Status</p>
                            <p class="text-white font-medium">{{ tenant.is_active ? 'Aktif' : 'Nonaktif' }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Terdaftar Sejak</p>
                            <p class="text-white font-medium">{{ formatDate(tenant.created_at) }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Video Link</p>
                            <p class="text-white font-medium break-all">{{ tenant.video_link_path || '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Admin Info -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-white font-semibold text-xl mb-4">Informasi Admin</h3>
                    <div v-if="tenant.admin" class="space-y-3">
                        <div>
                            <p class="text-purple-200 text-sm">Nama</p>
                            <p class="text-white font-medium">{{ tenant.admin.name }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Email</p>
                            <p class="text-white font-medium">{{ tenant.admin.email }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Role</p>
                            <p class="text-white font-medium">{{ tenant.admin.role?.name || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-purple-200 text-sm">Email Verified</p>
                            <p class="text-white font-medium">
                                <span :class="tenant.admin.email_verified_at ? 'text-green-300 flex items-center gap-1' : 'text-red-300 flex items-center gap-1'">
                                    <svg v-if="tenant.admin.email_verified_at" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg v-else class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ tenant.admin.email_verified_at ? 'Terverifikasi' : 'Belum Terverifikasi' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div v-else class="text-purple-200">
                        Admin belum ditentukan
                    </div>
                </div>
            </div>

            <!-- Services -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 mb-8">
                <h3 class="text-white font-semibold text-xl mb-4">Layanan ({{ tenant.services?.length || 0 }})</h3>
                <div v-if="tenant.services && tenant.services.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div 
                        v-for="service in tenant.services" 
                        :key="service.id_service"
                        class="bg-white/10 rounded-lg p-4"
                    >
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-white font-bold text-lg">{{ service.letter_code }}</span>
                            <span 
                                :class="[
                                    'px-2 py-1 rounded text-xs font-semibold',
                                    service.is_active ? 'bg-green-500/30 text-green-100' : 'bg-red-500/30 text-red-100'
                                ]"
                            >
                                {{ service.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-white font-medium">{{ service.name }}</p>
                        <p class="text-purple-200 text-sm mt-1 flex items-center gap-1">
                            <svg v-if="service.is_registration" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <svg v-else-if="service.flow_type === 'via_registration'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                            {{ service.is_registration ? 'Pendaftaran' : service.flow_type === 'via_registration' ? 'Via Pendaftaran' : 'Langsung' }}
                        </p>
                    </div>
                </div>
                <div v-else class="text-center py-8 text-purple-200">
                    Belum ada layanan
                </div>
            </div>

            <!-- Counters -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 mb-8">
                <h3 class="text-white font-semibold text-xl mb-4">Loket ({{ tenant.counters?.length || 0 }})</h3>
                <div v-if="tenant.counters && tenant.counters.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div 
                        v-for="counter in tenant.counters" 
                        :key="counter.id_counter"
                        class="bg-white/10 rounded-lg p-4"
                    >
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-white font-bold text-lg">{{ counter.name }}</span>
                            <span 
                                :class="[
                                    'px-2 py-1 rounded text-xs font-semibold',
                                    counter.is_active ? 'bg-green-500/30 text-green-100' : 'bg-red-500/30 text-red-100'
                                ]"
                            >
                                {{ counter.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div v-if="counter.services && counter.services.length > 0" class="flex flex-wrap gap-1 mt-2">
                            <span 
                                v-for="service in counter.services"
                                :key="service.id_service"
                                class="bg-blue-500/30 text-white text-xs font-bold px-2 py-1 rounded"
                            >
                                {{ service.letter_code }}
                            </span>
                        </div>
                        <p v-else class="text-purple-200 text-sm mt-2 italic">Belum ada layanan</p>
                    </div>
                </div>
                <div v-else class="text-center py-8 text-purple-200">
                    Belum ada loket
                </div>
            </div>

            <!-- Users -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                <h3 class="text-white font-semibold text-xl mb-4">Pengguna ({{ tenant.users?.length || 0 }})</h3>
                <div v-if="tenant.users && tenant.users.length > 0" class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-white/20">
                                <th class="px-4 py-2 text-left text-sm font-medium text-purple-200">Nama</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-purple-200">Email</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-purple-200">Role</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-purple-200">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            <tr v-for="user in tenant.users" :key="user.id_user">
                                <td class="px-4 py-3 text-sm text-white">{{ user.name }}</td>
                                <td class="px-4 py-3 text-sm text-white">{{ user.email }}</td>
                                <td class="px-4 py-3 text-sm text-white">{{ user.role?.name || '-' }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span 
                                        :class="[
                                            'px-2 py-1 rounded text-xs font-semibold',
                                            user.email_verified_at ? 'bg-green-500/30 text-green-100' : 'bg-yellow-500/30 text-yellow-100'
                                        ]"
                                    >
                                        {{ user.email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="text-center py-8 text-purple-200">
                    Belum ada pengguna
                </div>
            </div>
        </main>
    </div>
</template>

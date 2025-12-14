<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    user: Object,
    stats: Object,
    recent_tenants: Array,
    tenant_activity: Array,
});

const completionRate = computed(() => {
    if (!props.stats.today_queues) return 0;
    return Math.round((props.stats.today_completed / props.stats.today_queues) * 100);
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-purple-500 to-purple-600">
        <Head title="Super Admin Dashboard" />

        <!-- Navbar -->
        <nav class="bg-white/10 backdrop-blur-sm border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-white">Super Admin Dashboard</h1>
                    </div>
                    <div class="flex items-center">
                        <span class="text-white mr-4">{{ user.name }}</span>
                        <Link :href="route('logout')" method="post" as="button" class="text-white hover:text-purple-200">
                            Logout
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-white mb-2">Welcome, Super Admin</h2>
                <p class="text-purple-100">Manage all tenants and system-wide settings</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Tenants -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 hover:bg-white/20 transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">Total Tenants</h3>
                        <svg class="w-8 h-8 text-purple-200" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                            <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">{{ stats.total_tenants }}</p>
                    <p class="text-purple-200 text-sm mt-2">{{ stats.active_tenants }} aktif</p>
                </div>

                <!-- Total Users -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 hover:bg-white/20 transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">Total Users</h3>
                        <svg class="w-8 h-8 text-purple-200" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">{{ stats.total_users }}</p>
                    <p class="text-purple-200 text-sm mt-2">Semua tenant</p>
                </div>

                <!-- Today Queues -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 hover:bg-white/20 transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">Antrian Hari Ini</h3>
                        <svg class="w-8 h-8 text-purple-200" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">{{ stats.today_queues }}</p>
                    <p class="text-purple-200 text-sm mt-2">{{ stats.today_completed }} selesai</p>
                </div>

                <!-- Completion Rate -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 hover:bg-white/20 transition">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">Tingkat Selesai</h3>
                        <svg class="w-8 h-8 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">{{ completionRate }}%</p>
                    <p class="text-purple-200 text-sm mt-2">Hari ini</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 mb-8">
                <h3 class="text-white font-semibold text-xl mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <Link :href="route('admin.tenants.index')" class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        View All Tenants
                    </Link>
                    <Link :href="route('admin.tenants.create')" class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Register New Tenant
                    </Link>
                </div>
            </div>

            <!-- Recent Tenants & Activity Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Tenants -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-white font-semibold text-xl mb-4">Tenant Terbaru</h3>
                    <div v-if="recent_tenants && recent_tenants.length > 0" class="space-y-3">
                        <div 
                            v-for="tenant in recent_tenants" 
                            :key="tenant.id_tenant"
                            class="bg-white/10 rounded-lg p-4 hover:bg-white/20 transition"
                        >
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="text-white font-semibold">{{ tenant.name }}</h4>
                                    <p class="text-purple-200 text-sm">{{ tenant.slug }}</p>
                                </div>
                                <span 
                                    :class="[
                                        'px-2 py-1 rounded text-xs font-semibold',
                                        tenant.is_active ? 'bg-green-500/30 text-green-100' : 'bg-red-500/30 text-red-100'
                                    ]"
                                >
                                    {{ tenant.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-purple-200">Admin: {{ tenant.admin?.name || '-' }}</span>
                                <Link 
                                    :href="route('admin.tenants.show', tenant.id_tenant)"
                                    class="text-purple-300 hover:text-white transition flex items-center gap-1"
                                >
                                    Detail
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8">
                        <p class="text-purple-200">Belum ada tenant</p>
                    </div>
                </div>

                <!-- Tenant Activity -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <h3 class="text-white font-semibold text-xl mb-4">Aktivitas Tenant (Hari Ini)</h3>
                    <div v-if="tenant_activity && tenant_activity.length > 0" class="space-y-3">
                        <div 
                            v-for="tenant in tenant_activity" 
                            :key="tenant.id_tenant"
                            class="bg-white/10 rounded-lg p-4 hover:bg-white/20 transition"
                        >
                            <div class="flex justify-between items-center">
                                <div class="flex-1">
                                    <h4 class="text-white font-semibold">{{ tenant.name }}</h4>
                                    <p class="text-purple-200 text-sm">{{ tenant.slug }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-white">{{ tenant.today_queues || 0 }}</p>
                                    <p class="text-purple-200 text-xs">antrian</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8">
                        <p class="text-purple-200">Belum ada aktivitas hari ini</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

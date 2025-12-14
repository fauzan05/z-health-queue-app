<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    tenants: Object,
    filters: Object,
});

const searchQuery = ref(props.filters?.search || '');

const search = () => {
    router.get(route('admin.tenants.index'), {
        search: searchQuery.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const toggleStatus = (tenant) => {
    if (confirm(`Yakin ${tenant.is_active ? 'menonaktifkan' : 'mengaktifkan'} tenant ${tenant.name}?`)) {
        router.post(route('admin.tenants.toggle-status', tenant.id_tenant), {}, {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-purple-500 to-purple-600">
        <Head title="Kelola Tenants - Super Admin" />

        <!-- Navbar -->
        <nav class="bg-white/10 backdrop-blur-sm border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <Link :href="route('admin.dashboard')" class="text-white hover:text-purple-200">
                            ← Dashboard
                        </Link>
                        <h1 class="text-xl font-bold text-white">Kelola Tenants</h1>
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
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-2">Daftar Tenants</h2>
                    <p class="text-purple-100">Kelola semua tenant dalam sistem</p>
                </div>
                <Link :href="route('admin.tenants.create')" class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Tenant Baru
                </Link>
            </div>

            <!-- Search Bar -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20 mb-6">
                <div class="flex gap-4">
                    <input
                        v-model="searchQuery"
                        @keyup.enter="search"
                        type="text"
                        placeholder="Cari nama atau slug tenant..."
                        class="flex-1 bg-white/20 border border-white/30 rounded-lg px-4 py-2 text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                    />
                    <button @click="search" class="bg-white/20 hover:bg-white/30 text-white font-semibold px-6 py-2 rounded-lg transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Cari
                    </button>
                </div>
            </div>

            <!-- Tenants Table -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/20">
                        <thead class="bg-white/10">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    No
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    Tenant
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    Admin
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    Statistik
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    Terdaftar
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            <tr v-for="(tenant, index) in tenants.data" :key="tenant.id_tenant" class="hover:bg-white/5">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                    {{ tenants.from + index }}
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-white">{{ tenant.name }}</div>
                                        <div class="text-sm text-purple-200">{{ tenant.slug }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-white">{{ tenant.admin?.name || '-' }}</div>
                                    <div class="text-sm text-purple-200">{{ tenant.admin?.email || '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span 
                                        :class="[
                                            'px-3 py-1 rounded-full text-xs font-semibold',
                                            tenant.is_active ? 'bg-green-500/30 text-green-100' : 'bg-red-500/30 text-red-100'
                                        ]"
                                    >
                                        {{ tenant.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-white space-y-1">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                            </svg>
                                            {{ tenant.users_count }} users
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ tenant.services_count }} layanan
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                            </svg>
                                            {{ tenant.counters_count }} loket
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                    {{ formatDate(tenant.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex gap-2">
                                        <Link 
                                            :href="route('admin.tenants.show', tenant.id_tenant)"
                                            class="bg-blue-500/30 hover:bg-blue-500/50 text-white px-3 py-1 rounded transition"
                                        >
                                            Detail
                                        </Link>
                                        <button 
                                            @click="toggleStatus(tenant)"
                                            :class="[
                                                'px-3 py-1 rounded transition',
                                                tenant.is_active 
                                                    ? 'bg-red-500/30 hover:bg-red-500/50 text-white' 
                                                    : 'bg-green-500/30 hover:bg-green-500/50 text-white'
                                            ]"
                                        >
                                            {{ tenant.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!tenants.data || tenants.data.length === 0">
                                <td colspan="7" class="px-6 py-4 text-center text-white">
                                    Tidak ada data tenant
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="tenants.last_page > 1" class="bg-white/10 px-6 py-4 flex items-center justify-between border-t border-white/20">
                    <div class="text-sm text-white">
                        Menampilkan {{ tenants.from }} - {{ tenants.to }} dari {{ tenants.total }} data
                    </div>
                    <div class="flex gap-2">
                        <Link
                            v-for="link in tenants.links"
                            :key="link.label"
                            :href="link.url"
                            :class="[
                                'px-3 py-1 rounded text-sm',
                                link.active 
                                    ? 'bg-white/30 text-white font-semibold' 
                                    : link.url 
                                        ? 'bg-white/10 text-white hover:bg-white/20' 
                                        : 'bg-white/5 text-purple-300 cursor-not-allowed'
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

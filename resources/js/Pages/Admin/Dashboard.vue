<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    user: Object,
});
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Tenants -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">Total Tenants</h3>
                        <svg class="w-8 h-8 text-purple-200" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">0</p>
                    <p class="text-purple-200 text-sm mt-2">Active tenants</p>
                </div>

                <!-- Total Users -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">Total Users</h3>
                        <svg class="w-8 h-8 text-purple-200" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">0</p>
                    <p class="text-purple-200 text-sm mt-2">Across all tenants</p>
                </div>

                <!-- System Status -->
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white font-semibold">System Status</h3>
                        <svg class="w-8 h-8 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-white">Operational</p>
                    <p class="text-purple-200 text-sm mt-2">All systems running</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                <h3 class="text-white font-semibold text-xl mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition">
                        + Create New Tenant
                    </button>
                    <button class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition">
                        View All Tenants
                    </button>
                    <button class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition">
                        System Analytics
                    </button>
                    <button class="bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition">
                        System Settings
                    </button>
                </div>
            </div>
        </main>
    </div>
</template>

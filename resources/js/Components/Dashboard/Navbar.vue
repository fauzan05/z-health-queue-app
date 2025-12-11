<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { useSidebar } from '@/composables/useSidebar';
import { computed } from 'vue';

const { sidebarCollapsed, toggleMobileSidebar } = useSidebar();
const page = usePage();

const user = computed(() => page.props.auth?.user);

const showUserMenu = computed(() => false);

const toggleUserMenu = () => {
    // Toggle user menu dropdown
};
</script>

<template>
    <nav 
        :class="[
            'fixed top-0 right-0 left-0 z-30 bg-white/10 backdrop-blur-lg border-b border-white/20 transition-all duration-300',
            sidebarCollapsed ? 'lg:left-20' : 'lg:left-64'
        ]"
    >
        <div class="px-4 lg:px-6">
            <div class="flex items-center justify-between h-16">
                <!-- Left Side: Hamburger Menu (Mobile) -->
                <button
                    @click="toggleMobileSidebar"
                    class="lg:hidden p-2 rounded-lg text-white hover:bg-white/10 transition"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Search Bar -->
                <div class="hidden md:flex flex-1 max-w-md ml-4">
                    <div class="relative w-full">
                        <input
                            type="text"
                            placeholder="Search..."
                            class="w-full pl-10 pr-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-blue-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:bg-white/20 transition"
                        />
                        <svg class="absolute left-3 top-2.5 w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Right Side: Icons & User Profile -->
                <div class="flex items-center space-x-3 ml-auto">
                    <!-- Notifications -->
                    <button class="relative p-2 rounded-lg text-white hover:bg-white/10 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    <!-- User Profile -->
                    <div class="relative">
                        <button class="flex items-center space-x-3 p-2 rounded-lg hover:bg-white/10 transition">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-medium text-white">{{ user?.name || 'User' }}</p>
                                <p class="text-xs text-blue-100">{{ user?.email || 'user@example.com' }}</p>
                            </div>
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold text-sm">
                                {{ user?.name?.charAt(0).toUpperCase() || 'U' }}
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

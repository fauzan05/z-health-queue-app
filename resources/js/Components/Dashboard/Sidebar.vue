<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { useSidebar } from '@/composables/useSidebar';
import { computed } from 'vue';

const { sidebarCollapsed, mobileSidebarOpen, toggleSidebar, closeMobileSidebar } = useSidebar();
const page = usePage();

// Get tenant data
const tenant = computed(() => page.props.tenant);

// Get tenant slug from route params
const tenantSlug = computed(() => {
    return route().params.tenant || tenant.value?.slug;
});

// Get tenant logo URL
const tenantLogo = computed(() => {
    if (tenant.value?.logo_path) {
        return `/storage/${tenant.value.logo_path}`;
    }
    return null;
});

// Helper function to generate route with tenant parameter
const getRoute = (routeName) => {
    if (!routeName) return null;
    if (tenantSlug.value) {
        return route(routeName, { tenant: tenantSlug.value });
    }
    return route(routeName);
};

const menuItems = [
    { name: 'Dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', route: 'tenant.dashboard.index', active: true },
    { name: 'Layanan', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', route: 'tenant.dashboard.services.index', active: false },
    { name: 'Loket', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', route: 'tenant.dashboard.counters.index', active: false },
    { name: 'Antrian', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', route: 'tenant.dashboard.queues.index', active: false },
    { name: 'Operator', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', route: 'tenant.dashboard.operators.index', active: false },
    { name: 'Pengaturan', icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', route: 'tenant.dashboard.settings.index', active: false },
];

const isActiveRoute = (item) => {
    if (!item.route) return false;
    return route().current(item.route);
};
</script>

<template>
    <!-- Desktop Sidebar -->
    <aside
        :class="[
            'fixed top-0 left-0 z-40 h-screen transition-all duration-300',
            sidebarCollapsed ? 'w-20' : 'w-64',
            'hidden lg:block'
        ]"
    >
        <div class="h-full bg-white/10 backdrop-blur-lg border-r border-white/20 flex flex-col">
            <!-- Logo & Brand -->
            <div class="flex items-center justify-between p-4 border-b border-white/20">
                <div class="flex items-center space-x-3">
                    <!-- Tenant Logo or Default Icon -->
                    <div v-if="tenantLogo" class="w-10 h-10 flex-shrink-0">
                        <img :src="tenantLogo" :alt="tenant?.name" class="w-full h-full object-contain rounded-lg" />
                    </div>
                    <div v-else class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl p-2 shadow-lg flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 18c-4 0-7-3-7-7V8.3l7-3.11V20z"/>
                        </svg>
                    </div>
                    <span v-show="!sidebarCollapsed" class="text-xl font-bold text-white truncate">{{ tenant?.name || 'Z-Health' }}</span>
                </div>
                <button
                    @click="toggleSidebar"
                    class="p-1.5 rounded-lg text-white hover:bg-white/10 transition bg-white/40"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="sidebarCollapsed ? 'M13 5l7 7-7 7M5 5l7 7-7 7' : 'M11 19l-7-7 7-7m8 14l-7-7 7-7'"/>
                    </svg>
                </button>
            </div>

            <!-- Menu Items -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <component
                    v-for="item in menuItems"
                    :key="item.name"
                    :is="item.route ? Link : 'button'"
                    :href="item.route ? getRoute(item.route) : null"
                    :class="[
                        'flex items-center px-3 py-3 rounded-lg transition-all duration-200 w-full',
                        isActiveRoute(item)
                            ? 'bg-white/20 text-white shadow-lg'
                            : 'text-blue-100 hover:bg-white/10 hover:text-white',
                        sidebarCollapsed ? 'justify-center' : 'space-x-3',
                        !item.route ? 'cursor-not-allowed opacity-50' : ''
                    ]"
                    :title="sidebarCollapsed ? item.name : ''"
                >
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon"/>
                    </svg>
                    <span v-show="!sidebarCollapsed" class="text-sm font-medium">{{ item.name }}</span>
                </component>
            </nav>

            <!-- Logout Button -->
            <div class="p-3 border-t border-white/20">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    :class="[
                        'w-full flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-red-500/20 hover:text-white transition-all duration-200',
                        sidebarCollapsed ? 'justify-center' : 'space-x-3'
                    ]"
                    :title="sidebarCollapsed ? 'Logout' : ''"
                >
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span v-show="!sidebarCollapsed" class="text-sm font-medium">Logout</span>
                </Link>
            </div>
        </div>
    </aside>

    <!-- Mobile Sidebar Overlay -->
    <Transition
        enter-active-class="transition-opacity duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-show="mobileSidebarOpen"
            @click="closeMobileSidebar"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden"
        ></div>
    </Transition>

    <!-- Mobile Sidebar -->
    <Transition
        enter-active-class="transition-transform duration-300"
        enter-from-class="-translate-x-full"
        enter-to-class="translate-x-0"
        leave-active-class="transition-transform duration-300"
        leave-from-class="translate-x-0"
        leave-to-class="-translate-x-full"
    >
        <aside
            v-show="mobileSidebarOpen"
            class="fixed top-0 left-0 z-50 w-64 h-screen lg:hidden"
        >
            <div class="h-full bg-white/10 backdrop-blur-lg border-r border-white/20 flex flex-col">
                <!-- Logo & Brand -->
                <div class="flex items-center justify-between p-4 border-b border-white/20">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl p-2 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 18c-4 0-7-3-7-7V8.3l7-3.11V20z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">Z-Health</span>
                    </div>
                    <button
                        @click="closeMobileSidebar"
                        class="p-1.5 rounded-lg text-white hover:bg-white/10 transition"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Menu Items -->
                <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                    <component
                        v-for="item in menuItems"
                        :key="item.name"
                        :is="item.route ? Link : 'button'"
                        :href="item.route ? getRoute(item.route) : null"
                        @click="item.route ? closeMobileSidebar() : null"
                        :class="[
                            'flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 w-full text-left',
                            isActiveRoute(item)
                                ? 'bg-white/20 text-white shadow-lg'
                                : 'text-blue-100 hover:bg-white/10 hover:text-white',
                            !item.route ? 'cursor-not-allowed opacity-50' : ''
                        ]"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon"/>
                        </svg>
                        <span class="text-sm font-medium">{{ item.name }}</span>
                    </component>
                </nav>

                <!-- Logout Button -->
                <div class="p-3 border-t border-white/20">
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="w-full flex items-center space-x-3 px-3 py-3 rounded-lg text-blue-100 hover:bg-red-500/20 hover:text-white transition-all duration-200"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="text-sm font-medium">Logout</span>
                    </Link>
                </div>
            </div>
        </aside>
    </Transition>
</template>

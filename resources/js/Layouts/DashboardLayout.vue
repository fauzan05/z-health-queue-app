<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Dashboard/Navbar.vue';
import Sidebar from '@/Components/Dashboard/Sidebar.vue';
import Footer from '@/Components/Dashboard/Footer.vue';
import { useSidebar } from '@/composables/useSidebar';

defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
});

const { sidebarCollapsed } = useSidebar();
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-500 to-blue-600">
        <Head :title="title" />

        <!-- Sidebar -->
        <Sidebar />

        <!-- Main Content Wrapper -->
        <div
            :class="[
                'transition-all duration-300',
                sidebarCollapsed ? 'lg:ml-20' : 'lg:ml-64'
            ]"
        >
            <!-- Navbar -->
            <Navbar />

            <!-- Main Content -->
            <main class="pt-16 pb-20 px-4 lg:px-6 min-h-screen">
                <div class="max-w-7xl mx-auto py-6">
                    <slot />
                </div>
            </main>

            <!-- Footer -->
            <Footer />
        </div>
    </div>
</template>

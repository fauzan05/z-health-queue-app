<script setup>
import { useSidebar } from '@/composables/useSidebar';

const { sidebarCollapsed } = useSidebar();
const currentYear = new Date().getFullYear();
</script>

<template>
    <footer
        :class="[
            'fixed bottom-0 right-0 transition-all duration-300 bg-white/5 backdrop-blur-sm border-t border-white/10',
            sidebarCollapsed ? 'left-20' : 'left-0 lg:left-64'
        ]"
    >
        <div class="px-6 py-4">
            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-blue-100">
                <p>&copy; {{ currentYear }} Z-Health Queue App. All rights reserved.</p>
                <div class="flex items-center space-x-4 mt-2 sm:mt-0">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <span class="text-white/30">•</span>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
</template>

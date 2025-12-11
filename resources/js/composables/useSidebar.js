import { ref } from 'vue';

const sidebarCollapsed = ref(false);
const mobileSidebarOpen = ref(false);

export function useSidebar() {
    const toggleSidebar = () => {
        sidebarCollapsed.value = !sidebarCollapsed.value;
    };

    const toggleMobileSidebar = () => {
        mobileSidebarOpen.value = !mobileSidebarOpen.value;
    };

    const closeMobileSidebar = () => {
        mobileSidebarOpen.value = false;
    };

    return {
        sidebarCollapsed,
        mobileSidebarOpen,
        toggleSidebar,
        toggleMobileSidebar,
        closeMobileSidebar,
    };
}

<script setup>
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'Konfirmasi',
    },
    message: {
        type: String,
        required: true,
    },
    confirmText: {
        type: String,
        default: 'Ya, Hapus',
    },
    cancelText: {
        type: String,
        default: 'Batal',
    },
    isLoading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'confirm']);

const close = () => {
    if (!props.isLoading) {
        emit('close');
    }
};

const confirm = () => {
    emit('confirm');
};
</script>

<template>
    <TransitionRoot appear :show="show" as="template">
        <Dialog as="div" @close="close" class="relative z-50">
            <TransitionChild
                as="template"
                enter="duration-300 ease-out"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="duration-200 ease-in"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" />
            </TransitionChild>

            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <TransitionChild
                        as="template"
                        enter="duration-300 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-200 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-md transform overflow-hidden rounded-2xl bg-gradient-to-br from-red-500 to-red-600 p-6 text-left align-middle shadow-2xl transition-all">
                            <!-- Icon Warning -->
                            <div class="flex items-center justify-center mb-4">
                                <div class="rounded-full bg-white/20 p-3">
                                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Title -->
                            <DialogTitle as="h3" class="text-2xl font-bold text-white text-center mb-2">
                                {{ title }}
                            </DialogTitle>

                            <!-- Message -->
                            <p class="text-white/90 text-center mb-6">
                                {{ message }}
                            </p>

                            <!-- Actions -->
                            <div class="flex items-center justify-center space-x-3">
                                <SecondaryButton 
                                    type="button" 
                                    @click="close" 
                                    :disabled="isLoading"
                                    class="min-w-[100px]"
                                >
                                    {{ cancelText }}
                                </SecondaryButton>
                                <button
                                    type="button"
                                    @click="confirm"
                                    :disabled="isLoading"
                                    class="min-w-[100px] inline-flex justify-center rounded-md border border-transparent bg-white px-4 py-2 text-sm font-medium text-red-600 hover:bg-white/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition"
                                >
                                    {{ isLoading ? 'Menghapus...' : confirmText }}
                                </button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

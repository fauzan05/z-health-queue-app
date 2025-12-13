<script setup>
import { ref, watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    show: Boolean,
    operator: Object,
    counters: Array,
});

const emit = defineEmits(['close']);

const isEditing = computed(() => !!props.operator);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const closeModal = () => {
    emit('close');
    form.reset();
    form.clearErrors();
};

watch(() => props.show, (newVal) => {
    if (newVal && props.operator) {
        form.name = props.operator.name;
        form.email = props.operator.email;
        form.password = '';
        form.password_confirmation = '';
    } else if (newVal && !props.operator) {
        form.reset();
    }
});

const submit = () => {
    if (isEditing.value) {
        form.put(route('tenant.dashboard.operators.update', {
            tenant: route().params.tenant,
            operator: props.operator.id_user,
        }), {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
        });
    } else {
        form.post(route('tenant.dashboard.operators.store', {
            tenant: route().params.tenant,
        }), {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
        });
    }
};
</script>

<template>
    <TransitionRoot as="template" :show="show">
        <Dialog as="div" class="relative z-50" @close="closeModal">
            <TransitionChild
                as="template"
                enter="ease-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in duration-200"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="ease-out duration-300"
                        enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        enter-to="opacity-100 translate-y-0 sm:scale-100"
                        leave="ease-in duration-200"
                        leave-from="opacity-100 translate-y-0 sm:scale-100"
                        leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    >
                        <DialogPanel class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-6 shadow-2xl transition-all">
                            <!-- Close Button -->
                            <button
                                @click="closeModal"
                                class="absolute right-4 top-4 text-white/80 hover:text-white transition"
                            >
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <!-- Header -->
                            <div class="mb-6">
                                <DialogTitle as="h3" class="text-2xl font-bold text-white">
                                    {{ isEditing ? 'Edit Operator' : 'Tambah Operator' }}
                                </DialogTitle>
                                <p class="mt-1 text-sm text-blue-100">
                                    {{ isEditing ? 'Perbarui informasi operator' : 'Tambahkan operator baru' }}
                                </p>
                            </div>

                            <form @submit.prevent="submit" class="space-y-4">
                                <!-- Nama -->
                                <div>
                                    <InputLabel for="name" value="Nama Lengkap" class="text-white" />
                                    <TextInput
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                        placeholder="Masukkan nama operator"
                                        required
                                    />
                                    <InputError :message="form.errors.name" class="mt-2 text-red-200" />
                                </div>

                                <!-- Email -->
                                <div>
                                    <InputLabel for="email" value="Email" class="text-white" />
                                    <TextInput
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                        placeholder="operator@example.com"
                                        required
                                    />
                                    <InputError :message="form.errors.email" class="mt-2 text-red-200" />
                                </div>

                                <!-- Password -->
                                <div>
                                    <InputLabel for="password" :value="isEditing ? 'Password Baru (Kosongkan jika tidak ingin mengubah)' : 'Password'" class="text-white" />
                                    <TextInput
                                        id="password"
                                        v-model="form.password"
                                        type="password"
                                        class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                        placeholder="••••••••"
                                        :required="!isEditing"
                                    />
                                    <InputError :message="form.errors.password" class="mt-2 text-red-200" />
                                </div>

                                <!-- Konfirmasi Password -->
                                <div>
                                    <InputLabel for="password_confirmation" value="Konfirmasi Password" class="text-white" />
                                    <TextInput
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        type="password"
                                        class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                        placeholder="••••••••"
                                        :required="!isEditing || form.password"
                                    />
                                    <InputError :message="form.errors.password_confirmation" class="mt-2 text-red-200" />
                                </div>

                                <!-- Buttons -->
                                <div class="flex justify-end space-x-3 pt-4">
                                    <button
                                        type="button"
                                        @click="closeModal"
                                        class="px-4 py-2 rounded-lg bg-white/10 text-white hover:bg-white/20 transition border border-white/20"
                                        :disabled="form.processing"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-lg bg-white text-blue-600 hover:bg-blue-50 transition font-medium flex items-center disabled:opacity-50"
                                        :disabled="form.processing"
                                    >
                                        <svg
                                            v-if="form.processing"
                                            class="animate-spin -ml-1 mr-2 h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                        >
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        {{ isEditing ? 'Perbarui' : 'Simpan' }}
                                    </button>
                                </div>
                            </form>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

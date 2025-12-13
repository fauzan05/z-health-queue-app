<script setup>
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    tenant: Object,
    counter: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);
const page = usePage();

const isEdit = computed(() => !!props.counter);
const availableServices = computed(() => page.props.services || []);

const form = useForm({
    name: '',
    is_active: true,
    services: [],
});

// Watch for counter changes to populate form
watch(() => props.counter, (newCounter) => {
    if (newCounter) {
        form.name = newCounter.name || '';
        form.is_active = newCounter.is_active ?? true;
        // Extract service IDs from counter.services relationship
        form.services = newCounter.services ? newCounter.services.map(s => s.id_service) : [];
    } else {
        form.reset();
        form.is_active = true;
        form.services = [];
    }
}, { immediate: true });

const toggleService = (serviceId) => {
    const index = form.services.indexOf(serviceId);
    if (index > -1) {
        form.services.splice(index, 1);
    } else {
        form.services.push(serviceId);
    }
};

const isServiceSelected = (serviceId) => {
    return form.services.includes(serviceId);
};

const submit = () => {
    if (isEdit.value) {
        form.put(route('tenant.dashboard.counters.update', { 
            tenant: props.tenant.slug, 
            counter: props.counter.id_counter 
        }), {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
                form.reset();
            },
        });
    } else {
        form.post(route('tenant.dashboard.counters.store', { tenant: props.tenant.slug }), {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
                form.reset();
            },
        });
    }
};

const closeModal = () => {
    emit('close');
    form.reset();
    form.clearErrors();
};
</script>

<template>
    <TransitionRoot appear :show="show" as="template">
        <Dialog as="div" @close="closeModal" class="relative z-50">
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
                        <DialogPanel class="w-full max-w-2xl transform overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-6 text-left align-middle shadow-2xl transition-all">
                            <!-- Header with Close Button -->
                            <div class="mb-6 flex items-start justify-between">
                                <div class="flex-1">
                                    <DialogTitle as="h3" class="text-2xl font-bold text-white mb-2">
                                        {{ isEdit ? 'Edit Loket' : 'Tambah Loket Baru' }}
                                    </DialogTitle>
                                    <p class="text-blue-100">
                                        {{ isEdit ? 'Perbarui informasi loket dan layanan' : 'Tambahkan loket baru dan tentukan layanan yang dilayani' }}
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    @click="closeModal"
                                    class="rounded-lg p-1 text-white/70 hover:text-white hover:bg-white/10 transition-colors"
                                >
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Global Error Display -->
                            <div v-if="form.errors.error || form.errors.services" class="mb-4 p-4 bg-red-500/20 border border-red-400/30 rounded-lg">
                                <div v-if="form.errors.error" class="text-red-100 text-sm mb-2 last:mb-0">
                                    {{ form.errors.error }}
                                </div>
                                <div v-if="form.errors.services" class="text-red-100 text-sm mb-2 last:mb-0">
                                    {{ form.errors.services }}
                                </div>
                            </div>

                            <!-- Form -->
                            <form @submit.prevent="submit" class="space-y-6">
                                <!-- Nama Loket -->
                                <div>
                                    <InputLabel for="name" value="Nama Loket" class="text-white" />
                                    <TextInput
                                        id="name"
                                        type="text"
                                        v-model="form.name"
                                        placeholder="Contoh: Loket 1, Meja Dokter A"
                                        class="mt-2 block w-full"
                                        required
                                    />
                                    <InputError :message="form.errors.name" class="mt-2" />
                                </div>

                                <!-- Status -->
                                <div>
                                    <InputLabel value="Status" class="text-white" />
                                    <label class="mt-2 flex items-center space-x-3 cursor-pointer group">
                                        <div class="relative">
                                            <input
                                                type="checkbox"
                                                v-model="form.is_active"
                                                class="sr-only peer"
                                            />
                                            <div class="w-11 h-6 bg-blue-900/50 rounded-full peer peer-checked:bg-green-500 peer-focus:ring-2 peer-focus:ring-white/20 transition-all"></div>
                                            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-5 shadow-lg"></div>
                                        </div>
                                        <span class="text-white font-medium">
                                            {{ form.is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </label>
                                    <p class="mt-2 text-sm text-blue-100">
                                        Loket yang aktif dapat menerima antrian dan ditampilkan di sistem.
                                    </p>
                                </div>

                                <!-- Layanan yang Dilayani -->
                                <div>
                                    <InputLabel value="Layanan yang Dilayani" class="text-white" />
                                    <div class="mt-2 bg-blue-900/30 border border-blue-400/30 rounded-lg p-4 max-h-64 overflow-y-auto space-y-2">
                                        <div 
                                            v-if="availableServices.length === 0"
                                            class="text-blue-100 text-center py-4"
                                        >
                                            Tidak ada layanan tersedia. Silakan tambah layanan terlebih dahulu.
                                        </div>
                                        <label
                                            v-for="service in availableServices"
                                            :key="service.id_service"
                                            class="flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-400/20 transition-colors cursor-pointer group"
                                        >
                                            <input
                                                type="checkbox"
                                                :checked="isServiceSelected(service.id_service)"
                                                @change="toggleService(service.id_service)"
                                                class="w-5 h-5 rounded border-blue-300/50 bg-blue-900/50 text-blue-400 focus:ring-blue-300 focus:ring-offset-0"
                                            />
                                            <div class="flex items-center space-x-2 flex-1">
                                                <span class="inline-block bg-blue-400/30 text-white font-bold px-2 py-1 rounded text-sm">
                                                    {{ service.letter_code }}
                                                </span>
                                                <span class="text-white font-medium">
                                                    {{ service.name }}
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                    <p class="mt-2 text-sm text-blue-100">
                                        Pilih layanan yang dapat dilayani oleh loket ini. Anda dapat memilih lebih dari satu.
                                    </p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex justify-end space-x-3 pt-4 border-t border-blue-400/30">
                                    <SecondaryButton @click="closeModal" type="button" :disabled="form.processing">
                                        Batal
                                    </SecondaryButton>
                                    <PrimaryButton :disabled="form.processing">
                                        <span v-if="form.processing">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Menyimpan...
                                        </span>
                                        <span v-else>
                                            {{ isEdit ? 'Perbarui Loket' : 'Simpan Loket' }}
                                        </span>
                                    </PrimaryButton>
                                </div>
                            </form>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

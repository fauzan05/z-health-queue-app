<script setup>
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    tenant: Object,
    service: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);

const isEdit = computed(() => !!props.service);

const form = useForm({
    name: '',
    letter_code: '',
    flow_type: 'direct',
    is_kiosk_visible: true,
    is_registration: false,
});

// Watch for service changes to populate form
watch(() => props.service, (newService) => {
    if (newService) {
        form.name = newService.name || '';
        form.letter_code = newService.letter_code || '';
        form.flow_type = newService.flow_type || 'direct';
        form.is_kiosk_visible = newService.is_kiosk_visible ?? true;
        form.is_registration = newService.is_registration ?? false;
    } else {
        form.reset();
        form.flow_type = 'direct';
        form.is_kiosk_visible = true;
        form.is_registration = false;
    }
}, { immediate: true });

// Watch is_registration changes to auto-set values
watch(() => form.is_registration, (isRegistration) => {
    if (isRegistration) {
        form.flow_type = null;
        form.is_kiosk_visible = null;
    } else {
        if (form.flow_type === null) form.flow_type = 'direct';
        if (form.is_kiosk_visible === null) form.is_kiosk_visible = true;
    }
});

// Reset form when modal closes
watch(() => props.show, (newValue) => {
    if (!newValue) {
        form.reset();
        form.clearErrors();
    }
});

const submit = () => {
    if (isEdit.value) {
        form.put(route('tenant.dashboard.services.update', { tenant: props.tenant.slug, service: props.service.id_service }), {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
            },
        });
    } else {
        form.post(route('tenant.dashboard.services.store', { tenant: props.tenant.slug }), {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
            },
        });
    }
};

const close = () => {
    form.reset();
    form.clearErrors();
    emit('close');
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
                        <DialogPanel class="w-full max-w-2xl transform overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-6 text-left align-middle shadow-2xl transition-all">
                            <!-- Header with Close Button -->
                            <div class="mb-6 flex items-start justify-between">
                                <div class="flex-1">
                                    <DialogTitle as="h3" class="text-2xl font-bold text-white mb-2">
                                        {{ isEdit ? 'Edit Layanan' : 'Tambah Layanan Baru' }}
                                    </DialogTitle>
                                    <p class="text-blue-100">
                                        {{ isEdit ? 'Perbarui informasi layanan' : 'Tambahkan layanan baru untuk antrian' }}
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    @click="close"
                                    class="rounded-lg p-1 text-white/70 hover:text-white hover:bg-white/10 transition-colors"
                                >
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Global Error Messages -->
                            <div v-if="form.errors.letter_code || form.errors.is_registration || form.errors.general" class="mb-4 p-4 bg-red-500/20 border border-red-400/30 rounded-lg">
                                <div v-if="form.errors.general" class="text-red-100 text-sm mb-2 last:mb-0">
                                    {{ form.errors.general }}
                                </div>
                                <div v-if="form.errors.letter_code" class="text-red-100 text-sm mb-2 last:mb-0">
                                    {{ form.errors.letter_code }}
                                </div>
                                <div v-if="form.errors.is_registration" class="text-red-100 text-sm mb-2 last:mb-0">
                                    {{ form.errors.is_registration }}
                                </div>
                            </div>

                            <!-- Form -->
                            <form @submit.prevent="submit" class="space-y-6">
                                <!-- Nama Layanan -->
                                <div>
                                    <InputLabel for="name" value="Nama Layanan" class="text-white" />
                                    <TextInput
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="mt-1 block w-full bg-white/10 border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-blue-400"
                                        placeholder="Contoh: Poli Gigi, Pendaftaran"
                                        required
                                    />
                                    <InputError class="mt-2" :message="form.errors.name" />
                                </div>

                                <!-- Kode Layanan -->
                                <div>
                                    <InputLabel for="letter_code" value="Kode Layanan (1-3 karakter)" class="text-white" />
                                    <TextInput
                                        id="letter_code"
                                        v-model="form.letter_code"
                                        type="text"
                                        class="mt-1 block w-full bg-white/10 border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-blue-400 uppercase"
                                        placeholder="A, PG, ADM, PE1, dll"
                                        maxlength="3"
                                        required
                                        @input="form.letter_code = form.letter_code.toUpperCase()"
                                    />
                                    <p class="mt-1 text-sm text-blue-200">
                                        Kode harus terdiri dari 1-3 karakter huruf/angka kapital (contoh: A, PG, PE1, A01)
                                    </p>
                                </div>

                                <!-- Layanan Pendaftaran -->
                                <div>
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="form.is_registration"
                                            class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500"
                                        />
                                        <span class="ml-2 text-white">Ini adalah layanan Pendaftaran</span>
                                    </label>
                                    <p class="mt-1 text-sm text-blue-200">
                                        Hanya boleh ada 1 layanan pendaftaran per tenant. Layanan lain dengan flow "Via Pendaftaran" akan masuk ke antrian ini dulu.
                                    </p>
                                </div>

                                <!-- Tipe Alur -->
                                <div v-if="!form.is_registration">
                                    <InputLabel for="flow_type" value="Tipe Alur" class="text-white" />
                                    <select
                                        id="flow_type"
                                        v-model="form.flow_type"
                                        class="mt-1 block w-full rounded-md bg-white/10 border-white/20 text-white focus:border-blue-400 focus:ring-blue-400"
                                        required
                                    >
                                        <option value="direct" class="bg-gray-800">Langsung - Masuk antrian layanan ini langsung</option>
                                        <option value="via_registration" class="bg-gray-800">Via Pendaftaran - Masuk antrian Pendaftaran dulu</option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.flow_type" />
                                </div>

                                <!-- Tampil di Kiosk -->
                                <div v-if="!form.is_registration">
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            v-model="form.is_kiosk_visible"
                                            class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500"
                                        />
                                        <span class="ml-2 text-white">Tampilkan di layar kiosk (untuk pengambilan tiket)</span>
                                    </label>
                                    <InputError class="mt-2" :message="form.errors.is_kiosk_visible" />
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-white/20">
                                    <SecondaryButton type="button" @click="close" :disabled="form.processing">
                                        Batal
                                    </SecondaryButton>
                                    <PrimaryButton :disabled="form.processing">
                                        {{ form.processing ? 'Menyimpan...' : (isEdit ? 'Perbarui' : 'Simpan') }}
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


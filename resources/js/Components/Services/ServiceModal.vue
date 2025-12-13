<script setup>
import Modal from '@/Components/Modal.vue';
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
});

// Watch for service changes to populate form
watch(() => props.service, (newService) => {
    if (newService) {
        form.name = newService.name || '';
        form.letter_code = newService.letter_code || '';
        form.flow_type = newService.flow_type || 'direct';
        form.is_kiosk_visible = newService.is_kiosk_visible ?? true;
    } else {
        form.reset();
        form.flow_type = 'direct';
        form.is_kiosk_visible = true;
    }
}, { immediate: true });

// Reset form when modal closes
watch(() => props.show, (newValue) => {
    if (!newValue) {
        form.reset();
        form.clearErrors();
    }
});

const submit = () => {
    if (isEdit.value) {
        form.put(route('tenant.services.update', { tenant: props.tenant.slug, service: props.service.id_service }), {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
            },
        });
    } else {
        form.post(route('tenant.services.store', { tenant: props.tenant.slug }), {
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
    <Modal :show="show" @close="close" max-width="2xl">
        <div class="p-6 bg-gradient-to-br from-blue-500 to-blue-600">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-white mb-2">
                    {{ isEdit ? 'Edit Layanan' : 'Tambah Layanan Baru' }}
                </h2>
                <p class="text-blue-100">
                    {{ isEdit ? 'Perbarui informasi layanan' : 'Tambahkan layanan baru untuk antrian' }}
                </p>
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
                    <InputLabel for="letter_code" value="Kode Layanan (3 huruf)" class="text-white" />
                    <TextInput
                        id="letter_code"
                        v-model="form.letter_code"
                        type="text"
                        class="mt-1 block w-full bg-white/10 border-white/20 text-white placeholder-white/50 focus:border-blue-400 focus:ring-blue-400 uppercase"
                        placeholder="PG, ADM, dll"
                        maxlength="3"
                        required
                        @input="form.letter_code = form.letter_code.toUpperCase()"
                    />
                    <InputError class="mt-2" :message="form.errors.letter_code" />
                    <p class="mt-1 text-sm text-blue-200">
                        Kode harus terdiri dari 3 huruf kapital (contoh: PG, ADM)
                    </p>
                </div>

                <!-- Tipe Alur -->
                <div>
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
                <div>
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
        </div>
    </Modal>
</template>


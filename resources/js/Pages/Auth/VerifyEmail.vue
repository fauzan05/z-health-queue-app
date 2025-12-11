<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
    email: String,
});

const page = usePage();

const form = useForm({
    email: props.email || '',
    code: '',
});

const resendForm = useForm({
    email: props.email || '',
});

const submit = () => {
    form.post(route('verification.code.verify'), {
        onFinish: () => form.reset('code'),
    });
};

const resendCode = () => {
    resendForm.post(route('verification.code.resend'), {
        preserveScroll: true,
    });
};

const message = computed(() => page.props.flash?.message);

// Redirect ke register jika email tidak ada
onMounted(() => {
    if (!props.email) {
        router.visit(route('register'));
    }
});
</script>

<template>
    <GuestLayout>
        <Head title="Verifikasi Email" />

        <div class="mb-4 text-sm text-gray-600">
            <p>Kami telah mengirimkan kode verifikasi 6 digit ke email Anda:</p>
            <p class="mt-2 font-semibold text-gray-900">{{ email }}</p>
            <p class="mt-2">Silakan masukkan kode tersebut di bawah ini.</p>
        </div>

        <div v-if="message" class="mb-4 rounded-md bg-green-50 p-4">
            <p class="text-sm text-green-800">{{ message }}</p>
        </div>

        <div v-if="form.errors.email" class="mb-4 rounded-md bg-red-50 p-4">
            <p class="text-sm text-red-800">{{ form.errors.email }}</p>
        </div>

        <div v-if="resendForm.errors.email" class="mb-4 rounded-md bg-red-50 p-4">
            <p class="text-sm text-red-800">{{ resendForm.errors.email }}</p>
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="code" value="Kode Verifikasi" />

                <TextInput
                    id="code"
                    type="text"
                    class="mt-1 block w-full text-center text-2xl tracking-widest"
                    v-model="form.code"
                    required
                    autofocus
                    maxlength="6"
                    placeholder="000000"
                />

                <InputError class="mt-2" :message="form.errors.code" />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <button
                    type="button"
                    @click="resendCode"
                    :disabled="resendForm.processing"
                    class="text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25"
                >
                    Kirim ulang kode
                </button>

                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Verifikasi
                </PrimaryButton>
            </div>
        </form>

        <div class="mt-4 text-center">
            <p class="text-xs text-gray-500">
                Kode verifikasi berlaku selama 10 menit
            </p>
        </div>
    </GuestLayout>
</template>

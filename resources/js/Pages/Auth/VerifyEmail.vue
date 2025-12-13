<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';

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

        <div class="flex items-center justify-center p-4">
            <!-- Card Container -->
            <div class="w-96 h-auto bg-white/10 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border border-white/20 flex flex-col justify-center">
                <!-- Logo Section -->
                <div class="flex justify-center mb-6">
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl p-3 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <!-- Title -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-white mb-1">Verifikasi Email</h2>
                    <p class="text-blue-100 text-xs">Masukkan kode verifikasi</p>
                </div>

                <!-- Info Message -->
                <div class="mb-6 p-3 bg-blue-500/20 border border-blue-500/30 rounded-lg text-xs text-blue-100">
                    <p class="mb-2">Kami telah mengirimkan kode verifikasi 6 digit ke:</p>
                    <p class="font-semibold text-white text-center">{{ email }}</p>
                </div>

                <!-- Success Message -->
                <div v-if="message" class="mb-6 p-3 bg-green-500/20 border border-green-500/30 rounded-lg text-sm text-green-100">
                    {{ message }}
                </div>

                <!-- Error Message -->
                <div v-if="form.errors.email || form.errors.code" class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg text-sm text-red-100">
                    <p v-if="form.errors.email">{{ form.errors.email }}</p>
                    <p v-if="form.errors.code">{{ form.errors.code }}</p>
                </div>

                <div v-if="resendForm.errors.email" class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg text-sm text-red-100">
                    {{ resendForm.errors.email }}
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Code Input -->
                    <div>
                        <label for="code" class="block text-xs font-medium text-white mb-1.5">Kode Verifikasi</label>
                        <input
                            id="code"
                            type="text"
                            v-model="form.code"
                            required
                            autofocus
                            maxlength="6"
                            placeholder="000000"
                            class="w-full px-3 py-3 rounded-lg bg-white/90 border-0 text-2xl text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition text-center tracking-widest font-semibold"
                        />
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!form.processing">Verifikasi</span>
                        <span v-else>Loading...</span>
                    </button>
                </form>

                <!-- Resend Code -->
                <div class="mt-5 text-center">
                    <p class="text-xs text-white mb-2">
                        Tidak menerima kode?
                    </p>
                    <button
                        type="button"
                        @click="resendCode"
                        :disabled="resendForm.processing"
                        class="text-xs font-semibold text-blue-200 hover:text-white transition disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!resendForm.processing">Kirim ulang kode</span>
                        <span v-else>Mengirim...</span>
                    </button>
                </div>

                <!-- Info -->
                <div class="mt-4 text-center">
                    <p class="text-xs text-blue-200">
                        Kode verifikasi berlaku selama 10 menit
                    </p>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

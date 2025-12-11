<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Lupa Password" />

        <div class="flex items-center justify-center p-4">
            <!-- Card Container -->
            <div class="w-96 h-auto bg-white/10 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border border-white/20 flex flex-col justify-center">
                <!-- Title -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-white mb-1">Lupa Password</h2>
                    <p class="text-blue-100 text-xs">Masukkan email Anda untuk reset password</p>
                </div>

                <!-- Status Message -->
                <div v-if="status" class="mb-6 p-3 bg-green-500/20 border border-green-500/30 rounded-lg text-sm text-green-100">
                    {{ status }}
                </div>

                <!-- Error Message -->
                <div v-if="form.errors.email" class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg text-sm text-red-100">
                    {{ form.errors.email }}
                </div>

                <!-- Form -->
                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-medium text-white mb-1.5">Email</label>
                        <input
                            id="email"
                            type="email"
                            v-model="form.email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="email@example.com"
                            class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        />
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!form.processing">Kirim Link Reset Password</span>
                        <span v-else>Loading...</span>
                    </button>
                </form>

                <!-- Back to Login Link -->
                <div class="mt-5 text-center">
                    <Link
                        :href="route('login')"
                        class="text-xs text-blue-200 hover:text-white transition"
                    >
                        ← Kembali ke Login
                    </Link>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

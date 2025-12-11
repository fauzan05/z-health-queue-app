<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Reset Password" />

        <div class="flex items-center justify-center p-4">
            <!-- Card Container -->
            <div class="w-96 h-auto bg-white/10 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border border-white/20 flex flex-col justify-center">
                <!-- Title -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-white mb-1">Reset Password</h2>
                    <p class="text-blue-100 text-xs">Masukkan password baru Anda</p>
                </div>

                <!-- Error Message -->
                <div v-if="form.errors.email || form.errors.password || form.errors.password_confirmation" class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg text-sm text-red-100">
                    <p v-if="form.errors.email">{{ form.errors.email }}</p>
                    <p v-if="form.errors.password && !form.errors.email">{{ form.errors.password }}</p>
                    <p v-if="form.errors.password_confirmation && !form.errors.email && !form.errors.password">{{ form.errors.password_confirmation }}</p>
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

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-medium text-white mb-1.5">Password Baru</label>
                        <input
                            id="password"
                            type="password"
                            v-model="form.password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        />
                    </div>

                    <!-- Password Confirmation -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-medium text-white mb-1.5">Konfirmasi Password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            v-model="form.password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        />
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!form.processing">Reset Password</span>
                        <span v-else>Loading...</span>
                    </button>
                </form>
            </div>
        </div>
    </GuestLayout>
</template>

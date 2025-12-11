<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="flex items-center justify-center p-4">
            <!-- Card Container with square shape -->
            <div class="w-96 h-auto bg-white/10 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border border-white/20 flex flex-col justify-center">
                <!-- Logo Section -->
                <div class="flex justify-center mb-6">
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl p-3 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 18c-4 0-7-3-7-7V8.3l7-3.11V20z"/>
                        </svg>
                    </div>
                </div>

                <!-- Title -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-white mb-1">Login</h2>
                    <p class="text-blue-100 text-xs">Masuk ke akun Anda</p>
                </div>

                <!-- Status Message -->
                <div v-if="status" class="mb-6 p-3 bg-green-500/20 border border-green-500/30 rounded-lg text-sm text-green-100">
                    {{ status }}
                </div>

                <!-- Error Message -->
                <div v-if="form.errors.email || form.errors.password" class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg text-sm text-red-100">
                    <p v-if="form.errors.email">{{ form.errors.email }}</p>
                    <p v-if="form.errors.password && !form.errors.email">{{ form.errors.password }}</p>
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
                        <label for="password" class="block text-xs font-medium text-white mb-1.5">Password</label>
                        <input
                            id="password"
                            type="password"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <Checkbox name="remember" v-model:checked="form.remember" class="rounded border-white/30" />
                            <span class="ms-2 text-xs text-white">Remember me</span>
                        </label>
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs text-blue-200 hover:text-white transition"
                        >
                            Lupa password?
                        </Link>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="!form.processing">Sign in</span>
                        <span v-else>Loading...</span>
                    </button>
                </form>

                <!-- Register Link -->
                <div class="mt-5 text-center">
                    <p class="text-xs text-white">
                        Belum punya akun?
                        <Link
                            :href="route('register')"
                            class="font-semibold text-blue-200 hover:text-white transition"
                        >
                            Daftar sekarang
                        </Link>
                    </p>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

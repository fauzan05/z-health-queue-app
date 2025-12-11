<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    tenant_name: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="w-full max-w-8xl mx-auto py-10">
            <!-- Error Message -->
            <div v-if="form.errors.error" class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg text-sm text-red-100">
                {{ form.errors.error }}
            </div>

            <!-- Card Container -->
            <div class="bg-white/10 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-white/20">
                <!-- Logo and Title Section -->
                <div class="text-center mb-8">
                    <div class="flex justify-center mb-4">
                        <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl p-4 shadow-lg">
                            <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 18c-4 0-7-3-7-7V8.3l7-3.11V20z"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-2">Daftar</h2>
                    <p class="text-blue-100 text-sm">Buat akun baru untuk klinik Anda</p>
                </div>

                <!-- Form -->
                <form @submit.prevent="submit">
                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-2 gap-8 divide-x divide-white/20">
                        <!-- Left Section - Tenant Information -->
                        <div class="space-y-4">
                            <div class="mb-6 text-center">
                                <h3 class="text-2xl font-semibold text-white mb-2">Informasi Klinik</h3>
                                <p class="text-blue-100 text-sm">Data klinik atau rumah sakit</p>
                            </div>
                            
                            <!-- Tenant Name -->
                            <div>
                                <label for="tenant_name" class="block text-xs font-medium text-white mb-1.5">Nama Klinik/Rumah Sakit <span class="text-red-400">*</span></label>
                                <input
                                    id="tenant_name"
                                    type="text"
                                    v-model="form.tenant_name"
                                    required
                                    autofocus
                                    autocomplete="organization"
                                    placeholder="Contoh: Klinik Sehat Sentosa"
                                    class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                                />
                                <InputError class="mt-1.5 text-red-200 text-xs" :message="form.errors.tenant_name" />
                            </div>
                        </div>

                        <!-- Right Section - User Information -->
                        <div class="space-y-4 px-8">
                            <div class="mb-6 text-center">
                                <h3 class="text-2xl font-semibold text-white mb-2">Informasi Admin</h3>
                                <p class="text-blue-100 text-sm">Data akun administrator</p>
                            </div>

                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-xs font-medium text-white mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                                <input
                                    id="name"
                                    type="text"
                                    v-model="form.name"
                                    required
                                    autocomplete="name"
                                    placeholder="Nama admin"
                                    class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                                />
                                <InputError class="mt-1.5 text-red-200 text-xs" :message="form.errors.name" />
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-xs font-medium text-white mb-1.5">Email <span class="text-red-400">*</span></label>
                                <input
                                    id="email"
                                    type="email"
                                    v-model="form.email"
                                    required
                                    autocomplete="username"
                                    placeholder="admin@klinik.com"
                                    class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                                />
                                <InputError class="mt-1.5 text-red-200 text-xs" :message="form.errors.email" />
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-xs font-medium text-white mb-1.5">Password <span class="text-red-400">*</span></label>
                                <input
                                    id="password"
                                    type="password"
                                    v-model="form.password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                                />
                                <InputError class="mt-1.5 text-red-200 text-xs" :message="form.errors.password" />
                            </div>

                            <!-- Password Confirmation -->
                            <div>
                                <label for="password_confirmation" class="block text-xs font-medium text-white mb-1.5">Konfirmasi Password <span class="text-red-400">*</span></label>
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    v-model="form.password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="w-full px-3 py-2.5 rounded-lg bg-white/90 border-0 text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                                />
                                <InputError class="mt-1.5 text-red-200 text-xs" :message="form.errors.password_confirmation" />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span v-if="!form.processing">Daftar</span>
                            <span v-else>Loading...</span>
                        </button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-white">
                        Sudah punya akun?
                        <Link
                            :href="route('login')"
                            class="font-semibold text-blue-200 hover:text-white transition underline"
                        >
                            Login di sini
                        </Link>
                    </p>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

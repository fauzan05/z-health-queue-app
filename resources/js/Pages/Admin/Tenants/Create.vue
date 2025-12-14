<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    tenant_name: '',
    admin_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('admin.tenants.store'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-purple-500 to-purple-600">
        <Head title="Tambah Tenant Baru - Super Admin" />

        <!-- Navbar -->
        <nav class="bg-white/10 backdrop-blur-sm border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <Link :href="route('admin.tenants.index')" class="text-white hover:text-purple-200">
                            ← Kembali
                        </Link>
                        <h1 class="text-xl font-bold text-white">Tambah Tenant Baru</h1>
                    </div>
                    <div class="flex items-center">
                        <Link :href="route('logout')" method="post" as="button" class="text-white hover:text-purple-200">
                            Logout
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-3xl font-bold text-white mb-2">Tambah Tenant Baru</h2>
                <p class="text-purple-100">Buat tenant baru dengan admin account</p>
            </div>

            <!-- Form -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Tenant Information -->
                    <div>
                        <h3 class="text-white font-semibold text-lg mb-4">Informasi Tenant</h3>
                        
                        <div>
                            <label for="tenant_name" class="block text-sm font-medium text-white mb-2">
                                Nama Tenant / Klinik / Rumah Sakit
                            </label>
                            <input
                                id="tenant_name"
                                v-model="form.tenant_name"
                                type="text"
                                required
                                class="w-full bg-white/20 border border-white/30 rounded-lg px-4 py-2 text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                                placeholder="Contoh: RS Harapan Bunda"
                            />
                            <p v-if="form.errors.tenant_name" class="text-red-300 text-sm mt-1">{{ form.errors.tenant_name }}</p>
                        </div>
                    </div>

                    <!-- Admin Information -->
                    <div>
                        <h3 class="text-white font-semibold text-lg mb-4">Informasi Admin</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="admin_name" class="block text-sm font-medium text-white mb-2">
                                    Nama Admin
                                </label>
                                <input
                                    id="admin_name"
                                    v-model="form.admin_name"
                                    type="text"
                                    required
                                    class="w-full bg-white/20 border border-white/30 rounded-lg px-4 py-2 text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                                    placeholder="Nama lengkap admin"
                                />
                                <p v-if="form.errors.admin_name" class="text-red-300 text-sm mt-1">{{ form.errors.admin_name }}</p>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-white mb-2">
                                    Email Admin
                                </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    class="w-full bg-white/20 border border-white/30 rounded-lg px-4 py-2 text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                                    placeholder="admin@example.com"
                                />
                                <p v-if="form.errors.email" class="text-red-300 text-sm mt-1">{{ form.errors.email }}</p>
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-medium text-white mb-2">
                                    Password
                                </label>
                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    required
                                    class="w-full bg-white/20 border border-white/30 rounded-lg px-4 py-2 text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                                    placeholder="Minimal 8 karakter"
                                />
                                <p v-if="form.errors.password" class="text-red-300 text-sm mt-1">{{ form.errors.password }}</p>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-white mb-2">
                                    Konfirmasi Password
                                </label>
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    required
                                    class="w-full bg-white/20 border border-white/30 rounded-lg px-4 py-2 text-white placeholder-purple-200 focus:outline-none focus:ring-2 focus:ring-purple-300"
                                    placeholder="Ulangi password"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div v-if="form.errors.error" class="bg-red-500/20 border border-red-500/50 text-white px-4 py-3 rounded-lg">
                        {{ form.errors.error }}
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 bg-white/20 hover:bg-white/30 text-white font-semibold py-3 px-6 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                        >
                            <svg v-if="!form.processing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ form.processing ? 'Menyimpan...' : 'Buat Tenant' }}
                        </button>
                        
                        <Link
                            :href="route('admin.tenants.index')"
                            class="bg-white/10 hover:bg-white/20 text-white font-semibold py-3 px-6 rounded-lg transition"
                        >
                            Batal
                        </Link>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-500/20 border border-blue-500/50 rounded-xl p-4">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-blue-300 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm text-white">
                        <p class="font-semibold mb-2">Informasi:</p>
                        <ul class="list-disc list-inside space-y-1 text-blue-100">
                            <li>Slug akan dibuat otomatis dari nama tenant</li>
                            <li>Email admin akan otomatis terverifikasi</li>
                            <li>Tenant akan langsung aktif setelah dibuat</li>
                            <li>Admin dapat login langsung setelah tenant dibuat</li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

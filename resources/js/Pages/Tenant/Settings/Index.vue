<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    tenant: Object,
});

const baseUrl = window.location.origin;

const form = useForm({
    name: props.tenant.name,
    slug: props.tenant.slug,
    address: props.tenant.address || '',
    email: props.tenant.email || '',
    phone: props.tenant.phone || '',
    video_link_path: props.tenant.video_link_path || '',
    timezone: props.tenant.timezone || 'Asia/Jakarta',
    ticket_padding_digits: parseInt(props.tenant.ticket_padding_digits) || 3,
    printer_width: parseInt(props.tenant.printer_width) || 384,
    is_active: props.tenant.is_active ?? true,
    logo: null,
});

const logoPreview = ref(props.tenant.logo_path ? `/storage/${props.tenant.logo_path}` : null);

const handleLogoChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.logo = file;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const removeLogo = () => {
    form.logo = null;
    logoPreview.value = props.tenant.logo_path ? `/storage/${props.tenant.logo_path}` : null;
    document.getElementById('logo').value = '';
};

const submit = () => {
    // Ensure numeric fields are integers
    const submissionData = {
        ...form.data(),
        ticket_padding_digits: parseInt(form.ticket_padding_digits) || 3,
        printer_width: parseInt(form.printer_width) || 384,
        is_active: form.is_active === true || form.is_active === 'true' || form.is_active === 1,
        _method: 'PUT'
    };

    form.transform(() => submissionData).post(route('tenant.dashboard.settings.update', {
        tenant: route().params.tenant,
    }), {
        preserveScroll: true,
        onSuccess: (page) => {
            // Reset logo input after success
            if (document.getElementById('logo')) {
                document.getElementById('logo').value = '';
            }
            // Reset form logo
            form.logo = null;
            // Update preview with new uploaded logo if exists
            if (page.props.tenant?.logo_path) {
                logoPreview.value = `/storage/${page.props.tenant.logo_path}`;
            }
        },
    });
};

const timezones = [
    'Asia/Jakarta',
    'Asia/Makassar',
    'Asia/Jayapura',
];

const printerSizes = [
    { value: 384, label: '58mm (384px)', description: 'Thermal printer standar' },
    { value: 576, label: '80mm (576px)', description: 'Thermal printer besar' },
    { value: 300, label: 'Custom 300px', description: 'Ukuran kustom kecil' },
    { value: 400, label: 'Custom 400px', description: 'Ukuran kustom sedang' },
    { value: 600, label: 'Custom 600px', description: 'Ukuran kustom besar' },
];
</script>

<template>
    <DashboardLayout title="Pengaturan">
        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 p-6">
                <h1 class="text-2xl font-bold text-white">Pengaturan Tenant</h1>
                <p class="text-blue-100 mt-1">Kelola informasi dan konfigurasi tenant Anda</p>
            </div>

            <!-- Settings Form -->
            <form @submit.prevent="submit">
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 p-6 space-y-6">
                    <!-- Informasi Umum -->
                    <div>
                        <h2 class="text-xl font-semibold text-white mb-4">Informasi Umum</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Tenant -->
                            <div>
                                <InputLabel for="name" value="Nama Tenant" class="text-white" />
                                <TextInput
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                    placeholder="Nama rumah sakit/klinik"
                                    required
                                />
                                <InputError :message="form.errors.name" class="mt-2 text-red-200" />
                            </div>

                            <!-- Slug -->
                            <div>
                                <InputLabel for="slug" value="Slug (URL)" class="text-white" />
                                <TextInput
                                    id="slug"
                                    v-model="form.slug"
                                    type="text"
                                    class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                    placeholder="nama-tenant"
                                    required
                                />
                                <p class="text-xs text-blue-100 mt-1">URL: {{ baseUrl }}/{{ form.slug }}</p>
                                <InputError :message="form.errors.slug" class="mt-2 text-red-200" />
                            </div>

                            <!-- Email -->
                            <div>
                                <InputLabel for="email" value="Email" class="text-white" />
                                <TextInput
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                    placeholder="email@example.com"
                                />
                                <InputError :message="form.errors.email" class="mt-2 text-red-200" />
                            </div>

                            <!-- Phone -->
                            <div>
                                <InputLabel for="phone" value="Nomor Telepon" class="text-white" />
                                <TextInput
                                    id="phone"
                                    v-model="form.phone"
                                    type="text"
                                    class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                    placeholder="0812-3456-7890"
                                />
                                <InputError :message="form.errors.phone" class="mt-2 text-red-200" />
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <InputLabel for="address" value="Alamat" class="text-white" />
                                <textarea
                                    id="address"
                                    v-model="form.address"
                                    rows="3"
                                    class="mt-1 block w-full rounded-lg bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                    placeholder="Alamat lengkap"
                                ></textarea>
                                <InputError :message="form.errors.address" class="mt-2 text-red-200" />
                            </div>

                            <!-- Logo -->
                            <div class="md:col-span-2">
                                <InputLabel for="logo" value="Logo" class="text-white" />
                                <div class="mt-2 flex items-start space-x-4">
                                    <!-- Logo Preview -->
                                    <div v-if="logoPreview" class="relative">
                                        <img :src="logoPreview" alt="Logo" class="h-24 w-24 object-contain rounded-lg bg-white/10 p-2" />
                                        <button
                                            type="button"
                                            @click="removeLogo"
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <!-- Upload Button -->
                                    <div class="flex-1">
                                        <input
                                            id="logo"
                                            type="file"
                                            accept="image/*"
                                            @change="handleLogoChange"
                                            class="block w-full text-sm text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-white/20 file:text-white hover:file:bg-white/30 file:cursor-pointer"
                                        />
                                        <p class="text-xs text-blue-100 mt-1">Format: JPG, PNG, GIF, SVG. Maksimal 2MB</p>
                                    </div>
                                </div>
                                <InputError :message="form.errors.logo" class="mt-2 text-red-200" />
                            </div>
                        </div>
                    </div>

                    <!-- Konfigurasi Sistem -->
                    <div class="border-t border-white/20 pt-6">
                        <h2 class="text-xl font-semibold text-white mb-4">Konfigurasi Sistem</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Timezone -->
                            <div>
                                <InputLabel for="timezone" value="Zona Waktu" class="text-white" />
                                <select
                                    id="timezone"
                                    v-model="form.timezone"
                                    class="mt-1 block w-full rounded-lg bg-white/20 border-white/30 text-white focus:border-white focus:ring-white"
                                >
                                    <option v-for="tz in timezones" :key="tz" :value="tz" class="text-gray-900">
                                        {{ tz }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.timezone" class="mt-2 text-red-200" />
                            </div>

                            <!-- Ticket Padding Digits -->
                            <div>
                                <InputLabel for="ticket_padding_digits" value="Digit Nomor Antrian" class="text-white" />
                                <select
                                    id="ticket_padding_digits"
                                    v-model.number="form.ticket_padding_digits"
                                    class="mt-1 block w-full rounded-lg bg-white/20 border-white/30 text-white focus:border-white focus:ring-white"
                                    required
                                >
                                    <option :value="2" class="text-gray-900">2 digit (01, 02, ...)</option>
                                    <option :value="3" class="text-gray-900">3 digit (001, 002, ...)</option>
                                    <option :value="4" class="text-gray-900">4 digit (0001, 0002, ...)</option>
                                    <option :value="5" class="text-gray-900">5 digit (00001, 00002, ...)</option>
                                    <option :value="6" class="text-gray-900">6 digit (000001, 000002, ...)</option>
                                </select>
                                <p class="text-xs text-blue-100 mt-1">Pilih jumlah digit untuk format nomor antrian</p>
                                <InputError :message="form.errors.ticket_padding_digits" class="mt-2 text-red-200" />
                            </div>

                            <!-- Printer Width -->
                            <div>
                                <InputLabel for="printer_width" value="Ukuran Printer" class="text-white" />
                                <select
                                    id="printer_width"
                                    v-model="form.printer_width"
                                    class="mt-1 block w-full rounded-lg bg-white/20 border-white/30 text-white focus:border-white focus:ring-white"
                                >
                                    <option v-for="size in printerSizes" :key="size.value" :value="size.value" class="text-gray-900">
                                        {{ size.label }} - {{ size.description }}
                                    </option>
                                </select>
                                <p class="text-xs text-blue-100 mt-1">Pilih ukuran sesuai printer thermal Anda</p>
                                <InputError :message="form.errors.printer_width" class="mt-2 text-red-200" />
                            </div>

                            <!-- Video Link -->
                            <div>
                                <InputLabel for="video_link_path" value="Link Video Display" class="text-white" />
                                <TextInput
                                    id="video_link_path"
                                    v-model="form.video_link_path"
                                    type="url"
                                    class="mt-1 block w-full bg-white/20 border-white/30 text-white placeholder-white/50 focus:border-white focus:ring-white"
                                    placeholder="https://youtube.com/..."
                                />
                                <p class="text-xs text-blue-100 mt-1">Link video untuk ditampilkan di layar antrian</p>
                                <InputError :message="form.errors.video_link_path" class="mt-2 text-red-200" />
                            </div>

                            <!-- Status -->
                            <div class="md:col-span-2">
                                <InputLabel for="is_active" value="Status Tenant" class="text-white" />
                                <div class="mt-2 flex items-center space-x-3">
                                    <label class="flex items-center cursor-pointer">
                                        <input
                                            type="radio"
                                            v-model="form.is_active"
                                            :value="true"
                                            class="w-4 h-4 text-blue-600 bg-white/20 border-white/30 focus:ring-white focus:ring-2"
                                        />
                                        <span class="ml-2 text-white">Aktif</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input
                                            type="radio"
                                            v-model="form.is_active"
                                            :value="false"
                                            class="w-4 h-4 text-blue-600 bg-white/20 border-white/30 focus:ring-white focus:ring-2"
                                        />
                                        <span class="ml-2 text-white">Tidak Aktif</span>
                                    </label>
                                </div>
                                <InputError :message="form.errors.is_active" class="mt-2 text-red-200" />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end pt-6 border-t border-white/20">
                        <button
                            type="submit"
                            class="px-6 py-2 rounded-lg bg-white text-blue-600 hover:bg-blue-50 transition font-medium flex items-center disabled:opacity-50"
                            :disabled="form.processing"
                        >
                            <svg
                                v-if="form.processing"
                                class="animate-spin -ml-1 mr-2 h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </DashboardLayout>
</template>

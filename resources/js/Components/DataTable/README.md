# DataTable Components

Komponen-komponen reusable untuk membuat data table dengan fitur pagination, filtering, sorting, dan searching.

## Komponen

### 1. TableFilters

Komponen untuk filter dan search dengan debounce otomatis.

**Props:**
- `modelValue` (Object): Objek yang berisi state filter (v-model)
- `searchPlaceholder` (String): Placeholder untuk input search (default: "Cari...")
- `filters` (Array): Array konfigurasi filter
- `perPageOptions` (Array): Opsi jumlah data per halaman (default: [5, 10, 25, 50, 100])

**Events:**
- `update:modelValue`: Emit saat filter berubah
- `apply`: Emit saat filter diterapkan (dengan debounce untuk search)

**Contoh Penggunaan:**
```vue
<TableFilters 
    v-model="filterConfig"
    :filters="filterOptions"
    search-placeholder="Cari layanan atau kode..."
    @update:modelValue="applyFilters"
/>
```

**Konfigurasi Filter:**
```javascript
const filterConfig = ref({
    search: '',
    flow_type: '',
    is_kiosk_visible: '',
    perPage: 10,
});

const filterOptions = [
    {
        key: 'flow_type',
        label: 'Tipe Alur',
        options: [
            { value: 'direct', label: 'Langsung' },
            { value: 'via_registration', label: 'Via Pendaftaran' },
        ],
    },
    {
        key: 'is_kiosk_visible',
        label: 'Tampil di Kiosk',
        options: [
            { value: true, label: 'Ya' },
            { value: false, label: 'Tidak' },
        ],
    },
];
```

---

### 2. SortableTable

Komponen table dengan sortable columns dan slot-based cell rendering.

**Props:**
- `columns` (Array, required): Konfigurasi kolom
- `data` (Array, required): Data yang ditampilkan
- `sortField` (String): Kolom yang sedang diurutkan
- `sortDirection` (String): Arah urutan ('asc' atau 'desc')
- `from` (Number): Index mulai untuk penomoran (dari pagination)
- `emptyMessage` (String): Pesan saat tidak ada data

**Events:**
- `sort`: Emit saat header kolom diklik dengan parameter nama kolom

**Contoh Penggunaan:**
```vue
<SortableTable
    :columns="columns"
    :data="services.data"
    :sort-field="sortField"
    :sort-direction="sortDirection"
    :from="services.from"
    empty-message="Belum ada layanan."
    @sort="handleSort"
>
    <!-- Custom cell rendering dengan slots -->
    <template #cell-letter_code="{ item }">
        <span class="bg-blue-500/30 text-white font-bold px-3 py-1 rounded-lg">
            {{ item.letter_code }}
        </span>
    </template>

    <template #cell-actions="{ item }">
        <button @click="edit(item)">Edit</button>
        <button @click="delete(item)">Hapus</button>
    </template>
</SortableTable>
```

**Konfigurasi Kolom:**
```javascript
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'letter_code', label: 'Kode' },
    { key: 'name', label: 'Layanan' },
    { key: 'actions', label: 'Aksi', sortable: false },
];
```

**Slots:**
- `cell-{column.key}`: Slot untuk custom rendering setiap cell
  - Props yang tersedia: `item` (data row), `index` (index dalam page), `from` (offset pagination)

---

### 3. Pagination

Komponen pagination yang terintegrasi dengan Laravel paginated data.

**Props:**
- `pagination` (Object, required): Objek pagination dari Laravel

**Slots:**
- `label`: Custom label untuk "data" (default: "data")

**Contoh Penggunaan:**
```vue
<Pagination 
    v-if="services.data.length > 0"
    :pagination="services"
>
    <template #label>layanan</template>
</Pagination>
```

---

## Contoh Implementasi Lengkap

```vue
<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';

const props = defineProps({
    tenant: Object,
    items: Object,  // Laravel paginated data
    filters: Object,
});

// Filter state
const filterConfig = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    perPage: props.filters?.per_page || 10,
});

const filterOptions = [
    {
        key: 'status',
        label: 'Status',
        options: [
            { value: 'active', label: 'Aktif' },
            { value: 'inactive', label: 'Tidak Aktif' },
        ],
    },
];

// Sort state
const sortField = ref(props.filters?.sort || 'name');
const sortDirection = ref(props.filters?.direction || 'asc');

// Table columns
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'name', label: 'Nama' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Aksi', sortable: false },
];

// Apply filters
const applyFilters = (filters) => {
    router.get(route('items.index', { tenant: props.tenant.slug }), {
        search: filters.search || undefined,
        status: filters.status || undefined,
        sort: sortField.value,
        direction: sortDirection.value,
        per_page: filters.perPage,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['items', 'filters'],
    });
};

// Handle sort
const handleSort = (field) => {
    if (sortField.value === field) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = field;
        sortDirection.value = 'asc';
    }
    applyFilters(filterConfig.value);
};
</script>

<template>
    <div class="space-y-6">
        <!-- Filters -->
        <TableFilters 
            v-model="filterConfig"
            :filters="filterOptions"
            search-placeholder="Cari..."
            @update:modelValue="applyFilters"
        />

        <!-- Table -->
        <SortableTable
            :columns="columns"
            :data="items.data"
            :sort-field="sortField"
            :sort-direction="sortDirection"
            :from="items.from"
            empty-message="Tidak ada data."
            @sort="handleSort"
        >
            <template #cell-number="{ index, from }">
                <span class="text-white">{{ from + index }}</span>
            </template>

            <template #cell-name="{ item }">
                <span class="text-white">{{ item.name }}</span>
            </template>

            <template #cell-status="{ item }">
                <span :class="item.status === 'active' ? 'text-green-500' : 'text-red-500'">
                    {{ item.status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </template>

            <template #cell-actions="{ item }">
                <button @click="edit(item)">Edit</button>
                <button @click="remove(item)">Hapus</button>
            </template>
        </SortableTable>

        <!-- Pagination -->
        <Pagination :pagination="items" />
    </div>
</template>
```

---

## Styling

Komponen-komponen ini menggunakan gradient theme dengan Tailwind CSS classes:
- `bg-white/10 backdrop-blur-sm` untuk container
- `border-white/20` untuk border
- `text-white` untuk teks
- `bg-white/10 hover:bg-white/20` untuk interaksi

Pastikan tema ini konsisten dengan layout aplikasi Anda.

---

## Controller Setup (Laravel)

Contoh controller method untuk mendukung komponen-komponen ini:

```php
public function index(Request $request)
{
    $tenant = Tenant::findBySlugOrFail($request->route('tenant'));
    
    $query = Item::query()
        ->where('tenant_id', $tenant->id);

    // Search
    if ($search = $request->input('search')) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%");
        });
    }

    // Filter by status
    if ($status = $request->input('status')) {
        $query->where('status', $status);
    }

    // Sorting
    $sortField = $request->input('sort', 'name');
    $sortDirection = $request->input('direction', 'asc');
    $query->orderBy($sortField, $sortDirection);

    // Pagination
    $perPage = $request->input('per_page', 10);
    $items = $query->paginate($perPage)->withQueryString();

    return Inertia::render('Items/Index', [
        'tenant' => $tenant,
        'items' => $items,
        'filters' => $request->only(['search', 'status', 'sort', 'direction', 'per_page']),
    ]);
}
```

---

## Tips

1. **Debounce Search**: Search input otomatis menggunakan debounce 500ms untuk mengurangi request ke server.

2. **Preserve State**: Gunakan `preserveState` dan `preserveScroll` di `router.get` untuk menjaga posisi scroll dan state form.

3. **Query String**: Gunakan `withQueryString()` di Laravel pagination untuk menjaga parameter filter di URL.

4. **Empty State**: Sesuaikan pesan `emptyMessage` untuk membuat user experience lebih baik.

5. **Custom Slots**: Manfaatkan slot untuk custom rendering (badges, buttons, icons, dll).

6. **Sortable Columns**: Set `sortable: false` untuk kolom yang tidak perlu diurutkan (No, Aksi, dll).

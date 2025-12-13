# Migration Guide: Converting to DataTable Components

Guide untuk mengkonversi halaman CRUD dengan pagination/filtering/sorting manual ke menggunakan DataTable components yang reusable.

## Before & After Comparison

### Before (Manual Implementation)

```vue
<script setup>
import { ref, watch } from 'vue';

// Manual filter states
const search = ref('');
const status = ref('');
const perPage = ref(10);
const sortField = ref('name');
const sortDirection = ref('asc');

// Manual debounce
let searchTimeout = null;
watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
});

// Manual filter apply
const applyFilters = () => {
    router.get(route('items.index'), {
        search: search.value,
        status: status.value,
        per_page: perPage.value,
        sort: sortField.value,
        direction: sortDirection.value,
    });
};

// Manual sort handler
const sort = (field) => {
    if (sortField.value === field) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = field;
        sortDirection.value = 'asc';
    }
    applyFilters();
};
</script>

<template>
    <!-- Manual filter form -->
    <div class="bg-white rounded-lg p-6">
        <input v-model="search" placeholder="Search..." />
        <select v-model="status">
            <option value="">All Status</option>
            <option value="active">Active</option>
        </select>
        <select v-model="perPage">
            <option :value="10">10</option>
            <option :value="25">25</option>
        </select>
        <button @click="resetFilters">Reset</button>
    </div>

    <!-- Manual table -->
    <table>
        <thead>
            <tr>
                <th @click="sort('name')">
                    Name
                    <svg v-if="sortField === 'name'">...</svg>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in items.data">
                <td>{{ item.name }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Manual pagination -->
    <div>
        <button @click="router.get(items.prev_page_url)">Prev</button>
        <button v-for="link in items.links" @click="router.get(link.url)">
            {{ link.label }}
        </button>
        <button @click="router.get(items.next_page_url)">Next</button>
    </div>
</template>
```

### After (Using DataTable Components)

```vue
<script setup>
import { ref } from 'vue';
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';

// Single filter config object
const filterConfig = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    perPage: props.filters?.per_page || 10,
});

// Filter options config
const filterOptions = [
    {
        key: 'status',
        label: 'Status',
        options: [
            { value: 'active', label: 'Active' },
            { value: 'inactive', label: 'Inactive' },
        ],
    },
];

// Sort states
const sortField = ref(props.filters?.sort || 'name');
const sortDirection = ref(props.filters?.direction || 'asc');

// Table columns config
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'name', label: 'Name' },
    { key: 'actions', label: 'Actions', sortable: false },
];

// Simplified handlers
const applyFilters = (filters) => {
    router.get(route('items.index'), {
        search: filters.search || undefined,
        status: filters.status || undefined,
        sort: sortField.value,
        direction: sortDirection.value,
        per_page: filters.perPage,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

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
    <!-- Filters component -->
    <TableFilters 
        v-model="filterConfig"
        :filters="filterOptions"
        @update:modelValue="applyFilters"
    />

    <!-- Table component -->
    <SortableTable
        :columns="columns"
        :data="items.data"
        :sort-field="sortField"
        :sort-direction="sortDirection"
        :from="items.from"
        @sort="handleSort"
    >
        <template #cell-number="{ index, from }">
            {{ from + index }}
        </template>
        
        <template #cell-name="{ item }">
            {{ item.name }}
        </template>

        <template #cell-actions="{ item }">
            <button>Edit</button>
            <button>Delete</button>
        </template>
    </SortableTable>

    <!-- Pagination component -->
    <Pagination :pagination="items" />
</template>
```

## Step-by-Step Migration

### Step 1: Import Components

```javascript
import TableFilters from '@/Components/DataTable/TableFilters.vue';
import SortableTable from '@/Components/DataTable/SortableTable.vue';
import Pagination from '@/Components/DataTable/Pagination.vue';
```

### Step 2: Convert Filter States

**Before:**
```javascript
const search = ref('');
const status = ref('');
const category = ref('');
const perPage = ref(10);
```

**After:**
```javascript
const filterConfig = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    category: props.filters?.category || '',
    perPage: props.filters?.per_page || 10,
});
```

### Step 3: Define Filter Options

```javascript
const filterOptions = [
    {
        key: 'status',
        label: 'Status',
        options: [
            { value: 'active', label: 'Aktif' },
            { value: 'inactive', label: 'Tidak Aktif' },
        ],
    },
    {
        key: 'category',
        label: 'Kategori',
        options: [
            { value: 'type1', label: 'Tipe 1' },
            { value: 'type2', label: 'Tipe 2' },
        ],
    },
];
```

### Step 4: Define Table Columns

```javascript
const columns = [
    { key: 'number', label: 'No', sortable: false },
    { key: 'name', label: 'Nama' },
    { key: 'email', label: 'Email' },
    { key: 'created_at', label: 'Dibuat' },
    { key: 'actions', label: 'Aksi', sortable: false },
];
```

**Tips:**
- Set `sortable: false` untuk kolom yang tidak perlu sorting (No, Aksi)
- Gunakan key yang sama dengan field di database untuk sorting

### Step 5: Simplify Apply Filters

**Before:**
```javascript
const applyFilters = () => {
    router.get(route('items.index'), {
        search: search.value,
        status: status.value,
        category: category.value,
        per_page: perPage.value,
        sort: sortField.value,
        direction: sortDirection.value,
    });
};
```

**After:**
```javascript
const applyFilters = (filters) => {
    router.get(route('items.index'), {
        search: filters.search || undefined,
        status: filters.status || undefined,
        category: filters.category || undefined,
        sort: sortField.value,
        direction: sortDirection.value,
        per_page: filters.perPage,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['items', 'filters'],
    });
};
```

### Step 6: Simplify Sort Handler

Tetap sama, tidak ada perubahan:

```javascript
const handleSort = (field) => {
    if (sortField.value === field) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = field;
        sortDirection.value = 'asc';
    }
    applyFilters(filterConfig.value);
};
```

### Step 7: Remove Manual Watchers

**Delete these:**
```javascript
// ❌ DELETE: Manual debounce tidak diperlukan lagi
let searchTimeout = null;
watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
});

// ❌ DELETE: Manual watchers untuk filter
watch([status, category, perPage], () => {
    applyFilters();
});
```

**Why?** TableFilters component sudah handle debounce dan watchers secara internal.

### Step 8: Replace Template

**Replace filter section:**
```vue
<!-- Before: Manual filter form -->
<div class="bg-white p-6">
    <input v-model="search" />
    <select v-model="status">...</select>
    <select v-model="perPage">...</select>
</div>

<!-- After: TableFilters component -->
<TableFilters 
    v-model="filterConfig"
    :filters="filterOptions"
    search-placeholder="Cari..."
    @update:modelValue="applyFilters"
/>
```

**Replace table:**
```vue
<!-- Before: Manual table -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th @click="sort('name')">Name</th>
        </tr>
    </thead>
    <tbody>
        <tr v-for="(item, index) in items.data">
            <td>{{ items.from + index }}</td>
            <td>{{ item.name }}</td>
        </tr>
    </tbody>
</table>

<!-- After: SortableTable component -->
<SortableTable
    :columns="columns"
    :data="items.data"
    :sort-field="sortField"
    :sort-direction="sortDirection"
    :from="items.from"
    @sort="handleSort"
>
    <template #cell-number="{ index, from }">
        {{ from + index }}
    </template>
    
    <template #cell-name="{ item }">
        {{ item.name }}
    </template>
</SortableTable>
```

**Replace pagination:**
```vue
<!-- Before: Manual pagination -->
<div>
    <button @click="router.get(items.prev_page_url)">Prev</button>
    <!-- ... more buttons ... -->
</div>

<!-- After: Pagination component -->
<Pagination :pagination="items" />
```

## Common Patterns

### Custom Cell Rendering

```vue
<template #cell-status="{ item }">
    <span 
        :class="[
            'px-3 py-1 rounded-full text-xs font-semibold',
            item.status === 'active' 
                ? 'bg-green-500/30 text-green-100' 
                : 'bg-red-500/30 text-red-100'
        ]"
    >
        {{ item.status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
    </span>
</template>
```

### Action Buttons

```vue
<template #cell-actions="{ item }">
    <div class="flex space-x-2">
        <button
            @click="openEditModal(item)"
            class="text-blue-300 hover:text-blue-100 transition"
        >
            Edit
        </button>
        <button
            @click="openDeleteDialog(item)"
            class="text-red-300 hover:text-red-100 transition"
        >
            Hapus
        </button>
    </div>
</template>
```

### Badges/Tags

```vue
<template #cell-type="{ item }">
    <span class="inline-block bg-blue-500/30 text-white font-bold px-3 py-1 rounded-lg">
        {{ item.type }}
    </span>
</template>
```

### Date Formatting

```vue
<template #cell-created_at="{ item }">
    <span class="text-white text-sm">
        {{ formatDate(item.created_at) }}
    </span>
</template>
```

## Checklist

Gunakan checklist ini saat melakukan migration:

- [ ] Import 3 komponen DataTable
- [ ] Convert filter states ke single `filterConfig` object
- [ ] Define `filterOptions` array
- [ ] Define `columns` array
- [ ] Update `applyFilters` function signature
- [ ] Remove manual watchers dan debounce
- [ ] Replace filter section dengan `<TableFilters>`
- [ ] Replace table dengan `<SortableTable>`
- [ ] Add cell slots untuk custom rendering
- [ ] Replace pagination dengan `<Pagination>`
- [ ] Test search, filter, sort, dan pagination
- [ ] Verify empty state message
- [ ] Check responsive design

## Testing

Setelah migration, test hal-hal berikut:

1. **Search**: Ketik di search box, verify debounce works (500ms)
2. **Filters**: Pilih filter options, verify data ter-filter
3. **Sort**: Klik column headers, verify arrow icon dan data sorting
4. **Pagination**: Klik prev/next dan page numbers
5. **Per Page**: Ubah jumlah data per halaman
6. **Reset**: Klik reset button, verify semua filter kembali default
7. **URL**: Verify filter parameters ada di URL query string
8. **Scroll Position**: Verify scroll position preserved saat filter
9. **Empty State**: Hapus semua data atau filter yang tidak match
10. **Custom Cells**: Verify badges, buttons, formatting work correctly

## Benefits

Setelah migration, Anda akan mendapat:

✅ **Less Code**: ~50-70% reduction in boilerplate code
✅ **Consistency**: Same UX across all CRUD pages  
✅ **Maintainability**: Update one component affects all pages
✅ **Performance**: Built-in debounce and optimization
✅ **Flexibility**: Slot-based cell rendering for customization
✅ **Responsive**: Mobile-friendly design out of the box

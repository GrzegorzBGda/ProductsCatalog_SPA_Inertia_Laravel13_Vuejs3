<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onUnmounted, ref, watch } from 'vue';

const deleteRow = (id) => {
    if (window.confirm("Are you sure?")) {
        router.delete(route('products.destroy', id), {
            preserveScroll: true
        })
    }
}

const props = defineProps({
    products: {
        type: Object,
        required: true
    },
    filters: {
        type: Object,
        default: () => ({
            search: '',
            sort: '',
            direction: ''
        })
    }
})

const search = ref(props.filters.search ?? '');
const hasSearch = computed(() => (props.filters.search ?? '').length > 0);
const sortOptions = [
    { value: '', label: 'Newest' },
    { value: 'id', label: '#' },
    { value: 'name', label: 'Product' },
    { value: 'category', label: 'Category' },
    { value: 'price', label: 'Price' },
    { value: 'weight', label: 'Weight' },
];

let searchTimeout;

const listParams = (overrides = {}) => ({
    search: (overrides.search ?? search.value.trim()) || undefined,
    per_page: props.products.meta.per_page,
    sort: (overrides.sort ?? props.filters.sort) || undefined,
    direction: (overrides.sort ?? props.filters.sort)
        ? (overrides.direction ?? props.filters.direction ?? 'asc')
        : undefined,
    ...overrides.extra,
})

const visitList = (overrides = {}) => {
    router.get(route('products.index'), listParams(overrides), {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const submitSearch = (value) => {
    visitList({ search: value })
}

const sortBy = (column) => {
    const direction = props.filters.sort === column && props.filters.direction === 'asc'
        ? 'desc'
        : 'asc';

    visitList({
        sort: column,
        direction,
    })
}

const changeMobileSort = (event) => {
    const column = event.target.value;

    visitList({
        sort: column,
        direction: column ? 'asc' : '',
    })
}

const toggleMobileDirection = () => {
    if (!props.filters.sort) {
        return;
    }

    visitList({
        direction: props.filters.direction === 'asc' ? 'desc' : 'asc',
    })
}

const sortIndicator = (column) => {
    if (props.filters.sort !== column) {
        return '';
    }

    return props.filters.direction === 'desc' ? 'desc' : 'asc';
}

watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => submitSearch(value.trim()), 300);
})

watch(() => props.filters.search, (value) => {
    if ((value ?? '') !== search.value.trim()) {
        search.value = value ?? '';
    }
})

const clearSearch = () => {
    search.value = '';
}

onUnmounted(() => clearTimeout(searchTimeout));
</script>

<template>

    <Head title="Manage Products" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Products</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ products.meta.total }} {{ products.meta.total === 1 ? 'product' : 'products' }}
                    </p>
                </div>
                <Link :href="route('products.create')"
                    class="inline-flex shrink-0 items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        aria-hidden="true">
                        <path
                            d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                    </svg>
                    New Product
                </Link>
            </div>
        </template>

        <div class="py-6 sm:py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg overflow-hidden">
                    <div class="border-b border-gray-100 px-4 py-3 sm:px-6">
                        <label class="sr-only" for="product-search">Search products</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
                            </svg>
                            <input id="product-search" v-model="search" type="search"
                                placeholder="Search by name, brand, or category"
                                class="w-full rounded-lg border-gray-300 py-2.5 pl-10 pr-10 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-blue-500">
                            <button v-if="search" type="button" @click="clearSearch"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                Clear
                            </button>
                        </div>
                    </div>

                    <div v-if="products.data.length" class="flex items-center gap-2 border-b border-gray-100 px-4 py-3 md:hidden">
                        <label class="text-sm text-gray-600" for="product-sort">Sort by</label>
                        <select id="product-sort" :value="filters.sort" @change="changeMobileSort"
                            class="min-w-0 flex-1 rounded-md border-gray-300 py-1.5 pl-3 pr-8 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option v-for="option in sortOptions" :key="option.value" :value="option.value">
                                {{ option.label }}
                            </option>
                        </select>
                        <button v-if="filters.sort" type="button" @click="toggleMobileDirection"
                            class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            {{ filters.direction === 'desc' ? 'Desc' : 'Asc' }}
                        </button>
                    </div>

                    <div v-if="products.data.length">
                        <ul class="divide-y divide-gray-100 md:hidden">
                            <li v-for="(product, index) in products.data" :key="product.id" class="px-4 py-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs font-medium text-gray-400">
                                            #{{ products.meta.from + index }}
                                        </p>
                                        <Link :href="route('products.show', product.id)"
                                            class="mt-0.5 block font-medium text-gray-900 hover:text-blue-700 focus:outline-none focus:underline">
                                            {{ product.name }}
                                        </Link>
                                        <p class="mt-0.5 text-xs text-gray-500">{{ product.brand }}</p>
                                    </div>
                                    <p class="shrink-0 font-medium text-gray-900 tabular-nums">
                                        {{ product.price_formatted }}
                                    </p>
                                </div>

                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <span
                                        class="inline-flex max-w-full items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">
                                        <span class="truncate">{{ product.category.name }}</span>
                                    </span>
                                    <p class="shrink-0 text-sm text-gray-600 tabular-nums">
                                        {{ product.weight }} kg
                                    </p>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center gap-1">
                                    <Link :href="route('products.show', product.id)"
                                        class="rounded-md px-2.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                        Show</Link>
                                    <Link :href="route('products.edit', product.id)"
                                        class="rounded-md px-2.5 py-2 text-xs font-medium text-blue-700 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                        Edit</Link>
                                    <a href="#"
                                        class="rounded-md px-2.5 py-2 text-xs font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300"
                                        @click.prevent="deleteRow(product.id)">Delete</a>
                                </div>
                            </li>
                        </ul>

                        <div class="hidden overflow-x-auto md:block">
                            <table class="min-w-full text-sm text-left text-gray-600">
                                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    <tr>
                                        <th scope="col" class="px-6 py-3" width="5"
                                            :aria-sort="sortIndicator('id') === 'asc' ? 'ascending' : sortIndicator('id') === 'desc' ? 'descending' : 'none'">
                                            <button type="button" @click="sortBy('id')"
                                                class="inline-flex items-center gap-1 hover:text-gray-800 focus:outline-none focus:underline">
                                                #
                                                <span v-if="sortIndicator('id')" aria-hidden="true">{{ sortIndicator('id') === 'asc' ? '↑' : '↓' }}</span>
                                            </button>
                                        </th>
                                        <th scope="col" class="px-6 py-3"
                                            :aria-sort="sortIndicator('name') === 'asc' ? 'ascending' : sortIndicator('name') === 'desc' ? 'descending' : 'none'">
                                            <button type="button" @click="sortBy('name')"
                                                class="inline-flex items-center gap-1 hover:text-gray-800 focus:outline-none focus:underline">
                                                Product
                                                <span v-if="sortIndicator('name')" aria-hidden="true">{{ sortIndicator('name') === 'asc' ? '↑' : '↓' }}</span>
                                            </button>
                                        </th>
                                        <th scope="col" class="px-6 py-3"
                                            :aria-sort="sortIndicator('category') === 'asc' ? 'ascending' : sortIndicator('category') === 'desc' ? 'descending' : 'none'">
                                            <button type="button" @click="sortBy('category')"
                                                class="inline-flex items-center gap-1 hover:text-gray-800 focus:outline-none focus:underline">
                                                Category
                                                <span v-if="sortIndicator('category')" aria-hidden="true">{{ sortIndicator('category') === 'asc' ? '↑' : '↓' }}</span>
                                            </button>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right"
                                            :aria-sort="sortIndicator('price') === 'asc' ? 'ascending' : sortIndicator('price') === 'desc' ? 'descending' : 'none'">
                                            <button type="button" @click="sortBy('price')"
                                                class="inline-flex items-center gap-1 hover:text-gray-800 focus:outline-none focus:underline">
                                                Price
                                                <span v-if="sortIndicator('price')" aria-hidden="true">{{ sortIndicator('price') === 'asc' ? '↑' : '↓' }}</span>
                                            </button>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right"
                                            :aria-sort="sortIndicator('weight') === 'asc' ? 'ascending' : sortIndicator('weight') === 'desc' ? 'descending' : 'none'">
                                            <button type="button" @click="sortBy('weight')"
                                                class="inline-flex items-center gap-1 hover:text-gray-800 focus:outline-none focus:underline">
                                                Weight
                                                <span v-if="sortIndicator('weight')" aria-hidden="true">{{ sortIndicator('weight') === 'asc' ? '↑' : '↓' }}</span>
                                            </button>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="(product, index) in products.data" :key="product.id"
                                        class="hover:bg-gray-50 transition-colors">
                                        <th scope="row" class="px-6 py-4 "> {{ products.meta.from + index }}</th>
                                        <th scope="row" class="px-6 py-4 font-normal">
                                            <Link :href="route('products.show', product.id)"
                                                class="font-medium text-gray-900 hover:text-blue-700 focus:outline-none focus:underline">
                                                {{ product.name }}
                                            </Link>
                                            <div class="text-xs text-gray-500 mt-0.5">{{ product.brand }}</div>
                                        </th>
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200 whitespace-nowrap">
                                                {{ product.category.name }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-right font-medium text-gray-900 tabular-nums whitespace-nowrap">
                                            {{ product.price_formatted }}
                                        </td>
                                        <td class="px-6 py-4 text-right tabular-nums whitespace-nowrap">
                                            {{ product.weight }} kg
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1">
                                                <Link :href="route('products.show', product.id)"
                                                    class="rounded-md px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                                    Show</Link>
                                                <Link :href="route('products.edit', product.id)"
                                                    class="rounded-md px-2.5 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                                    Edit</Link>
                                                <a href="#"
                                                    class="rounded-md px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300"
                                                    @click.prevent="deleteRow(product.id)">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div v-else class="px-6 py-16 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <template v-if="hasSearch">
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">No matching products</h3>
                            <p class="mt-1 text-sm text-gray-500">Try a different name, brand, or category.</p>
                            <button type="button" @click="clearSearch"
                                class="mt-5 inline-flex items-center px-4 py-2.5 text-sm font-medium text-gray-800 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-200">
                                Clear search
                            </button>
                        </template>
                        <template v-else>
                            <h3 class="mt-3 text-sm font-semibold text-gray-900">No products yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Add your first product to see it listed here.</p>
                            <Link :href="route('products.create')"
                                class="mt-5 inline-flex items-center px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                                New Product</Link>
                        </template>
                    </div>

                    <Pagination v-if="products.data.length" :meta="products.meta" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

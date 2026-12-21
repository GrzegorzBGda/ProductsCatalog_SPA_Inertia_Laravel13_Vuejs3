<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const deleteRow = (id) => {
    if (window.confirm("Are you sure?")) {
        router.delete(route('products.destroy', id), {
            preserveScroll: true
        })
    }
}

defineProps({
    products: {
        type: Array,
        required: true
    }
})
</script>

<template>

    <Head title="Manage Products" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manage Products</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ products.length }} {{ products.length === 1 ? 'product' : 'products' }}
                    </p>
                </div>
                <Link :href="route('products.create')"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        aria-hidden="true">
                        <path
                            d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                    </svg>
                    New Product
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg overflow-hidden">
                    <div v-if="products.length" class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left text-gray-600">
                            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Product</th>
                                    <th scope="col" class="px-6 py-3">Category</th>
                                    <th scope="col" class="px-6 py-3 text-right">Price</th>
                                    <th scope="col" class="px-6 py-3 text-right">Weight</th>
                                    <th scope="col" class="px-6 py-3 text-right">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="product in products" :key="product.id"
                                    class="hover:bg-gray-50 transition-colors">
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
                                            <a href="#" class="rounded-md px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300"
                                                @click.prevent="deleteRow(product.id)">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else class="px-6 py-16 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <h3 class="mt-3 text-sm font-semibold text-gray-900">No products yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Add your first product to see it listed here.</p>
                        <Link :href="route('products.create')"
                            class="mt-5 inline-flex items-center px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                            New Product</Link>
                    </div>

                    <nav v-if="products.length"
                        class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-t border-gray-100 px-6 py-3"
                        aria-label="Table navigation">
                        <p class="text-sm text-gray-600">
                            Showing <span class="font-semibold text-gray-900">1–{{ products.length }}</span>
                            of <span class="font-semibold text-gray-900">{{ products.length }}</span>
                        </p>
                        <div class="inline-flex gap-2">
                            <span
                                class="rounded-md border border-gray-200 px-3 py-1.5 text-sm text-gray-400 cursor-not-allowed"
                                aria-disabled="true">Previous</span>
                            <span
                                class="rounded-md border border-gray-200 px-3 py-1.5 text-sm text-gray-400 cursor-not-allowed"
                                aria-disabled="true">Next</span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

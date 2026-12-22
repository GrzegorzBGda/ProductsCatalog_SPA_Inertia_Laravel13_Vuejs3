<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

const features = [
    {
        title: 'Product catalog',
        description: 'Keep every product in one list with name, brand, category, price, and weight.',
    },
    {
        title: 'Categories',
        description: 'Assign a category to every product so related items stay grouped together.',
    },
    {
        title: 'Quick edits',
        description: 'Open a product, update the details, or remove it without leaving the app.',
    },
];
</script>

<template>
    <Head title="Home" />

    <div class="min-h-screen bg-gray-50 text-gray-900">
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center gap-2.5">
                    <ApplicationLogo class="h-9 w-auto fill-current text-gray-800" />
                    <span class="text-sm font-semibold tracking-tight text-gray-900">Products</span>
                </Link>

                <nav v-if="canLogin" class="flex items-center gap-2 sm:gap-3">
                    <template v-if="$page.props.auth.user">
                        <Link :href="route('dashboard')"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            Dashboard
                        </Link>
                        <Link :href="route('products.index')"
                            class="inline-flex items-center rounded-lg bg-blue-700 px-3.5 py-2 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                            Manage products
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            Log in
                        </Link>
                        <Link v-if="canRegister" :href="route('register')"
                            class="inline-flex items-center rounded-lg bg-blue-700 px-3.5 py-2 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                            Register
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main>
            <section class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-20">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Product manager</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl">
                        Keep your catalog organized in one place
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-7 text-gray-600 sm:text-lg">
                        Add products, assign categories, and keep prices and weights up to date.
                        <template v-if="$page.props.auth.user">
                            Open your product list to add, edit, or remove items.
                        </template>
                        <template v-else>
                            Sign in to manage the catalog from a simple dashboard.
                        </template>
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <Link v-if="$page.props.auth.user" :href="route('products.index')"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                            Go to products
                        </Link>
                        <template v-else>
                            <Link v-if="canRegister" :href="route('register')"
                                class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                                Create an account
                            </Link>
                            <Link v-if="canLogin" :href="route('login')"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200">
                                Log in
                            </Link>
                        </template>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200 sm:p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Catalog preview</p>
                            <p class="text-xs text-gray-500">Sample product cards</p>
                        </div>
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">
                            Preview
                        </span>
                    </div>

                    <ul class="divide-y divide-gray-100 overflow-hidden rounded-xl ring-1 ring-gray-100">
                        <li class="flex items-start justify-between gap-3 px-4 py-3.5">
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900">Wireless headphones</p>
                                <p class="mt-0.5 text-xs text-gray-500">North Audio</p>
                                <span class="mt-2 inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">
                                    Electronics
                                </span>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="font-medium tabular-nums text-gray-900">$129</p>
                                <p class="mt-1 text-xs tabular-nums text-gray-500">0.40 kg</p>
                            </div>
                        </li>
                        <li class="flex items-start justify-between gap-3 px-4 py-3.5">
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900">Ceramic mug set</p>
                                <p class="mt-0.5 text-xs text-gray-500">Home Form</p>
                                <span class="mt-2 inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">
                                    Kitchen
                                </span>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="font-medium tabular-nums text-gray-900">$34</p>
                                <p class="mt-1 text-xs tabular-nums text-gray-500">1.20 kg</p>
                            </div>
                        </li>
                        <li class="flex items-start justify-between gap-3 px-4 py-3.5">
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900">Trail running shoes</p>
                                <p class="mt-0.5 text-xs text-gray-500">Ridge Step</p>
                                <span class="mt-2 inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">
                                    Sports
                                </span>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="font-medium tabular-nums text-gray-900">$89</p>
                                <p class="mt-1 text-xs tabular-nums text-gray-500">0.70 kg</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <section class="border-t border-gray-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-900">What you can do</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-600 sm:text-base">
                        The app is built around a private product list for each account.
                    </p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <article v-for="feature in features" :key="feature.title"
                            class="rounded-xl bg-gray-50 p-5 ring-1 ring-gray-200">
                            <h3 class="text-base font-semibold text-gray-900">{{ feature.title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ feature.description }}</p>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-gray-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>Products catalog</p>
                <p v-if="$page.props.auth.user">Open the catalog to add or edit products.</p>
                <p v-else>Sign in to manage your items.</p>
            </div>
        </footer>
    </div>
</template>

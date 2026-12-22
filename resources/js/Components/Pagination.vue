<script setup>
import { Link, router } from '@inertiajs/vue3';

defineProps({
    meta: {
        type: Object,
        required: true
    },
    perPageOptions: {
        type: Array,
        default: () => [5, 10, 25, 50]
    }
})

const changePerPage = (event) => {
    const params = Object.fromEntries(new URLSearchParams(window.location.search));

    router.get(route(route().current()), {
        ...params,
        per_page: event.target.value,
        page: 1,
    }, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    })
}
</script>

<template>
    <nav class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-t border-gray-100 px-6 py-3"
        aria-label="Table navigation">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
            <p class="text-sm text-gray-600">
                Showing <span class="font-semibold text-gray-900">{{ meta.from }}–{{ meta.to }}</span>
                of <span class="font-semibold text-gray-900">{{ meta.total }}</span>
            </p>
            <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                Per page
                <select :value="meta.per_page" @change="changePerPage"
                    class="rounded-md border-gray-300 py-1.5 pl-3 pr-8 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option v-for="option in perPageOptions" :key="option" :value="option">
                        {{ option }}
                    </option>
                </select>
            </label>
        </div>
        <ul v-if="meta.last_page > 1" class="inline-flex flex-wrap gap-1">
            <li v-for="(link, index) in meta.links" :key="index">
                <Link v-if="link.url" :href="link.url" preserve-scroll
                    :aria-current="link.active ? 'page' : undefined"
                    class="inline-flex items-center justify-center min-w-9 rounded-md border px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                    :class="link.active
                        ? 'border-blue-700 bg-blue-700 text-white'
                        : 'border-gray-200 text-gray-700 hover:bg-gray-50'">
                    <span v-html="link.label" />
                </Link>
                <span v-else
                    class="inline-flex items-center justify-center min-w-9 rounded-md border border-gray-200 px-3 py-1.5 text-sm text-gray-400 cursor-not-allowed"
                    aria-disabled="true" v-html="link.label" />
            </li>
        </ul>
    </nav>
</template>

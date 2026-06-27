<template>
    <div v-if="meta?.last_page > 1" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-gray-200">
        <div class="text-sm text-gray-600">
            Showing <span class="font-medium">{{ meta.from }}</span> to <span class="font-medium">{{ meta.to }}</span> of <span class="font-medium">{{ meta.total }}</span>
        </div>
        <nav class="flex items-center gap-1.5">
            <component
                v-for="(link, i) in meta.links"
                :key="i"
                :is="link.url ? Link : 'span'"
                :href="link.url"
                v-html="link.label"
                class="px-3 py-1.5 text-sm rounded-lg transition-all duration-200"
                :class="link.active ? 'bg-maroon-800 text-white shadow-sm' : link.url ? 'text-gray-600 hover:bg-gray-100' : 'text-gray-400 cursor-default'"
            />
        </nav>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ meta: Object });
</script>

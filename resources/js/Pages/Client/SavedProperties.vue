<template>
    <div class="space-y-6">
        <PageHeader title="Saved Properties" subtitle="Properties you've bookmarked" icon="bookmark" />

        <div v-if="properties?.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="p in properties" :key="p.id"
                class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition-all group">
                <Link :href="'/client/properties/' + p.id" class="block">
                    <div class="aspect-[4/3] bg-gray-100 relative overflow-hidden">
                        <img v-if="p.featured_image" :src="'/storage/' + p.featured_image" :alt="p.name"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div v-else class="w-full h-full flex items-center justify-center text-gray-300">
                            <i class="fas fa-image text-3xl"></i>
                        </div>
                        <div class="absolute top-2 right-2">
                            <button @click.prevent="toggleSave(p.id)"
                                class="w-8 h-8 rounded-full bg-white/90 flex items-center justify-center text-red-500 hover:bg-white transition-all shadow-sm">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-semibold text-gray-900 truncate">{{ p.name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ p.region }}{{ p.district ? ', ' + p.district : '' }}</p>
                        <p class="text-sm font-bold text-maroon-800 mt-2">{{ formatMoney(p.price) }}</p>
                    </div>
                </Link>
            </div>
        </div>

        <div v-else class="card">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-heart"></i></div>
                <h3>No Saved Properties</h3>
                <p>Save properties you're interested in to find them quickly.</p>
                <Link href="/client/properties" class="btn-primary mt-4">
                    <i class="fas fa-compass"></i> Browse Properties
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

defineProps({ properties: Array });

function toggleSave(id) {
    router.post('/client/properties/' + id + '/save', {}, { preserveScroll: true });
}
</script>

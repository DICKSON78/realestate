<template>
    <div>
        <section class="bg-[#541A1A] text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Our Projects</h1>
                <p class="text-[#E99A9A] text-lg">Explore our real estate developments across Tanzania</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="p in projects" :key="p.id" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-[#541A1A] to-[#8E2222] flex items-center justify-center">
                        <span class="text-4xl font-bold text-white opacity-30">{{ p.name.charAt(0) }}</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-[#541A1A]">{{ p.name }}</h3>
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">{{ p.status }}</span>
                        </div>
                        <p class="text-sm text-gray-500 mb-1">{{ p.district }}, {{ p.region }}</p>
                        <p class="text-xs text-gray-400 mb-3">Branch: {{ p.branch?.name || 'Head Office' }}</p>
                        <p class="text-sm text-gray-600 mb-3">{{ p.description?.substring(0, 150) }}{{ p.description?.length > 150 ? '...' : '' }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">{{ p.properties_count || 0 }} properties</span>
                            <Link :href="`/our-projects/${p.id}`" class="text-sm font-medium text-[#541A1A] hover:text-[#8E2222]">View Details &rarr;</Link>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="!projects.length" class="text-center py-16 text-gray-500">No projects available at the moment.</div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ projects: Array });
</script>

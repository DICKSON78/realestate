<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <p class="eyebrow mb-3">OUR DEVELOPMENTS</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">Our <span class="text-gold-500">Projects</span></h1>
                <p class="text-gray-300 text-sm mt-4 max-w-xl">Explore our real estate developments across Tanzania.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div v-if="projects.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="p in projects" :key="p.id" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all flex flex-col">
                    <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
                        <div v-if="p.map_image_path" class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" :style="'background-image: url(/storage/' + p.map_image_path + ')'"></div>
                        <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-6xl">
                            <i class="fas fa-building"></i>
                        </div>
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-500 text-[#1a0a0a]">{{ p.status }}</span>
                    </div>
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-bold text-black text-base mb-3 pb-3 border-b border-gray-100 truncate">{{ p.name }}</h3>
                        <p class="text-sm text-gray-500"><i class="fas fa-map-marker-alt mr-1 text-maroon-700"></i>{{ p.district }}, {{ p.region }}</p>
                        <p class="text-xs text-gray-400 mt-1">Branch: {{ p.branch?.name || 'Head Office' }}</p>
                        <p class="text-sm text-gray-600 mt-3 flex-1 line-clamp-2">{{ p.description || 'Explore this development and its available properties.' }}</p>
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                            <span class="text-xs font-semibold text-gray-400">{{ p.properties_count || 0 }} properties</span>
                            <Link :href="`/our-projects/${p.id}`" class="inline-flex items-center gap-1 text-sm font-bold text-maroon-800 group-hover:text-gold-600 uppercase tracking-wider">
                                View Details <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-20">
                <i class="fas fa-building text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-500">No projects available at the moment.</p>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ projects: Array });
</script>

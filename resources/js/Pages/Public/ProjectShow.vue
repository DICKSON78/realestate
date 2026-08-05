<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <Link href="/our-projects" class="text-gold-500 hover:text-white text-sm mb-4 inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left text-xs"></i> All Projects
                </Link>
                <p class="eyebrow mb-3">{{ project.branch?.name || 'HEAD OFFICE' }} PROJECT</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">{{ project.name }}</h1>
                <p class="text-gray-300 text-sm mt-3"><i class="fas fa-map-marker-alt mr-1 text-gold-500"></i>{{ project.district }}, {{ project.region }}</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-[#1a0a0a] flex items-center justify-center">
                                <i class="fas fa-align-left text-gold-500 text-sm"></i>
                            </div>
                            <h2 class="text-xl font-bold text-black">About This Project</h2>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ project.description || 'No description provided.' }}</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#1a0a0a] flex items-center justify-center">
                                    <i class="fas fa-home text-gold-500 text-sm"></i>
                                </div>
                                <h2 class="text-xl font-bold text-black">Available Properties</h2>
                            </div>
                            <Link :href="`/our-properties?project_id=${project.id}`" class="text-sm font-bold text-maroon-800 hover:text-maroon-600 uppercase tracking-wider">View All &rarr;</Link>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <Link v-for="p in availableProperties" :key="p.id" :href="`/our-properties/${p.id}`"
                                  class="bg-gray-50 rounded-2xl p-4 border border-gray-100 hover:border-gold-500/50 hover:shadow-md transition-all">
                                <p class="font-bold text-maroon-800 text-sm">{{ p.name }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ p.district }}, {{ p.region }}</p>
                                <p class="text-sm font-bold text-maroon-800 mt-2">{{ formatMoney(p.price) }}</p>
                            </Link>
                        </div>
                        <p v-if="!availableProperties.length" class="text-sm text-gray-400 text-center py-6">No available properties in this project yet.</p>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:sticky lg:top-24">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-full bg-[#1a0a0a] flex items-center justify-center">
                                <i class="fas fa-chart-pie text-gold-500 text-sm"></i>
                            </div>
                            <h3 class="text-lg font-bold text-black">Project Overview</h3>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500">Branch</span><span class="font-semibold text-gray-800">{{ project.branch?.name || 'Head Office' }}</span></div>
                            <div class="flex justify-between border-t border-gray-100 pt-3"><span class="text-gray-500">Total Plots</span><span class="font-semibold text-gray-800">{{ project.properties_count || 0 }}</span></div>
                            <div class="flex justify-between border-t border-gray-100 pt-3"><span class="text-gray-500">Status</span><span class="font-bold text-green-600 capitalize">{{ project.status }}</span></div>
                            <div class="flex justify-between border-t border-gray-100 pt-3"><span class="text-gray-500">Started</span><span class="font-semibold text-gray-800">{{ formatDate(project.start_date) }}</span></div>
                        </div>
                        <Link :href="`/our-properties?project_id=${project.id}`" class="btn-pill btn-pill-sm w-full mt-6 justify-center">
                            Browse Properties
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate } from '../../helpers.js';

const props = defineProps({ project: Object });

const availableProperties = computed(() =>
    (props.project.properties || []).filter(p => p.status === 'available')
);
</script>

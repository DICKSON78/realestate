<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link :href="`/projects`" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Projects
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-layer-group text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ project.name }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-map-pin mr-1"></i>{{ project.district }}, {{ project.region }}</span>
                            <span class="text-white/70"><i class="fas fa-building mr-1"></i>{{ project.properties?.length || 0 }} properties</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Project Info</h3>
                            <p class="text-sm text-gray-600">Details and location</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Region</span>
                            <span class="text-sm font-medium text-gray-900">{{ project.region }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">District</span>
                            <span class="text-sm font-medium text-gray-900">{{ project.district }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Ward</span>
                            <span class="text-sm font-medium text-gray-900">{{ project.ward || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Branch</span>
                            <span class="text-sm font-medium text-gray-900">{{ project.branch?.name || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Start Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(project.start_date) }}</span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700 block mb-1">Description</span>
                            <span class="text-sm font-medium text-gray-900">{{ project.description || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="h-10 w-10 bg-gold-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-building text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Properties</h3>
                            <p class="text-sm text-gray-600">Properties in this project</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ project.properties?.length || 0 }} properties</span>
                    </div>
                    <div v-if="project.properties?.length" class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-6">
                        <div v-for="prop in project.properties" :key="prop.id"
                             class="p-5 bg-gray-50 rounded-xl border border-gray-100">
                            <Link :href="`/properties/${prop.id}`" class="font-bold text-gray-900 hover:text-maroon-800 transition-colors text-sm">{{ prop.name }}</Link>
                            <p class="text-sm font-bold text-maroon-800 mt-2">{{ formatMoney(prop.price) }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(prop.status)">{{ prop.status }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="p-6 text-center">
                        <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                            <i class="fas fa-building text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Properties</h3>
                        <p class="text-gray-500">No properties in this project.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

defineProps({ project: Object });
</script>

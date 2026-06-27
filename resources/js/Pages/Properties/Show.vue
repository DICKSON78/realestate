<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/properties" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Properties
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-building text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ property.name }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold"
                                  :class="property.status === 'available' ? 'bg-green-500 text-white' : property.status === 'sold' ? 'bg-blue-500 text-white' : 'bg-yellow-500 text-white'">
                                {{ property.status }}
                            </span>
                            <span class="text-white/70 text-sm"><i class="fas fa-map-pin mr-1"></i>{{ property.district }}, {{ property.region }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-align-left text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Description</h3>
                            <p class="text-sm text-gray-600">Property overview and details</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ property.description || 'No description provided.' }}</p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-images text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Images</h3>
                            <p class="text-sm text-gray-600">Property photos</p>
                        </div>
                    </div>
                    <div v-if="property.images?.length" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div v-for="img in property.images" :key="img.id" class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                            <img v-if="img.path" :src="'/storage/' + img.path" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-image text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-sm text-gray-400 text-center py-8">
                        <i class="fas fa-image text-3xl block mb-2"></i>
                        No images uploaded yet.
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map text-red-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Location Map</h3>
                            <p class="text-sm text-gray-600">Geographic location</p>
                        </div>
                    </div>
                    <PropertyMap :lat="property.latitude" :lng="property.longitude" :popup-text="property.name" />
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-contract text-orange-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Contract History</h3>
                            <p class="text-sm text-gray-600">Related contracts</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 text-center py-8">
                        <i class="fas fa-file text-3xl block mb-2"></i>
                        Contract history coming soon.
                    </p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tag text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Details</h3>
                            <p class="text-sm text-gray-600">Property information</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-hashtag text-maroon-500 w-5 mr-2"></i>
                                <span class="text-sm text-gray-700">Property ID</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.property_id }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-vector-square text-maroon-500 w-5 mr-2"></i>
                                <span class="text-sm text-gray-700">Plot Number</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.plot_number || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-layer-group text-maroon-500 w-5 mr-2"></i>
                                <span class="text-sm text-gray-700">Category</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 capitalize">{{ property.category }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-tag text-maroon-500 w-5 mr-2"></i>
                                <span class="text-sm text-gray-700">Type</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.property_type?.name || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-maroon-50 rounded-lg border border-maroon-200">
                            <div class="flex items-center">
                                <i class="fas fa-coins text-maroon-600 w-5 mr-2"></i>
                                <span class="text-sm font-semibold text-gray-900">Price</span>
                            </div>
                            <span class="text-base font-black text-maroon-800">{{ formatMoney(property.price) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-ruler-combined text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Specifications</h3>
                            <p class="text-sm text-gray-600">Size and rooms</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-lg font-bold text-gray-900">{{ property.size || '-' }}</p>
                            <p class="text-xs text-gray-600 mt-0.5">{{ property.size_unit || 'N/A' }}</p>
                        </div>
                        <div v-if="property.bedrooms" class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-lg font-bold text-gray-900">{{ property.bedrooms }}</p>
                            <p class="text-xs text-gray-600 mt-0.5">Bedrooms</p>
                        </div>
                        <div v-if="property.bathrooms" class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-lg font-bold text-gray-900">{{ property.bathrooms }}</p>
                            <p class="text-xs text-gray-600 mt-0.5">Bathrooms</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marked-alt text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Location</h3>
                            <p class="text-sm text-gray-600">Address details</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                            <span class="text-sm text-gray-700">Region</span>
                            <span class="text-sm font-medium text-gray-900">{{ property.region }}</span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                            <span class="text-sm text-gray-700">District</span>
                            <span class="text-sm font-medium text-gray-900">{{ property.district }}</span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                            <span class="text-sm text-gray-700">Ward</span>
                            <span class="text-sm font-medium text-gray-900">{{ property.ward || '-' }}</span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                            <span class="text-sm text-gray-700">Project</span>
                            <span class="text-sm font-medium text-gray-900">{{ property.project?.name || 'Independent' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
import PropertyMap from '../../Components/PropertyMap.vue';

defineProps({ property: Object });
</script>

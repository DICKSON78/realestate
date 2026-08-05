<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/properties" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ property.name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        {{ property.district }}, {{ property.region }}
                        <span class="badge" :class="statusClass(property.status)">{{ property.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/properties/${property.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-coins text-blue-600"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 truncate">Price</p>
                        <p class="text-sm font-bold text-gray-900">{{ formatMoney(property.price) }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-ruler-combined text-green-600"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 truncate">Size</p>
                        <p class="text-sm font-bold text-gray-900">{{ property.size || '—' }} {{ property.size_unit || '' }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                         :class="property.status === 'available' ? 'bg-green-50' : 'bg-gold-50'">
                        <span class="w-3 h-3 rounded-full" :class="property.status === 'available' ? 'bg-green-500' : 'bg-gold-500'"></span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 truncate">Status</p>
                        <p class="text-sm font-bold text-gray-900 capitalize">{{ property.status }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bed text-orange-600"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 truncate">Bedrooms</p>
                        <p class="text-sm font-bold text-gray-900">{{ property.bedrooms || '—' }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-teal-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bath text-teal-600"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 truncate">Bathrooms</p>
                        <p class="text-sm font-bold text-gray-900">{{ property.bathrooms || '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Property Details</h3>
                            <p class="section-subtitle-text">General property information</p>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-hashtag w-3.5 text-maroon-500"></i>
                                <span class="text-xs text-gray-500">Property ID</span>
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ property.property_id }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-vector-square w-3.5 text-maroon-500"></i>
                                <span class="text-xs text-gray-500">Plot Number</span>
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ property.plot_number || '—' }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-layer-group w-3.5 text-maroon-500"></i>
                                <span class="text-xs text-gray-500">Category</span>
                            </div>
                            <p class="text-sm font-medium text-gray-900 capitalize">{{ property.category || '—' }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-tag w-3.5 text-maroon-500"></i>
                                <span class="text-xs text-gray-500">Type</span>
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ property.property_type?.name || '—' }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>
                                <span class="text-xs text-gray-500">Ward</span>
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ property.ward || '—' }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-building w-3.5 text-maroon-500"></i>
                                <span class="text-xs text-gray-500">Project</span>
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ property.project?.name || 'Independent' }}</p>
                        </div>
                        <div class="bg-maroon-50 p-4 rounded-lg border border-maroon-200 md:col-span-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-coins w-3.5 text-maroon-600"></i>
                                    <span class="text-xs font-semibold text-gray-900">Price</span>
                                </div>
                                <span class="text-base font-black text-maroon-800">{{ formatMoney(property.price) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-align-left text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Description</h3>
                            <p class="section-subtitle-text">Property overview and details</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ property.description || 'No description provided.' }}</p>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-images text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Images</h3>
                            <p class="section-subtitle-text">Property photos</p>
                        </div>
                        <span v-if="property.images?.length" class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ property.images.length }} images</span>
                    </div>
                    <div v-if="property.images?.length" class="p-6 grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div v-for="img in property.images" :key="img.id" class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                            <img v-if="img.path" :src="'/storage/' + img.path" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-image text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div v-else class="p-6">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-image"></i></div>
                            <h3>No Images</h3>
                            <p>No images uploaded for this property.</p>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-red-100">
                            <i class="fas fa-map text-red-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Location Map</h3>
                            <p class="section-subtitle-text">Geographic location</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <PropertyMap :lat="property.latitude" :lng="property.longitude" :popup-text="property.name" />
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-chart-bar text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Quick Stats</h3>
                            <p class="section-subtitle-text">Key metrics overview</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-ruler-combined w-4 text-gray-400"></i>
                                <span class="text-sm text-gray-500">Area</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.size ? formatNumber(property.size) + ' ' + (property.size_unit || '') : '—' }}</span>
                        </div>
                        <div class="border-t border-gray-100" />
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-coins w-4 text-gray-400"></i>
                                <span class="text-sm text-gray-500">Price / Sqm</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.price_per_sqm ? formatNumber(property.price_per_sqm) : '—' }}</span>
                        </div>
                        <div class="border-t border-gray-100" />
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-bed w-4 text-gray-400"></i>
                                <span class="text-sm text-gray-500">Bedrooms</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.bedrooms || '—' }}</span>
                        </div>
                        <div class="border-t border-gray-100" />
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-bath w-4 text-gray-400"></i>
                                <span class="text-sm text-gray-500">Bathrooms</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ property.bathrooms || '—' }}</span>
                        </div>
                        <div class="border-t border-gray-100" />
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar w-4 text-gray-400"></i>
                                <span class="text-sm text-gray-500">Added</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(property.created_at) }}</span>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-bolt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Actions</h3>
                            <p class="section-subtitle-text">Quick actions</p>
                        </div>
                    </div>
                    <div class="p-4 space-y-2">
                        <Link :href="`/properties/${property.id}/edit`" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors group">
                            <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                                <i class="fas fa-pen text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Edit Property</p>
                                <p class="text-xs text-gray-500">Update property details</p>
                            </div>
                        </Link>
                        <Link v-if="property.project?.id" :href="`/projects/${property.project.id}`" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors group">
                            <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center group-hover:bg-green-100 transition-colors">
                                <i class="fas fa-layer-group text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">View Project</p>
                                <p class="text-xs text-gray-500">{{ property.project.name }}</p>
                            </div>
                        </Link>
                        <button @click="showDeleteModal = true" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors group w-full">
                            <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center group-hover:bg-red-100 transition-colors">
                                <i class="fas fa-trash text-red-600"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-medium text-gray-900">Delete Property</p>
                                <p class="text-xs text-gray-500">Remove this property</p>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Property" subtitle="Are you sure you want to delete this property? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ property.name }}</strong>. All associated data will be permanently removed.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatNumber, formatDate, statusClass } from '../../helpers.js';
import PropertyMap from '../../Components/PropertyMap.vue';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ property: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/properties/${props.property.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

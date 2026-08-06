<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/projects" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ project.name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        {{ project.district }}, {{ project.region }}
                        <span class="badge" :class="statusClass(project.status)">{{ project.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/projects/${project.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-maroon-100 mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Project Info</h3>
                            <p class="section-subtitle-text">Details and location</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="kv-row">
                            <span class="k">Region</span>
                            <span class="v">{{ project.region }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">District</span>
                            <span class="v">{{ project.district }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Ward</span>
                            <span class="v">{{ project.ward || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Branch</span>
                            <span class="v">{{ project.branch?.name || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Start Date</span>
                            <span class="v">{{ formatDate(project.start_date) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Plots</span>
                            <span class="v">{{ plots.length }}</span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-600 block mb-1">Description</span>
                            <span class="text-sm font-semibold text-gray-900">{{ project.description || '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="section-card p-6">
                    <div class="flex items-center mb-5">
                        <div class="section-icon bg-amber-100 mr-3">
                            <i class="fas fa-palette text-amber-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Map Legend</h3>
                            <p class="section-subtitle-text">Piece colors on the site plan</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-md bg-red-600 inline-block shrink-0"></span>
                            <span class="text-sm font-semibold text-gray-800">Sold</span>
                            <span class="ml-auto bg-red-100 text-red-800 rounded-full px-2.5 py-0.5 text-xs font-bold">{{ legendStats.sold }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-md bg-amber-500 inline-block shrink-0"></span>
                            <span class="text-sm font-semibold text-gray-800">Reserved</span>
                            <span class="ml-auto bg-amber-100 text-amber-800 rounded-full px-2.5 py-0.5 text-xs font-bold">{{ legendStats.reserved }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-md bg-green-600 inline-block shrink-0"></span>
                            <span class="text-sm font-semibold text-gray-800">Available</span>
                            <span class="ml-auto bg-green-100 text-green-800 rounded-full px-2.5 py-0.5 text-xs font-bold">{{ legendStats.available }}</span>
                        </div>
                        <div class="pt-3 mt-3 border-t border-gray-100">
                            <p class="text-xs text-gray-500 leading-relaxed">Click any piece on the map to see its number, size, price and a drawing of the piece.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <ProjectSitePlan :project="project" :plots="plots" editable details-base="/properties" upload-base="/projects" />

                <div v-if="galleryItems.length" class="section-card">
                    <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="section-icon bg-emerald-100 mr-3">
                            <i class="fas fa-images text-emerald-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Property Photos</h3>
                            <p class="section-subtitle-text">Photos of non-land properties in this project</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-6">
                        <div v-for="item in galleryItems" :key="item.image.id" class="group rounded-xl overflow-hidden border border-gray-200 relative">
                            <img :src="item.image.path.startsWith('http') ? item.image.path : '/storage/' + item.image.path"
                                 :alt="item.property.name" class="w-full h-40 object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 to-transparent px-3 py-2">
                                <Link :href="`/properties/${item.property.id}`" class="text-white text-xs font-semibold hover:underline">
                                    {{ item.property.name }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Project" subtitle="Are you sure you want to delete this project? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ project.name }}</strong>. All associated data will be permanently removed.</p>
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
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import ProjectSitePlan from '../../Components/ProjectSitePlan.vue';

const props = defineProps({ project: Object, plots: Array });

const showDeleteModal = ref(false);
const deleting = ref(false);

const legendStats = computed(() => ({
    sold: props.plots.filter(p => p.status === 'sold').length,
    reserved: props.plots.filter(p => p.status === 'reserved').length,
    available: props.plots.filter(p => p.status === 'available').length,
}));

const galleryItems = computed(() => {
    const items = [];
    (props.project.properties || []).forEach(prop => {
        if (String(prop.category || '').toLowerCase() === 'land') return;
        (prop.images || []).forEach(img => items.push({ property: prop, image: img }));
    });
    return items;
});

function destroy() {
    deleting.value = true;
    router.delete(`/projects/${props.project.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

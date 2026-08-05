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
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-600 block mb-1">Description</span>
                            <span class="text-sm font-semibold text-gray-900">{{ project.description || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="section-card">
                    <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="section-icon bg-gold-100 mr-3">
                            <i class="fas fa-building text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Properties</h3>
                            <p class="section-subtitle-text">Properties in this project</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ project.properties?.length || 0 }} properties</span>
                    </div>
                    <div v-if="project.properties?.length" class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-6">
                        <div v-for="prop in project.properties" :key="prop.id"
                             class="p-5 bg-gray-50 rounded-xl border border-gray-100">
                            <Link :href="`/properties/${prop.id}`" class="font-bold text-gray-900 hover:text-maroon-800 transition-colors text-sm">{{ prop.name }}</Link>
                            <p class="text-sm font-bold text-maroon-800 mt-2">{{ formatMoney(prop.price) }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="badge" :class="statusClass(prop.status)">{{ prop.status }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="p-6">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-building"></i></div>
                            <h3>No Properties</h3>
                            <p>No properties in this project.</p>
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
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ project: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/projects/${props.project.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

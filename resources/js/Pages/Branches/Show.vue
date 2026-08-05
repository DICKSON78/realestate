<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/branches" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-network-wired"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ branch.name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        {{ branch.district }}, {{ branch.region }}
                        <span class="badge badge-maroon capitalize">{{ branch.type?.replace('_', ' ') || 'Branch' }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/branches/${branch.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-maroon-100 mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Branch Info</h3>
                            <p class="section-subtitle-text">Contact and type</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="kv-row">
                            <span class="k">Type</span>
                            <span class="v capitalize">{{ branch.type?.replace('_', ' ') }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Region</span>
                            <span class="v">{{ branch.region }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">District</span>
                            <span class="v">{{ branch.district }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Phone</span>
                            <span class="v">{{ branch.phone || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Email</span>
                            <span class="v break-all">{{ branch.email || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-blue-100 mr-3">
                            <i class="fas fa-layer-group text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Projects</h3>
                            <p class="section-subtitle-text">Projects under this branch</p>
                        </div>
                    </div>
                    <div v-if="projects?.length" class="space-y-3">
                        <div v-for="project in projects" :key="project.id" class="border border-gray-200 rounded-lg p-4 hover:border-maroon-300 transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ project.name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ project.location || '—' }}</p>
                                </div>
                                <span class="badge badge-green">{{ project.properties_count ?? project.properties?.length ?? 0 }} plots</span>
                            </div>
                            <Link :href="`/projects/${project.id}`" class="inline-flex items-center gap-1 text-xs font-medium text-maroon-800 hover:text-maroon-600 mt-2">
                                View Project <i class="fas fa-arrow-right text-xs"></i>
                            </Link>
                        </div>
                    </div>
                    <div v-else class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
                        <h3>No Projects</h3>
                        <p>No projects assigned to this branch yet.</p>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Branch" subtitle="Are you sure you want to delete this branch? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ branch.name }}</strong>. All associated data will be permanently removed.</p>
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
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ branch: Object, projects: Array });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/branches/${props.branch.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Projects</h1>
                <p class="text-gray-600 mt-1">Development projects across Tanzania</p>
            </div>
            <Link href="/projects/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New Project
            </Link>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Projects</p>
                        <p class="text-2xl font-bold text-gray-900">{{ totalProjects }}</p>
                    </div>
                    <div class="h-12 w-12 bg-maroon-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-layer-group text-xl text-maroon-800"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Active</p>
                        <p class="text-2xl font-bold text-green-600">{{ activeProjects }}</p>
                    </div>
                    <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-play-circle text-xl text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Completed</p>
                        <p class="text-2xl font-bold text-blue-600">{{ completedProjects }}</p>
                    </div>
                    <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-xl text-blue-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="p in projects.data" :key="p.id"
                 class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <!-- Header -->
                <div class="p-5 border-b border-gray-200 bg-gradient-to-r from-maroon-50 to-white">
                    <div class="flex justify-between items-start mb-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="statusClass(p.status)">
                            {{ p.status }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2">
                        <Link :href="`/projects/${p.id}`" class="hover:text-maroon-800 transition-colors">{{ p.name }}</Link>
                    </h3>
                </div>

                <!-- Details -->
                <div class="p-5">
                    <div class="space-y-3">
                        <div v-if="p.branch" class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-code-branch text-maroon-800 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Branch</div>
                                <div>{{ p.branch.name }}</div>
                            </div>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-gold-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-map-pin text-gold-700 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Location</div>
                                <div>{{ p.district }}, {{ p.region }}</div>
                            </div>
                        </div>
                        <div v-if="p.properties_count !== undefined" class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-building text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Properties</div>
                                <div>{{ p.properties_count }} units</div>
                            </div>
                        </div>
                        <div v-if="p.start_date" class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-calendar text-purple-600 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Timeline</div>
                                <div>{{ formatDate(p.start_date) }} &rarr; {{ formatDate(p.end_date) || 'Ongoing' }}</div>
                            </div>
                        </div>
                    </div>

                    <div v-if="p.description" class="mt-4">
                        <p class="text-sm text-gray-600 line-clamp-2">{{ p.description }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 pt-4 mt-4 border-t border-gray-200">
                        <Link :href="`/projects/${p.id}`"
                              class="h-8 w-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all duration-200"
                              title="View">
                            <i class="fas fa-eye text-xs"></i>
                        </Link>
                        <Link :href="`/projects/${p.id}/edit`"
                              class="h-8 w-8 bg-maroon-100 text-maroon-800 rounded-lg flex items-center justify-center hover:bg-maroon-200 transition-all duration-200"
                              title="Edit">
                            <i class="fas fa-pen text-xs"></i>
                        </Link>
                        <button @click="confirmDelete(p)"
                                class="h-8 w-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all duration-200"
                                title="Delete">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="!projects.data.length" class="col-span-full py-16 text-center">
                <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-layer-group text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Projects</h3>
                <p class="text-gray-500 mb-6">No projects found.</p>
                <Link href="/projects/create" class="inline-flex items-center px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 transition-all duration-200 text-sm">
                    <i class="fas fa-plus mr-2"></i> Create First Project
                </Link>
            </div>
        </div>

        <!-- Pagination -->
        <AppPagination :meta="projects.meta" />

        <!-- Delete Modal -->
        <AppModal :show="showDeleteModal" title="Delete Project" subtitle="Are you sure you want to delete this project? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingProject?.name }}</strong>. All associated data will be permanently removed.</p>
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
import { statusClass, formatDate } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import AppPagination from '../../Components/AppPagination.vue';

defineProps({
    projects: Object,
    totalProjects: Number,
    activeProjects: Number,
    completedProjects: Number,
});

const showDeleteModal = ref(false);
const deletingProject = ref(null);
const deleting = ref(false);

function confirmDelete(project) {
    deletingProject.value = project;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingProject.value) return;
    deleting.value = true;
    router.delete(`/projects/${deletingProject.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingProject.value = null;
        },
    });
}
</script>

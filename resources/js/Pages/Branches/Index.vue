<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Branches</h1>
                <p class="text-gray-600 mt-1">Our offices across Tanzania</p>
            </div>
            <Link href="/branches/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New Branch
            </Link>
        </div>

        <!-- Branches Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="b in branches.data" :key="b.id"
                 class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <!-- Header -->
                <div class="p-5 border-b border-gray-200 bg-gradient-to-r from-maroon-50 to-white">
                    <div class="flex justify-between items-start mb-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                            {{ b.type?.replace('_', ' ') || 'Branch' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">
                        <Link :href="`/branches/${b.id}`" class="hover:text-maroon-800 transition-colors">{{ b.name }}</Link>
                    </h3>
                </div>

                <!-- Details -->
                <div class="p-5">
                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-map-pin text-maroon-800 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Location</div>
                                <div>{{ b.district }}, {{ b.region }}</div>
                            </div>
                        </div>
                        <div v-if="b.phone" class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-phone text-green-600 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Phone</div>
                                <div>{{ b.phone }}</div>
                            </div>
                        </div>
                        <div v-if="b.email" class="flex items-center text-sm text-gray-600">
                            <div class="h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-envelope text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Email</div>
                                <div class="break-all">{{ b.email }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 pt-4 mt-4 border-t border-gray-200">
                        <Link :href="`/branches/${b.id}`"
                              class="h-8 w-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all duration-200"
                              title="View">
                            <i class="fas fa-eye text-xs"></i>
                        </Link>
                        <Link :href="`/branches/${b.id}/edit`"
                              class="h-8 w-8 bg-maroon-100 text-maroon-800 rounded-lg flex items-center justify-center hover:bg-maroon-200 transition-all duration-200"
                              title="Edit">
                            <i class="fas fa-pen text-xs"></i>
                        </Link>
                        <button @click="confirmDelete(b)"
                                class="h-8 w-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all duration-200"
                                title="Delete">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="!branches.data.length" class="col-span-full py-16 text-center">
                <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-store text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Branches</h3>
                <p class="text-gray-500 mb-6">No branches found.</p>
                <Link href="/branches/create" class="inline-flex items-center px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 transition-all duration-200 text-sm">
                    <i class="fas fa-plus mr-2"></i> Create First Branch
                </Link>
            </div>
        </div>

        <!-- Pagination -->
        <AppPagination :meta="branches.meta" />

        <!-- Delete Modal -->
        <AppModal :show="showDeleteModal" title="Delete Branch" subtitle="Are you sure you want to delete this branch? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingBranch?.name }}</strong>. All associated data will be permanently removed.</p>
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
import AppPagination from '../../Components/AppPagination.vue';

defineProps({ branches: Object });

const showDeleteModal = ref(false);
const deletingBranch = ref(null);
const deleting = ref(false);

function confirmDelete(branch) {
    deletingBranch.value = branch;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingBranch.value) return;
    deleting.value = true;
    router.delete(`/branches/${deletingBranch.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingBranch.value = null;
        },
    });
}
</script>

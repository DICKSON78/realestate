<template>
    <div class="space-y-6">
        <PageHeader title="Branches" subtitle="Our offices across Tanzania" icon="network-wired">
            <template #actions>
                <Link href="/branches/create" class="btn-primary"><i class="fas fa-plus"></i> New Branch</Link>
            </template>
        </PageHeader>

        <!-- Branches Table -->
        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-store w-3.5 text-maroon-500"></i>Branch</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Type</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>Location</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-phone w-3.5 text-maroon-500"></i>Phone</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-envelope w-3.5 text-maroon-500"></i>Email</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="b in pagedItems" :key="b.id">
                            <td class="re-td-bold">
                                <Link :href="`/branches/${b.id}`" class="hover:text-maroon-800">{{ b.name }}</Link>
                            </td>
                            <td class="re-td-muted capitalize">{{ b.type?.replace('_', ' ') || '-' }}</td>
                            <td class="re-td-muted">{{ b.district }}, {{ b.region }}</td>
                            <td class="re-td-muted">{{ b.phone || '-' }}</td>
                            <td class="re-td-muted">{{ b.email || '-' }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/branches/${b.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye"></i></Link>
                                    <Link :href="`/branches/${b.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                                    <button @click="confirmDelete(b)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-store"></i></div>
                                    <h3>No Branches</h3>
                                    <p>No branches found.</p>
                                    <Link href="/branches/create" class="btn-primary mt-4">
                                        <i class="fas fa-plus"></i> Add New
                                    </Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="filtered.length" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-semibold text-gray-900">{{ pageStart }}</span> to <span class="font-semibold text-gray-900">{{ pageEnd }}</span> of <span class="font-semibold text-gray-900">{{ filtered.length }}</span> entries
                </p>
                <div class="flex items-center gap-1.5">
                    <button @click="goPage(currentPage - 1)" :disabled="currentPage === 1" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button v-for="pg in pageNumbers" :key="pg" @click="goPage(pg)"
                            class="h-8 w-8 rounded-lg text-xs font-medium transition-colors"
                            :class="pg === currentPage ? 'bg-maroon-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                        {{ pg }}
                    </button>
                    <button @click="goPage(currentPage + 1)" :disabled="currentPage === totalPages" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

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
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppModal from '../../Components/AppModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ branches: Object });

const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => props.branches.data || []);

const totalPages = computed(() => Math.max(1, Math.ceil(filtered.value.length / pageSize)));

const pagedItems = computed(() => {
    const start = (currentPage.value - 1) * pageSize;
    return filtered.value.slice(start, start + pageSize);
});

const pageStart = computed(() => filtered.value.length ? (currentPage.value - 1) * pageSize + 1 : 0);
const pageEnd = computed(() => Math.min(currentPage.value * pageSize, filtered.value.length));

const pageNumbers = computed(() => {
    const pages = [];
    for (let i = 1; i <= totalPages.value; i++) pages.push(i);
    return pages;
});

function goPage(pg) {
    if (pg < 1 || pg > totalPages.value) return;
    currentPage.value = pg;
}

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

<template>
    <div class="space-y-6">
        <PageHeader title="Users" subtitle="Manage system users" icon="users-cog">
            <template #actions>
                <Link href="/settings/users/create" class="btn-primary"><i class="fas fa-plus"></i> New User</Link>
            </template>
        </PageHeader>

        <div class="filter-bar">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search users...">
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-envelope w-3.5 text-maroon-500"></i>Email</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user-tag w-3.5 text-maroon-500"></i>Role</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>Branch</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="u in pagedItems" :key="u.id">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ u.name?.[0] || '?' }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ u.name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ u.email }}</td>
                            <td class="py-4 px-5">
                                <span class="badge badge-maroon capitalize">{{ u.role }}</span>
                            </td>
                            <td class="re-td-muted">{{ u.branch?.name || '-' }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(u.status)">{{ u.status }}</span></td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/settings/users/${u.id}/edit`" class="btn-icon-primary" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </Link>
                                    <button @click="confirmDelete(u)" class="btn-icon-red" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-users"></i></div>
                                    <h3>No Users</h3>
                                    <p>No users found.</p>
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

        <AppModal :show="showDeleteModal" title="Delete User" subtitle="Are you sure you want to delete this user? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete user <strong>{{ deletingUser?.name }}</strong>. All associated data will be permanently removed.</p>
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
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ users: Array });

const search = ref('');
const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => {
    if (!search.value) return props.users || [];
    const q = search.value.toLowerCase();
    return (props.users || []).filter(u =>
        u.name?.toLowerCase().includes(q) ||
        u.email?.toLowerCase().includes(q) ||
        u.role?.toLowerCase().includes(q)
    );
});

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

watch(search, () => {
    currentPage.value = 1;
});

const showDeleteModal = ref(false);
const deletingUser = ref(null);
const deleting = ref(false);

function confirmDelete(user) {
    deletingUser.value = user;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingUser.value) return;
    deleting.value = true;
    router.delete(`/settings/users/${deletingUser.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingUser.value = null;
        },
    });
}
</script>

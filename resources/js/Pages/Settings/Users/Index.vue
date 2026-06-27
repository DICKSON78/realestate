<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Users</h1>
                <p class="text-gray-600 mt-1">Manage system users</p>
            </div>
            <Link href="/settings/users/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New User
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search users...">
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="u in filtered" :key="u.id">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ u.name?.[0] || '?' }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ u.name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ u.email }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium capitalize">{{ u.role }}</span>
                            </td>
                            <td class="re-td-muted">{{ u.branch?.name || '-' }}</td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(u.status)">{{ u.status }}</span></td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/settings/users/${u.id}/edit`" class="action-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </Link>
                                    <button @click="confirmDelete(u)" class="action-btn">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="re-table-empty">
                                <i class="fas fa-users"></i>
                                <h3>No Users</h3>
                                <p>No users found.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';

const props = defineProps({ users: Array });

const search = ref('');

const filtered = computed(() => {
    if (!search.value) return props.users || [];
    const q = search.value.toLowerCase();
    return (props.users || []).filter(u =>
        u.name?.toLowerCase().includes(q) ||
        u.email?.toLowerCase().includes(q) ||
        u.role?.toLowerCase().includes(q)
    );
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

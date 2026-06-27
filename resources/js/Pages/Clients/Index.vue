<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Clients</h1>
                <p class="text-gray-600 mt-1">Manage your client base</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.active }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Active</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.inactive }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Inactive</p>
                    </div>
                    <div class="stat-icon bg-gray-100 text-gray-600"><i class="fas fa-user-slash"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search clients...">
                </div>
                <Link href="/clients/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Client
                </Link>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="c in filtered" :key="c.id">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ (c.first_name?.[0] || '?') }}{{ c.last_name?.[0] || '' }}
                                    </div>
                                    <div>
                                        <Link :href="`/clients/${c.id}`" class="text-sm font-semibold text-gray-900 hover:text-maroon-800">{{ c.first_name }} {{ c.last_name }}</Link>
                                        <p class="text-xs text-gray-400">{{ c.national_id || '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="re-td-muted">
                                <p class="text-sm text-gray-600">{{ c.email || '-' }}</p>
                                <p class="text-xs text-gray-400">{{ c.phone }}</p>
                            </td>
                            <td class="re-td-muted">{{ c.region || '-' }}{{ c.city ? ', ' + c.city : '' }}</td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(c.status)">{{ c.status }}</span></td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/clients/${c.id}`" class="action-btn">
                                        <i class="fas fa-eye text-xs"></i>
                                    </Link>
                                    <Link :href="`/clients/${c.id}/edit`" class="action-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </Link>
                                    <button @click="confirmDelete(c)" class="action-btn">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="5" class="re-table-empty">
                                <i class="fas fa-users"></i>
                                <h3>No Clients</h3>
                                <p>No clients match your criteria.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Client" subtitle="Are you sure you want to delete this client? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingClient?.first_name }} {{ deletingClient?.last_name }}</strong>. All associated data will be permanently removed.</p>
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
import { statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ clients: Array, filters: Object });

const search = ref('');

const stats = computed(() => {
    const all = props.clients || [];
    return {
        total: all.length,
        active: all.filter(c => c.status === 'active').length,
        inactive: all.filter(c => c.status !== 'active').length,
    };
});

const filtered = computed(() => {
    if (!search.value) return props.clients || [];
    const q = search.value.toLowerCase();
    return (props.clients || []).filter(c =>
        c.first_name?.toLowerCase().includes(q) ||
        c.last_name?.toLowerCase().includes(q) ||
        c.email?.toLowerCase().includes(q) ||
        c.phone?.includes(q)
    );
});

const showDeleteModal = ref(false);
const deletingClient = ref(null);
const deleting = ref(false);

function confirmDelete(client) {
    deletingClient.value = client;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingClient.value) return;
    deleting.value = true;
    router.delete(`/clients/${deletingClient.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingClient.value = null;
        },
    });
}
</script>

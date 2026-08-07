<template>
    <div class="space-y-6">
        <PageHeader title="Clients" subtitle="Manage your client base" icon="users">
            <template #actions>
                <button @click="showImportModal = true" class="btn-secondary">
                    <i class="fas fa-file-import"></i> Bulk Import
                </button>
                <Link href="/clients/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Client
                </Link>
            </template>
        </PageHeader>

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

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search clients...">
                </div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-phone-alt w-3.5 text-maroon-500"></i>Contact</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>Location</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="c in pagedItems" :key="c.id">
                            <td class="py-4 px-5">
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
                            <td class="re-td-muted">
                                <p class="text-sm text-gray-600">{{ c.city || c.region || '-' }}</p>
                                <p v-if="c.city && c.region" class="text-xs text-gray-400">{{ c.region }}</p>
                            </td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(c.status)">{{ c.status }}</span></td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/clients/${c.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye text-sm"></i></Link>
                                    <Link :href="`/clients/${c.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen text-sm"></i></Link>
                                    <button @click="confirmDelete(c)" class="btn-icon-red" title="Delete"><i class="fas fa-trash text-sm"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="5" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-users"></i></div>
                                    <h3>No Clients</h3>
                                    <p>No clients match your criteria.</p>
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

        <BulkImportModal
            :show="showImportModal"
            title="Import Clients"
            subtitle="Upload a CSV file to create clients in bulk."
            endpoint="/clients/import"
            :columns="importColumns"
            @close="showImportModal = false"
        />
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import BulkImportModal from '../../Components/BulkImportModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ clients: Array, filters: Object });

const showImportModal = ref(false);
const importColumns = [
    { key: 'first_name', label: 'first_name', required: true },
    { key: 'last_name', label: 'last_name', required: true },
    { key: 'phone', label: 'phone', required: true },
    { key: 'email', label: 'email' },
    { key: 'region', label: 'region' },
    { key: 'city', label: 'city' },
    { key: 'address', label: 'address' },
    { key: 'national_id', label: 'national_id' },
    { key: 'status', label: 'status' },
    { key: 'notes', label: 'notes' },
];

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

const pageSize = 10;
const currentPage = ref(1);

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

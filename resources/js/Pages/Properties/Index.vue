<template>
    <div class="space-y-6">
        <PageHeader title="Properties" subtitle="Manage property listings across all projects" icon="building">
            <template #actions>
                <button @click="showImportModal = true" class="btn-secondary">
                    <i class="fas fa-file-import"></i> Bulk Import
                </button>
                <Link href="/properties/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Property
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.available }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Available</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.sold }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Sold</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700">
                        <i class="fas fa-file-signature"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full pl-11 bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500" placeholder="Search properties...">
                </div>
                <select v-model="statusFilter" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500">
                    <option value="">All Statuses</option>
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                    <option value="pending">Pending</option>
                    <option value="under_contract">Under Contract</option>
                    <option value="reserved">Reserved</option>
                </select>
                <select v-model="projectFilter" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500">
                    <option value="">All Projects</option>
                    <option v-for="proj in projects" :key="proj.id" :value="proj.id">{{ proj.name }}</option>
                </select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-home w-3.5 text-maroon-500"></i>Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>Location</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-layer-group w-3.5 text-maroon-500"></i>Project</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-coins w-3.5 text-maroon-500"></i>Price</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in pagedItems" :key="p.id" class="cursor-pointer" @click="router.visit(`/properties/${p.id}`)">
                            <td class="re-td-bold">
                                <Link :href="`/properties/${p.id}`" class="hover:text-maroon-800">{{ p.name }}</Link>
                            </td>
                            <td class="re-td-muted">{{ p.district }}, {{ p.region }}</td>
                            <td class="re-td-muted">{{ p.project?.name || '-' }}</td>
                            <td class="re-td-price">{{ formatMoney(p.price) }}</td>
                            <td><span class="badge" :class="statusClass(p.status)">{{ p.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/properties/${p.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye"></i></Link>
                                    <Link :href="`/properties/${p.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                                    <button @click="confirmDelete(p)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-building"></i></div>
                                    <h3>No Properties</h3>
                                    <p>No properties match your criteria.</p>
                                    <Link href="/properties/create" class="btn-primary mt-4">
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

        <AppModal :show="showDeleteModal" title="Delete Property" subtitle="Are you sure you want to delete this property? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingProperty?.name }}</strong>. All associated data will be permanently removed.</p>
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
            title="Import Properties"
            subtitle="Upload a CSV file to create property listings in bulk."
            endpoint="/properties/import"
            :columns="importColumns"
            @close="showImportModal = false"
        />
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';
import BulkImportModal from '../../Components/BulkImportModal.vue';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ properties: Array });

const showImportModal = ref(false);
const importColumns = [
    { key: 'name', label: 'name', required: true },
    { key: 'price', label: 'price', required: true },
    { key: 'region', label: 'region', required: true },
    { key: 'district', label: 'district', required: true },
    { key: 'category', label: 'category' },
    { key: 'ward', label: 'ward' },
    { key: 'plot_number', label: 'plot_number' },
    { key: 'size', label: 'size' },
    { key: 'size_unit', label: 'size_unit' },
    { key: 'bedrooms', label: 'bedrooms' },
    { key: 'bathrooms', label: 'bathrooms' },
    { key: 'price_per_sqm', label: 'price_per_sqm' },
    { key: 'project_name', label: 'project_name' },
    { key: 'status', label: 'status' },
    { key: 'description', label: 'description' },
];

const search = ref('');
const statusFilter = ref('');
const projectFilter = ref('');
const pageSize = 10;
const currentPage = ref(1);

const stats = computed(() => {
    const all = props.properties || [];
    return {
        total: all.length,
        available: all.filter(p => p.status === 'available').length,
        sold: all.filter(p => p.status === 'sold').length,
        pending: all.filter(p => p.status === 'pending').length,
    };
});

const projects = computed(() => {
    const seen = new Map();
    for (const p of props.properties || []) {
        if (p.project?.id && !seen.has(p.project.id)) seen.set(p.project.id, p.project);
    }
    return [...seen.values()];
});

const filtered = computed(() => {
    const q = search.value.toLowerCase();
    return (props.properties || []).filter(p => {
        if (statusFilter.value && p.status !== statusFilter.value) return false;
        if (projectFilter.value && p.project?.id !== Number(projectFilter.value)) return false;
        if (!q) return true;
        return (
            p.name.toLowerCase().includes(q) ||
            p.region?.toLowerCase().includes(q) ||
            p.district?.toLowerCase().includes(q) ||
            p.project?.name?.toLowerCase().includes(q)
        );
    });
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

watch([search, statusFilter, projectFilter], () => {
    currentPage.value = 1;
});

const showDeleteModal = ref(false);
const deletingProperty = ref(null);
const deleting = ref(false);

function confirmDelete(property) {
    deletingProperty.value = property;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingProperty.value) return;
    deleting.value = true;
    router.delete(`/properties/${deletingProperty.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingProperty.value = null;
        },
    });
}
</script>

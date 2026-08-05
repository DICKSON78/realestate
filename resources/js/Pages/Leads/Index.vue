<template>
    <div class="space-y-6">
        <PageHeader title="Leads" subtitle="Track and manage potential clients" icon="phone">
            <template #actions>
                <button @click="showImportModal = true" class="btn-secondary"><i class="fas fa-file-import"></i> Bulk Import</button>
                <Link href="/leads/create" class="btn-primary"><i class="fas fa-plus"></i> New Lead</Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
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
                        <p class="text-2xl font-bold text-gray-900">{{ stats.hot }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Hot</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-fire"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.warm }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Warm</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-sun"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.cold }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Cold</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-snowflake"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search leads...">
                </div>
                <select v-model="stageFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm min-w-[150px]">
                    <option value="">All Stages</option>
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="qualified">Qualified</option>
                    <option value="negotiation">Negotiation</option>
                    <option value="closed_won">Closed Won</option>
                    <option value="closed_lost">Closed Lost</option>
                </select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-phone-alt w-3.5 text-maroon-500"></i>Contact</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-bullhorn w-3.5 text-maroon-500"></i>Source</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Stage</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Budget</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user-tag w-3.5 text-maroon-500"></i>Assigned</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="l in pagedItems" :key="l.id">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">{{ (l.first_name?.[0] || '?') }}{{ l.last_name?.[0] || '' }}</div>
                                    <span class="re-td-bold">{{ l.first_name }} {{ l.last_name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <p class="text-sm text-gray-600">{{ l.phone }}</p>
                                <p class="text-xs text-gray-400" v-if="l.email">{{ l.email }}</p>
                            </td>
                            <td class="re-td-muted capitalize">{{ l.source?.replace('_', ' ') }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(l.stage)">{{ l.stage?.replace('_', ' ') }}</span></td>
                            <td class="re-td-price">{{ l.budget_min ? formatMoney(l.budget_min) + ' - ' + formatMoney(l.budget_max) : '-' }}</td>
                            <td class="re-td-muted">{{ l.assigned_to?.name || 'Unassigned' }}</td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/leads/${l.id}`" class="btn-icon-blue" title="View">
                                        <i class="fas fa-eye text-sm"></i>
                                    </Link>
                                    <Link :href="`/leads/${l.id}/edit`" class="btn-icon-primary" title="Edit">
                                        <i class="fas fa-pen text-sm"></i>
                                    </Link>
                                    <button @click="confirmDelete(l)" class="btn-icon-red" title="Delete">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-user-plus"></i></div>
                                    <h3>No Leads</h3>
                                    <p>No leads match your criteria.</p>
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

        <AppModal :show="showDeleteModal" title="Delete Lead" subtitle="Are you sure you want to delete this lead? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingLead?.first_name }} {{ deletingLead?.last_name }}</strong>. All associated data will be permanently removed.</p>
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
            title="Import Leads"
            subtitle="Upload a CSV file to create leads in bulk."
            endpoint="/leads/import"
            :columns="importColumns"
            @close="showImportModal = false"
        />
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import BulkImportModal from '../../Components/BulkImportModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ leads: Array });

const showImportModal = ref(false);
const importColumns = [
    { key: 'first_name', label: 'first_name', required: true },
    { key: 'phone', label: 'phone', required: true },
    { key: 'last_name', label: 'last_name', required: true },
    { key: 'email', label: 'email' },
    { key: 'source', label: 'source' },
    { key: 'stage', label: 'stage' },
    { key: 'preferred_region', label: 'preferred_region' },
    { key: 'budget_min', label: 'budget_min' },
    { key: 'budget_max', label: 'budget_max' },
    { key: 'notes', label: 'notes' },
];

const search = ref('');
const stageFilter = ref('');
const pageSize = 10;
const currentPage = ref(1);

const stats = computed(() => {
    const all = props.leads || [];
    return {
        total: all.length,
        hot: all.filter(l => l.stage === 'qualified' || l.stage === 'negotiation').length,
        warm: all.filter(l => l.stage === 'contacted').length,
        cold: all.filter(l => l.stage === 'new').length,
    };
});

const filtered = computed(() => {
    let items = props.leads || [];
    if (stageFilter.value) items = items.filter(l => l.stage === stageFilter.value);
    if (search.value) {
        const q = search.value.toLowerCase();
        items = items.filter(l =>
            l.first_name?.toLowerCase().includes(q) ||
            l.last_name?.toLowerCase().includes(q) ||
            l.phone?.includes(q) ||
            l.email?.toLowerCase().includes(q)
        );
    }
    return items;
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

watch([search, stageFilter], () => {
    currentPage.value = 1;
});

const showDeleteModal = ref(false);
const deletingLead = ref(null);
const deleting = ref(false);

function confirmDelete(lead) {
    deletingLead.value = lead;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingLead.value) return;
    deleting.value = true;
    router.delete(`/leads/${deletingLead.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingLead.value = null;
        },
    });
}
</script>

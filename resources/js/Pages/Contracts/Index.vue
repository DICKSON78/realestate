<template>
    <div class="space-y-6">
        <PageHeader title="Contracts" subtitle="Manage sales and lease agreements" icon="file-signature">
            <template #actions>
                <Link href="/contracts/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Contract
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
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-file-signature"></i></div>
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
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-hourglass-half"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats.value) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Value</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-coins"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search contracts...">
                </div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Contract #</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="c in pagedItems" :key="c.id">
                            <td class="py-4 px-5 text-sm font-semibold text-gray-900">
                                <Link :href="`/contracts/${c.id}`" class="hover:text-maroon-800">{{ c.contract_number }}</Link>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ (c.client?.first_name?.[0] || '?') + (c.client?.last_name?.[0] || '') }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ c.client?.first_name }} {{ c.client?.last_name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ c.property?.name || '-' }}</td>
                            <td class="re-td-price">{{ formatMoney(c.total_amount) }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(c.status)">{{ c.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(c.start_date) }}</td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/contracts/${c.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye text-sm"></i></Link>
                                    <Link :href="`/contracts/${c.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen text-sm"></i></Link>
                                    <button @click="confirmDelete(c)" class="btn-icon-red" title="Delete"><i class="fas fa-trash text-sm"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-file-contract"></i></div>
                                    <h3>No Contracts</h3>
                                    <p>No contracts found.</p>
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

        <AppModal :show="showDeleteModal" title="Delete Contract" subtitle="Are you sure you want to delete this contract? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete contract <strong>{{ deletingContract?.contract_number }}</strong>. All associated data will be permanently removed.</p>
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
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ contracts: Array });

const search = ref('');

const stats = computed(() => {
    const all = props.contracts || [];
    return {
        total: all.length,
        active: all.filter(c => c.status === 'active').length,
        pending: all.filter(c => c.status === 'pending').length,
        value: all.reduce((s, c) => s + Number(c.total_amount || 0), 0),
    };
});

const filtered = computed(() => {
    if (!search.value) return props.contracts || [];
    const q = search.value.toLowerCase();
    return (props.contracts || []).filter(c =>
        c.contract_number?.toLowerCase().includes(q) ||
        c.client?.first_name?.toLowerCase().includes(q) ||
        c.client?.last_name?.toLowerCase().includes(q) ||
        c.property?.name?.toLowerCase().includes(q)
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
const deletingContract = ref(null);
const deleting = ref(false);

function confirmDelete(contract) {
    deletingContract.value = contract;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingContract.value) return;
    deleting.value = true;
    router.delete(`/contracts/${deletingContract.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingContract.value = null;
        },
    });
}
</script>

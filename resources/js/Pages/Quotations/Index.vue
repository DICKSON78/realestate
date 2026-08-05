<template>
    <div class="space-y-6">
        <PageHeader title="Quotations" subtitle="Create and manage price quotations for clients" icon="file-invoice-dollar">
            <template #actions>
                <Link href="/quotations/create" class="btn-primary"><i class="fas fa-plus"></i> New Quotation</Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-file-invoice"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.draft }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Draft</p></div><div class="stat-icon bg-gray-100 text-gray-600"><i class="fas fa-pen"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-yellow-600">{{ stats.sent }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Sent</p></div><div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-paper-plane"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-green-600">{{ stats.accepted }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Accepted</p></div><div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.expired + stats.rejected }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Closed</p></div><div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div></div></div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search quotations...">
                </div>
                <select v-model="statusFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm min-w-[150px]">
                    <option value="">All Statuses</option>
                    <option value="draft">Draft</option>
                    <option value="sent">Sent</option>
                    <option value="accepted">Accepted</option>
                    <option value="rejected">Rejected</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Quotation #</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Valid Until</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="q in pagedItems" :key="q.id">
                            <td class="py-4 px-5">
                                <Link :href="`/quotations/${q.id}`" class="text-sm font-semibold text-gray-900 hover:text-maroon-800">{{ q.quotation_number }}</Link>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ (q.client?.first_name?.[0] || '?') + (q.client?.last_name?.[0] || '') }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ q.client?.first_name }} {{ q.client?.last_name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ q.property?.name || 'N/A' }}</td>
                            <td class="re-td-price">TZS {{ Number(q.grand_total).toLocaleString() }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(q.status)">{{ q.status }}</span></td>
                            <td class="re-td-muted">{{ q.valid_until }}</td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/quotations/${q.id}`" class="btn-icon-blue"><i class="fas fa-eye text-sm"></i></Link>
                                    <Link :href="`/quotations/${q.id}/edit`" class="btn-icon-primary"><i class="fas fa-pen text-sm"></i></Link>
                                    <button @click="sendQuotation(q.id)" v-if="q.status === 'draft'" class="btn-icon-amber" title="Send"><i class="fas fa-paper-plane text-sm"></i></button>
                                    <button @click="downloadPdf(q.id)" class="btn-icon-blue" title="Download PDF"><i class="fas fa-download text-sm"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-file-invoice"></i></div>
                                    <h3>No Quotations</h3>
                                    <p>Create your first quotation to get started.</p>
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
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ quotations: Array, stats: Object });

const search = ref('');
const statusFilter = ref('');

const filtered = computed(() => {
    return props.quotations.filter(q => {
        const s = search.value.toLowerCase();
        const matchSearch = !s || q.quotation_number.toLowerCase().includes(s) || q.client?.first_name?.toLowerCase().includes(s) || q.client?.last_name?.toLowerCase().includes(s) || q.property?.name?.toLowerCase().includes(s);
        const matchStatus = !statusFilter.value || q.status === statusFilter.value;
        return matchSearch && matchStatus;
    });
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

watch([search, statusFilter], () => {
    currentPage.value = 1;
});

function statusClass(status) {
    const map = { draft: 'bg-gray-100 text-gray-700', sent: 'bg-yellow-100 text-yellow-700', accepted: 'bg-green-100 text-green-700', rejected: 'bg-red-100 text-red-700', expired: 'bg-gray-200 text-gray-500' };
    return map[status] || 'bg-gray-100 text-gray-700';
}

function sendQuotation(id) {
    if (confirm('Send this quotation to the client?')) router.post(`/quotations/${id}/send`);
}

function downloadPdf(id) {
    window.open(`/quotations/${id}/pdf`, '_blank');
}
</script>

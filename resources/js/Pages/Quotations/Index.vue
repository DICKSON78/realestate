<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Quotations</h1>
                <p class="text-gray-600 mt-1">Create and manage price quotations for clients</p>
            </div>
            <div class="flex items-center gap-3">
                <Link href="/quotations/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all duration-200 text-sm">
                    <i class="fas fa-plus"></i> New Quotation
                </Link>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-file-invoice"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.draft }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Draft</p></div><div class="stat-icon bg-gray-100 text-gray-600"><i class="fas fa-pen"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-yellow-600">{{ stats.sent }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Sent</p></div><div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-paper-plane"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-green-600">{{ stats.accepted }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Accepted</p></div><div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.expired + stats.rejected }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Closed</p></div><div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div></div></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="form-input pl-11" placeholder="Search quotations...">
                </div>
                <select v-model="statusFilter" class="form-input min-w-[150px] ml-4">
                    <option value="">All Statuses</option>
                    <option value="draft">Draft</option>
                    <option value="sent">Sent</option>
                    <option value="accepted">Accepted</option>
                    <option value="rejected">Rejected</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
            <div class="divide-y divide-gray-100" v-if="filtered.length">
                <div v-for="q in filtered" :key="q.id" class="flex items-center justify-between p-5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4 flex-1 min-w-0">
                        <div class="h-12 w-12 bg-maroon-50 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-file-invoice text-maroon-800 text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-3">
                                <Link :href="`/quotations/${q.id}`" class="font-semibold text-gray-900 hover:text-maroon-800 truncate">{{ q.quotation_number }}</Link>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(q.status)">{{ q.status }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-0.5">
                                {{ q.client?.first_name }} {{ q.client?.last_name }}
                                <span class="text-gray-300 mx-1">|</span>
                                {{ q.property?.name || 'N/A' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6 flex-shrink-0">
                        <div class="text-right">
                            <p class="font-bold text-gray-900">TZS {{ Number(q.grand_total).toLocaleString() }}</p>
                            <p class="text-xs text-gray-500">Valid until {{ q.valid_until }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link :href="`/quotations/${q.id}`" class="action-btn"><i class="fas fa-eye"></i></Link>
                            <Link :href="`/quotations/${q.id}/edit`" class="action-btn"><i class="fas fa-edit"></i></Link>
                            <button @click="sendQuotation(q.id)" v-if="q.status === 'draft'" class="action-btn text-yellow-600 hover:bg-yellow-50" title="Send"><i class="fas fa-paper-plane"></i></button>
                            <button @click="downloadPdf(q.id)" class="action-btn text-gray-600 hover:bg-gray-100" title="Download PDF"><i class="fas fa-download"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="p-12 text-center text-gray-500">
                <i class="fas fa-file-invoice text-5xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium">No quotations found</p>
                <p class="text-sm mt-1">Create your first quotation to get started</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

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

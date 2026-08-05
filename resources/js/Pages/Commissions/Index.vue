<template>
    <div class="space-y-6">
        <PageHeader title="Commissions" subtitle="Track agent commissions on deals" icon="hand-holding-usd" />

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-hand-holding-usd"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gold-700">{{ formatMoney(stats.pending_amount) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div><div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-emerald-600">{{ formatMoney(stats.paid_amount) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Paid</p></div><div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.agents }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Agents</p></div><div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-users"></i></div></div></div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <select v-model="statusFilter" class="form-input min-w-[150px]">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="paid">Paid</option>
                </select>
                <select v-model="employeeFilter" class="form-input min-w-[200px]">
                    <option value="">All Agents</option>
                    <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.first_name }} {{ e.last_name }}</option>
                </select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Agent</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-handshake w-3.5 text-maroon-500"></i>Deal</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="c in pagedItems" :key="c.id">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ (c.employee?.first_name?.[0] || '?') + (c.employee?.last_name?.[0] || '') }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ c.employee?.first_name }} {{ c.employee?.last_name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ c.commission_rate }}% on {{ c.deal_type }} #{{ c.deal_reference }}</td>
                            <td class="re-td-price">{{ formatMoney(c.commission_amount) }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(c.status)">{{ c.status }}</span></td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button v-if="c.status === 'pending'" @click="approve(c.id)" class="btn-sm inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg hover:bg-emerald-200">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button v-if="c.status === 'approved'" @click="markPaid(c.id)" class="btn-sm inline-flex items-center gap-1.5 px-3 py-1.5 bg-maroon-100 text-maroon-800 text-xs font-semibold rounded-lg hover:bg-maroon-200">
                                        <i class="fas fa-money-bill-wave"></i> Mark Paid
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="5" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                    <h3>No Commissions</h3>
                                    <p>No commissions found.</p>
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
import { router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ commissions: Array, stats: Object, employees: Array });
const statusFilter = ref('');
const employeeFilter = ref('');

const filtered = computed(() => {
    return props.commissions.filter(c => {
        return (!statusFilter.value || c.status === statusFilter.value) &&
            (!employeeFilter.value || c.employee_id == employeeFilter.value);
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

watch([statusFilter, employeeFilter], () => {
    currentPage.value = 1;
});

function approve(id) { if (confirm('Approve this commission?')) router.post(`/commissions/${id}/approve`); }
function markPaid(id) { if (confirm('Mark as paid?')) router.post(`/commissions/${id}/pay`); }
</script>

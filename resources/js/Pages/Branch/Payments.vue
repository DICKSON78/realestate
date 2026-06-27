<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Payments</h1>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-coins"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats.collected) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Collected</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gold-700">{{ formatMoney(stats.pending) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search payments...">
                </div>
                <a href="/payments" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> Record Payment
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Receipt #</th>
                            <th>Client</th>
                            <th>Property</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in filtered" :key="p.id">
                            <td class="re-td-bold">{{ p.receipt_number || '#' + p.id }}</td>
                            <td class="re-td-muted">{{ p.contract?.client?.full_name || '-' }}</td>
                            <td class="re-td-muted">{{ p.contract?.property?.name || '-' }}</td>
                            <td class="re-td-price">{{ formatMoney(p.amount) }}</td>
                            <td class="re-td-muted">{{ p.payment_method || '-' }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(p.status)">{{ p.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(p.payment_date || p.created_at) }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/payments/${p.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="8" class="re-table-empty">
                                <i class="fas fa-coins"></i>
                                <h3>No Payments</h3>
                                <p>No payments found for this branch.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

const props = defineProps({ payments: Object });

const search = ref('');

const items = computed(() => props.payments?.data || props.payments || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        collected: all.filter(p => p.status === 'verified').reduce((s, p) => s + (parseFloat(p.amount) || 0), 0),
        pending: all.filter(p => p.status !== 'verified').reduce((s, p) => s + (parseFloat(p.amount) || 0), 0),
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(p =>
        p.receipt_number?.toLowerCase().includes(q) ||
        p.contract?.client?.full_name?.toLowerCase().includes(q) ||
        p.contract?.property?.name?.toLowerCase().includes(q)
    );
});
</script>

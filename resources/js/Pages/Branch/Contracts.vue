<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Contracts</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-file-signature"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.active }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Active</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.completed }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Completed</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-flag"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gold-700">{{ formatMoney(stats.revenue) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Revenue</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-coins"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search contracts...">
                </div>
                <a href="/contracts/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Contract
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Contract #</th>
                            <th>Client</th>
                            <th>Property</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in filtered" :key="c.id">
                            <td class="re-td-bold">{{ c.contract_number || '#' + c.id }}</td>
                            <td class="re-td-muted">{{ c.client?.full_name || c.client?.first_name + ' ' + (c.client?.last_name || '') }}</td>
                            <td class="re-td-muted">{{ c.property?.name || '-' }}</td>
                            <td class="re-td-price">{{ formatMoney(c.total_amount) }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(c.status)">{{ c.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(c.created_at) }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/contracts/${c.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                    <a :href="`/contracts/${c.id}/edit`" class="action-btn text-maroon-600 hover:bg-maroon-50" title="Edit"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-file-signature"></i>
                                <h3>No Contracts</h3>
                                <p>No contracts found for this branch.</p>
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

const props = defineProps({ contracts: Object });

const search = ref('');

const items = computed(() => props.contracts?.data || props.contracts || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        active: all.filter(c => c.status === 'active').length,
        completed: all.filter(c => c.status === 'completed').length,
        revenue: all.reduce((s, c) => s + (parseFloat(c.total_amount) || 0), 0),
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(c =>
        c.contract_number?.toLowerCase().includes(q) ||
        c.client?.full_name?.toLowerCase().includes(q) ||
        c.property?.name?.toLowerCase().includes(q)
    );
});
</script>

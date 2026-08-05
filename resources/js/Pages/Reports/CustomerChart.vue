<template>
    <div class="space-y-6">
        <PageHeader title="Customer Chart" subtitle="Mikataba na plots za kila mteja — kama customer chart" icon="table" back="/reports">
            <template #actions>
                <select v-model="projectId" @change="applyFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm bg-white">
                    <option value="">All Projects</option>
                    <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option>
                </select>
                <a :href="`/reports/customer-chart/pdf${projectId ? `?project_id=${projectId}` : ''}`" class="inline-flex items-center px-4 py-2.5 bg-maroon-800 text-white text-sm font-semibold rounded-lg hover:bg-maroon-700 transition-colors">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
                <a :href="`/reports/customer-chart/csv${projectId ? `?project_id=${projectId}` : ''}`" class="inline-flex items-center px-4 py-2.5 bg-emerald-700 text-white text-sm font-semibold rounded-lg hover:bg-emerald-600 transition-colors">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total_clients }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Clients</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total_plots }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Plots</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-building"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoneyFull(stats.total_value) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Value</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-coins"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-emerald-700">{{ formatMoneyFull(stats.total_paid) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Amount Paid</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-money-bill-wave"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-red-700">{{ formatMoneyFull(stats.total_remained) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Amount Remained</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-hourglass-half"></i></div>
                </div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>S/N</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client's Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-vector-square w-3.5 text-maroon-500"></i>Plot No</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-ruler-combined w-3.5 text-maroon-500"></i>Area (SQM)</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Price Per Sqm</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-coins w-3.5 text-maroon-500"></i>Total Price</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Time frame</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill-wave w-3.5 text-maroon-500"></i>Amount Paid</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-hourglass-half w-3.5 text-maroon-500"></i>Amount Remained</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="(row, i) in rows" :key="i">
                            <td class="py-4 px-5 text-gray-500">{{ i + 1 }}</td>
                            <td class="py-4 px-5">
                                <p class="font-semibold text-gray-900">{{ row.client }}</p>
                                <p class="text-xs text-gray-400">{{ row.contract_number }}</p>
                            </td>
                            <td class="py-4 px-5 font-medium text-gray-700">{{ row.plots }}</td>
                            <td class="py-4 px-5 text-right text-gray-700">{{ formatNumber(row.area) }}</td>
                            <td class="py-4 px-5 text-right text-gray-700">{{ row.price_per_sqm !== null ? formatNumber(row.price_per_sqm) : '—' }}</td>
                            <td class="py-4 px-5 text-right">
                                <span v-if="row.is_gift" class="badge badge-green">ZAWADI</span>
                                <span v-else class="font-bold text-gray-900">{{ formatNumber(row.total) }}</span>
                            </td>
                            <td class="py-4 px-5 text-gray-700">{{ row.time_frame || '—' }}</td>
                            <td class="py-4 px-5 text-right font-medium text-emerald-700">{{ formatNumber(row.paid) }}</td>
                            <td class="py-4 px-5 text-right">
                                <span v-if="row.is_gift" class="text-gray-400">NIL</span>
                                <span v-else :class="row.remained > 0 ? 'font-bold text-red-600' : 'text-gray-400'" class="font-medium">{{ row.remained > 0 ? formatNumber(row.remained) : 'NIL' }}</span>
                            </td>
                        </tr>
                        <tr v-if="!rows.length">
                            <td colspan="9" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
                                    <h3>No Contracts</h3>
                                    <p>No contracts found. Create contracts first.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot v-if="rows.length">
                        <tr class="bg-gray-50 border-t border-gray-200 font-bold">
                            <td class="px-5 py-3.5" colspan="2">TOTAL</td>
                            <td class="px-5 py-3.5 text-gray-700">{{ stats.total_plots }}</td>
                            <td class="px-5 py-3.5 text-right text-gray-700">{{ formatNumber(stats.total_area) }}</td>
                            <td class="px-5 py-3.5"></td>
                            <td class="px-5 py-3.5 text-right text-maroon-800">{{ formatNumber(stats.total_value) }}</td>
                            <td class="px-5 py-3.5"></td>
                            <td class="px-5 py-3.5 text-right text-emerald-700">{{ formatNumber(stats.total_paid) }}</td>
                            <td class="px-5 py-3.5 text-right text-red-700">{{ formatNumber(stats.total_remained) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatNumber, formatMoneyFull } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ rows: Array, projects: Array, filters: Object });

const projectId = ref(props.filters?.project_id || '');

function applyFilter() {
    router.get('/reports/customer-chart', { project_id: projectId.value || undefined }, { preserveState: true });
}

const stats = computed(() => {
    let total_plots = 0, total_area = 0, total_value = 0, total_paid = 0, total_remained = 0;
    const clientSet = new Set();
    for (const r of props.rows) {
        total_plots += r.plots.split(',').length;
        total_area += Number(r.area) || 0;
        total_value += r.is_gift ? 0 : Number(r.total) || 0;
        total_paid += Number(r.paid) || 0;
        total_remained += r.is_gift ? 0 : Number(r.remained) || 0;
        clientSet.add(r.client);
    }
    return {
        total_clients: clientSet.size,
        total_plots,
        total_area,
        total_value,
        total_paid,
        total_remained,
    };
});
</script>

<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Site Visits</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-calendar-check"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.scheduled }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Scheduled</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.completed }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Completed</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.cancelled }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Cancelled</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search visits...">
                </div>
                <a href="/site-visits" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Visit
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Client</th>
                            <th>Officer</th>
                            <th>Scheduled</th>
                            <th>Status</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="v in filtered" :key="v.id">
                            <td class="re-td-bold">{{ v.property?.name || '-' }}</td>
                            <td class="re-td-muted">{{ v.client?.full_name || '-' }}</td>
                            <td class="re-td-muted">{{ v.assigned_officer?.name || '-' }}</td>
                            <td class="re-td-muted">{{ formatDate(v.scheduled_date) }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(v.status)">{{ v.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/site-visits/${v.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="re-table-empty">
                                <i class="fas fa-calendar-check"></i>
                                <h3>No Site Visits</h3>
                                <p>No site visits found for this branch.</p>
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
import { formatDate, statusClass } from '../../helpers.js';

const props = defineProps({ visits: Object });

const search = ref('');

const items = computed(() => props.visits?.data || props.visits || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        scheduled: all.filter(v => v.status === 'scheduled').length,
        completed: all.filter(v => v.status === 'completed' || v.status === 'done').length,
        cancelled: all.filter(v => v.status === 'cancelled').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(v =>
        v.property?.name?.toLowerCase().includes(q) ||
        v.client?.full_name?.toLowerCase().includes(q) ||
        v.assigned_officer?.name?.toLowerCase().includes(q)
    );
});
</script>

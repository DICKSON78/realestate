<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Leave Requests</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-hourglass-half"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.approved }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Approved</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.rejected }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Rejected</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search leave requests...">
                </div>
                <a href="/leave" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Request
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Days</th>
                            <th>Status</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="l in filtered" :key="l.id">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ l.employee?.first_name?.[0] || '?' }}{{ l.employee?.last_name?.[0] || '' }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">{{ l.employee?.first_name }} {{ l.employee?.last_name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ l.leave_type || l.type || '-' }}</td>
                            <td class="re-td-muted">{{ formatDate(l.start_date) }}</td>
                            <td class="re-td-muted">{{ formatDate(l.end_date) }}</td>
                            <td class="re-td-muted">{{ l.days || '-' }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(l.status)">{{ l.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/leave/${l.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-clock"></i>
                                <h3>No Leave Requests</h3>
                                <p>No leave requests found for this branch.</p>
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

const props = defineProps({ leaves: Object });

const search = ref('');

const items = computed(() => props.leaves?.data || props.leaves || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        pending: all.filter(l => l.status === 'pending').length,
        approved: all.filter(l => l.status === 'approved').length,
        rejected: all.filter(l => l.status === 'rejected').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(l =>
        l.employee?.first_name?.toLowerCase().includes(q) ||
        l.employee?.last_name?.toLowerCase().includes(q) ||
        l.leave_type?.toLowerCase().includes(q) ||
        l.status?.toLowerCase().includes(q)
    );
});
</script>

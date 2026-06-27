<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Support Tickets</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-headset"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.open }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Open</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-folder-open"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.inProgress }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">In Progress</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-spinner"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.resolved }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Resolved</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search tickets...">
                </div>
                <a href="/tickets/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Ticket
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Ticket #</th>
                            <th>Client</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="t in filtered" :key="t.id">
                            <td class="re-td-bold">{{ t.ticket_number || '#' + t.id }}</td>
                            <td class="re-td-muted">{{ t.client?.full_name || '-' }}</td>
                            <td class="re-td-muted max-w-xs truncate">{{ t.subject }}</td>
                            <td>
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium"
                                    :class="{
                                        'bg-red-100 text-red-700': t.priority === 'high' || t.priority === 'critical',
                                        'bg-gold-100 text-gold-700': t.priority === 'medium',
                                        'bg-green-100 text-green-700': t.priority === 'low',
                                    }">{{ t.priority }}</span>
                            </td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(t.status)">{{ t.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(t.created_at) }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/tickets/${t.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-headset"></i>
                                <h3>No Tickets</h3>
                                <p>No support tickets found for this branch.</p>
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

const props = defineProps({ tickets: Object });

const search = ref('');

const items = computed(() => props.tickets?.data || props.tickets || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        open: all.filter(t => t.status === 'open').length,
        inProgress: all.filter(t => t.status === 'in_progress' || t.status === 'in-progress').length,
        resolved: all.filter(t => t.status === 'resolved' || t.status === 'closed').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(t =>
        t.ticket_number?.toLowerCase().includes(q) ||
        t.subject?.toLowerCase().includes(q) ||
        t.client?.full_name?.toLowerCase().includes(q)
    );
});
</script>

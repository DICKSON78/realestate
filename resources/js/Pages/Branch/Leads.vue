<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Leads</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-phone"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.new }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">New</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-star"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.contacted }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Contacted</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-phone-alt"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.converted }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Converted</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search leads...">
                </div>
                <a href="/leads/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Lead
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Assigned To</th>
                            <th>Stage</th>
                            <th>Source</th>
                            <th>Date</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="l in filtered" :key="l.id">
                            <td class="re-td-bold">{{ l.name || l.client?.full_name || 'Unknown' }}</td>
                            <td class="re-td-muted">{{ l.phone || '-' }}<br v-if="l.email"><span class="text-xs">{{ l.email }}</span></td>
                            <td class="re-td-muted">{{ l.assigned_to?.name || '-' }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(l.stage)">{{ l.stage }}</span></td>
                            <td class="re-td-muted">{{ l.source || 'Direct' }}</td>
                            <td class="re-td-muted">{{ formatDate(l.created_at) }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/leads/${l.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                    <a :href="`/leads/${l.id}/edit`" class="action-btn text-maroon-600 hover:bg-maroon-50" title="Edit"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-phone"></i>
                                <h3>No Leads</h3>
                                <p>No leads found for this branch.</p>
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

const props = defineProps({ leads: Object });

const search = ref('');

const items = computed(() => props.leads?.data || props.leads || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        new: all.filter(l => l.stage === 'new').length,
        contacted: all.filter(l => l.stage === 'contacted').length,
        converted: all.filter(l => l.stage === 'converted' || l.stage === 'closed').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(l =>
        l.name?.toLowerCase().includes(q) ||
        l.phone?.includes(q) ||
        l.email?.toLowerCase().includes(q) ||
        l.assigned_to?.name?.toLowerCase().includes(q)
    );
});
</script>

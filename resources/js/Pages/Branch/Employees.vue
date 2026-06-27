<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Employees</h1>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-user-tie"></i></div>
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
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.onLeave }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">On Leave</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search employees...">
                </div>
                <a href="/employees/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Employee
                </a>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="e in filtered" :key="e.id">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ (e.first_name?.[0] || '?') }}{{ e.last_name?.[0] || '' }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ e.first_name }} {{ e.last_name }}</p>
                                        <p class="text-xs text-gray-400">{{ e.employee_number || '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ e.position || e.job_title || '-' }}</td>
                            <td class="re-td-muted">
                                <p class="text-sm text-gray-600">{{ e.email || '-' }}</p>
                                <p class="text-xs text-gray-400">{{ e.phone || '' }}</p>
                            </td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(e.status || 'active')">{{ e.status || 'active' }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/employees/${e.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></a>
                                    <a :href="`/employees/${e.id}/edit`" class="action-btn text-maroon-600 hover:bg-maroon-50" title="Edit"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="5" class="re-table-empty">
                                <i class="fas fa-user-tie"></i>
                                <h3>No Employees</h3>
                                <p>No employees found for this branch.</p>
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
import { statusClass } from '../../helpers.js';

const props = defineProps({ employees: Object });

const search = ref('');

const items = computed(() => props.employees?.data || props.employees || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        active: all.filter(e => e.status === 'active' || !e.status).length,
        onLeave: all.filter(e => e.status === 'on_leave').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(e =>
        e.first_name?.toLowerCase().includes(q) ||
        e.last_name?.toLowerCase().includes(q) ||
        e.email?.toLowerCase().includes(q) ||
        e.position?.toLowerCase().includes(q) ||
        e.job_title?.toLowerCase().includes(q)
    );
});
</script>

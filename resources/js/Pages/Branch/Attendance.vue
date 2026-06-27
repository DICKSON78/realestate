<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Attendance</h1>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Records</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-clipboard-list"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.present }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Present</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.absent }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Absent</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search attendance...">
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in filtered" :key="r.id">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ r.employee?.first_name?.[0] || '?' }}{{ r.employee?.last_name?.[0] || '' }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">{{ r.employee?.first_name }} {{ r.employee?.last_name }}</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ formatDate(r.date) }}</td>
                            <td class="re-td-muted">{{ r.check_in ? formatTime(r.check_in) : '-' }}</td>
                            <td class="re-td-muted">{{ r.check_out ? formatTime(r.check_out) : '-' }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(r.status)">{{ r.status }}</span></td>
                            <td class="text-right text-gray-400 text-xs">{{ r.notes || '' }}</td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="re-table-empty">
                                <i class="fas fa-clipboard-list"></i>
                                <h3>No Records</h3>
                                <p>No attendance records found for this branch.</p>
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

const props = defineProps({ records: Object });

const search = ref('');

const items = computed(() => props.records?.data || props.records || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        present: all.filter(r => r.status === 'present').length,
        absent: all.filter(r => r.status === 'absent').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(r =>
        r.employee?.first_name?.toLowerCase().includes(q) ||
        r.employee?.last_name?.toLowerCase().includes(q) ||
        r.status?.toLowerCase().includes(q)
    );
});

function formatTime(date) {
    if (!date) return '';
    const d = new Date(date);
    return d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
}
</script>

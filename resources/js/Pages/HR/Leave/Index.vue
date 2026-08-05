<template>
    <div class="space-y-6">
        <PageHeader title="Leave Requests" subtitle="Manage employee leave" icon="calendar-times">
            <template #actions>
                <Link href="/hr/leaves/create" class="btn-primary"><i class="fas fa-plus"></i> New Leave Request</Link>
            </template>
        </PageHeader>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ leaveRequests.meta?.total || leaveRequests.data.length }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Requests</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-yellow-600">{{ pendingCount }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-hourglass"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-600">{{ approvedCount }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Approved</p>
                    </div>
                    <div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-red-600">{{ rejectedCount }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Rejected</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <!-- Leave Table -->
        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Employee</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Type</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Start Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>End Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-clock w-3.5 text-maroon-500"></i>Duration</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="l in pagedItems" :key="l.id">
                            <td class="py-4 px-5">
                                <Link :href="`/hr/employees/${l.employee_id}`" class="font-semibold text-gray-900 hover:text-maroon-800">
                                    {{ l.employee?.first_name }} {{ l.employee?.last_name }}
                                </Link>
                            </td>
                            <td class="re-td-muted capitalize">{{ l.type }}</td>
                            <td class="re-td-muted">{{ formatDate(l.start_date) }}</td>
                            <td class="re-td-muted">{{ formatDate(l.end_date) }}</td>
                            <td class="re-td-muted">{{ l.duration || '-' }} days</td>
                            <td class="py-4 px-5">
                                <span class="badge" :class="statusClass(l.status)">{{ l.status }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1" v-if="l.status === 'pending'" @click.stop>
                                    <button @click="approve(l)" class="btn-icon-green" title="Approve" :disabled="l.processing">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button @click="reject(l)" class="btn-icon-red" title="Reject" :disabled="l.processing">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <span v-else class="text-xs text-gray-400">-</span>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                                    <h3>No Leave Requests</h3>
                                    <p>No leave requests found.</p>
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
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../../helpers.js';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({
    leaveRequests: Object,
    pendingCount: Number,
    approvedCount: Number,
    rejectedCount: Number,
});

const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => props.leaveRequests.data || []);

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

function approve(leave) {
    leave.processing = true;
    router.post(`/hr/leaves/${leave.id}/approve`, {}, {
        onFinish: () => { leave.processing = false; },
    });
}

function reject(leave) {
    const reason = prompt('Enter rejection reason:');
    if (!reason) { leave.processing = false; return; }
    leave.processing = true;
    router.post(`/hr/leaves/${leave.id}/reject`, { rejection_reason: reason }, {
        onFinish: () => { leave.processing = false; },
    });
}
</script>

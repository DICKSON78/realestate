<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Leave Requests</h1>
                <p class="text-gray-600 mt-1">Manage employee leave</p>
            </div>
            <Link href="/hr/leaves/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New Leave Request
            </Link>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Requests</p>
                        <p class="text-2xl font-bold text-gray-900">{{ leaveRequests.meta?.total || leaveRequests.data.length }}</p>
                    </div>
                    <div class="h-12 w-12 bg-maroon-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-xl text-maroon-800"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Pending</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ pendingCount }}</p>
                    </div>
                    <div class="h-12 w-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hourglass text-xl text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Approved</p>
                        <p class="text-2xl font-bold text-green-600">{{ approvedCount }}</p>
                    </div>
                    <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-xl text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Rejected</p>
                        <p class="text-2xl font-bold text-red-600">{{ rejectedCount }}</p>
                    </div>
                    <div class="h-12 w-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-times-circle text-xl text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leave Table -->
        <div class="re-table-wrap">
            <table class="re-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="l in leaveRequests.data" :key="l.id">
                        <td class="re-td-bold">
                            <Link :href="`/hr/employees/${l.employee_id}`" class="hover:text-maroon-800">
                                {{ l.employee?.first_name }} {{ l.employee?.last_name }}
                            </Link>
                        </td>
                        <td class="re-td-muted capitalize">{{ l.type }}</td>
                        <td class="re-td-muted">{{ formatDate(l.start_date) }}</td>
                        <td class="re-td-muted">{{ formatDate(l.end_date) }}</td>
                        <td class="re-td-muted">{{ l.duration || '-' }} days</td>
                        <td>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(l.status)">{{ l.status }}</span>
                        </td>
                        <td>
                            <div class="flex gap-2" v-if="l.status === 'pending'">
                                <button @click="approve(l)" class="px-3 py-1.5 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 text-xs font-medium" :disabled="l.processing">
                                    <i class="fas fa-check mr-1"></i> Approve
                                </button>
                                <button @click="reject(l)" class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-xs font-medium" :disabled="l.processing">
                                    <i class="fas fa-times mr-1"></i> Reject
                                </button>
                            </div>
                            <span v-else class="text-xs text-gray-400">-</span>
                        </td>
                    </tr>
                    <tr v-if="!leaveRequests.data.length">
                        <td colspan="7" class="re-table-empty">
                            <i class="fas fa-clock"></i>
                            <h3>No Leave Requests</h3>
                            <p>No leave requests found.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <AppPagination :meta="leaveRequests.meta" />
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../../helpers.js';
import AppPagination from '../../../Components/AppPagination.vue';

defineProps({
    leaveRequests: Object,
    pendingCount: Number,
    approvedCount: Number,
    rejectedCount: Number,
});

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

<template>
    <div class="space-y-6">
        <PageHeader title="Attendance" subtitle="Track employee attendance" icon="clipboard-list" />

        <!-- Mark Attendance Form -->
        <div class="section-card">
            <div class="section-card-header">
                <div class="section-icon bg-green-100 mr-3">
                    <i class="fas fa-pen text-green-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Mark Attendance</h3>
                    <p class="section-subtitle-text">Quick attendance entry</p>
                </div>
            </div>
            <form @submit.prevent="markAttendance" class="p-6 grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                <div>
                    <label class="form-label">Employee</label>
                    <select v-model="attendanceForm.employee_id" required class="form-input">
                        <option value="">Select Employee</option>
                        <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.first_name }} {{ e.last_name }}</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Date</label>
                    <input v-model="attendanceForm.date" type="date" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Clock In</label>
                    <input v-model="attendanceForm.clock_in" type="time" class="form-input">
                </div>
                <div>
                    <label class="form-label">Clock Out</label>
                    <input v-model="attendanceForm.clock_out" type="time" class="form-input">
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select v-model="attendanceForm.status" required class="form-input">
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="half_day">Half Day</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full btn-primary" :disabled="attendanceProcessing">
                        <i class="fas fa-save"></i> {{ attendanceProcessing ? 'Saving...' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Filters -->
        <div class="filter-bar">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input v-model="filters.date" type="date" class="form-input" placeholder="Filter by date" @change="applyFilters">
                </div>
                <div class="flex-1">
                    <select v-model="filters.status" class="form-input" @change="applyFilters">
                        <option value="">All Statuses</option>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="half_day">Half Day</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Attendance Table -->
        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Employee</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-sign-in-alt w-3.5 text-maroon-500"></i>Clock In</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-sign-out-alt w-3.5 text-maroon-500"></i>Clock Out</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-sticky-note w-3.5 text-maroon-500"></i>Notes</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="r in attendanceRecords.data" :key="r.id">
                            <td class="py-4 px-5">
                                <Link :href="`/hr/employees/${r.employee_id}`" class="font-semibold text-gray-900 hover:text-maroon-800">
                                    {{ r.employee?.first_name }} {{ r.employee?.last_name }}
                                </Link>
                            </td>
                            <td class="re-td-muted">{{ formatDate(r.date) }}</td>
                            <td class="re-td-muted">{{ r.clock_in || '-' }}</td>
                            <td class="re-td-muted">{{ r.clock_out || '-' }}</td>
                            <td class="py-4 px-5">
                                <span class="badge" :class="statusColor(r.status)">{{ r.status }}</span>
                            </td>
                            <td class="re-td-muted">{{ r.notes || '-' }}</td>
                        </tr>
                        <tr v-if="!attendanceRecords.data.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-calendar-day"></i></div>
                                    <h3>No Attendance Records</h3>
                                    <p>No attendance records found.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppPagination :meta="attendanceRecords.meta" />
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate } from '../../../helpers.js';
import AppPagination from '../../../Components/AppPagination.vue';
import PageHeader from '../../../Components/PageHeader.vue';

defineProps({ attendanceRecords: Object, employees: Array });

const attendanceForm = reactive({
    employee_id: '',
    date: '',
    clock_in: '',
    clock_out: '',
    status: 'present',
});
const attendanceProcessing = ref(false);
const filters = reactive({ date: '', status: '' });

function markAttendance() {
    attendanceProcessing.value = true;
    router.post('/hr/attendance', { ...attendanceForm }, {
        onFinish: () => { attendanceProcessing.value = false; },
        onSuccess: () => {
            attendanceForm.employee_id = '';
            attendanceForm.date = '';
            attendanceForm.clock_in = '';
            attendanceForm.clock_out = '';
            attendanceForm.status = 'present';
        },
    });
}

function applyFilters() {
    router.get('/hr/attendance', filters, { preserveState: true, replace: true });
}

function statusColor(status) {
    const map = {
        present: 'bg-green-100 text-green-700',
        absent: 'bg-red-100 text-red-700',
        late: 'bg-yellow-100 text-yellow-700',
        half_day: 'bg-blue-100 text-blue-700',
    };
    return map[status] || 'bg-gray-100 text-gray-700';
}
</script>

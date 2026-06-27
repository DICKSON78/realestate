<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Attendance</h1>
                <p class="text-gray-600 mt-1">Track employee attendance</p>
            </div>
        </div>

        <!-- Mark Attendance Form -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-pen text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Mark Attendance</h3>
                    <p class="text-sm text-gray-600">Quick attendance entry</p>
                </div>
            </div>
            <form @submit.prevent="markAttendance" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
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
                    <button type="submit" class="w-full px-4 py-3.5 bg-maroon-800 text-white font-medium rounded-xl hover:bg-maroon-700 transition-all text-sm" :disabled="attendanceProcessing">
                        {{ attendanceProcessing ? 'Saving...' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-col sm:flex-row gap-4">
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

        <!-- Attendance Table -->
        <div class="re-table-wrap">
            <table class="re-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="r in attendanceRecords.data" :key="r.id">
                        <td class="re-td-bold">
                            <Link :href="`/hr/employees/${r.employee_id}`" class="hover:text-maroon-800">
                                {{ r.employee?.first_name }} {{ r.employee?.last_name }}
                            </Link>
                        </td>
                        <td class="re-td-muted">{{ formatDate(r.date) }}</td>
                        <td class="re-td-muted">{{ r.clock_in || '-' }}</td>
                        <td class="re-td-muted">{{ r.clock_out || '-' }}</td>
                        <td>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusColor(r.status)">{{ r.status }}</span>
                        </td>
                        <td class="re-td-muted">{{ r.notes || '-' }}</td>
                    </tr>
                    <tr v-if="!attendanceRecords.data.length">
                        <td colspan="6" class="re-table-empty">
                            <i class="fas fa-calendar-day"></i>
                            <h3>No Attendance Records</h3>
                            <p>No attendance records found.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <AppPagination :meta="attendanceRecords.meta" />
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate } from '../../../helpers.js';
import AppPagination from '../../../Components/AppPagination.vue';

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

<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/hr/employees" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ employee.first_name }} {{ employee.last_name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ employee.employee_number }}</span>
                        <span v-if="employee.department">{{ employee.department }}</span>
                        <span class="badge" :class="statusClass(employee.status)">{{ employee.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/hr/employees/${employee.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <!-- Summary stats -->
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="stat-card">
                <div class="stat-icon bg-green-100"><i class="fas fa-calendar-check text-green-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Attendance</p><p class="mt-1 text-xl font-bold text-gray-900">{{ employee.attendanceRecords?.length || 0 }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-yellow-100"><i class="fas fa-plane text-yellow-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Leave Requests</p><p class="mt-1 text-xl font-bold text-gray-900">{{ employee.leaveRequests?.length || 0 }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-indigo-100"><i class="fas fa-umbrella-beach text-indigo-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Annual Leave Left</p><p class="mt-1 text-xl font-bold text-gray-900">{{ employee.remaining_annual_leave ?? employee.annual_leave_days ?? 0 }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-blue-100"><i class="fas fa-coins text-blue-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Payrolls</p><p class="mt-1 text-xl font-bold text-gray-900">{{ employee.payrolls?.length || 0 }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-green-100"><i class="fas fa-money-bill-wave text-green-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Net Paid</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(totalNetPaid) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-purple-100"><i class="fas fa-file-alt text-purple-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Documents</p><p class="mt-1 text-xl font-bold text-gray-900">{{ employee.documents?.length || 0 }}</p></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <!-- Personal Details -->
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-address-card text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Personal Details</h3>
                            <p class="section-subtitle-text">Contact information</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Full Name</span>
                            <span class="v">{{ employee.first_name }} {{ employee.last_name }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Employee No.</span>
                            <span class="v">{{ employee.employee_number || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Email</span>
                            <span class="v break-all">{{ employee.email || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Phone</span>
                            <span class="v">{{ employee.phone || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Status</span>
                            <span class="v"><span class="badge" :class="statusClass(employee.status)">{{ employee.status }}</span></span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Employee Since</span>
                            <span class="v">{{ formatDate(employee.hire_date) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Employment Details -->
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-briefcase text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Employment</h3>
                            <p class="section-subtitle-text">Job and compensation</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Department</span>
                            <span class="v">{{ employee.department || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Position</span>
                            <span class="v">{{ employee.position || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Hire Date</span>
                            <span class="v">{{ formatDate(employee.hire_date) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Salary</span>
                            <span class="v">{{ formatMoney(employee.salary) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Annual Leave</span>
                            <span class="v">{{ employee.annual_leave_days || 0 }} days</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Sick Leave</span>
                            <span class="v">{{ employee.sick_leave_days || 0 }} days</span>
                        </div>
                    </div>
                </div>

                <!-- Branch -->
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-code-branch text-blue-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Branch</h3>
                            <p class="section-subtitle-text">Assigned location</p>
                        </div>
                    </div>
                    <div v-if="employee.branch" class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Name</span>
                            <span class="v">{{ employee.branch.name }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Location</span>
                            <span class="v">{{ employee.branch.district }}, {{ employee.branch.region }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Type</span>
                            <span class="v capitalize">{{ employee.branch.type?.replace('_', ' ') }}</span>
                        </div>
                    </div>
                    <div v-else class="p-6">
                        <div class="empty-state py-6">
                            <div class="empty-state-icon"><i class="fas fa-code-branch"></i></div>
                            <h3>No Branch Assigned</h3>
                            <p>This employee has no branch assigned.</p>
                        </div>
                    </div>
                </div>

                <!-- Statutory & Bank -->
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-money-check-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Payroll &amp; Statutory</h3>
                            <p class="section-subtitle-text">Bank, TIN and allowances</p>
                        </div>
                    </div>
                    <div class="overflow-hidden border border-gray-200 rounded-lg">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="py-2.5 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Item</th>
                                    <th class="py-2.5 px-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Value</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">TIN</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ employee.tin || '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">NSSF No.</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ employee.nssf_number || '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">NHIF No.</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ employee.nhif_number || '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Bank</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ employee.bank_name || '-' }}<span v-if="employee.bank_branch"> ({{ employee.bank_branch }})</span></td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Account</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ employee.bank_account_name || '-' }} · {{ employee.bank_account_number || '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Housing Allowance</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ formatMoney(employee.housing_allowance) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Transport Allowance</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ formatMoney(employee.transport_allowance) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Medical Allowance</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ formatMoney(employee.medical_allowance) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Meal Allowance</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ formatMoney(employee.meal_allowance) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2.5 px-4 text-gray-600">Other Allowances</td>
                                    <td class="py-2.5 px-4 text-right font-medium text-gray-900">{{ formatMoney(employee.other_allowances) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-2 space-y-6">
                <!-- Attendance -->
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-green-100">
                            <i class="fas fa-calendar-check text-green-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Attendance</h3>
                            <p class="section-subtitle-text">Clock in and clock out records</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ employee.attendanceRecords?.length || 0 }} records</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Clock In</th>
                                    <th>Clock Out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="a in attendanceRecords" :key="a.id">
                                    <td class="re-td-bold">{{ formatDate(a.date) }}</td>
                                    <td class="re-td-muted">{{ a.clock_in || '-' }}</td>
                                    <td class="re-td-muted">{{ a.clock_out || '-' }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="attendanceBadge(a.status)">{{ a.status?.replace('_', ' ') }}</span></td>
                                </tr>
                                <tr v-if="!attendanceRecords.length">
                                    <td colspan="4" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-calendar-check"></i></div>
                                            <h3>No Attendance</h3>
                                            <p>No attendance records for this employee yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Leave -->
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-yellow-100">
                            <i class="fas fa-plane text-yellow-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Leave Requests</h3>
                            <p class="section-subtitle-text">Leave taken and approvals</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ employee.leaveRequests?.length || 0 }} requests</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th class="re-th-right">Days</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="l in leaveRequests" :key="l.id">
                                    <td class="re-td-bold capitalize">{{ l.type }}</td>
                                    <td class="re-td-muted">{{ formatDate(l.start_date) }}</td>
                                    <td class="re-td-muted">{{ formatDate(l.end_date) }}</td>
                                    <td class="re-td-price">{{ leaveDays(l) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(l.status)">{{ l.status }}</span></td>
                                </tr>
                                <tr v-if="!leaveRequests.length">
                                    <td colspan="5" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-plane"></i></div>
                                            <h3>No Leave Requests</h3>
                                            <p>This employee has no leave requests yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Payroll -->
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-coins text-blue-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Payroll</h3>
                            <p class="section-subtitle-text">Salary payments by period</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ formatMoney(totalNetPaid) }} paid</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Period</th>
                                    <th class="re-th-right">Gross</th>
                                    <th class="re-th-right">Deductions</th>
                                    <th class="re-th-right">Net</th>
                                    <th>Status</th>
                                    <th>Paid</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="p in payrolls" :key="p.id">
                                    <td class="re-td-bold">{{ p.period }}</td>
                                    <td class="re-td-price">{{ formatMoney(p.gross_pay ?? p.basic_salary) }}</td>
                                    <td class="re-td-price">{{ formatMoney(p.total_deductions ?? p.deductions) }}</td>
                                    <td class="re-td-price font-bold text-green-700">{{ formatMoney(p.net_pay ?? p.net_salary) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(p.status)">{{ p.status }}</span></td>
                                    <td class="re-td-muted">{{ p.paid_at ? formatDate(p.paid_at) : '-' }}</td>
                                </tr>
                                <tr v-if="!payrolls.length">
                                    <td colspan="6" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-coins"></i></div>
                                            <h3>No Payroll Records</h3>
                                            <p>No payroll records for this employee yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Documents -->
                <div class="re-table-wrap" v-if="employee.documents?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-file-alt text-purple-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Documents</h3>
                            <p class="section-subtitle-text">Contract and HR documents</p>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <div v-for="d in employee.documents" :key="d.id" class="flex items-center justify-between gap-3 px-5 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500 flex-shrink-0">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ d.name }}</p>
                                    <p class="text-xs text-gray-400 capitalize">{{ d.type }}</p>
                                </div>
                            </div>
                            <a :href="`/storage/${d.path}`" target="_blank" class="btn-icon-blue" title="Download">
                                <i class="fas fa-download text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Employee" subtitle="Are you sure you want to delete this employee? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ employee.first_name }} {{ employee.last_name }}</strong>. All associated data will be permanently removed.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, formatMoney, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';

const props = defineProps({ employee: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

const attendanceRecords = computed(() => props.employee.attendanceRecords || []);
const leaveRequests = computed(() => props.employee.leaveRequests || []);
const payrolls = computed(() => props.employee.payrolls || []);

const totalNetPaid = computed(() => {
    return payrolls.value
        .filter(p => p.status === 'paid')
        .reduce((sum, p) => sum + Number(p.net_pay ?? p.net_salary ?? 0), 0);
});

function leaveDays(l) {
    if (!l.start_date || !l.end_date) return 1;
    const s = new Date(l.start_date);
    const e = new Date(l.end_date);
    const diff = Math.round((e - s) / 86400000);
    return Math.max(1, diff + 1);
}

function attendanceBadge(status) {
    const map = {
        present: 'bg-green-100 text-green-700',
        late: 'bg-yellow-100 text-yellow-700',
        absent: 'bg-red-100 text-red-700',
        half_day: 'bg-orange-100 text-orange-700',
    };
    return map[status] || 'bg-gray-100 text-gray-700';
}

function destroy() {
    deleting.value = true;
    router.delete(`/hr/employees/${props.employee.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

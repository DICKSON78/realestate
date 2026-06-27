<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/hr/employees" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Employees
            </Link>
        </div>

        <!-- Banner -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-user text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ employee.first_name }} {{ employee.last_name }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-id-badge mr-1"></i>{{ employee.employee_number }}</span>
                            <span v-if="employee.department" class="text-white/70"><i class="fas fa-building mr-1"></i>{{ employee.department }}</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm" :class="statusClass(employee.status)">{{ employee.status }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <Link :href="`/hr/employees/${employee.id}/edit`" class="px-4 py-2 bg-white/20 text-white rounded-lg hover:bg-white/30 transition-all text-sm font-medium">
                            <i class="fas fa-pen mr-1"></i> Edit
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Personal Details -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Personal Details</h3>
                            <p class="text-sm text-gray-600">Contact information</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Name</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.first_name }} {{ employee.last_name }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Email</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.email || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Phone</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.phone || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Details -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-gold-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-briefcase text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Employment</h3>
                            <p class="text-sm text-gray-600">Job and compensation</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Department</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.department || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Position</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.position || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Hire Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(employee.hire_date) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Salary</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatMoney(employee.salary) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Status</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(employee.status)">{{ employee.status }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branch -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-code-branch text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Branch</h3>
                            <p class="text-sm text-gray-600">Assigned location</p>
                        </div>
                    </div>
                    <div v-if="employee.branch" class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Name</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.branch.name }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Location</span>
                            <span class="text-sm font-medium text-gray-900">{{ employee.branch.district }}, {{ employee.branch.region }}</span>
                        </div>
                    </div>
                    <p v-else class="text-sm text-gray-400 text-center py-8">No branch assigned.</p>
                </div>
            </div>
        </div>

        <!-- Records Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-4">
                    <div class="h-8 w-8 bg-green-100 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-calendar-check text-green-600 text-xs"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Attendance</h3>
                </div>
                <p v-if="employee.attendanceRecords?.length" class="text-sm text-gray-600">
                    {{ employee.attendanceRecords.length }} record(s)
                </p>
                <p v-else class="text-sm text-gray-400 text-center py-4">
                    <i class="fas fa-calendar text-2xl block mb-1"></i>
                    No attendance records.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-4">
                    <div class="h-8 w-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-clock text-yellow-600 text-xs"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Leave</h3>
                </div>
                <p v-if="employee.leaveRequests?.length" class="text-sm text-gray-600">
                    {{ employee.leaveRequests.length }} request(s)
                </p>
                <p v-else class="text-sm text-gray-400 text-center py-4">
                    <i class="fas fa-clock text-2xl block mb-1"></i>
                    No leave requests.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-4">
                    <div class="h-8 w-8 bg-maroon-100 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-coins text-maroon-800 text-xs"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900">Payroll</h3>
                </div>
                <p v-if="employee.payrolls?.length" class="text-sm text-gray-600">
                    {{ employee.payrolls.length }} record(s)
                </p>
                <p v-else class="text-sm text-gray-400 text-center py-4">
                    <i class="fas fa-coins text-2xl block mb-1"></i>
                    No payroll records.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatDate, formatMoney, statusClass } from '../../../helpers.js';

defineProps({ employee: Object });
</script>

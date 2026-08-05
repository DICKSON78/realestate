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
                        {{ employee.employee_number }}{{ employee.department ? ' · ' + employee.department : '' }}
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Personal Details -->
            <div class="lg:col-span-1">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-maroon-100 mr-3">
                            <i class="fas fa-user-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Personal Details</h3>
                            <p class="section-subtitle-text">Contact information</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="kv-row">
                            <span class="k">Name</span>
                            <span class="v">{{ employee.first_name }} {{ employee.last_name }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Email</span>
                            <span class="v break-all">{{ employee.email || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Phone</span>
                            <span class="v">{{ employee.phone || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Details -->
            <div class="lg:col-span-1">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-gold-100 mr-3">
                            <i class="fas fa-briefcase text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Employment</h3>
                            <p class="section-subtitle-text">Job and compensation</p>
                        </div>
                    </div>
                    <div class="space-y-3">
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
                            <span class="k">Status</span>
                            <span class="badge" :class="statusClass(employee.status)">{{ employee.status }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branch -->
            <div class="lg:col-span-1">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-blue-100 mr-3">
                            <i class="fas fa-code-branch text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Branch</h3>
                            <p class="section-subtitle-text">Assigned location</p>
                        </div>
                    </div>
                    <div v-if="employee.branch" class="space-y-3">
                        <div class="kv-row">
                            <span class="k">Name</span>
                            <span class="v">{{ employee.branch.name }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Location</span>
                            <span class="v">{{ employee.branch.district }}, {{ employee.branch.region }}</span>
                        </div>
                    </div>
                    <div v-else class="empty-state py-8">
                        <div class="empty-state-icon"><i class="fas fa-code-branch"></i></div>
                        <h3>No Branch Assigned</h3>
                        <p>No branch assigned.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Records Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="section-card p-6">
                <div class="flex items-center mb-4">
                    <div class="section-icon bg-green-100 mr-2">
                        <i class="fas fa-calendar-check text-green-600"></i>
                    </div>
                    <h3 class="section-title-text">Attendance</h3>
                </div>
                <p v-if="employee.attendanceRecords?.length" class="text-sm text-gray-600">
                    {{ employee.attendanceRecords.length }} record(s)
                </p>
                <p v-else class="text-sm text-gray-400 text-center py-4">
                    <i class="fas fa-calendar text-2xl block mb-1"></i>
                    No attendance records.
                </p>
            </div>

            <div class="section-card p-6">
                <div class="flex items-center mb-4">
                    <div class="section-icon bg-yellow-100 mr-2">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                    <h3 class="section-title-text">Leave</h3>
                </div>
                <p v-if="employee.leaveRequests?.length" class="text-sm text-gray-600">
                    {{ employee.leaveRequests.length }} request(s)
                </p>
                <p v-else class="text-sm text-gray-400 text-center py-4">
                    <i class="fas fa-clock text-2xl block mb-1"></i>
                    No leave requests.
                </p>
            </div>

            <div class="section-card p-6">
                <div class="flex items-center mb-4">
                    <div class="section-icon bg-maroon-100 mr-2">
                        <i class="fas fa-coins text-maroon-800"></i>
                    </div>
                    <h3 class="section-title-text">Payroll</h3>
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
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, formatMoney, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';

const props = defineProps({ employee: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/hr/employees/${props.employee.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

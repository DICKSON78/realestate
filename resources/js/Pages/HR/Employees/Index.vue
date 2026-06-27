<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Employees</h1>
                <p class="text-gray-600 mt-1">Manage your workforce</p>
            </div>
            <Link href="/hr/employees/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New Employee
            </Link>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Employees</p>
                        <p class="text-2xl font-bold text-gray-900">{{ employees.meta?.total || employees.data.length }}</p>
                    </div>
                    <div class="h-12 w-12 bg-maroon-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-xl text-maroon-800"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Active</p>
                        <p class="text-2xl font-bold text-green-600">{{ activeCount }}</p>
                    </div>
                    <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-xl text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">On Leave</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ onLeaveCount }}</p>
                    </div>
                    <div class="h-12 w-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-xl text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Branch</th>
                            <th>Hire Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="e in employees.data" :key="e.id">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 bg-maroon-100 rounded-full flex items-center justify-center text-sm font-bold text-maroon-800">{{ e.first_name[0] }}{{ e.last_name[0] }}</div>
                                    <div>
                                        <Link :href="`/hr/employees/${e.id}`" class="font-semibold text-gray-900 hover:text-maroon-800">{{ e.first_name }} {{ e.last_name }}</Link>
                                        <p class="text-xs text-gray-500">{{ e.employee_number }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ e.department || '-' }}</td>
                            <td class="re-td-muted">{{ e.position || '-' }}</td>
                            <td class="re-td-muted">{{ e.branch?.name || '-' }}</td>
                            <td class="re-td-muted">{{ formatDate(e.hire_date) }}</td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(e.status)">{{ e.status?.replace('_', ' ') }}</span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <Link :href="`/hr/employees/${e.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></Link>
                                    <Link :href="`/hr/employees/${e.id}/edit`" class="action-btn" title="Edit"><i class="fas fa-edit"></i></Link>
                                    <button @click="confirmDelete(e)" class="action-btn text-red-500 hover:bg-red-50" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!employees.data.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-users"></i>
                                <h3>No Employees</h3>
                                <p>Get started by adding your first employee.</p>
                                <Link href="/hr/employees/create" class="inline-flex items-center px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 transition-all text-sm font-medium mt-4">
                                    <i class="fas fa-plus mr-2"></i> Create First Employee
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <AppPagination :meta="employees.meta" />

        <!-- Delete Modal -->
        <AppModal :show="showDeleteModal" title="Delete Employee" subtitle="Are you sure you want to delete this employee? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingEmployee?.first_name }} {{ deletingEmployee?.last_name }}</strong>. All associated data will be permanently removed.</p>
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
import { formatDate, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';
import AppPagination from '../../../Components/AppPagination.vue';

const props = defineProps({ employees: Object });

const activeCount = computed(() => props.employees.data.filter(e => e.status === 'active').length);
const onLeaveCount = computed(() => props.employees.data.filter(e => e.status === 'on_leave').length);

const showDeleteModal = ref(false);
const deletingEmployee = ref(null);
const deleting = ref(false);

function confirmDelete(employee) {
    deletingEmployee.value = employee;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingEmployee.value) return;
    deleting.value = true;
    router.delete(`/hr/employees/${deletingEmployee.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingEmployee.value = null;
        },
    });
}
</script>

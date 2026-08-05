<template>
    <div class="space-y-6">
        <PageHeader title="Employees" subtitle="Manage your workforce" icon="users">
            <template #actions>
                <Link href="/hr/employees/create" class="btn-primary"><i class="fas fa-plus"></i> New Employee</Link>
            </template>
        </PageHeader>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ employees.meta?.total || employees.data.length }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Employees</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-600">{{ activeCount }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Active</p>
                    </div>
                    <div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-yellow-600">{{ onLeaveCount }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">On Leave</p>
                    </div>
                    <div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Employee</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-briefcase w-3.5 text-maroon-500"></i>Department</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-briefcase w-3.5 text-maroon-500"></i>Position</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>Branch</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Hire Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="e in pagedItems" :key="e.id">
                            <td class="py-4 px-5">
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
                            <td class="py-4 px-5">
                                <span class="badge" :class="statusClass(e.status)">{{ e.status?.replace('_', ' ') }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/hr/employees/${e.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye"></i></Link>
                                    <Link :href="`/hr/employees/${e.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                                    <button @click="confirmDelete(e)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-users"></i></div>
                                    <h3>No Employees</h3>
                                    <p>Get started by adding your first employee.</p>
                                    <Link href="/hr/employees/create" class="btn-primary mt-4 inline-flex">
                                        <i class="fas fa-plus"></i> Create First Employee
                                    </Link>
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
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ employees: Object });

const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => props.employees.data || []);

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

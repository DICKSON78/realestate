<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/hr/employees" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Employee</h1>
                </div>
                <p class="text-gray-600">Update employee information</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Personal Information</h3>
                            <p class="text-sm text-gray-600">Name, contact and details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">First Name <span class="text-red-500">*</span></label>
                            <input v-model="form.first_name" required class="form-input" placeholder="John">
                        </div>
                        <div>
                            <label class="form-label">Last Name <span class="text-red-500">*</span></label>
                            <input v-model="form.last_name" required class="form-input" placeholder="Doe">
                        </div>
                        <div>
                            <label class="form-label">Email <span class="text-red-500">*</span></label>
                            <input v-model="form.email" type="email" required class="form-input" placeholder="john@example.com">
                        </div>
                        <div>
                            <label class="form-label">Phone</label>
                            <input v-model="form.phone" class="form-input" placeholder="+255 700 000 000">
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-gold-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-briefcase text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Employment Details</h3>
                            <p class="text-sm text-gray-600">Department, position and branch</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Department</label>
                            <select v-model="form.department" class="form-input">
                                <option value="">Select Department</option>
                                <option v-for="d in departments" :key="d" :value="d">{{ d }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Position</label>
                            <input v-model="form.position" class="form-input" placeholder="e.g. Sales Manager">
                        </div>
                        <div>
                            <label class="form-label">Branch</label>
                            <select v-model="form.branch_id" class="form-input">
                                <option value="">Select Branch</option>
                                <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Link to User</label>
                            <select v-model="form.user_id" class="form-input">
                                <option value="">No User Account</option>
                                <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }} ({{ u.email }})</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Hire Date</label>
                            <input v-model="form.hire_date" type="date" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Salary</label>
                            <input v-model="form.salary" type="number" step="0.01" class="form-input" placeholder="0.00">
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select v-model="form.status" class="form-input">
                                <option value="active">Active</option>
                                <option value="on_leave">On Leave</option>
                                <option value="terminated">Terminated</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-money-check-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Payroll &amp; Statutory Details</h3>
                            <p class="text-sm text-gray-600">Bank account, TIN, NSSF/NHIF and allowances</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">TIN</label>
                            <input v-model="form.tin" class="form-input" placeholder="e.g. 123-456-789">
                        </div>
                        <div>
                            <label class="form-label">NSSF Number</label>
                            <input v-model="form.nssf_number" class="form-input" placeholder="e.g. 20-1234567-8">
                        </div>
                        <div>
                            <label class="form-label">NHIF Number</label>
                            <input v-model="form.nhif_number" class="form-input" placeholder="e.g. 60-1234567-8">
                        </div>
                        <div>
                            <label class="form-label">Bank Name</label>
                            <input v-model="form.bank_name" class="form-input" placeholder="e.g. CRDB Bank">
                        </div>
                        <div>
                            <label class="form-label">Account Name</label>
                            <input v-model="form.bank_account_name" class="form-input" placeholder="e.g. John Doe">
                        </div>
                        <div>
                            <label class="form-label">Account Number</label>
                            <input v-model="form.bank_account_number" class="form-input" placeholder="e.g. 01500012345678">
                        </div>
                        <div>
                            <label class="form-label">Bank Branch</label>
                            <input v-model="form.bank_branch" class="form-input" placeholder="e.g. City Centre">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                        <div>
                            <label class="form-label">Housing Allowance</label>
                            <input v-model="form.housing_allowance" type="number" step="0.01" class="form-input" placeholder="0.00">
                        </div>
                        <div>
                            <label class="form-label">Transport Allowance</label>
                            <input v-model="form.transport_allowance" type="number" step="0.01" class="form-input" placeholder="0.00">
                        </div>
                        <div>
                            <label class="form-label">Medical Allowance</label>
                            <input v-model="form.medical_allowance" type="number" step="0.01" class="form-input" placeholder="0.00">
                        </div>
                        <div>
                            <label class="form-label">Meal Allowance</label>
                            <input v-model="form.meal_allowance" type="number" step="0.01" class="form-input" placeholder="0.00">
                        </div>
                        <div>
                            <label class="form-label">Other Allowances</label>
                            <input v-model="form.other_allowances" type="number" step="0.01" class="form-input" placeholder="0.00">
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/hr/employees/${employee.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Employee' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ employee: Object, branches: Array, users: Array, departments: Array });

const form = ref({
    first_name: props.employee.first_name || '',
    last_name: props.employee.last_name || '',
    email: props.employee.email || '',
    phone: props.employee.phone || '',
    department: props.employee.department || '',
    position: props.employee.position || '',
    branch_id: props.employee.branch_id || '',
    user_id: props.employee.user_id || '',
    hire_date: props.employee.hire_date || '',
    salary: props.employee.salary || '',
    status: props.employee.status || 'active',
    tin: props.employee.tin || '',
    nssf_number: props.employee.nssf_number || '',
    nhif_number: props.employee.nhif_number || '',
    bank_name: props.employee.bank_name || '',
    bank_account_name: props.employee.bank_account_name || '',
    bank_account_number: props.employee.bank_account_number || '',
    bank_branch: props.employee.bank_branch || '',
    housing_allowance: props.employee.housing_allowance || '',
    transport_allowance: props.employee.transport_allowance || '',
    medical_allowance: props.employee.medical_allowance || '',
    meal_allowance: props.employee.meal_allowance || '',
    other_allowances: props.employee.other_allowances || '',
});
const processing = ref(false);

function submit() {
    processing.value = true;
    router.put(`/hr/employees/${props.employee.id}`, form.value, { onFinish: () => { processing.value = false; } });
}
</script>

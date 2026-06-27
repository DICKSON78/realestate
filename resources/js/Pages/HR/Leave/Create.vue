<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/hr/leaves" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">New Leave Request</h1>
                </div>
                <p class="text-gray-600">Submit a leave request for an employee</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Leave Details</h3>
                            <p class="text-sm text-gray-600">Employee and leave information</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Employee <span class="text-red-500">*</span></label>
                            <select v-model="form.employee_id" required class="form-input" @change="selectedEmployee = employees.find(e => e.id === parseInt(form.employee_id))">
                                <option value="">Select Employee</option>
                                <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.first_name }} {{ e.last_name }}</option>
                            </select>
                            <div v-if="selectedEmployee" class="mt-2 flex gap-4 text-xs text-gray-500">
                                <span><i class="fas fa-calendar-check mr-1"></i>Annual: <strong>{{ selectedEmployee.remaining_annual }}</strong>/{{ selectedEmployee.annual_leave_days }} days</span>
                                <span><i class="fas fa-thermometer mr-1"></i>Sick: <strong>{{ selectedEmployee.remaining_sick }}</strong>/{{ selectedEmployee.sick_leave_days }} days</span>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Leave Type <span class="text-red-500">*</span></label>
                            <select v-model="form.type" required class="form-input">
                                <option value="">Select Type</option>
                                <option value="annual">Annual</option>
                                <option value="sick">Sick</option>
                                <option value="personal">Personal</option>
                                <option value="maternity">Maternity</option>
                                <option value="paternity">Paternity</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Start Date <span class="text-red-500">*</span></label>
                            <input v-model="form.start_date" type="date" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">End Date <span class="text-red-500">*</span></label>
                            <input v-model="form.end_date" type="date" required class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Reason</label>
                            <textarea v-model="form.reason" rows="4" class="form-input" placeholder="Reason for leave..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link href="/hr/leaves" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg text-sm" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Submit Request' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ employees: Array });

const selectedEmployee = ref(null);
const form = ref({
    employee_id: '',
    type: '',
    start_date: '',
    end_date: '',
    reason: '',
});
const processing = ref(false);

function submit() {
    processing.value = true;
    router.post('/hr/leaves', form.value, { onFinish: () => { processing.value = false; } });
}
</script>

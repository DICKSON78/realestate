<template>
    <div class="space-y-6">
        <PageHeader title="Edit Site Visit" subtitle="Update property viewing appointment" icon="calendar-alt" :back="`/site-visits/${visit.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-calendar-plus text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Appointment Details</h3>
                            <p class="text-sm text-gray-600">Client, property, and scheduling</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="form-label">
                                Client <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.client_id" required class="form-input">
                                <option value="">Select client...</option>
                                <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }}</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">
                                Property <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.property_id" required class="form-input">
                                <option value="">Select property...</option>
                                <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Schedule</h3>
                            <p class="text-sm text-gray-600">Date, time, and assigned officer</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">
                                Date <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.scheduled_date" type="date" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">
                                Time <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.scheduled_time" type="time" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">
                                Assigned Officer <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.assigned_officer" required class="form-input">
                                <option value="">Select officer...</option>
                                <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select v-model="form.status" class="form-input">
                                <option value="scheduled">Scheduled</option>
                                <option value="rescheduled">Rescheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="no_show">No Show</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-sticky-note text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Notes</h3>
                            <p class="text-sm text-gray-600">Additional information</p>
                        </div>
                    </div>
                    <textarea v-model="form.notes" rows="3" class="form-input" placeholder="Any special instructions or notes..."></textarea>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/site-visits/${visit.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Visit' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ visit: Object, clients: Array, properties: Array, users: Array });

const form = ref({
    client_id: props.visit.client_id,
    property_id: props.visit.property_id,
    scheduled_date: props.visit.scheduled_date ? props.visit.scheduled_date.substring(0, 10) : '',
    scheduled_time: props.visit.scheduled_time || '',
    assigned_officer: props.visit.assigned_officer || '',
    notes: props.visit.notes || '',
    status: props.visit.status || 'scheduled',
});
const processing = ref(false);

function submit() {
    processing.value = true;
    router.put(`/site-visits/${props.visit.id}`, form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

<template>
    <div class="space-y-6">
        <PageHeader title="Edit Ticket" subtitle="Update support ticket details" icon="ticket-alt" :back="`/tickets/${ticket.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-ticket-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Ticket Details</h3>
                            <p class="text-sm text-gray-600">Client, subject and priority</p>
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
                                Subject <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.subject" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Priority</label>
                            <select v-model="form.priority" class="form-input">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select v-model="form.status" class="form-input">
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/tickets/${ticket.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Ticket' }}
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

const props = defineProps({ ticket: Object, clients: Array });

const form = ref({
    client_id: props.ticket.client_id,
    subject: props.ticket.subject,
    priority: props.ticket.priority || 'medium',
    status: props.ticket.status || 'open',
});
const processing = ref(false);

function submit() {
    processing.value = true;
    router.put(`/tickets/${props.ticket.id}`, form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

<template>
    <div class="space-y-6">
        <PageHeader title="Support Tickets" subtitle="Your support requests and their status" icon="headset">
            <template #actions>
                <button @click="openCreateModal" class="btn-primary">
                    <i class="fas fa-plus"></i> New Ticket
                </button>
            </template>
        </PageHeader>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table re-table-light">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Ticket</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-heading w-3.5 text-maroon-500"></i>Subject</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-flag w-3.5 text-maroon-500"></i>Priority</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="t in tickets" :key="t.id">
                            <td class="re-td-bold">{{ t.ticket_number }}</td>
                            <td class="re-td-muted max-w-[200px] truncate">{{ t.subject }}</td>
                            <td>
                                <span class="badge" :class="priorityClass(t.priority)">{{ t.priority }}</span>
                            </td>
                            <td>
                                <span class="badge" :class="statusClass(t.status)">{{ t.status }}</span>
                            </td>
                            <td class="re-td-muted">{{ formatDate(t.created_at) }}</td>
                        </tr>
                        <tr v-if="!tickets?.length">
                            <td colspan="5" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-headset"></i></div>
                                    <h3>No Tickets</h3>
                                    <p>Create a ticket if you need help.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Teleport to="body">
            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/40" @click="showModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-lg p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-bold text-gray-900">New Ticket</h3>
                        <button @click="showModal = false" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form @submit.prevent="submitTicket" class="space-y-4">
                        <div>
                            <label class="form-label">Subject</label>
                            <input v-model="form.subject" type="text" required
                                class="form-input"
                                placeholder="Brief description of your issue">
                            <p v-if="errors.subject" class="mt-1 text-xs text-red-500">{{ errors.subject }}</p>
                        </div>
                        <div>
                            <label class="form-label">Priority</label>
                            <select v-model="form.priority" required
                                class="form-input">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                            <p v-if="errors.priority" class="mt-1 text-xs text-red-500">{{ errors.priority }}</p>
                        </div>
                        <div>
                            <label class="form-label">Message</label>
                            <textarea v-model="form.message" rows="5" required
                                class="form-input resize-none"
                                placeholder="Describe your issue in detail..."></textarea>
                            <p v-if="errors.message" class="mt-1 text-xs text-red-500">{{ errors.message }}</p>
                        </div>
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                            <button type="button" @click="showModal = false" class="btn-secondary">
                                Cancel
                            </button>
                            <button type="submit" :disabled="submitting"
                                class="btn-primary">
                                <i v-if="submitting" class="fas fa-spinner fa-spin"></i>
                                {{ submitting ? 'Submitting...' : 'Submit Ticket' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

defineProps({ tickets: Array });

const showModal = ref(false);
const form = ref({ subject: '', priority: 'medium', message: '' });
const submitting = ref(false);
const errors = ref({});

function openCreateModal() {
    form.value = { subject: '', priority: 'medium', message: '' };
    errors.value = {};
    showModal.value = true;
}

function submitTicket() {
    submitting.value = true;
    errors.value = {};
    router.post('/client/tickets', form.value, {
        preserveScroll: true,
        onSuccess: () => {
            showModal.value = false;
        },
        onError: (errs) => { errors.value = errs; },
        onFinish: () => { submitting.value = false; },
    });
}

function priorityClass(priority) {
    const map = { low: 'bg-gray-100 text-gray-700', medium: 'bg-yellow-100 text-yellow-800', high: 'bg-red-100 text-red-800' };
    return map[priority] || 'bg-gray-100 text-gray-700';
}
</script>

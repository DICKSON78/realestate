<template>
    <div>
        <div class="flex justify-end mb-4">
            <button @click="openCreateModal"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-maroon-800 rounded-full hover:bg-maroon-700 transition-all flex items-center gap-2 shadow-sm">
                <i class="fas fa-plus"></i> New Ticket
            </button>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table re-table-light">
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="t in tickets" :key="t.id">
                            <td class="re-td-bold">{{ t.ticket_number }}</td>
                            <td class="py-4 px-5 text-sm text-gray-600 max-w-[200px] truncate">{{ t.subject }}</td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="priorityClass(t.priority)">{{ t.priority }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(t.status)">{{ t.status }}</span>
                            </td>
                            <td class="py-4 px-5 text-sm text-gray-500">{{ formatDate(t.created_at) }}</td>
                        </tr>
                        <tr v-if="!tickets?.length">
                            <td colspan="5" class="py-16 px-5 text-center">
                                <i class="fas fa-ticket-alt text-4xl text-gray-300 mb-3"></i>
                                <h3 class="text-base font-semibold text-gray-500">No Tickets</h3>
                                <p class="text-sm text-gray-400 mt-1">Create a ticket if you need help.</p>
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
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                            <input v-model="form.subject" type="text" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                placeholder="Brief description of your issue">
                            <p v-if="errors.subject" class="mt-1 text-xs text-red-500">{{ errors.subject }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                            <select v-model="form.priority" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                            <p v-if="errors.priority" class="mt-1 text-xs text-red-500">{{ errors.priority }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                            <textarea v-model="form.message" rows="5" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm resize-none"
                                placeholder="Describe your issue in detail..."></textarea>
                            <p v-if="errors.message" class="mt-1 text-xs text-red-500">{{ errors.message }}</p>
                        </div>
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                            <button type="button" @click="showModal = false" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                                Cancel
                            </button>
                            <button type="submit" :disabled="submitting"
                                class="px-5 py-2.5 text-sm font-semibold text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 transition-all disabled:opacity-50 flex items-center gap-2">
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

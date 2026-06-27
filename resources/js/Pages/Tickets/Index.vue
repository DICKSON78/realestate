<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Support Tickets</h1>
                <p class="text-gray-600 mt-1">Manage customer support requests</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-ticket-alt"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.open }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Open</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.inProgress }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">In Progress</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-spinner"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.urgent }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Urgent</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-exclamation-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search tickets...">
                </div>
                <Link href="/tickets/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Ticket
                </Link>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Ticket #</th>
                            <th>Subject</th>
                            <th>Client</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="t in filtered" :key="t.id">
                            <td class="re-td-bold">{{ t.ticket_number }}</td>
                            <td class="py-4 px-6 text-sm font-medium text-gray-900 max-w-[200px] truncate">{{ t.subject }}</td>
                            <td class="re-td-muted">{{ t.client?.first_name }} {{ t.client?.last_name }}</td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="priorityClass(t.priority)">{{ t.priority }}</span></td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(t.status)">{{ t.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(t.created_at) }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/tickets/${t.id}`" class="action-btn">
                                        <i class="fas fa-eye text-xs"></i>
                                    </Link>
                                    <Link :href="`/tickets/${t.id}/edit`" class="action-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </Link>
                                    <button @click="confirmDelete(t)" class="action-btn">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-ticket-alt"></i>
                                <h3>No Tickets</h3>
                                <p>No tickets found.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Ticket" subtitle="Are you sure you want to delete this ticket? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete ticket <strong>{{ deletingTicket?.ticket_number }}</strong>. All associated data will be permanently removed.</p>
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
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ tickets: Array });

const search = ref('');

function priorityClass(priority) {
    const map = { low: 'bg-gray-100 text-gray-700', medium: 'bg-yellow-100 text-yellow-700', high: 'bg-orange-100 text-orange-700', urgent: 'bg-red-100 text-red-700' };
    return map[priority] || 'bg-gray-100 text-gray-700';
}

const stats = computed(() => {
    const all = props.tickets || [];
    return {
        total: all.length,
        open: all.filter(t => t.status === 'open').length,
        inProgress: all.filter(t => t.status === 'in_progress').length,
        urgent: all.filter(t => t.priority === 'urgent').length,
    };
});

const filtered = computed(() => {
    if (!search.value) return props.tickets || [];
    const q = search.value.toLowerCase();
    return (props.tickets || []).filter(t =>
        t.ticket_number?.toLowerCase().includes(q) ||
        t.subject?.toLowerCase().includes(q) ||
        t.client?.first_name?.toLowerCase().includes(q) ||
        t.client?.last_name?.toLowerCase().includes(q)
    );
});

const showDeleteModal = ref(false);
const deletingTicket = ref(null);
const deleting = ref(false);

function confirmDelete(ticket) {
    deletingTicket.value = ticket;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingTicket.value) return;
    deleting.value = true;
    router.delete(`/tickets/${deletingTicket.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingTicket.value = null;
        },
    });
}
</script>

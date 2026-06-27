<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Site Visits</h1>
                <p class="text-gray-600 mt-1">Schedule and manage property viewings</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-calendar-check"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.completed }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Completed</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.cancelled }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Cancelled</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search visits...">
                </div>
                <Link href="/site-visits/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> Schedule Visit
                </Link>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Visit #</th>
                            <th>Client</th>
                            <th>Property</th>
                            <th>Date</th>
                            <th>Officer</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="v in filtered" :key="v.id">
                            <td class="re-td-bold">{{ v.visit_number }}</td>
                            <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ v.client?.first_name }} {{ v.client?.last_name }}</td>
                            <td class="re-td-muted">{{ v.property?.name || '-' }}</td>
                            <td class="re-td-muted">{{ formatDate(v.scheduled_date) }}</td>
                            <td class="re-td-muted">{{ v.assigned_officer?.name || '-' }}</td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(v.status)">{{ v.status }}</span></td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/site-visits/${v.id}`" class="action-btn">
                                        <i class="fas fa-eye text-xs"></i>
                                    </Link>
                                    <Link :href="`/site-visits/${v.id}/edit`" class="action-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </Link>
                                    <button @click="confirmDelete(v)" class="action-btn">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-calendar"></i>
                                <h3>No Visits</h3>
                                <p>No site visits scheduled.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Site Visit" subtitle="Are you sure you want to delete this visit? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete visit <strong>{{ deletingVisit?.visit_number }}</strong>. All associated data will be permanently removed.</p>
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

const props = defineProps({ visits: Array });

const search = ref('');

const stats = computed(() => {
    const all = props.visits || [];
    return {
        total: all.length,
        completed: all.filter(v => v.status === 'completed').length,
        pending: all.filter(v => v.status === 'scheduled' || v.status === 'pending').length,
        cancelled: all.filter(v => v.status === 'cancelled').length,
    };
});

const filtered = computed(() => {
    if (!search.value) return props.visits || [];
    const q = search.value.toLowerCase();
    return (props.visits || []).filter(v =>
        v.visit_number?.toLowerCase().includes(q) ||
        v.client?.first_name?.toLowerCase().includes(q) ||
        v.client?.last_name?.toLowerCase().includes(q) ||
        v.property?.name?.toLowerCase().includes(q)
    );
});

const showDeleteModal = ref(false);
const deletingVisit = ref(null);
const deleting = ref(false);

function confirmDelete(visit) {
    deletingVisit.value = visit;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingVisit.value) return;
    deleting.value = true;
    router.delete(`/site-visits/${deletingVisit.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingVisit.value = null;
        },
    });
}
</script>

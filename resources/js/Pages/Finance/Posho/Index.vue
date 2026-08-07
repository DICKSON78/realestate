<template>
    <div class="space-y-6">
        <PageHeader title="Posho" subtitle="Staff allowances, cash advances and small payments" icon="hand-holding-usd">
            <template #actions>
                <Link href="/finance/posho/create" class="btn-primary"><i class="fas fa-plus"></i> New Posho</Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="stat-icon bg-blue-100 text-blue-700"><i class="fas fa-list"></i></div>
                <div><p class="stat-label">Records</p><p class="stat-value">{{ stats.total }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-coins"></i></div>
                <div><p class="stat-label">Total Issued</p><p class="stat-value">{{ formatMoney(stats.total_amount) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-yellow-100 text-yellow-700"><i class="fas fa-hourglass-half"></i></div>
                <div><p class="stat-label">Pending</p><p class="stat-value">{{ formatMoney(stats.pending) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-green-100 text-green-700"><i class="fas fa-calendar-check"></i></div>
                <div><p class="stat-label">This Month</p><p class="stat-value">{{ formatMoney(stats.this_month) }}</p></div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Employee</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-align-left w-3.5 text-maroon-500"></i>Purpose</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-coins w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-wallet w-3.5 text-maroon-500"></i>Channel</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="p in posho.data" :key="p.id">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">
                                        {{ (p.employee?.full_name || p.recipient_name || '?')[0] }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ p.employee?.full_name || p.recipient_name }}</div>
                                        <div class="text-xs text-gray-400">{{ p.employee?.position || '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="re-td-muted max-w-[220px] truncate">{{ p.purpose }}</td>
                            <td class="py-4 px-5 font-semibold text-gray-900">{{ formatMoney(p.amount) }}</td>
                            <td class="re-td-muted">{{ formatDate(p.paid_date) }}</td>
                            <td class="re-td-muted">{{ p.channel?.name || '—' }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(p.status)">{{ p.status }}</span></td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1">
                                    <button v-if="p.status === 'pending'" @click="markPaid(p)" class="btn-icon-green" title="Mark as Paid">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button @click="confirmDelete(p)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!posho.data?.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                    <h3>No Posho Records</h3>
                                    <p>Record staff allowances or small cash payments.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Posho Record" subtitle="Are you sure you want to delete this record?" icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">This will permanently remove the posho record for <strong>{{ deleting?.purpose }}</strong>.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ posho: Object, stats: Object });

const showDeleteModal = ref(false);
const deleting = ref(null);
const deletingState = ref(false);

function markPaid(record) {
    router.post(`/finance/posho/${record.id}/mark-paid`);
}

function confirmDelete(record) {
    deleting.value = record;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deleting.value) return;
    deletingState.value = true;
    router.delete(`/finance/posho/${deleting.value.id}`, {
        onFinish: () => {
            deletingState.value = false;
            showDeleteModal.value = false;
            deleting.value = null;
        },
    });
}
</script>

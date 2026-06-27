<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Payments</h1>
                <p class="text-gray-600 mt-1">Track all payment transactions</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats?.total_collected || 0) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Collected</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats?.pending || 0) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats?.overdue || 0) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Overdue</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search payments...">
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Receipt</th>
                            <th>Client</th>
                            <th>Contract</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="pmt in filtered" :key="pmt.id">
                            <td class="re-td-bold">{{ pmt.reference_number || '#' + pmt.id }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-600 flex-shrink-0">
                                        {{ (pmt.contract?.client?.first_name?.[0] || '?') + (pmt.contract?.client?.last_name?.[0] || '') }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ pmt.contract?.client?.first_name }} {{ pmt.contract?.client?.last_name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <Link :href="`/contracts/${pmt.contract_id}`" class="text-sm font-semibold text-maroon-800 hover:text-maroon-600">{{ pmt.contract?.contract_number }}</Link>
                            </td>
                            <td class="re-td-price">{{ formatMoney(pmt.amount) }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium capitalize">{{ pmt.payment_method?.replace('_', ' ') }}</span>
                            </td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(pmt.status)">{{ pmt.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(pmt.payment_date) }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/payments/${pmt.id}`" class="action-btn">
                                        <i class="fas fa-eye text-xs"></i>
                                    </Link>
                                    <button @click="confirmDelete(pmt)" class="action-btn">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="8" class="re-table-empty">
                                <i class="fas fa-coins"></i>
                                <h3>No Payments</h3>
                                <p>No payments recorded yet.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Payment" subtitle="Are you sure you want to delete this payment record? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete payment <strong>{{ deletingPayment?.reference_number || '#' + deletingPayment?.id }}</strong>. All associated data will be permanently removed.</p>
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
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ payments: Array, stats: Object });

const search = ref('');

const filtered = computed(() => {
    if (!search.value) return props.payments || [];
    const q = search.value.toLowerCase();
    return (props.payments || []).filter(p =>
        p.reference_number?.toLowerCase().includes(q) ||
        p.contract?.contract_number?.toLowerCase().includes(q) ||
        p.contract?.client?.first_name?.toLowerCase().includes(q) ||
        p.contract?.client?.last_name?.toLowerCase().includes(q)
    );
});

const showDeleteModal = ref(false);
const deletingPayment = ref(null);
const deleting = ref(false);

function confirmDelete(payment) {
    deletingPayment.value = payment;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingPayment.value) return;
    deleting.value = true;
    router.delete(`/payments/${deletingPayment.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingPayment.value = null;
        },
    });
}
</script>

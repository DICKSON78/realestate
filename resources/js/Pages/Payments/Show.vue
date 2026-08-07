<template>
    <div class="space-y-6">
        <PageHeader :title="payment.reference_number || 'Payment #' + payment.id" subtitle="View payment details, verification status and contract progress" icon="coins" back="/payments" />

        <div class="section-card">
            <div class="section-card-header">
                <div class="section-icon bg-maroon-100">
                    <i class="fas fa-coins text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="section-title-text">{{ formatMoney(payment.amount) }}</h3>
                    <p class="section-subtitle-text flex flex-wrap items-center gap-2">
                        <span>{{ formatDate(payment.payment_date) }}</span>
                        <span class="capitalize">{{ payment.payment_method?.replace('_', ' ') }}</span>
                    </p>
                </div>
                <div class="ml-auto flex items-center gap-2">
                    <span class="badge" :class="statusClass(payment.status)">{{ payment.status }}</span>
                    <Link :href="`/payments/${payment.id}/edit`" class="btn-secondary"><i class="fas fa-edit"></i> Edit</Link>
                    <button @click="showDeleteModal = true" class="btn-danger-outline"><i class="fas fa-trash"></i> Delete</button>
                </div>
            </div>
            <div class="p-6">
                <div v-if="payment.status === 'pending'" class="mb-4 flex items-center justify-between p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <div>
                        <p class="text-sm font-semibold text-amber-800">Pending Verification</p>
                        <p class="text-xs text-amber-700">This payment was submitted but not yet confirmed. Verify once the funds are received.</p>
                    </div>
                    <button @click="verify" class="btn-primary" :disabled="verifying">
                        <i class="fas fa-check-circle"></i> {{ verifying ? 'Verifying...' : 'Verify Payment' }}
                    </button>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-gray-500">Amount</p>
                        <p class="text-sm font-bold text-maroon-800">{{ formatMoney(payment.amount) }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-gray-500">Reference</p>
                        <p class="text-sm font-bold text-gray-900 break-all">{{ payment.reference_number || '-' }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-gray-500">Transaction ID</p>
                        <p class="text-sm font-bold text-gray-900 break-all">{{ payment.transaction_id || '-' }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-gray-500">Date</p>
                        <p class="text-sm font-bold text-gray-900">{{ formatDate(payment.payment_date) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client</h3>
                            <p class="section-subtitle-text">Payer information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-lg font-bold text-blue-600 flex-shrink-0">
                                {{ (payment.contract?.client?.first_name?.[0] || '?') + (payment.contract?.client?.last_name?.[0] || '') }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ payment.contract?.client?.first_name }} {{ payment.contract?.client?.last_name }}</p>
                                <p class="text-sm text-gray-500">{{ payment.contract?.client?.phone }}</p>
                                <p class="text-sm text-gray-500">{{ payment.contract?.client?.email }}</p>
                            </div>
                            <Link v-if="payment.contract?.client" :href="`/clients/${payment.contract.client.id}`" class="ml-auto inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                                Profile <i class="fas fa-arrow-right text-xs"></i>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-check-double text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Verification</h3>
                            <p class="section-subtitle-text">Verification details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Verified By</span>
                            <span class="v">{{ payment.verified_by?.name || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Verified At</span>
                            <span class="v">{{ payment.verified_at ? formatDateTime(payment.verified_at) : '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Received By</span>
                            <span class="v">{{ payment.received_by?.name || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Notes</span>
                            <span class="v text-right">{{ payment.notes || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-emerald-100">
                            <i class="fas fa-file-signature text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">{{ payment.contract?.contract_number }}</h3>
                            <p class="section-subtitle-text">{{ payment.contract?.property?.name }}</p>
                        </div>
                        <Link :href="`/contracts/${payment.contract_id}`" class="ml-auto inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                            View Contract <i class="fas fa-arrow-right text-xs"></i>
                        </Link>
                    </div>
                    <div class="p-6">
                        <div class="border-t border-gray-100 pt-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-500">Payment Progress</span>
                                <span class="text-sm font-semibold text-gray-900">{{ pct }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5">
                                <div class="bg-gradient-to-r from-maroon-800 to-maroon-600 h-2.5 rounded-full transition-all" :style="'width: ' + pct + '%'"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
                            <div class="bg-gray-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Total Amount</p>
                                <p class="text-sm font-bold text-maroon-800">{{ formatMoney(contractStats.total_amount) }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Paid (Verified)</p>
                                <p class="text-sm font-bold text-green-600">{{ formatMoney(contractStats.total_paid) }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Balance</p>
                                <p class="text-sm font-bold text-amber-600">{{ formatMoney(contractStats.balance) }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-gray-500">Installments</p>
                                <p class="text-sm font-bold text-gray-900">{{ contractStats.installment_count }}</p>
                            </div>
                        </div>

                        <div v-if="contractStats.next_installment" class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 bg-blue-50 p-3 rounded-lg border border-blue-100">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar text-blue-600"></i>
                                <span class="text-sm text-gray-700">Next Installment: <strong>{{ formatMoney(contractStats.next_installment.amount) }}</strong> due {{ formatDate(contractStats.next_installment.due_date) }}</span>
                            </div>
                            <Link :href="`/payments/create?contract_id=${payment.contract_id}`" class="text-sm font-medium text-maroon-800 hover:text-maroon-600">
                                Record Payment <i class="fas fa-arrow-right text-xs"></i>
                            </Link>
                        </div>
                    </div>
                </div>

                <div v-if="payment.contract?.installment_plan?.installments?.length" class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-calendar-week text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Installment Schedule</h3>
                            <p class="section-subtitle-text">
                                {{ payment.contract.installment_plan.number_of_installments }} installments of {{ formatMoney(payment.contract.installment_plan.installment_amount) }} {{ payment.contract.installment_plan.frequency }}
                            </p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table re-table-light">
                            <thead>
                                <tr>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>#</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Due Date</span></th>
                                    <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                                    <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-check-circle w-3.5 text-maroon-500"></i>Paid</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="inst in payment.contract.installment_plan.installments" :key="inst.id">
                                    <td class="re-td-bold">{{ inst.installment_number }}</td>
                                    <td class="re-td-muted">{{ formatDate(inst.due_date) }}</td>
                                    <td class="re-td-price text-right">{{ formatMoney(inst.amount) }}</td>
                                    <td class="re-td-muted text-right">{{ formatMoney(inst.paid_amount) }}</td>
                                    <td><span class="badge" :class="statusClass(inst.status)">{{ inst.status }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-if="payment.contract?.payments?.length" class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-green-100">
                            <i class="fas fa-coins text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Payment History</h3>
                            <p class="section-subtitle-text">Recorded payments on this contract</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-2">
                        <div v-for="pmt in payment.contract.payments" :key="pmt.id"
                            class="flex items-center justify-between py-3 px-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ formatMoney(pmt.amount) }}</p>
                                <p class="text-xs text-gray-400">{{ formatDate(pmt.payment_date) }} &middot; {{ pmt.payment_method?.replace('_', ' ') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="badge" :class="statusClass(pmt.status)">{{ pmt.status }}</span>
                                <a :href="`/payments/${pmt.id}/receipt`" target="_blank"
                                    class="text-xs text-maroon-800 hover:underline"><i class="fas fa-receipt"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Payment" subtitle="Are you sure you want to delete this payment record? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete payment <strong>{{ payment.reference_number || '#' + payment.id }}</strong>. All associated data will be permanently removed.</p>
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
import { formatMoney, formatDate, formatDateTime, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ payment: Object, contractStats: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);
const verifying = ref(false);

const pct = computed(() => {
    if (!props.contractStats?.total_amount) return 0;
    return Math.min(Math.round((props.contractStats.total_paid / props.contractStats.total_amount) * 100), 100);
});

function verify() {
    verifying.value = true;
    router.post(`/payments/${props.payment.id}/verify`, {}, {
        onFinish: () => {
            verifying.value = false;
        },
    });
}

function destroy() {
    deleting.value = true;
    router.delete(`/payments/${props.payment.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

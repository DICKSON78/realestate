<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/contracts" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-file-signature"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ contract.contract_number }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span class="capitalize">{{ contract.type }}</span>
                        <span>{{ formatDate(contract.start_date) }}</span>
                        <span class="badge" :class="statusClass(contract.status)">{{ contract.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a :href="`/contracts/${contract.id}/pdf`" class="btn-secondary" target="_blank">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
                <Link :href="`/contracts/${contract.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button type="button" class="btn-primary" @click="showPaymentModal = true">
                    <i class="fas fa-coins"></i> Record Payment
                </button>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Contract Info</h3>
                            <p class="section-subtitle-text">Terms and dates</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Type</span>
                            <span class="v capitalize">{{ contract.type }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-maroon-50 rounded-lg border border-maroon-200">
                            <span class="text-sm font-semibold text-gray-900">Total Amount</span>
                            <span class="text-base font-black text-maroon-800">{{ formatMoney(contract.total_amount) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Deposit</span>
                            <span class="v">{{ formatMoney(contract.deposit_amount) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Start Date</span>
                            <span class="v">{{ formatDate(contract.start_date) }}</span>
                        </div>
                        <div v-if="contract.end_date" class="kv-row">
                            <span class="k">End Date</span>
                            <span class="v">{{ formatDate(contract.end_date) }}</span>
                        </div>
                        <div v-if="contract.signed_date" class="kv-row">
                            <span class="k">Signed Date</span>
                            <span class="v">{{ formatDate(contract.signed_date) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Balance</span>
                            <span class="v font-bold text-maroon-800">{{ formatMoney(contract.balance) }}</span>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-tasks text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Status Workflow</h3>
                            <p class="section-subtitle-text">Advance the contract lifecycle</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <button
                            v-if="contract.status !== 'active' && contract.status !== 'completed' && contract.status !== 'cancelled' && contract.status !== 'expired'"
                            type="button"
                            class="btn-primary w-full justify-center"
                            @click="advanceStatus(contract.status === 'draft' ? 'pending_approval' : 'active')"
                        >
                            <i class="fas" :class="contract.status === 'draft' ? 'fa-paper-plane' : 'fa-check-double'"></i>
                            {{ contract.status === 'draft' ? 'Submit for Approval' : 'Approve & Activate' }}
                        </button>
                        <button
                            v-if="contract.status === 'active'"
                            type="button"
                            class="btn-secondary w-full justify-center"
                            @click="advanceStatus('completed')"
                        >
                            <i class="fas fa-flag-checkered"></i> Mark Completed
                        </button>
                        <button
                            v-if="contract.status !== 'cancelled' && contract.status !== 'expired' && contract.status !== 'completed'"
                            type="button"
                            class="btn-danger-outline w-full justify-center"
                            @click="advanceStatus('cancelled')"
                        >
                            <i class="fas fa-ban"></i> Cancel Contract
                        </button>
                        <div v-if="contract.approved_at" class="flex items-center gap-2 text-xs text-gray-500">
                            <i class="fas fa-user-shield text-maroon-700"></i>
                            Approved {{ formatDate(contract.approved_at) }}
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client</h3>
                            <p class="section-subtitle-text">Buyer / Tenant</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-lg font-bold text-blue-600 flex-shrink-0">
                                {{ (contract.client?.first_name?.[0] || '?') + (contract.client?.last_name?.[0] || '') }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ contract.client?.first_name }} {{ contract.client?.last_name }}</p>
                                <p class="text-sm text-gray-500">{{ contract.client?.email }}</p>
                                <p class="text-sm text-gray-500">{{ contract.client?.phone }}</p>
                            </div>
                        </div>
                        <Link :href="`/clients/${contract.client?.id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                            View Profile <i class="fas fa-arrow-right text-xs"></i>
                        </Link>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-emerald-100">
                            <i class="fas fa-building text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Plots</h3>
                            <p class="section-subtitle-text">Plots under this contract</p>
                        </div>
                        <span class="ml-auto text-sm bg-emerald-50 px-3 py-1 rounded-full text-emerald-700 font-semibold">{{ contract.plot_list?.length || 1 }}</span>
                    </div>
                    <div class="p-6 space-y-3">
                        <div v-for="plot in contract.plot_list" :key="plot.id" class="border border-gray-200 rounded-lg p-4 hover:border-emerald-300 transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ plot.name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Plot No: <span class="font-semibold text-gray-700">{{ plot.plot_number || '—' }}</span></p>
                                </div>
                                <span v-if="plot.is_gift" class="badge badge-green">ZAWADI</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 mt-3 text-sm">
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="text-xs text-gray-500">Area</p>
                                    <p class="font-bold text-gray-900">{{ formatNumber(plot.area_sqm) }} sqm</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="text-xs text-gray-500">Price / Sqm</p>
                                    <p class="font-bold text-gray-900">{{ plot.price_per_sqm ? formatNumber(plot.price_per_sqm) : '—' }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <p class="text-xs text-gray-500">Total</p>
                                    <p class="font-bold text-maroon-800">{{ formatNumber(plot.subtotal) }}</p>
                                </div>
                            </div>
                            <Link :href="`/properties/${plot.id}`" class="inline-flex items-center gap-1 text-xs font-medium text-maroon-800 hover:text-maroon-600 mt-2">
                                View Plot <i class="fas fa-arrow-right text-xs"></i>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-money-bill-wave text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Payments</h3>
                            <p class="section-subtitle-text">Payment history for this contract</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ contract.payments?.length || 0 }} payments</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                                    <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-credit-card w-3.5 text-maroon-500"></i>Method</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Reference</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="pmt in contract.payments" :key="pmt.id">
                                    <td class="re-td-muted">{{ formatDate(pmt.payment_date) }}</td>
                                    <td class="re-td-price">{{ formatMoney(pmt.amount) }}</td>
                                    <td class="re-td-muted capitalize">{{ pmt.payment_method?.replace('_', ' ') }}</td>
                                    <td class="re-td-muted">{{ pmt.reference_number || '-' }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(pmt.status)">{{ pmt.status }}</span></td>
                                </tr>
                                <tr v-if="!contract.payments?.length">
                                    <td colspan="5" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-coins"></i></div>
                                            <h3>No Payments</h3>
                                            <p>No payments recorded yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-calendar-alt text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Installment Plan</h3>
                            <p class="section-subtitle-text">Payment schedule</p>
                        </div>
                    </div>
                    <div v-if="contract.installment_plan" class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <p class="text-lg font-bold text-gray-900">{{ formatMoney(contract.installment_plan.down_payment) }}</p>
                                <p class="text-xs text-gray-600 mt-0.5">Down Payment</p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <p class="text-lg font-bold text-gray-900">{{ contract.installment_plan.number_of_installments }}</p>
                                <p class="text-xs text-gray-600 mt-0.5">Installments</p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <p class="text-lg font-bold text-gray-900">{{ formatMoney(contract.installment_plan.installment_amount) }}</p>
                                <p class="text-xs text-gray-600 mt-0.5">Per Installment</p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <p class="text-lg font-bold text-gray-900 capitalize">{{ contract.installment_plan.frequency }}</p>
                                <p class="text-xs text-gray-600 mt-0.5">Frequency</p>
                            </div>
                        </div>
                        <div v-if="contract.installment_plan.installments?.length">
                            <div class="overflow-x-auto">
                                <table class="re-table">
                                    <thead>
                                        <tr>
                                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>#</span></th>
                                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Due Date</span></th>
                                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                                            <th><span class="flex items-center gap-1.5"><i class="fas fa-check-circle w-3.5 text-maroon-500"></i>Paid Date</span></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr v-for="inst in contract.installment_plan.installments" :key="inst.id">
                                            <td class="re-td-bold">{{ inst.installment_number }}</td>
                                            <td class="re-td-muted">{{ formatDate(inst.due_date) }}</td>
                                            <td class="re-td-price">{{ formatMoney(inst.amount) }}</td>
                                            <td class="py-4 px-5"><span class="badge" :class="statusClass(inst.status)">{{ inst.status }}</span></td>
                                            <td class="re-td-muted">{{ inst.paid_date ? formatDate(inst.paid_date) : '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div v-else class="p-6 text-center">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                            <h3>No Installment Plan</h3>
                            <p>No installment plan set up for this contract.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showPaymentModal" title="Record Payment" :subtitle="`Contract ${contract.contract_number}`" icon="coins" iconBg="bg-gold-100" iconColor="text-gold-700" size="lg" @close="showPaymentModal = false">
            <form @submit.prevent="submitPayment" class="space-y-4">
                <div>
                    <label class="form-label">Amount</label>
                    <input v-model="paymentForm.amount" type="number" step="0.01" min="0.01" class="form-input" placeholder="0.00" required />
                    <p class="text-xs text-gray-500 mt-1">Outstanding balance: {{ formatMoney(contract.balance) }}</p>
                </div>
                <div>
                    <label class="form-label">Payment Method</label>
                    <select v-model="paymentForm.payment_method" class="form-input" required>
                        <option value="">Select method</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="card">Card</option>
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Channel</label>
                    <select v-model="paymentForm.payment_channel_id" class="form-input">
                        <option value="">Select channel (optional)</option>
                        <option v-for="ch in props.channels" :key="ch.id" :value="ch.id">{{ ch.name }}</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Bank Account</label>
                    <select v-model="paymentForm.bank_account_id" class="form-input">
                        <option value="">Select bank account (optional)</option>
                        <option v-for="ba in props.bankAccounts" :key="ba.id" :value="ba.id">{{ ba.bank_name }} &middot; {{ ba.account_number }}</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Payment Date</label>
                    <input v-model="paymentForm.payment_date" type="date" class="form-input" required />
                </div>
                <div>
                    <label class="form-label">Reference Number</label>
                    <input v-model="paymentForm.reference_number" type="text" class="form-input" placeholder="e.g. receipt / M-Pesa transaction id" />
                </div>
                <div>
                    <label class="form-label">Notes</label>
                    <textarea v-model="paymentForm.notes" class="form-input" rows="2" placeholder="Optional notes"></textarea>
                </div>
            </form>
            <template #footer>
                <button type="button" class="btn-ghost" @click="showPaymentModal = false">Cancel</button>
                <button type="button" class="btn-primary" :disabled="submitting" @click="submitPayment">
                    <i class="fas fa-check-circle"></i> {{ submitting ? 'Recording...' : 'Record Payment' }}
                </button>
            </template>
        </AppModal>

        <AppModal :show="showDeleteModal" title="Delete Contract" subtitle="Are you sure you want to delete this contract? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete contract <strong>{{ contract.contract_number }}</strong>. All associated data will be permanently removed.</p>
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
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass, formatNumber } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ contract: Object, channels: Array, bankAccounts: Array });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/contracts/${props.contract.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}

const showPaymentModal = ref(false);
const submitting = ref(false);

const paymentForm = useForm({
    contract_id: props.contract.id,
    amount: '',
    payment_method: '',
    payment_channel_id: '',
    bank_account_id: '',
    payment_date: new Date().toISOString().split('T')[0],
    reference_number: '',
    notes: '',
});

const submitPayment = () => {
    submitting.value = true;
    paymentForm.post('/payments', {
        preserveScroll: true,
        onSuccess: () => {
            showPaymentModal.value = false;
            submitting.value = false;
            paymentForm.reset();
        },
        onError: () => {
            submitting.value = false;
        },
    });
};

const advanceStatus = (status) => {
    useForm({ status }).post(`/contracts/${props.contract.id}/status`, {
        preserveScroll: true,
    });
};
</script>

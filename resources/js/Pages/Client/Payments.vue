<template>
    <div class="space-y-6">
        <PageHeader title="Payment History" subtitle="Your payments and receipts" icon="coins">
            <template #actions>
                <button v-if="contracts?.length" @click="showPaymentModal = true" class="btn-primary">
                    <i class="fas fa-mobile-alt"></i> Make Payment
                </button>
            </template>
        </PageHeader>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table re-table-light">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Reference</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-file-signature w-3.5 text-maroon-500"></i>Contract</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-credit-card w-3.5 text-maroon-500"></i>Method</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="pmt in payments" :key="pmt.id">
                            <td class="re-td-bold">{{ pmt.reference_number || '#' + pmt.id }}</td>
                            <td class="re-td-muted">
                                {{ pmt.contract?.contract_number || '-' }}<br>
                                <span class="text-xs text-gray-400">{{ pmt.contract?.property?.name }}</span>
                            </td>
                            <td class="re-td-price">{{ formatMoney(pmt.amount) }}</td>
                            <td class="re-td-muted">{{ formatDate(pmt.payment_date) }}</td>
                            <td>
                                <span class="badge badge-gray">
                                    {{ (pmt.payment_method || 'cash').replace('_', ' ') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" :class="statusClass(pmt.status)">{{ pmt.status }}</span>
                            </td>
                            <td>
                                <div class="flex items-center justify-end">
                                    <a :href="'/client/payments/' + pmt.id + '/receipt'" target="_blank"
                                        class="btn-icon-primary" title="Download Receipt">
                                        <i class="fas fa-receipt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!payments?.length">
                            <td colspan="7" class="re-table-empty">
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

        <Teleport to="body">
            <div v-if="showPaymentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showPaymentModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showPaymentModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Make Payment</h3>
                        <button @click="showPaymentModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <form @submit.prevent="submitPayment">
                        <div class="space-y-4">
                            <div>
                                <label class="form-label">Contract</label>
                                <select v-model="paymentForm.contract_id" required
                                    class="form-input">
                                    <option value="">Select contract...</option>
                                    <option v-for="c in contracts" :key="c.id" :value="c.id">
                                        {{ c.contract_number }} - {{ c.property_name }} (Balance: {{ formatMoney(c.balance) }})
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Amount (TSh)</label>
                                <input v-model="paymentForm.amount" type="number" required min="1"
                                    class="form-input"
                                    placeholder="Enter amount">
                            </div>
                            <div>
                                <label class="form-label">M-Pesa Phone Number</label>
                                <input v-model="paymentForm.phone" type="tel" required
                                    class="form-input"
                                    placeholder="e.g. 0712345678">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showPaymentModal = false" class="btn-secondary">Cancel</button>
                            <button type="submit" :disabled="paying" class="btn-primary">
                                {{ paying ? 'Processing...' : 'Pay via M-Pesa' }}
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
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

defineProps({ payments: Array, contracts: Array });

const showPaymentModal = ref(false);
const paying = ref(false);
const paymentForm = ref({ contract_id: '', amount: '', phone: '' });

function submitPayment() {
    paying.value = true;
    router.post('/client/pay', paymentForm.value, {
        preserveScroll: true,
        onFinish: () => {
            paying.value = false;
            showPaymentModal.value = false;
        },
    });
}
</script>

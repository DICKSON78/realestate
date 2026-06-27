<template>
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">Payment History</h2>
            <button v-if="contracts?.length" @click="showPaymentModal = true"
                class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 transition-all flex items-center gap-2">
                <i class="fas fa-mobile-alt"></i> Make Payment
            </button>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table re-table-light">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Contract</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="pmt in payments" :key="pmt.id" class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-5 text-sm font-semibold text-gray-900">{{ pmt.reference_number || '#' + pmt.id }}</td>
                            <td class="py-4 px-5 text-sm text-gray-500">
                                {{ pmt.contract?.contract_number || '-' }}<br>
                                <span class="text-xs text-gray-400">{{ pmt.contract?.property?.name }}</span>
                            </td>
                            <td class="py-4 px-5 text-sm font-bold text-maroon-800">{{ formatMoney(pmt.amount) }}</td>
                            <td class="py-4 px-5 text-sm text-gray-500">{{ formatDate(pmt.payment_date) }}</td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium capitalize">
                                    {{ (pmt.payment_method || 'cash').replace('_', ' ') }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(pmt.status)">{{ pmt.status }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <a :href="'/client/payments/' + pmt.id + '/receipt'" target="_blank"
                                    class="text-maroon-600 hover:text-maroon-800 text-sm" title="Download Receipt">
                                    <i class="fas fa-receipt"></i>
                                </a>
                            </td>
                        </tr>
                        <tr v-if="!payments?.length">
                            <td colspan="7" class="py-16 px-5 text-center">
                                <i class="fas fa-coins text-4xl text-gray-300 mb-3"></i>
                                <h3 class="text-base font-semibold text-gray-500">No Payments</h3>
                                <p class="text-sm text-gray-400 mt-1">No payments recorded yet.</p>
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">Contract</label>
                                <select v-model="paymentForm.contract_id" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                                    <option value="">Select contract...</option>
                                    <option v-for="c in contracts" :key="c.id" :value="c.id">
                                        {{ c.contract_number }} - {{ c.property_name }} (Balance: {{ formatMoney(c.balance) }})
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (TSh)</label>
                                <input v-model="paymentForm.amount" type="number" required min="1"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    placeholder="Enter amount">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">M-Pesa Phone Number</label>
                                <input v-model="paymentForm.phone" type="tel" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    placeholder="e.g. 0712345678">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showPaymentModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" :disabled="paying" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 disabled:opacity-50">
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

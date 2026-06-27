<template>
    <div>
        <div v-if="contracts?.length" class="space-y-3">
            <div v-for="c in contracts" :key="c.id" class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-sm transition-all">
                <div class="p-5">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-4">
                        <div>
                            <div class="flex items-center gap-3">
                                <h3 class="text-base font-bold text-gray-900">{{ c.contract_number }}</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(c.status)">{{ c.status }}</span>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">{{ c.property?.name }} &middot; {{ formatDate(c.start_date) }}</p>
                        </div>
                        <p class="text-lg font-bold text-maroon-800">{{ formatMoney(c.total_amount) }}</p>
                    </div>

                    <div class="border-t border-gray-100 pt-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-500">Payment Progress</span>
                            <span class="text-sm font-semibold text-gray-900">{{ c.total_paid ? Math.round((c.total_paid / c.total_amount) * 100) : 0 }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-maroon-800 to-maroon-600 h-2 rounded-full transition-all duration-500" :style="'width: ' + (c.total_paid ? Math.min((c.total_paid / c.total_amount) * 100, 100) : 0) + '%'"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-xs text-gray-400">
                            <span>Paid: {{ formatMoney(c.total_paid || 0) }}</span>
                            <span>Balance: {{ formatMoney((c.total_amount - (c.total_paid || 0))) }}</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4 flex gap-2">
                        <Link :href="'/client/contracts/' + c.id"
                            class="px-4 py-2 text-sm font-medium text-maroon-800 bg-maroon-50 rounded-lg hover:bg-maroon-100 transition-all flex items-center gap-2">
                            <i class="fas fa-eye"></i> View Details
                        </Link>
                        <button v-if="c.total_amount - (c.total_paid || 0) > 0" @click="openPayment(c)"
                            class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 transition-all flex items-center gap-2">
                            <i class="fas fa-mobile-alt"></i> Make Payment
                        </button>
                    </div>

                    <div v-if="c.payments?.length" class="border-t border-gray-100 pt-4 mt-4">
                        <details class="group">
                            <summary class="flex items-center gap-2 cursor-pointer text-sm font-medium text-gray-600 hover:text-maroon-800 transition-colors">
                                <i class="fas fa-chevron-right text-xs group-open:rotate-90 transition-transform"></i>
                                Payments ({{ c.payments.length }})
                            </summary>
                            <div class="mt-3 space-y-2">
                                <div v-for="pmt in c.payments" :key="pmt.id" class="flex items-center justify-between py-2.5 px-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ formatMoney(pmt.amount) }}</p>
                                        <p class="text-xs text-gray-500">{{ formatDate(pmt.payment_date) }} &middot; {{ pmt.payment_method }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(pmt.status)">{{ pmt.status }}</span>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <i class="fas fa-file-signature text-5xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-500">No Contracts</h3>
            <p class="text-sm text-gray-400 mt-1">You have no contracts yet. Browse properties to get started.</p>
        </div>

        <Teleport to="body">
            <div v-if="showPaymentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showPaymentModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showPaymentModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Make Payment</h3>
                        <button @click="showPaymentModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <p class="text-sm text-gray-600 mb-1">Contract: <strong>{{ payingContract?.contract_number }}</strong></p>
                    <p class="text-sm text-gray-600 mb-4">Property: <strong>{{ payingContract?.property?.name }}</strong></p>
                    <form @submit.prevent="submitPayment">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (TSh)</label>
                                <input v-model="paymentForm.amount" type="number" required min="1"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    :placeholder="'Min: ' + (payingContract ? (payingContract.total_amount - (payingContract.total_paid || 0)).toLocaleString() : '0')">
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
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

defineProps({ contracts: Array });

const showPaymentModal = ref(false);
const payingContract = ref(null);
const paying = ref(false);
const paymentForm = ref({ amount: '', phone: '' });

function openPayment(contract) {
    payingContract.value = contract;
    paymentForm.value = { amount: '', phone: '' };
    showPaymentModal.value = true;
}

function submitPayment() {
    paying.value = true;
    router.post('/client/pay', {
        contract_id: payingContract.value.id,
        amount: paymentForm.value.amount,
        phone: paymentForm.value.phone,
    }, {
        preserveScroll: true,
        onFinish: () => {
            paying.value = false;
            showPaymentModal.value = false;
        },
    });
}
</script>

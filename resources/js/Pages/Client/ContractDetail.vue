<template>
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center gap-3 mb-6">
            <Link href="/client/contracts" class="w-9 h-9 rounded-full flex items-center justify-center text-gray-400 hover:text-maroon-800 hover:bg-gray-100 transition-all"><i class="fas fa-arrow-left"></i></Link>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Contract {{ contract?.contract_number }}</h1>
                <p class="text-sm text-gray-500">View contract details and installment schedule</p>
            </div>
        </div>

        <div v-if="contract" class="space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-gray-900">{{ contract.contract_number }}</h2>
                            <p class="text-sm text-gray-500 mt-0.5">{{ contract.property?.name }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="statusClass(contract.status)">{{ contract.status }}</span>
                    </div>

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
                            <p class="text-sm font-bold text-maroon-800">{{ formatMoney(contract.total_amount) }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-xs text-gray-500">Paid</p>
                            <p class="text-sm font-bold text-green-600">{{ formatMoney(contract.total_paid) }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-xs text-gray-500">Balance</p>
                            <p class="text-sm font-bold text-amber-600">{{ formatMoney(contract.balance) }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 text-center">
                            <p class="text-xs text-gray-500">Deposit</p>
                            <p class="text-sm font-bold text-gray-900">{{ formatMoney(contract.deposit_amount) }}</p>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-5 pt-4 border-t border-gray-100">
                        <a :href="'/client/contracts/' + contract.id + '/pdf'" target="_blank"
                            class="px-4 py-2 text-sm font-medium text-maroon-800 border border-maroon-200 rounded-lg hover:bg-maroon-50"><i class="fas fa-download mr-1"></i> Download PDF</a>
                    </div>
                </div>
            </div>

            <div v-if="contract.installment_plan" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-base font-bold text-gray-900 mb-1">Installment Schedule</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        {{ contract.installment_plan.number_of_installments }} installments of {{ formatMoney(contract.installment_plan.installment_amount) }} {{ contract.installment_plan.frequency }}
                    </p>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                    <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                    <th class="py-3 px-4 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="py-3 px-4 text-right text-xs font-medium text-gray-500 uppercase">Paid</th>
                                    <th class="py-3 px-4 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="inst in contract.installment_plan.installments" :key="inst.id" class="hover:bg-gray-50 transition-colors">
                                    <td class="py-3 px-4 font-medium text-gray-900">{{ inst.installment_number }}</td>
                                    <td class="py-3 px-4 text-gray-500">{{ formatDate(inst.due_date) }}</td>
                                    <td class="py-3 px-4 text-right font-medium text-gray-900">{{ formatMoney(inst.amount) }}</td>
                                    <td class="py-3 px-4 text-right text-gray-500">{{ formatMoney(inst.paid_amount) }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" :class="statusClass(inst.status)">{{ inst.status }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div v-if="contract.payments?.length" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-base font-bold text-gray-900 mb-4">Payment History</h3>
                    <div class="space-y-2">
                        <div v-for="pmt in contract.payments" :key="pmt.id"
                            class="flex items-center justify-between py-3 px-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ formatMoney(pmt.amount) }}</p>
                                <p class="text-xs text-gray-400">{{ formatDate(pmt.payment_date) }} &middot; {{ pmt.payment_method }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium" :class="statusClass(pmt.status)">{{ pmt.status }}</span>
                                <a :href="'/client/payments/' + pmt.id + '/receipt'" target="_blank"
                                    class="text-xs text-maroon-800 hover:underline"><i class="fas fa-receipt"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="contract.documents?.length" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-base font-bold text-gray-900 mb-4">Contract Documents</h3>
                    <div class="space-y-2">
                        <div v-for="doc in contract.documents" :key="doc.id"
                            class="flex items-center justify-between py-3 px-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-file-alt text-gray-400"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ doc.name }}</p>
                                    <p class="text-xs text-gray-400">{{ doc.type?.replace('_', ' ') }}</p>
                                </div>
                            </div>
                            <a v-if="doc.path" :href="'/storage/' + doc.path" target="_blank"
                                class="text-xs text-maroon-800 hover:underline"><i class="fas fa-download"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

const props = defineProps({ contract: Object });

const pct = computed(() => {
    if (!props.contract?.total_amount) return 0;
    return Math.min(Math.round((props.contract.total_paid / props.contract.total_amount) * 100), 100);
});
</script>

<template>
    <div class="max-w-4xl mx-auto space-y-6">
        <PageHeader :title="'Contract ' + (contract?.contract_number || '')" subtitle="View contract details and installment schedule" icon="file-signature" back="/client/contracts" />

        <div v-if="contract" class="space-y-6">
            <div class="section-card">
                <div class="section-card-header">
                    <div class="section-icon bg-maroon-100">
                        <i class="fas fa-file-signature text-maroon-800"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">{{ contract.contract_number }}</h3>
                        <p class="section-subtitle-text">{{ contract.property?.name }}</p>
                    </div>
                    <span class="badge ml-auto" :class="statusClass(contract.status)">{{ contract.status }}</span>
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
                        <a :href="'/client/contracts/' + contract.id + '/pdf'" target="_blank" class="btn-secondary"><i class="fas fa-download mr-1"></i> Download PDF</a>
                    </div>
                </div>
            </div>

            <div v-if="contract.installment_plan" class="section-card">
                <div class="section-card-header">
                    <div class="section-icon bg-blue-100">
                        <i class="fas fa-calendar-week text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">Installment Schedule</h3>
                        <p class="section-subtitle-text">
                            {{ contract.installment_plan.number_of_installments }} installments of {{ formatMoney(contract.installment_plan.installment_amount) }} {{ contract.installment_plan.frequency }}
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
                            <tr v-for="inst in contract.installment_plan.installments" :key="inst.id">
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

            <div v-if="contract.payments?.length" class="section-card">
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
                    <div v-for="pmt in contract.payments" :key="pmt.id"
                        class="flex items-center justify-between py-3 px-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ formatMoney(pmt.amount) }}</p>
                            <p class="text-xs text-gray-400">{{ formatDate(pmt.payment_date) }} &middot; {{ pmt.payment_method }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="badge" :class="statusClass(pmt.status)">{{ pmt.status }}</span>
                            <a :href="'/client/payments/' + pmt.id + '/receipt'" target="_blank"
                                class="text-xs text-maroon-800 hover:underline"><i class="fas fa-receipt"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="contract.documents?.length" class="section-card">
                <div class="section-card-header">
                    <div class="section-icon bg-purple-100">
                        <i class="fas fa-file-alt text-purple-600"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">Contract Documents</h3>
                        <p class="section-subtitle-text">Supporting documents for this contract</p>
                    </div>
                </div>
                <div class="p-6 space-y-2">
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
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ contract: Object });

const pct = computed(() => {
    if (!props.contract?.total_amount) return 0;
    return Math.min(Math.round((props.contract.total_paid / props.contract.total_amount) * 100), 100);
});
</script>

<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/contracts" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Contracts
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-file-signature text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ contract.contract_number }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-tag mr-1"></i>{{ contract.type }}</span>
                            <span class="text-white/70">{{ formatDate(contract.start_date) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Contract Info</h3>
                            <p class="text-sm text-gray-600">Terms and dates</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Type</span>
                            <span class="text-sm font-medium text-gray-900 capitalize">{{ contract.type }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-maroon-50 rounded-lg border border-maroon-200">
                            <span class="text-sm font-semibold text-gray-900">Total Amount</span>
                            <span class="text-base font-black text-maroon-800">{{ formatMoney(contract.total_amount) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Deposit</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatMoney(contract.deposit_amount) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Start Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(contract.start_date) }}</span>
                        </div>
                        <div v-if="contract.end_date" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">End Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(contract.end_date) }}</span>
                        </div>
                        <div v-if="contract.signed_date" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Signed Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(contract.signed_date) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Client</h3>
                            <p class="text-sm text-gray-600">Buyer / Tenant</p>
                        </div>
                    </div>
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

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-building text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Property</h3>
                            <p class="text-sm text-gray-600">Subject property</p>
                        </div>
                    </div>
                    <p class="font-semibold text-gray-900 mb-1">{{ contract.property?.name }}</p>
                    <p class="text-sm font-bold text-maroon-800 mb-3">{{ formatMoney(contract.property?.price) }}</p>
                    <Link :href="`/properties/${contract.property?.id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                        View Property <i class="fas fa-arrow-right text-xs"></i>
                    </Link>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="re-table-wrap">
                    <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="h-10 w-10 bg-gold-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-money-bill-wave text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Payments</h3>
                            <p class="text-sm text-gray-600">Payment history for this contract</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ contract.payments?.length || 0 }} payments</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="pmt in contract.payments" :key="pmt.id">
                                    <td class="re-td-muted">{{ formatDate(pmt.payment_date) }}</td>
                                    <td class="re-td-price">{{ formatMoney(pmt.amount) }}</td>
                                    <td class="re-td-muted capitalize">{{ pmt.payment_method?.replace('_', ' ') }}</td>
                                    <td class="re-td-muted">{{ pmt.reference_number || '-' }}</td>
                                    <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(pmt.status)">{{ pmt.status }}</span></td>
                                </tr>
                        <tr v-if="!contract.payments?.length">
                            <td colspan="5" class="re-table-empty">
                                <i class="fas fa-coins"></i>
                                <h3>No Payments</h3>
                                <p>No payments recorded yet.</p>
                            </td>
                        </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="re-table-wrap">
                    <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-calendar-alt text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Installment Plan</h3>
                            <p class="text-sm text-gray-600">Payment schedule</p>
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
                                            <th>#</th>
                                            <th>Due Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Paid Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr v-for="inst in contract.installment_plan.installments" :key="inst.id">
                                            <td class="re-td-bold">{{ inst.installment_number }}</td>
                                            <td class="re-td-muted">{{ formatDate(inst.due_date) }}</td>
                                            <td class="re-td-price">{{ formatMoney(inst.amount) }}</td>
                                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(inst.status)">{{ inst.status }}</span></td>
                                            <td class="re-td-muted">{{ inst.paid_date ? formatDate(inst.paid_date) : '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div v-else class="p-6 text-center">
                        <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                            <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Installment Plan</h3>
                        <p class="text-gray-500">No installment plan set up for this contract.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

defineProps({ contract: Object });
</script>

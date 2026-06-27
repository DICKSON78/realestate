<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/payments" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Payments
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ formatMoney(payment.amount) }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-calendar mr-1"></i>{{ formatDate(payment.payment_date) }}</span>
                            <span class="text-white/70"><i class="fas fa-credit-card mr-1"></i>{{ payment.payment_method?.replace('_', ' ') }}</span>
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
                            <h3 class="text-lg font-bold text-gray-900">Payment Info</h3>
                            <p class="text-sm text-gray-600">Transaction details</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Reference</span>
                            <span class="text-sm font-medium text-gray-900">{{ payment.reference_number || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-maroon-50 rounded-lg border border-maroon-200">
                            <span class="text-sm font-semibold text-gray-900">Amount</span>
                            <span class="text-base font-black text-maroon-800">{{ formatMoney(payment.amount) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Method</span>
                            <span class="text-sm font-medium text-gray-900 capitalize">{{ payment.payment_method?.replace('_', ' ') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(payment.payment_date) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Status</span>
                            <span class="text-sm font-medium"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(payment.status)">{{ payment.status }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Client</h3>
                            <p class="text-sm text-gray-600">Payer information</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-lg font-bold text-blue-600 flex-shrink-0">
                            {{ (payment.contract?.client?.first_name?.[0] || '?') + (payment.contract?.client?.last_name?.[0] || '') }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ payment.contract?.client?.first_name }} {{ payment.contract?.client?.last_name }}</p>
                            <p class="text-sm text-gray-500">{{ payment.contract?.client?.phone }}</p>
                        </div>
                        <Link v-if="payment.contract?.client" :href="`/clients/${payment.contract.client.id}`" class="ml-auto inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                            View Profile <i class="fas fa-arrow-right text-xs"></i>
                        </Link>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-signature text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Contract</h3>
                            <p class="text-sm text-gray-600">Related contract</p>
                        </div>
                    </div>
                    <p class="font-semibold text-gray-900 mb-1">{{ payment.contract?.contract_number }}</p>
                    <p class="text-sm text-gray-500 mb-1">{{ payment.contract?.property?.name }}</p>
                    <Link :href="`/contracts/${payment.contract_id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                        View Contract <i class="fas fa-arrow-right text-xs"></i>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

defineProps({ payment: Object });
</script>

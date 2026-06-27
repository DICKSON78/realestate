<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/accounting" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Accounting
            </Link>
        </div>

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Balance Sheet</h1>
            <p class="text-gray-600 mt-1">As of {{ new Date().toLocaleDateString() }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-building text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Assets</h3>
                    <p class="text-sm text-gray-600">What the business owns</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Property Holdings</span><span class="text-sm font-medium text-gray-900">{{ formatMoney(report.assets.property_holdings) }}</span></div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Cash Received (Verified Payments)</span><span class="text-sm font-medium text-gray-900">{{ formatMoney(report.assets.cash_received) }}</span></div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Accounts Receivable (Outstanding)</span><span class="text-sm font-medium text-gray-900">{{ formatMoney(report.assets.accounts_receivable) }}</span></div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg"><span class="font-bold text-gray-900">Total Assets</span><span class="font-bold text-lg text-blue-700">{{ formatMoney(report.assets.total_assets) }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-credit-card text-orange-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Liabilities</h3>
                    <p class="text-sm text-gray-600">What the business owes</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Unverified Payments (Pending)</span><span class="text-sm font-medium text-orange-600">{{ formatMoney(report.liabilities.pending_payments) }}</span></div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Unpaid Payroll</span><span class="text-sm font-medium text-orange-600">{{ formatMoney(report.liabilities.unpaid_payroll) }}</span></div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Unpaid Commissions</span><span class="text-sm font-medium text-orange-600">{{ formatMoney(report.liabilities.unpaid_commissions) }}</span></div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg"><span class="font-bold text-gray-900">Total Liabilities</span><span class="font-bold text-lg text-orange-700">{{ formatMoney(report.liabilities.total_liabilities) }}</span></div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 rounded-xl p-6 text-white">
            <div class="flex items-center gap-2 mb-4">
                <div class="h-8 w-8 bg-white/20 rounded-lg flex items-center justify-center"><i class="fas fa-scale-balanced text-white"></i></div>
                <p class="text-white/70 text-sm font-medium uppercase tracking-wider">Equity</p>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-lg font-medium">Equity (Assets - Liabilities)</span>
                <span class="text-3xl font-bold">{{ formatMoney(report.equity) }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
defineProps({ report: Object });
</script>

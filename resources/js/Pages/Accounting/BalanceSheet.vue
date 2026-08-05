<template>
    <div class="space-y-6">
        <PageHeader title="Balance Sheet" subtitle="As of {{ new Date().toLocaleDateString() }}" icon="scale-balanced" back="/accounting" />

        <div class="section-card p-6">
            <div class="flex items-center mb-6">
                <div class="section-icon bg-blue-100 mr-3">
                    <i class="fas fa-building text-blue-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Assets</h3>
                    <p class="section-subtitle-text">What the business owns</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="kv-row"><span class="k">Property Holdings</span><span class="v">{{ formatMoney(report.assets.property_holdings) }}</span></div>
                <div class="kv-row"><span class="k">Cash Received (Verified Payments)</span><span class="v">{{ formatMoney(report.assets.cash_received) }}</span></div>
                <div class="kv-row"><span class="k">Accounts Receivable (Outstanding)</span><span class="v">{{ formatMoney(report.assets.accounts_receivable) }}</span></div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg"><span class="font-bold text-gray-900">Total Assets</span><span class="font-bold text-lg text-blue-700">{{ formatMoney(report.assets.total_assets) }}</span></div>
            </div>
        </div>

        <div class="section-card p-6">
            <div class="flex items-center mb-6">
                <div class="section-icon bg-orange-100 mr-3">
                    <i class="fas fa-credit-card text-orange-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Liabilities</h3>
                    <p class="section-subtitle-text">What the business owes</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="kv-row"><span class="k">Unverified Payments (Pending)</span><span class="v text-orange-600">{{ formatMoney(report.liabilities.pending_payments) }}</span></div>
                <div class="kv-row"><span class="k">Unpaid Payroll</span><span class="v text-orange-600">{{ formatMoney(report.liabilities.unpaid_payroll) }}</span></div>
                <div class="kv-row"><span class="k">Unpaid Commissions</span><span class="v text-orange-600">{{ formatMoney(report.liabilities.unpaid_commissions) }}</span></div>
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
import PageHeader from '../../Components/PageHeader.vue';
defineProps({ report: Object });
</script>

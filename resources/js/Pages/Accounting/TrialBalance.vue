<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/accounting" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Accounting
            </Link>
        </div>

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Trial Balance</h1>
            <p class="text-gray-600 mt-1">As of {{ new Date().toLocaleDateString() }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-book text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Account Balances</h3>
                    <p class="text-sm text-gray-600">All accounts with debit and credit balances</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th>Type</th>
                            <th class="text-right">Debit</th>
                            <th class="text-right">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="a in accounts" :key="a.account">
                            <td class="re-td-bold">{{ a.account }}</td>
                            <td class="px-5 py-3.5"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="typeClass(a.type)">{{ a.type }}</span></td>
                            <td class="re-td-price">{{ a.debit > 0 ? formatMoney(a.debit) : '-' }}</td>
                            <td class="re-td-price">{{ a.credit > 0 ? formatMoney(a.credit) : '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="border-t-2 border-gray-200 bg-gray-50 px-5 py-3.5 flex justify-between font-bold text-sm">
                <span class="text-gray-900">Totals</span>
                <span class="text-blue-700">{{ formatMoney(totals.debit) }}</span>
                <span class="text-blue-700">{{ formatMoney(totals.credit) }}</span>
            </div>
            <div v-if="totals.debit !== totals.credit" class="bg-red-50 px-5 py-3 text-red-600 text-sm border-t border-red-100">
                <i class="fas fa-exclamation-triangle mr-2"></i> Out of balance by {{ formatMoney(Math.abs(totals.debit - totals.credit)) }}
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

defineProps({ accounts: Array, totals: Object });

function typeClass(type) {
    const map = { Asset: 'bg-blue-100 text-blue-700', Liability: 'bg-orange-100 text-orange-700', Revenue: 'bg-green-100 text-green-700', Expense: 'bg-red-100 text-red-700' };
    return map[type] || 'bg-gray-100 text-gray-700';
}
</script>

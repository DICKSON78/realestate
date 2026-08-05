<template>
    <div class="space-y-6">
        <PageHeader title="Trial Balance" subtitle="As of {{ new Date().toLocaleDateString() }}" icon="list" back="/accounting" />

        <div class="re-table-wrap">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="section-icon bg-maroon-100 mr-3">
                    <i class="fas fa-book text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Account Balances</h3>
                    <p class="section-subtitle-text">All accounts with debit and credit balances</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Account</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-layer-group w-3.5 text-maroon-500"></i>Type</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-arrow-up w-3.5 text-maroon-500"></i>Debit</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-arrow-down w-3.5 text-maroon-500"></i>Credit</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="a in accounts" :key="a.account">
                            <td class="re-td-bold">{{ a.account }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="typeClass(a.type)">{{ a.type }}</span></td>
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
import PageHeader from '../../Components/PageHeader.vue';

defineProps({ accounts: Array, totals: Object });

function typeClass(type) {
    const map = { Asset: 'bg-blue-100 text-blue-700', Liability: 'bg-orange-100 text-orange-700', Revenue: 'bg-green-100 text-green-700', Expense: 'bg-red-100 text-red-700' };
    return map[type] || 'bg-gray-100 text-gray-700';
}
</script>

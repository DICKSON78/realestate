<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/accounting" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Accounting
            </Link>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Cash Flow Statement</h1>
                <p class="text-gray-600 mt-1">{{ year }}</p>
            </div>
            <div class="flex gap-2">
                <input v-model="filterYear" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                <button @click="applyFilter" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all text-sm">View</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Inflow</p>
                        <p class="mt-1 text-2xl font-bold text-green-700">{{ formatMoney(totals.inflow) }}</p>
                    </div>
                    <div class="stat-icon bg-green-100"><i class="fas fa-arrow-down text-green-600 text-xl"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Outflow</p>
                        <p class="mt-1 text-2xl font-bold text-red-700">{{ formatMoney(totals.outflow) }}</p>
                    </div>
                    <div class="stat-icon bg-red-100"><i class="fas fa-arrow-up text-red-600 text-xl"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Net Cash Flow</p>
                        <p class="mt-1 text-2xl font-bold" :class="totals.net >= 0 ? 'text-green-700' : 'text-red-700'">{{ formatMoney(totals.net) }}</p>
                    </div>
                    <div class="stat-icon" :class="totals.net >= 0 ? 'bg-green-100' : 'bg-red-100'">
                        <i class="fas fa-chart-line text-xl" :class="totals.net >= 0 ? 'text-green-600' : 'text-red-600'"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="h-10 w-10 bg-cyan-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-calendar text-cyan-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Monthly Breakdown</h3>
                    <p class="text-sm text-gray-600">Cash flow by month</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th class="text-right">Inflow</th>
                            <th class="text-right">Outflow</th>
                            <th class="text-right">Net</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="m in monthly" :key="m.month">
                            <td class="re-td-bold">{{ m.month }}</td>
                            <td class="re-td-price text-green-600">{{ formatMoney(m.inflow) }}</td>
                            <td class="re-td-price text-red-600">{{ formatMoney(m.outflow) }}</td>
                            <td class="re-td-price font-bold" :class="m.net >= 0 ? 'text-green-700' : 'text-red-700'">{{ formatMoney(m.net) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="border-t-2 border-gray-200 bg-gray-50 px-5 py-3.5 flex justify-between font-bold text-sm">
                <span class="text-gray-900">Annual Total</span>
                <span class="text-green-700">{{ formatMoney(totals.inflow) }}</span>
                <span class="text-red-700">{{ formatMoney(totals.outflow) }}</span>
                <span :class="totals.net >= 0 ? 'text-green-700' : 'text-red-700'">{{ formatMoney(totals.net) }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

const props = defineProps({ monthly: Array, totals: Object, year: [String, Number] });
const filterYear = ref(String(props.year));

function applyFilter() { router.get('/accounting/cash-flow', { year: filterYear.value }); }
</script>

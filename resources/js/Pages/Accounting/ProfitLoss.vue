<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/accounting" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Accounting
            </Link>
        </div>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profit & Loss Statement</h1>
                <p class="text-gray-600 mt-1">Period: {{ report.period }} | Year: {{ report.year }}</p>
            </div>
            <div class="flex gap-2">
                <input v-model="filterPeriod" type="month" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                <button @click="applyFilter" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all text-sm">View</button>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-arrow-down text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Revenue</h3>
                    <p class="text-sm text-gray-600">Income from operations</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Contract Payments Collected</span><span class="text-sm font-bold text-green-700">{{ formatMoney(report.revenue.payment_collections) }}</span></div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg"><span class="font-bold text-gray-900">Total Revenue</span><span class="font-bold text-lg text-green-700">{{ formatMoney(report.revenue.total_revenue) }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-arrow-up text-red-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Expenses</h3>
                    <p class="text-sm text-gray-600">Operating and administrative costs</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Operating Expenses</span><span class="text-sm font-medium text-red-600">{{ formatMoney(report.expenses.operating_expenses) }}</span></div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Salary & Payroll Expense</span><span class="text-sm font-medium text-red-600">{{ formatMoney(report.expenses.salary_expense) }}</span></div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Commission Expense</span><span class="text-sm font-medium text-red-600">{{ formatMoney(report.expenses.commission_expense) }}</span></div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg"><span class="font-bold text-gray-900">Total Expenses</span><span class="font-bold text-lg text-red-700">{{ formatMoney(report.expenses.total_expenses) }}</span></div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 rounded-xl p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-white/70 text-sm font-medium uppercase tracking-wider">Net {{ report.net_profit >= 0 ? 'Profit' : 'Loss' }}</p>
                    <p class="text-3xl font-bold mt-1">{{ formatMoney(report.net_profit) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-white/70 text-sm font-medium uppercase tracking-wider">Net Margin</p>
                    <p class="text-2xl font-bold mt-1">{{ report.net_margin }}%</p>
                </div>
            </div>
        </div>

        <div v-if="categories.length" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-chart-pie text-purple-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Expense by Category</h3>
                    <p class="text-sm text-gray-600">Breakdown of operating expenses</p>
                </div>
            </div>
            <div class="space-y-3">
                <div v-for="c in categories" :key="c.category" class="flex items-center gap-3">
                    <span class="text-sm text-gray-600 w-36">{{ c.category }}</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden">
                        <div class="h-full bg-red-500 rounded-full transition-all" :style="{ width: categoryPct(c.total) + '%' }"></div>
                    </div>
                    <span class="text-sm font-bold w-24 text-right">{{ formatMoney(c.total) }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

const props = defineProps({ report: Object, categories: Array });
const filterPeriod = ref(props.report.period);

function applyFilter() { router.get('/accounting/profit-loss', { period: filterPeriod.value }); }
function categoryPct(val) {
    const total = props.categories.reduce((s, c) => s + Number(c.total), 0);
    return total > 0 ? (val / total) * 100 : 0;
}
</script>

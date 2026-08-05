<template>
    <div class="space-y-6">
        <PageHeader title="Profit & Loss Statement" subtitle="Period: {{ report.period }} | Year: {{ report.year }}" icon="percent" back="/accounting">
            <template #actions>
                <input v-model="filterPeriod" type="month" class="form-input !w-auto">
                <button @click="applyFilter" class="btn-primary">View</button>
            </template>
        </PageHeader>

        <div class="section-card p-6">
            <div class="flex items-center mb-6">
                <div class="section-icon bg-green-100 mr-3">
                    <i class="fas fa-arrow-down text-green-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Revenue</h3>
                    <p class="section-subtitle-text">Income from operations</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="kv-row"><span class="k">Contract Payments Collected</span><span class="v text-green-700">{{ formatMoney(report.revenue.payment_collections) }}</span></div>
                <hr class="border-gray-200">
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg"><span class="font-bold text-gray-900">Total Revenue</span><span class="font-bold text-lg text-green-700">{{ formatMoney(report.revenue.total_revenue) }}</span></div>
            </div>
        </div>

        <div class="section-card p-6">
            <div class="flex items-center mb-6">
                <div class="section-icon bg-red-100 mr-3">
                    <i class="fas fa-arrow-up text-red-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Expenses</h3>
                    <p class="section-subtitle-text">Operating and administrative costs</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="kv-row"><span class="k">Operating Expenses</span><span class="v text-red-600">{{ formatMoney(report.expenses.operating_expenses) }}</span></div>
                <div class="kv-row"><span class="k">Salary & Payroll Expense</span><span class="v text-red-600">{{ formatMoney(report.expenses.salary_expense) }}</span></div>
                <div class="kv-row"><span class="k">Commission Expense</span><span class="v text-red-600">{{ formatMoney(report.expenses.commission_expense) }}</span></div>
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

        <div v-if="categories.length" class="section-card p-6">
            <div class="flex items-center mb-6">
                <div class="section-icon bg-purple-100 mr-3">
                    <i class="fas fa-chart-pie text-purple-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Expense by Category</h3>
                    <p class="section-subtitle-text">Breakdown of operating expenses</p>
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
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ report: Object, categories: Array });
const filterPeriod = ref(props.report.period);

function applyFilter() { router.get('/accounting/profit-loss', { period: filterPeriod.value }); }
function categoryPct(val) {
    const total = props.categories.reduce((s, c) => s + Number(c.total), 0);
    return total > 0 ? (val / total) * 100 : 0;
}
</script>

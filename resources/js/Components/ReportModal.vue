<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-[9999]" @click.self="$emit('close')">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl transform transition-all duration-300" :class="show ? 'scale-100 opacity-100' : 'scale-95 opacity-0'">
                <div class="sticky top-0 bg-white px-6 py-5 rounded-t-2xl border-b border-gray-200 z-10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="h-12 w-12 rounded-xl flex items-center justify-center mr-3" :class="iconBg">
                                <i :class="`fas fa-${icon} text-xl ${iconColor}`"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ title }}</h3>
                                <p class="text-sm text-gray-600">{{ subtitle }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a :href="pdfUrl" target="_blank" class="px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 text-sm font-medium flex items-center gap-2">
                                <i class="fas fa-file-pdf"></i> Download PDF
                            </a>
                            <button type="button" @click="$emit('close')" class="text-gray-400 hover:text-gray-600 rounded-lg p-1.5 hover:bg-gray-100 transition-all duration-200"><i class="fas fa-times text-xl"></i></button>
                        </div>
                    </div>
                    <div v-if="params.length" class="flex flex-wrap gap-3 mt-3 pt-3 border-t border-gray-100">
                        <div v-for="p in params" :key="p.key" class="flex items-center gap-2">
                            <label class="text-xs font-medium text-gray-600">{{ p.label }}</label>
                            <input v-if="p.type === 'select'" v-model="filters[p.key]" :type="p.type" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-xs" @change="refreshData">
                            <input v-else v-model="filters[p.key]" :type="p.type" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-xs" @change="refreshData">
                        </div>
                    </div>
                </div>

                <div v-if="loading" class="flex items-center justify-center py-20">
                    <div class="text-center"><i class="fas fa-spinner fa-spin text-3xl text-maroon-800"></i><p class="mt-3 text-gray-500 text-sm">Loading report data...</p></div>
                </div>

                <div v-else class="p-6 space-y-6">
                    <!-- P&L -->
                    <div v-if="reportType === 'pnl' && data" class="space-y-6">
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Revenue</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.report.revenue.total_revenue) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Expenses</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.report.expenses.total_expenses) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Net Profit</p><p class="mt-1 text-2xl font-bold" :class="data.report.net_profit >= 0 ? 'text-gray-900' : 'text-red-600'">{{ formatMoney(data.report.net_profit) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Net Margin</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ data.report.net_margin }}%</p></div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="section-header">Revenue</div>
                            <div class="divide-y divide-gray-100">
                                <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Payment Collections</span><span class="font-medium text-gray-900">{{ formatMoney(data.report.revenue.payment_collections) }}</span></div>
                                <div class="flex justify-between px-5 py-3 text-sm font-bold bg-gray-50"><span>Total Revenue</span><span class="text-gray-900">{{ formatMoney(data.report.revenue.total_revenue) }}</span></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="section-header">Expenses</div>
                            <div class="divide-y divide-gray-100">
                                <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Operating Expenses</span><span class="font-medium text-gray-900">{{ formatMoney(data.report.expenses.operating_expenses) }}</span></div>
                                <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Salary Expense</span><span class="font-medium text-gray-900">{{ formatMoney(data.report.expenses.salary_expense) }}</span></div>
                                <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Commission Expense</span><span class="font-medium text-gray-900">{{ formatMoney(data.report.expenses.commission_expense) }}</span></div>
                                <div class="flex justify-between px-5 py-3 text-sm font-bold bg-gray-50"><span>Total Expenses</span><span class="text-gray-900">{{ formatMoney(data.report.expenses.total_expenses) }}</span></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5" v-if="data.categories?.length">
                            <h4 class="font-bold text-gray-900 mb-4">Expense by Category</h4>
                            <div class="h-[200px]"><canvas ref="pnlChartRef"></canvas></div>
                        </div>
                    </div>

                    <!-- Balance Sheet -->
                    <div v-if="reportType === 'balance-sheet' && data" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Assets</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.report.assets.total_assets) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Liabilities</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.report.liabilities.total_liabilities) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Equity</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.report.equity) }}</p></div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                                <div class="section-header">Assets</div>
                                <div class="divide-y divide-gray-100">
                                    <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Property Holdings</span><span class="font-medium">{{ formatMoney(data.report.assets.property_holdings) }}</span></div>
                                    <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Cash Received</span><span class="font-medium">{{ formatMoney(data.report.assets.cash_received) }}</span></div>
                                    <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Accounts Receivable</span><span class="font-medium">{{ formatMoney(data.report.assets.accounts_receivable) }}</span></div>
                                    <div class="flex justify-between px-5 py-3 text-sm font-bold bg-gray-50"><span>Total Assets</span><span class="text-gray-900">{{ formatMoney(data.report.assets.total_assets) }}</span></div>
                                </div>
                            </div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                                <div class="section-header">Liabilities</div>
                                <div class="divide-y divide-gray-100">
                                    <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Pending Payments</span><span class="font-medium">{{ formatMoney(data.report.liabilities.pending_payments) }}</span></div>
                                    <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Unpaid Payroll</span><span class="font-medium">{{ formatMoney(data.report.liabilities.unpaid_payroll) }}</span></div>
                                    <div class="flex justify-between px-5 py-3 text-sm"><span class="text-gray-600">Unpaid Commissions</span><span class="font-medium">{{ formatMoney(data.report.liabilities.unpaid_commissions) }}</span></div>
                                    <div class="flex justify-between px-5 py-3 text-sm font-bold bg-gray-50"><span>Total Liabilities</span><span class="text-gray-900">{{ formatMoney(data.report.liabilities.total_liabilities) }}</span></div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5"><div class="h-[200px]"><canvas ref="bsChartRef"></canvas></div></div>
                    </div>

                    <!-- Trial Balance -->
                    <div v-if="reportType === 'trial-balance' && data" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Debits</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.totals.debit) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Credits</p><p class="mt-1 text-2xl font-bold" :class="Math.abs(data.totals.debit - data.totals.credit) < 1 ? 'text-gray-900' : 'text-red-600'">{{ formatMoney(data.totals.credit) }}</p></div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="section-header">Account Balances</div>
                            <div class="overflow-x-auto"><table class="re-table">
                                <thead><tr><th>Account</th><th>Type</th><th class="text-right">Debit</th><th class="text-right">Credit</th></tr></thead>
                                <tbody>
                                    <tr v-for="a in data.accounts" :key="a.account">
                                        <td class="re-td-bold">{{ a.account }}</td>
                                        <td class="px-5 py-3.5"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">{{ a.type }}</span></td>
                                        <td class="re-td-price">{{ a.debit > 0 ? formatMoney(a.debit) : '-' }}</td>
                                        <td class="re-td-price">{{ a.credit > 0 ? formatMoney(a.credit) : '-' }}</td>
                                    </tr>
                                </tbody>
                            </table></div>
                            <div class="border-t-2 border-gray-200 bg-gray-50 px-5 py-3.5 flex justify-between font-bold text-sm">
                                <span class="text-gray-900">Totals</span><span class="text-gray-900">{{ formatMoney(data.totals.debit) }}</span><span class="text-gray-900">{{ formatMoney(data.totals.credit) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cash Flow -->
                    <div v-if="reportType === 'cash-flow' && data" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Inflow</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.totals.inflow) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Total Outflow</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(data.totals.outflow) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"><p class="text-xs text-gray-500 font-medium">Net Cash Flow</p><p class="mt-1 text-2xl font-bold" :class="data.totals.net >= 0 ? 'text-gray-900' : 'text-red-600'">{{ formatMoney(data.totals.net) }}</p></div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5"><div class="h-[200px]"><canvas ref="cfChartRef"></canvas></div></div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="section-header">Monthly Breakdown</div>
                            <div class="overflow-x-auto"><table class="re-table">
                                <thead><tr><th>Month</th><th class="text-right">Inflow</th><th class="text-right">Outflow</th><th class="text-right">Net</th></tr></thead>
                                <tbody>
                                    <tr v-for="m in data.monthly" :key="m.month">
                                        <td class="re-td-bold">{{ formatMonth(m.month) }}</td>
                                        <td class="re-td-price text-gray-900">{{ formatMoney(m.inflow) }}</td>
                                        <td class="re-td-price text-gray-900">{{ formatMoney(m.outflow) }}</td>
                                        <td class="re-td-price font-bold" :class="m.net >= 0 ? 'text-gray-900' : 'text-red-600'">{{ formatMoney(m.net) }}</td>
                                    </tr>
                                </tbody>
                            </table></div>
                        </div>
                    </div>

                    <!-- Payroll -->
                    <div v-if="reportType === 'payroll' && data" class="space-y-6">
                        <div class="grid grid-cols-5 gap-3">
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-3 text-center"><p class="text-xs text-gray-500 font-medium uppercase">Gross</p><p class="text-lg font-bold text-gray-900 mt-1">{{ formatMoney(data.annualTotals.gross) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-3 text-center"><p class="text-xs text-gray-500 font-medium uppercase">Net</p><p class="text-lg font-bold text-gray-900 mt-1">{{ formatMoney(data.annualTotals.net) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-3 text-center"><p class="text-xs text-gray-500 font-medium uppercase">PAYE</p><p class="text-lg font-bold text-gray-900 mt-1">{{ formatMoney(data.annualTotals.paye) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-3 text-center"><p class="text-xs text-gray-500 font-medium uppercase">NSSF</p><p class="text-lg font-bold text-gray-900 mt-1">{{ formatMoney(data.annualTotals.nssf) }}</p></div>
                            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-3 text-center"><p class="text-xs text-gray-500 font-medium uppercase">NHIF</p><p class="text-lg font-bold text-gray-900 mt-1">{{ formatMoney(data.annualTotals.nhif) }}</p></div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5"><div class="h-[200px]"><canvas ref="prChartRef"></canvas></div></div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="section-header">Monthly Payroll</div>
                            <div class="overflow-x-auto"><table class="re-table">
                                <thead><tr><th>Period</th><th class="text-right">Employees</th><th class="text-right">Gross</th><th class="text-right">Net</th><th class="text-right">PAYE</th></tr></thead>
                                <tbody>
                                    <tr v-for="m in data.monthly" :key="m.period">
                                        <td class="re-td-bold">{{ m.period }}</td>
                                        <td class="px-5 py-3.5 text-right">{{ m.employee_count }}</td>
                                        <td class="re-td-price">{{ formatMoney(m.total_gross) }}</td>
                                        <td class="re-td-price text-gray-900">{{ formatMoney(m.total_net) }}</td>
                                        <td class="re-td-price text-gray-900">{{ formatMoney(m.total_paye) }}</td>
                                    </tr>
                                </tbody>
                            </table></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, watch, computed, nextTick, onUnmounted } from 'vue'
import { formatMoney } from '../helpers.js'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

const props = defineProps({
    show: Boolean,
    reportType: String,
    title: { type: String, default: 'Report' },
    subtitle: { type: String, default: '' },
    icon: { type: String, default: 'chart-bar' },
    iconBg: { type: String, default: 'bg-maroon-100' },
    iconColor: { type: String, default: 'text-maroon-800' },
    endpoint: String,
    params: { type: Array, default: () => [] },
})

const emit = defineEmits(['close'])

const data = ref(null)
const loading = ref(false)
const filters = ref({})

const pnlChartRef = ref(null); let pnlChart = null
const bsChartRef = ref(null); let bsChart = null
const cfChartRef = ref(null); let cfChart = null
const prChartRef = ref(null); let prChart = null

const pdfUrl = computed(() => {
    if (!props.reportType) return '#'
    const qs = Object.entries(filters.value).filter(([, v]) => v).map(([k, v]) => `${k}=${encodeURIComponent(v)}`).join('&')
    return `/accounting/reports/${props.reportType}/pdf` + (qs ? '?' + qs : '')
})

function formatMonth(m) {
    const d = new Date(m + '-01')
    return d.toLocaleString('en-US', { month: 'long', year: 'numeric' })
}

async function fetchData() {
    if (!props.endpoint) return
    loading.value = true
    data.value = null
    try {
        const qs = Object.entries(filters.value).filter(([, v]) => v).map(([k, v]) => `${k}=${encodeURIComponent(v)}`).join('&')
        const url = props.endpoint + (qs ? '?' + qs : '')
        const res = await fetch(url, { headers: { Accept: 'application/json' } })
        data.value = await res.json()
        await nextTick()
        renderCharts()
    } catch {} finally { loading.value = false }
}

function renderCharts() {
    destroyCharts()
    if (props.reportType === 'pnl' && data.value) renderPnlChart()
    else if (props.reportType === 'balance-sheet' && data.value) renderBsChart()
    else if (props.reportType === 'cash-flow' && data.value) renderCfChart()
    else if (props.reportType === 'payroll' && data.value) renderPrChart()
}

function renderPnlChart() {
    if (!pnlChartRef.value || !data.value?.categories?.length) return
    pnlChart = new Chart(pnlChartRef.value, {
        type: 'doughnut',
        data: {
            labels: data.value.categories.map(c => c.category),
            datasets: [{
                data: data.value.categories.map(c => c.total),
                backgroundColor: ['#541A1A', '#D4A853', '#059669', '#2563eb', '#dc2626', '#7c3aed', '#ea580c', '#0891b2'],
                borderWidth: 2, borderColor: '#fff',
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'right', labels: { padding: 12, usePointStyle: true, font: { size: 11 } } } },
            cutout: '55%',
        },
    })
}

function renderBsChart() {
    if (!bsChartRef.value || !data.value) return
    bsChart = new Chart(bsChartRef.value, {
        type: 'bar',
        data: {
            labels: ['Assets', 'Liabilities', 'Equity'],
            datasets: [{
                label: 'Amount (TZS)',
                data: [data.value.report.assets.total_assets, data.value.report.liabilities.total_liabilities, data.value.report.equity],
                backgroundColor: ['rgba(37, 99, 235, 0.7)', 'rgba(234, 88, 12, 0.7)', 'rgba(5, 150, 105, 0.7)'],
                borderColor: ['#2563eb', '#ea580c', '#059669'], borderWidth: 2, borderRadius: 6,
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } }, x: { grid: { display: false } } },
        },
    })
}

function renderCfChart() {
    if (!cfChartRef.value || !data.value?.monthly) return
    const labels = data.value.monthly.map(m => { const d = new Date(m.month + '-01'); return d.toLocaleString('en-US', { month: 'short' }) })
    cfChart = new Chart(cfChartRef.value, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Inflow', data: data.value.monthly.map(m => m.inflow), backgroundColor: 'rgba(5, 150, 105, 0.7)', borderColor: '#059669', borderWidth: 2, borderRadius: 4 },
                { label: 'Outflow', data: data.value.monthly.map(m => m.outflow), backgroundColor: 'rgba(220, 38, 38, 0.7)', borderColor: '#dc2626', borderWidth: 2, borderRadius: 4 },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, font: { size: 11 } } } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } }, x: { grid: { display: false } } },
        },
    })
}

function renderPrChart() {
    if (!prChartRef.value || !data.value?.monthly) return
    prChart = new Chart(prChartRef.value, {
        type: 'bar',
        data: {
            labels: data.value.monthly.map(m => m.period),
            datasets: [
                { label: 'Gross Pay', data: data.value.monthly.map(m => m.total_gross), backgroundColor: 'rgba(84, 26, 26, 0.7)', borderColor: '#541A1A', borderWidth: 2, borderRadius: 4 },
                { label: 'Net Pay', data: data.value.monthly.map(m => m.total_net), backgroundColor: 'rgba(5, 150, 105, 0.7)', borderColor: '#059669', borderWidth: 2, borderRadius: 4 },
                { label: 'PAYE', data: data.value.monthly.map(m => m.total_paye), backgroundColor: 'rgba(220, 38, 38, 0.7)', borderColor: '#dc2626', borderWidth: 2, borderRadius: 4 },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, font: { size: 10 } } } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } }, x: { grid: { display: false } } },
        },
    })
}

function destroyCharts() {
    if (pnlChart) { pnlChart.destroy(); pnlChart = null }
    if (bsChart) { bsChart.destroy(); bsChart = null }
    if (cfChart) { cfChart.destroy(); cfChart = null }
    if (prChart) { prChart.destroy(); prChart = null }
}

function refreshData() { fetchData() }

watch(() => props.show, (val) => {
    if (val) { filters.value = {}; props.params.forEach(p => { filters.value[p.key] = p.default || '' }); fetchData() }
    else { data.value = null; destroyCharts() }
})

onUnmounted(() => destroyCharts())
</script>

<style scoped>
.section-header {
    background: #039be5;
    color: #fff;
    font-weight: 700;
    font-size: 10px;
    padding: 4px 16px;
    border-radius: 4px;
    margin: 0;
}
</style>

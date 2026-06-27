<template>
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Accounting</h1>
            <p class="text-gray-600 mt-1">Financial overview and management</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-500">Monthly Revenue</p><p class="mt-1 text-2xl font-bold text-green-700">{{ formatMoney(stats.monthlyRevenue) }}</p></div><div class="stat-icon bg-green-100"><i class="fas fa-arrow-up text-green-600 text-xl"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-500">Monthly Expenses</p><p class="mt-1 text-2xl font-bold text-red-700">{{ formatMoney(stats.monthlyExpenses) }}</p></div><div class="stat-icon bg-red-100"><i class="fas fa-arrow-down text-red-600 text-xl"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-500">Net Profit</p><p class="mt-1 text-2xl font-bold" :class="stats.netProfit >= 0 ? 'text-green-700' : 'text-red-700'">{{ formatMoney(stats.netProfit) }}</p></div><div class="stat-icon" :class="stats.netProfit >= 0 ? 'bg-green-100' : 'bg-red-100'"><i class="fas fa-chart-line text-xl" :class="stats.netProfit >= 0 ? 'text-green-600' : 'text-red-600'"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-500">Receivables</p><p class="mt-1 text-2xl font-bold text-orange-700">{{ formatMoney(stats.receivables) }}</p></div><div class="stat-icon bg-orange-100"><i class="fas fa-clock text-orange-600 text-xl"></i></div></div></div>
        </div>

        <!-- Tabs with line-under style -->
        <div class="border-b border-gray-200">
            <nav class="flex gap-8 -mb-px">
                <button v-for="(t, i) in tabs" :key="i" @click="activeTab = i"
                    class="pb-3 text-sm font-medium transition-all border-b-2"
                    :class="activeTab === i ? 'text-maroon-800 border-maroon-800' : 'text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300'">
                    <i :class="t.icon" class="mr-2"></i>{{ t.label }}
                </button>
            </nav>
        </div>

        <!-- Overview Tab -->
        <div v-show="activeTab === 0" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card"><h3 class="font-semibold text-gray-900 mb-4">Revenue Trend ({{ new Date().getFullYear() }})</h3>
                    <div class="space-y-2"><div v-for="m in revenueTrend" :key="m.month" class="flex items-center gap-3"><span class="text-sm text-gray-600 w-10">{{ m.month }}</span><div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden"><div class="h-full bg-green-500 rounded-full transition-all" :style="{ width: maxBar(m.revenue) + '%' }"></div></div><span class="text-sm font-medium w-24 text-right">{{ formatMoney(m.revenue) }}</span></div></div>
                </div>
                <div class="card"><h3 class="font-semibold text-gray-900 mb-4">Expense Breakdown ({{ new Date().getFullYear() }})</h3>
                    <div class="space-y-3" v-if="expenseBreakdown.length"><div v-for="e in expenseBreakdown" :key="e.category" class="flex items-center gap-3"><span class="text-sm text-gray-600 flex-1">{{ e.category }}</span><div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden"><div class="h-full bg-red-500 rounded-full transition-all" :style="{ width: expensePct(e.total) + '%' }"></div></div><span class="text-sm font-medium w-24 text-right">{{ formatMoney(e.total) }}</span></div></div>
                    <p v-else class="text-sm text-gray-400">No expenses recorded this year.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <Link href="/accounting/profit-loss" class="stat-card hover:shadow-md transition-all"><div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mb-3"><i class="fas fa-chart-pie text-green-600"></i></div><h3 class="font-semibold text-gray-900">P&L Statement</h3><p class="text-sm text-gray-500">Profit & Loss report</p></Link>
                <Link href="/accounting/balance-sheet" class="stat-card hover:shadow-md transition-all"><div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mb-3"><i class="fas fa-scale-balanced text-blue-600"></i></div><h3 class="font-semibold text-gray-900">Balance Sheet</h3><p class="text-sm text-gray-500">Assets, liabilities, equity</p></Link>
                <Link href="/accounting/trial-balance" class="stat-card hover:shadow-md transition-all"><div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center mb-3"><i class="fas fa-book text-purple-600"></i></div><h3 class="font-semibold text-gray-900">Trial Balance</h3><p class="text-sm text-gray-500">Debits and credits</p></Link>
                <Link href="/accounting/cash-flow" class="stat-card hover:shadow-md transition-all"><div class="h-10 w-10 bg-cyan-100 rounded-lg flex items-center justify-center mb-3"><i class="fas fa-money-bill-wave text-cyan-600"></i></div><h3 class="font-semibold text-gray-900">Cash Flow</h3><p class="text-sm text-gray-500">Inflow vs outflow</p></Link>
            </div>
        </div>

        <!-- Journal Entries Tab -->
        <div v-show="activeTab === 1" class="space-y-6">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-500">Record and manage double-entry transactions</p>
                <Link href="/accounting/journal-entries/create" class="px-4 py-2 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 flex items-center gap-2">
                    <i class="fas fa-plus"></i> New Entry
                </Link>
            </div>

            <div v-if="jeLoading" class="flex justify-center py-12"><i class="fas fa-spinner fa-spin text-2xl text-maroon-800"></i></div>

            <div v-else-if="jeData.length" class="re-table-wrap">
                <table class="re-table">
                    <thead><tr><th>Entry #</th><th>Date</th><th>Description</th><th class="text-right">Debit</th><th class="text-right">Credit</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <tr v-for="e in jeData" :key="e.id">
                            <td class="re-td-bold text-xs font-mono">{{ e.entry_number }}</td>
                            <td class="px-5 py-3.5 text-sm">{{ e.date }}</td>
                            <td class="px-5 py-3.5 text-gray-600 text-sm max-w-xs truncate">{{ e.description }}</td>
                            <td class="re-td-price">{{ formatMoney(sumItems(e.items, 'debit')) }}</td>
                            <td class="re-td-price">{{ formatMoney(sumItems(e.items, 'credit')) }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-bold" :class="e.status === 'posted' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">{{ e.status }}</span></td>
                            <td class="px-5 py-3.5"><Link :href="`/accounting/journal-entries/${e.id}`" class="text-maroon-700 hover:text-maroon-900 text-sm font-medium">View</Link></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="flex flex-col items-center py-12 text-gray-400">
                <i class="fas fa-book text-4xl mb-3"></i>
                <p class="text-gray-500 font-medium">No journal entries</p>
                <p class="text-sm">Click "New Entry" to record a transaction</p>
            </div>

        </div>

        <!-- Chart of Accounts Tab -->
        <div v-show="activeTab === 2" class="space-y-6">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-500">Manage your chart of accounts</p>
                <Link href="/accounting/accounts/create" class="px-4 py-2 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 flex items-center gap-2">
                    <i class="fas fa-plus"></i> New Account
                </Link>
            </div>

            <div v-if="coaLoading" class="flex justify-center py-12"><i class="fas fa-spinner fa-spin text-2xl text-maroon-800"></i></div>

            <div v-else-if="coaData.length" class="re-table-wrap">
                <table class="re-table">
                    <thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <tr v-for="a in coaData" :key="a.id">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-gray-900">{{ a.code }}</td>
                            <td class="re-td-bold">{{ a.name }}</td>
                            <td class="px-5 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium" :class="typeBadge(a.type)">{{ a.type }}</span></td>
                            <td class="px-5 py-3.5"><span class="text-xs font-medium" :class="a.is_active ? 'text-green-600' : 'text-red-600'">{{ a.is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="px-5 py-3.5"><Link :href="`/accounting/accounts/${a.id}/edit`" class="text-maroon-700 hover:text-maroon-900 text-sm font-medium">Edit</Link></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="flex flex-col items-center py-12 text-gray-400">
                <i class="fas fa-list text-4xl mb-3"></i>
                <p class="text-gray-500 font-medium">No accounts yet</p>
                <p class="text-sm">Click "New Account" to create one</p>
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import { formatMoney } from '../../helpers.js'

const props = defineProps({ stats: Object, revenueTrend: Array, expenseBreakdown: Array })

const tabs = [
    { label: 'Overview', icon: 'fas fa-chart-pie' },
    { label: 'Journal Entries', icon: 'fas fa-book' },
    { label: 'Chart of Accounts', icon: 'fas fa-list' },
]
const activeTab = ref(0)

const maxRevenue = Math.max(...props.revenueTrend.map(m => m.revenue), 1)
function maxBar(val) { return (val / maxRevenue) * 100 }
function expensePct(val) {
    const total = props.expenseBreakdown.reduce((s, e) => s + Number(e.total), 0)
    return total > 0 ? (val / total) * 100 : 0
}

function sumItems(items, field) {
    return (items || []).reduce((s, i) => s + Number(i[field] || 0), 0)
}

const typeBadge = (t) => ({ asset: 'bg-blue-100 text-blue-700', liability: 'bg-orange-100 text-orange-700', equity: 'bg-green-100 text-green-700', revenue: 'bg-purple-100 text-purple-700', expense: 'bg-red-100 text-red-700' }[t] || 'bg-gray-100 text-gray-700')

// Fetch recent entries and accounts for the tab previews
const jeData = ref([])
const jeLoading = ref(false)
const coaData = ref([])
const coaLoading = ref(false)

onMounted(async () => {
    try {
        const [jeRes, coaRes] = await Promise.all([
            fetch('/accounting/journal-entries?per_page=5', { headers: { Accept: 'application/json' } }),
            fetch('/accounting/accounts', { headers: { Accept: 'application/json' } }),
        ])
        const jeJson = await jeRes.json()
        const coaJson = await coaRes.json()
        jeData.value = jeJson.entries.data || []
        coaData.value = coaJson.accounts || []
    } catch {}
})
</script>

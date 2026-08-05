<template>
    <div class="space-y-6">
        <PageHeader title="Reports" subtitle="Comprehensive reporting engine across all business units" icon="chart-bar">
            <template #actions>
                <Link href="/reports/advanced" class="btn-primary">
                    <i class="fas fa-chart-bar"></i> Advanced Analytics
                </Link>
            </template>
        </PageHeader>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(stats.total_revenue) }}</p>
                    </div>
                    <div class="stat-icon bg-green-100"><i class="fas fa-chart-line text-green-600 text-xl"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Active Contracts</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ stats.total_contracts }}</p>
                    </div>
                    <div class="stat-icon bg-blue-100"><i class="fas fa-file-signature text-blue-600 text-xl"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Properties</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ stats.total_properties }}</p>
                    </div>
                    <div class="stat-icon bg-purple-100"><i class="fas fa-building text-purple-600 text-xl"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Expenses</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ formatMoney(stats.total_expenses) }}</p>
                    </div>
                    <div class="stat-icon bg-amber-100"><i class="fas fa-receipt text-amber-600 text-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Financial Reports -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-maroon-100 rounded-lg flex items-center justify-center"><i class="fas fa-coins text-maroon-800 text-sm"></i></div>
                <h2 class="text-lg font-bold text-gray-900">Financial Reports</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <button @click="openReport('pnl', 'Profit & Loss Statement', '/accounting/profit-loss', 'chart-pie', 'bg-green-100', 'text-green-600', [{key:'year',label:'Year',type:'number',default:new Date().getFullYear()}])" class="card !p-5 group hover:shadow-md transition-all cursor-pointer text-left w-full">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-pie text-green-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Profit & Loss</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Revenue, expenses, and net profit analysis with charts</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Report <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </button>
                <button @click="openReport('balance-sheet', 'Balance Sheet', '/accounting/balance-sheet', 'scale-balanced', 'bg-blue-100', 'text-blue-600')" class="card !p-5 group hover:shadow-md transition-all cursor-pointer text-left w-full">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-scale-balanced text-blue-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Balance Sheet</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Assets, liabilities, and equity overview with chart</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Report <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </button>
                <button @click="openReport('trial-balance', 'Trial Balance', '/accounting/trial-balance', 'book', 'bg-purple-100', 'text-purple-600')" class="card !p-5 group hover:shadow-md transition-all cursor-pointer text-left w-full">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-book text-purple-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Trial Balance</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Debits and credits across all accounts</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Report <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </button>
                <button @click="openReport('cash-flow', 'Cash Flow Statement', '/accounting/cash-flow', 'money-bill-wave', 'bg-cyan-100', 'text-cyan-600', [{key:'year',label:'Year',type:'number',default:new Date().getFullYear()}])" class="card !p-5 group hover:shadow-md transition-all cursor-pointer text-left w-full">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-money-bill-wave text-cyan-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Cash Flow</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Monthly inflow and outflow tracking with chart</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Report <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </button>
                <a href="/reports/contracts" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-file-signature text-orange-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Contracts Report</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Comprehensive contracts export with client details</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                Download PDF <i class="fas fa-download ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </a>
                <a href="/reports/payments" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-coins text-teal-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Payments Report</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Payment transactions with methods and status</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                Download PDF <i class="fas fa-download ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Sales & CRM Reports -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center"><i class="fas fa-users text-blue-600 text-sm"></i></div>
                <h2 class="text-lg font-bold text-gray-900">Sales & CRM</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="/reports/leads" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-phone text-yellow-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Leads Report</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Lead stages, sources, and conversion data</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                Download PDF <i class="fas fa-download ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </a>
                <Link href="/reports/advanced" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-trophy text-indigo-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Agent Performance</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Deals, revenue, leads, and conversion rates</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Analytics <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </Link>
                <Link href="/reports/customer-chart" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-lime-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-column text-lime-700 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Customer Chart</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Mikataba na plots za kila mteja — PDF/Excel export</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Chart <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </Link>
                <Link href="/reports/advanced" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-line text-rose-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Sales Forecast</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Pipeline-based weighted revenue projections</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Analytics <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </Link>
                <Link href="/reports/advanced" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-building text-emerald-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Property Analytics</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Inventory stats, pricing, and time on market</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Analytics <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </Link>
            </div>
        </div>

        <!-- HR & Payroll Reports -->
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center"><i class="fas fa-users-gear text-purple-600 text-sm"></i></div>
                <h2 class="text-lg font-bold text-gray-900">HR & Payroll</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <button @click="openReport('payroll', 'Payroll Summary', '/hr/payroll/reports', 'file-invoice', 'bg-violet-100', 'text-violet-600', [{key:'year',label:'Year',type:'number',default:new Date().getFullYear()}])" class="card !p-5 group hover:shadow-md transition-all cursor-pointer text-left w-full">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-file-invoice text-violet-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Payroll Summary</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Annual payroll breakdown with taxes and deductions chart</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                View Report <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </button>
                <Link href="/hr/payroll" class="card !p-5 group hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-file-pdf text-pink-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">Employee Payslips</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Individual payslip generation and PDF download</p>
                            <span class="inline-flex items-center text-xs font-medium text-maroon-700 mt-2 group-hover:gap-1 transition-all">
                                Manage Payroll <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </Link>
            </div>
        </div>

        <!-- Report Modal -->
        <ReportModal
            :show="modalOpen"
            :report-type="activeReport.type"
            :title="activeReport.title"
            :subtitle="'As of ' + new Date().toLocaleDateString()"
            :icon="activeReport.icon"
            :icon-bg="activeReport.iconBg"
            :icon-color="activeReport.iconColor"
            :endpoint="activeReport.endpoint"
            :params="activeReport.params"
            @close="modalOpen = false"
        />
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { formatMoney } from '../../helpers.js'
import ReportModal from '../../Components/ReportModal.vue'
import PageHeader from '../../Components/PageHeader.vue'

defineProps({ stats: Object })

const modalOpen = ref(false)
const activeReport = reactive({ type: '', title: '', endpoint: '', icon: 'chart-bar', iconBg: 'bg-maroon-100', iconColor: 'text-maroon-800', params: [] })

function openReport(type, title, endpoint, icon, iconBg, iconColor, params = []) {
    activeReport.type = type
    activeReport.title = title
    activeReport.endpoint = endpoint
    activeReport.icon = icon
    activeReport.iconBg = iconBg
    activeReport.iconColor = iconColor
    activeReport.params = params
    modalOpen.value = true
}
</script>

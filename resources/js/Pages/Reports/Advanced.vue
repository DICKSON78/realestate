<template>
    <div class="space-y-2">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-2">
            <div>
                <Link href="/reports" class="text-xs text-gray-500 hover:text-maroon-700 flex items-center gap-1">
                    <i class="fas fa-arrow-left text-[10px]"></i> Reports Center
                </Link>
                <h1 class="text-2xl font-bold text-gray-900">Advanced Analytics</h1>
                <p class="text-gray-600 text-sm">Multi-dimensional business intelligence and analysis</p>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="border-b border-gray-200">
            <nav class="flex gap-8 -mb-px">
                <button v-for="(tab, idx) in tabs" :key="idx" @click="activeTab = idx"
                    class="pb-3 text-sm font-medium transition-all border-b-2 flex items-center gap-2"
                    :class="activeTab === idx ? 'text-maroon-800 border-maroon-800' : 'text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300'">
                    <i :class="tab.icon"></i>{{ tab.label }}
                </button>
            </nav>
        </div>

        <!-- ==================== Branch P&L ==================== -->
        <div v-show="activeTab === 0" class="space-y-1">
            <div class="card">
                <div class="flex flex-wrap gap-2 items-end mb-1">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Branch</label>
                        <select v-model="pnlBranchId" class="form-input text-sm py-1.5 px-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-800/20 focus:border-maroon-800 w-44">
                            <option value="">All Branches</option>
                            <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Year</label>
                        <select v-model="pnlYear" class="form-input text-sm py-1.5 px-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-800/20 focus:border-maroon-800 w-32">
                            <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}</option>
                        </select>
                    </div>
                    <button @click="fetchBranchPnl" :disabled="pnlLoading" class="px-4 py-1.5 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 transition-all flex items-center gap-1 disabled:opacity-50">
                        <i :class="pnlLoading ? 'fas fa-spinner fa-spin' : 'fas fa-search'"></i>
                        {{ pnlLoading ? 'Loading...' : 'Generate' }}
                    </button>
                </div>

                <div v-if="pnlLoading" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-spinner fa-spin text-2xl text-maroon-800"></i><p class="mt-1 text-gray-500 text-xs">Fetching branch P&L data...</p></div>
                </div>
                <div v-else-if="pnlError" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-exclamation-triangle text-2xl text-red-400"></i><p class="mt-1 text-red-500 text-xs">{{ pnlError }}</p></div>
                </div>

                <template v-if="pnlData.length && !pnlLoading">
                    <!-- Aggregate Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-px">
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Revenue</p>
                                    <p class="text-lg font-bold text-green-700">{{ formatMoney(aggregate.revenue) }}</p>
                                </div>
                                <div class="stat-icon bg-green-100"><i class="fas fa-arrow-up text-green-600 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Expenses</p>
                                    <p class="text-lg font-bold text-red-700">{{ formatMoney(aggregate.expenses) }}</p>
                                </div>
                                <div class="stat-icon bg-red-100"><i class="fas fa-arrow-down text-red-600 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Net Profit</p>
                                    <p class="text-lg font-bold" :class="aggregate.profit >= 0 ? 'text-gray-900' : 'text-red-700'">{{ formatMoney(aggregate.profit) }}</p>
                                </div>
                                <div class="stat-icon" :class="aggregate.profit >= 0 ? 'bg-maroon-100' : 'bg-red-100'"><i class="fas fa-chart-line text-lg" :class="aggregate.profit >= 0 ? 'text-maroon-700' : 'text-red-600'"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Branches</p>
                                    <p class="text-lg font-bold text-gray-900">{{ pnlData.length }}</p>
                                </div>
                                <div class="stat-icon bg-blue-100"><i class="fas fa-store text-blue-600 text-lg"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Mini charts row -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-0.5">
                        <div class="lg:col-span-2 h-[180px]"><canvas ref="pnlChartRef"></canvas></div>
                        <div class="h-[180px]"><canvas ref="pnlProfitChartRef"></canvas></div>
                    </div>

                    <!-- Branch Summary Cards (no tables) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-px">
                        <div v-for="branch in pnlData" :key="branch.branch"
                            class="bg-white rounded-lg border border-gray-200 shadow-sm p-2 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-1">
                                    <div class="w-6 h-6 rounded flex items-center justify-center"
                                        :class="branch.totals.profit >= 0 ? 'bg-green-100' : 'bg-red-100'">
                                        <i class="fas fa-store text-[10px]" :class="branch.totals.profit >= 0 ? 'text-green-700' : 'text-red-600'"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-900">{{ branch.branch }}</p>
                                        <p class="text-[10px] font-medium" :class="branch.totals.profit >= 0 ? 'text-green-600' : 'text-red-600'">
                                            {{ branch.totals.profit >= 0 ? 'Profitable' : 'Loss' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold" :class="branch.totals.profit >= 0 ? 'text-green-700' : 'text-red-700'">
                                        {{ formatMoney(branch.totals.profit) }}
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-0.5">
                                <div class="flex justify-between text-[10px]">
                                    <span class="text-gray-500">Revenue</span>
                                    <span class="font-semibold text-green-700">{{ formatMoney(branch.totals.revenue) }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1">
                                    <div class="h-1 rounded-full bg-green-500" :style="'width:' + pctWidth(branch.totals.revenue, maxRevenue) + '%'"></div>
                                </div>
                                <div class="flex justify-between text-[10px]">
                                    <span class="text-gray-500">Expenses</span>
                                    <span class="font-semibold text-red-600">{{ formatMoney(branch.totals.expenses) }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1">
                                    <div class="h-1 rounded-full bg-red-400" :style="'width:' + pctWidth(branch.totals.expenses, maxExpenses) + '%'"></div>
                                </div>
                            </div>
                            <!-- Mini monthly sparkline as bar row -->
                            <div class="flex items-end gap-px mt-1 h-4">
                                <div v-for="m in branch.monthly" :key="m.month"
                                    class="flex-1 rounded-t transition-all hover:opacity-80"
                                    :class="m.profit >= 0 ? 'bg-green-400' : 'bg-red-400'"
                                    :style="'height:' + Math.max(2, Math.abs(m.profit) / maxMonthlyProfit * 100) + '%'"
                                    :title="m.month + ': ' + formatMoney(m.profit)">
                                </div>
                            </div>
                            <div class="flex justify-between text-[8px] text-gray-400">
                                <span>Jan</span><span>Dec</span>
                            </div>
                        </div>
                    </div>
                </template>

                <div v-if="!pnlData.length && !pnlLoading" class="flex flex-col items-center py-4 text-gray-400">
                    <i class="fas fa-chart-bar text-3xl mb-1"></i>
                    <p class="text-sm font-medium text-gray-500">No data yet</p>
                    <p class="text-xs">Select branch and year, then click Generate</p>
                </div>
            </div>
        </div>

        <!-- ==================== Agent Performance ==================== -->
        <div v-show="activeTab === 1" class="space-y-1">
            <div class="card">
                <div class="flex flex-wrap gap-2 items-end mb-1">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Agent</label>
                        <select v-model="agentId" class="form-input text-sm py-1.5 px-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-800/20 focus:border-maroon-800 w-44">
                            <option value="">All Agents</option>
                            <option v-for="a in agents" :key="a.id" :value="a.id">{{ a.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Year</label>
                        <select v-model="agentYear" class="form-input text-sm py-1.5 px-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-800/20 focus:border-maroon-800 w-32">
                            <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}</option>
                        </select>
                    </div>
                    <button @click="fetchAgentPerformance" :disabled="agentLoading" class="px-4 py-1.5 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 transition-all flex items-center gap-1 disabled:opacity-50">
                        <i :class="agentLoading ? 'fas fa-spinner fa-spin' : 'fas fa-search'"></i>
                        {{ agentLoading ? 'Loading...' : 'Generate' }}
                    </button>
                </div>

                <div v-if="agentLoading" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-spinner fa-spin text-2xl text-maroon-800"></i><p class="mt-1 text-gray-500 text-xs">Fetching agent performance...</p></div>
                </div>
                <div v-else-if="agentError" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-exclamation-triangle text-2xl text-red-400"></i><p class="mt-1 text-red-500 text-xs">{{ agentError }}</p></div>
                </div>

                <template v-if="agentData.length && !agentLoading">
                    <!-- Compact Stats row -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-px">
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Agents</p>
                                    <p class="text-lg font-bold text-gray-900">{{ agentData.length }}</p>
                                </div>
                                <div class="stat-icon bg-blue-100"><i class="fas fa-users text-blue-600 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Deals</p>
                                    <p class="text-lg font-bold text-gray-900">{{ agentData.reduce((s, a) => s + a.deals_closed, 0) }}</p>
                                </div>
                                <div class="stat-icon bg-green-100"><i class="fas fa-handshake text-green-600 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Revenue</p>
                                    <p class="text-lg font-bold text-maroon-800">{{ formatMoney(agentData.reduce((s, a) => s + a.total_revenue, 0)) }}</p>
                                </div>
                                <div class="stat-icon bg-maroon-100"><i class="fas fa-money-bill text-maroon-700 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Avg Conversion</p>
                                    <p class="text-lg font-bold" :class="avgConversion >= 20 ? 'text-green-700' : 'text-amber-700'">{{ avgConversion }}%</p>
                                </div>
                                <div class="stat-icon" :class="avgConversion >= 20 ? 'bg-green-100' : 'bg-amber-100'"><i class="fas fa-percent text-lg" :class="avgConversion >= 20 ? 'text-green-600' : 'text-amber-600'"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart row: Horizontal bar (left) + Polar area (right) -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-0.5">
                        <div class="lg:col-span-2 h-[180px]"><canvas ref="agentChartRef"></canvas></div>
                        <div class="h-[180px]"><canvas ref="agentRadarRef"></canvas></div>
                    </div>

                    <!-- Agent Leaderboard Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-px">
                        <div v-for="(a, idx) in agentData" :key="a.agent"
                            class="bg-white rounded-lg border border-gray-200 shadow-sm p-2 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-1">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold text-white"
                                        :class="rankColor(idx)">
                                        {{ idx + 1 }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-900">{{ a.agent }}</p>
                                        <p class="text-[10px] text-gray-500">{{ a.deals_closed }} deals</p>
                                    </div>
                                </div>
                                <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold" :class="convBadge(a.conversion_rate)">{{ a.conversion_rate }}%</span>
                            </div>
                            <div class="space-y-0.5">
                                <div class="flex justify-between text-[10px]">
                                    <span class="text-gray-500">Revenue</span>
                                    <span class="font-semibold text-maroon-800">{{ formatMoney(a.total_revenue) }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1">
                                    <div class="h-1 rounded-full bg-maroon-500" :style="'width:' + pctWidth(a.total_revenue, agentMaxRev) + '%'"></div>
                                </div>
                                <div class="flex justify-between text-[10px]">
                                    <span class="text-gray-500">Avg Deal</span>
                                    <span class="font-semibold text-gray-700">{{ formatMoney(a.avg_deal_value) }}</span>
                                </div>
                                <div class="flex justify-between text-[10px]">
                                    <span class="text-gray-500">Leads</span>
                                    <span class="font-semibold text-blue-700">{{ a.leads_assigned }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <div v-if="!agentData.length && !agentLoading" class="flex flex-col items-center py-4 text-gray-400">
                    <i class="fas fa-users text-3xl mb-1"></i>
                    <p class="text-sm font-medium text-gray-500">No data yet</p>
                    <p class="text-xs">Select agent and year, then click Generate</p>
                </div>
            </div>
        </div>

        <!-- ==================== Sales Forecast ==================== -->
        <div v-show="activeTab === 2" class="space-y-1">
            <div class="card">
                <div class="flex items-center justify-between mb-1">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Sales Pipeline Forecast</h2>
                        <p class="text-xs text-gray-500">Weighted revenue projections by deal stage</p>
                    </div>
                    <button @click="fetchSalesForecast" :disabled="forecastLoading" class="px-4 py-1.5 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 transition-all flex items-center gap-1 disabled:opacity-50">
                        <i :class="forecastLoading ? 'fas fa-spinner fa-spin' : 'fas fa-sync-alt'"></i>
                        {{ forecastLoading ? 'Loading...' : 'Refresh' }}
                    </button>
                </div>

                <div v-if="forecastLoading" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-spinner fa-spin text-2xl text-maroon-800"></i><p class="mt-1 text-gray-500 text-xs">Calculating forecast...</p></div>
                </div>
                <div v-else-if="forecastError" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-exclamation-triangle text-2xl text-red-400"></i><p class="mt-1 text-red-500 text-xs">{{ forecastError }}</p></div>
                </div>

                <template v-if="forecastData && !forecastLoading">
                    <!-- Stat cards row -->
                    <div class="grid grid-cols-3 gap-px">
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Weighted Forecast</p>
                                    <p class="text-lg font-bold text-maroon-800">{{ formatMoney(forecastData.total_weighted_forecast) }}</p>
                                </div>
                                <div class="stat-icon bg-maroon-100"><i class="fas fa-chart-line text-maroon-700 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Avg Monthly</p>
                                    <p class="text-lg font-bold text-amber-700">{{ formatMoney(forecastData.avg_monthly_revenue) }}</p>
                                </div>
                                <div class="stat-icon bg-amber-100"><i class="fas fa-calendar text-amber-600 text-lg"></i></div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Projected Annual</p>
                                    <p class="text-lg font-bold text-green-700">{{ formatMoney(forecastData.projected_annual) }}</p>
                                </div>
                                <div class="stat-icon bg-green-100"><i class="fas fa-rocket text-green-600 text-lg"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart row: Stacked bar (left) + Doughnut (right) -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-0.5">
                        <div class="lg:col-span-2 h-[180px]"><canvas ref="forecastChartRef"></canvas></div>
                        <div class="h-[180px]"><canvas ref="forecastDoughnutRef"></canvas></div>
                    </div>

                    <!-- Pipeline stage cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-px">
                        <div v-for="s in forecastData.pipeline" :key="s.stage"
                            class="bg-white rounded-lg border border-gray-200 shadow-sm p-2 text-center hover:shadow-md transition-shadow">
                            <div class="w-7 h-7 mx-auto mb-1 rounded-full flex items-center justify-center"
                                :class="stageColor(s.stage)">
                                <i class="fas fa-circle text-[10px]" :class="stageIcon(s.stage)"></i>
                            </div>
                            <p class="text-xs font-bold text-gray-900 capitalize">{{ s.stage_label }}</p>
                            <p class="text-lg font-bold text-gray-900">{{ s.count }}</p>
                            <p class="text-[10px] text-gray-500">leads</p>
                            <div class="mt-1 pt-1 border-t border-gray-100">
                                <p class="text-[10px] text-gray-500">Total</p>
                                <p class="text-xs font-bold text-maroon-800">{{ formatMoney(s.value) }}</p>
                            </div>
                            <div class="mt-0.5">
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ (s.weight * 100) }}% weight</span>
                            </div>
                            <div class="mt-0.5 w-full bg-gray-100 rounded-full h-1">
                                <div class="h-1 rounded-full bg-amber-500" :style="'width:' + (s.weight * 100) + '%'"></div>
                            </div>
                        </div>
                    </div>
                </template>

                <div v-if="!forecastData && !forecastLoading" class="flex flex-col items-center py-4 text-gray-400">
                    <i class="fas fa-chart-line text-3xl mb-1"></i>
                    <p class="text-sm font-medium text-gray-500">No data yet</p>
                    <p class="text-xs">Click Refresh to load forecast data</p>
                </div>
            </div>
        </div>

        <!-- ==================== Property Analytics ==================== -->
        <div v-show="activeTab === 3" class="space-y-1">
            <div class="card">
                <div class="flex items-center justify-between mb-1">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Property Portfolio Analytics</h2>
                        <p class="text-xs text-gray-500">Inventory, pricing, and market insights</p>
                    </div>
                    <button @click="fetchPropertyAnalytics" :disabled="propertyLoading" class="px-4 py-1.5 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 transition-all flex items-center gap-1 disabled:opacity-50">
                        <i :class="propertyLoading ? 'fas fa-spinner fa-spin' : 'fas fa-sync-alt'"></i>
                        {{ propertyLoading ? 'Loading...' : 'Refresh' }}
                    </button>
                </div>

                <div v-if="propertyLoading" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-spinner fa-spin text-2xl text-maroon-800"></i><p class="mt-1 text-gray-500 text-xs">Loading property data...</p></div>
                </div>
                <div v-else-if="propertyError" class="flex items-center justify-center py-4">
                    <div class="text-center"><i class="fas fa-exclamation-triangle text-2xl text-red-400"></i><p class="mt-1 text-red-500 text-xs">{{ propertyError }}</p></div>
                </div>

                <template v-if="propertyData && !propertyLoading">
                    <!-- Compact stat row -->
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-px">
                        <div class="stat-card text-center">
                            <p class="text-[10px] font-semibold text-gray-500 uppercase">Total</p>
                            <p class="text-lg font-bold text-gray-900">{{ propertyData.total }}</p>
                        </div>
                        <div class="stat-card text-center">
                            <p class="text-[10px] font-semibold text-gray-500 uppercase">Available</p>
                            <p class="text-lg font-bold text-green-700">{{ propertyData.available }}</p>
                        </div>
                        <div class="stat-card text-center">
                            <p class="text-[10px] font-semibold text-gray-500 uppercase">Reserved</p>
                            <p class="text-lg font-bold text-yellow-700">{{ propertyData.reserved }}</p>
                        </div>
                        <div class="stat-card text-center">
                            <p class="text-[10px] font-semibold text-gray-500 uppercase">Sold</p>
                            <p class="text-lg font-bold text-blue-700">{{ propertyData.sold }}</p>
                        </div>
                        <div class="stat-card text-center">
                            <p class="text-[10px] font-semibold text-gray-500 uppercase">Total Value</p>
                            <p class="text-sm font-bold text-purple-700">{{ formatMoney(propertyData.total_value) }}</p>
                        </div>
                    </div>

                    <!-- Two side-by-side charts: doughnut + horizontal bar -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0.5">
                        <div class="h-[180px] flex items-center justify-center bg-gray-50/50 rounded-xl border border-gray-100">
                            <canvas ref="propertyChartRef" class="max-w-[150px] max-h-[150px]"></canvas>
                        </div>
                        <div class="h-[180px]"><canvas ref="propertyPriceRef"></canvas></div>
                    </div>

                    <!-- Property Type Cards -->
                    <div v-if="propertyData.by_type" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-px">
                        <div v-for="t in propertyData.by_type" :key="t.type"
                            class="bg-white rounded-lg border border-gray-200 shadow-sm p-2 text-center hover:shadow-md transition-shadow">
                            <div class="w-7 h-7 mx-auto mb-0.5 rounded-full flex items-center justify-center bg-gray-100">
                                <i class="fas fa-home text-gray-600 text-[10px]"></i>
                            </div>
                            <p class="text-[10px] font-bold text-gray-900 truncate">{{ t.type }}</p>
                            <p class="text-base font-bold text-gray-900">{{ t.count }}</p>
                            <p class="text-[9px] text-gray-500">properties</p>
                            <p class="text-[10px] font-semibold text-maroon-800">{{ formatMoney(t.avg_price) }}</p>
                        </div>
                    </div>

                    <!-- Status breakdown table -->
                    <div v-if="propertyData.by_status" class="re-table-wrap">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th class="text-right">Count</th>
                                    <th class="text-right">Avg Price</th>
                                    <th class="text-right">Min Price</th>
                                    <th class="text-right">Max Price</th>
                                    <th class="text-right">Total Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="s in propertyData.by_status" :key="s.status">
                                    <td><span class="px-2 py-0.5 rounded-full text-[10px] font-semibold" :class="statusBadgeClass(s.status)">{{ s.status }}</span></td>
                                    <td class="text-right px-3 py-2 font-medium">{{ s.count }}</td>
                                    <td class="re-td-price">{{ formatMoney(s.avg_price) }}</td>
                                    <td class="re-td-price">{{ formatMoney(s.min_price) }}</td>
                                    <td class="re-td-price">{{ formatMoney(s.max_price) }}</td>
                                    <td class="font-bold text-right px-3 py-2 text-maroon-800">{{ formatMoney(s.total_value) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </template>

                <div v-if="!propertyData && !propertyLoading" class="flex flex-col items-center py-4 text-gray-400">
                    <i class="fas fa-building text-3xl mb-1"></i>
                    <p class="text-sm font-medium text-gray-500">No data yet</p>
                    <p class="text-xs">Click Refresh to load property analytics</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted, onUnmounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import axios from 'axios'
import { formatMoney } from '../../helpers.js'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

const props = defineProps({
    branches: Array,
    agents: Array,
    tab: { type: Number, default: 0 },
})

const tabs = [
    { label: 'Branch P&L', icon: 'fas fa-chart-bar' },
    { label: 'Agent Performance', icon: 'fas fa-users' },
    { label: 'Sales Forecast', icon: 'fas fa-chart-line' },
    { label: 'Property Analytics', icon: 'fas fa-building' },
]
const activeTab = ref(props.tab)
const yearOptions = []
const cy = new Date().getFullYear()
for (let i = cy; i >= cy - 5; i--) yearOptions.push(i)

// ── Branch P&L ──
const pnlBranchId = ref('')
const pnlYear = ref(cy)
const pnlData = ref([])
const pnlLoading = ref(false)
const pnlError = ref('')
const pnlChartRef = ref(null)
const pnlProfitChartRef = ref(null)
let pnlChart = null
let pnlProfitChart = null

const aggregate = computed(() => {
    const d = pnlData.value
    const revenue = d.reduce((s, b) => s + b.totals.revenue, 0)
    const expenses = d.reduce((s, b) => s + b.totals.expenses, 0)
    return { revenue, expenses, profit: revenue - expenses }
})
const maxRevenue = computed(() => Math.max(...pnlData.value.map(b => b.totals.revenue), 1))
const maxExpenses = computed(() => Math.max(...pnlData.value.map(b => b.totals.expenses), 1))
const maxMonthlyProfit = computed(() => {
    let mx = 1
    pnlData.value.forEach(b => b.monthly.forEach(m => { if (Math.abs(m.profit) > mx) mx = Math.abs(m.profit) }))
    return mx
})

function pctWidth(val, max) { return Math.round(val / max * 100) }

// ── Agent Performance ──
const agentId = ref('')
const agentYear = ref(new Date().getFullYear())
const agentData = ref([])
const agentLoading = ref(false)
const agentError = ref('')
const agentChartRef = ref(null)
const agentRadarRef = ref(null)
let agentChart = null
let agentRadarChart = null

const avgConversion = computed(() => {
    const d = agentData.value.filter(a => a.leads_assigned > 0)
    return d.length ? Math.round(d.reduce((s, a) => s + a.conversion_rate, 0) / d.length) : 0
})

// ── Sales Forecast ──
const forecastData = ref(null)
const forecastLoading = ref(false)
const forecastError = ref('')
const forecastChartRef = ref(null)
const forecastDoughnutRef = ref(null)
let forecastChart = null
let forecastDoughnutChart = null

// ── Property Analytics ──
const propertyData = ref(null)
const propertyLoading = ref(false)
const propertyError = ref('')
const propertyChartRef = ref(null)
const propertyPriceRef = ref(null)
let propertyChart = null
let propertyPriceChart = null

const chartColors = {
    maroon: '#541A1A', gold: '#D4A853', green: '#059669', blue: '#2563eb',
    yellow: '#ca8a04', orange: '#ea580c', purple: '#7c3aed', red: '#dc2626',
}

const agentMaxRev = computed(() => Math.max(...agentData.value.map(a => a.total_revenue), 1))

function rankColor(idx) {
    if (idx === 0) return 'bg-yellow-500'
    if (idx === 1) return 'bg-gray-400'
    if (idx === 2) return 'bg-amber-700'
    return 'bg-maroon-300'
}

const stageColorMap = {
    lead: 'bg-blue-100 text-blue-600',
    inquiry: 'bg-cyan-100 text-cyan-600',
    viewing: 'bg-amber-100 text-amber-600',
    negotiation: 'bg-purple-100 text-purple-600',
    closed: 'bg-green-100 text-green-600',
}

const stageIconMap = {
    lead: 'text-blue-600',
    inquiry: 'text-cyan-600',
    viewing: 'text-amber-600',
    negotiation: 'text-purple-600',
    closed: 'text-green-600',
}

function stageColor(stage) {
    return stageColorMap[stage] || 'bg-gray-100 text-gray-600'
}

function stageIcon(stage) {
    return stageIconMap[stage] || 'text-gray-600'
}

function convBadge(rate) {
    if (rate >= 30) return 'bg-green-100 text-green-800'
    if (rate >= 10) return 'bg-yellow-100 text-yellow-800'
    return 'bg-gray-100 text-gray-700'
}

function statusBadgeClass(status) {
    const map = { Available: 'bg-green-100 text-green-800', Sold: 'bg-blue-100 text-blue-800', Reserved: 'bg-yellow-100 text-yellow-800' }
    return map[status] || 'bg-gray-100 text-gray-700'
}

async function fetchBranchPnl() {
    pnlLoading.value = true
    try {
        const { data } = await axios.get('/reports-api/branch-pnl', {
            params: { branch_id: pnlBranchId.value || undefined, year: pnlYear.value }
        })
        pnlData.value = data
        await nextTick()
        renderBranchPnlCharts()
    } catch {
        pnlError.value = 'Failed to load branch P&L data'
    } finally {
        pnlLoading.value = false
    }
}

async function fetchAgentPerformance() {
    agentLoading.value = true
    try {
        const { data } = await axios.get('/reports-api/agent-performance', {
            params: { agent_id: agentId.value || undefined, year: agentYear.value }
        })
        agentData.value = data
        await nextTick()
        renderAgentChart()
    } catch {
        agentError.value = 'Failed to load agent performance data'
    } finally {
        agentLoading.value = false
    }
}

async function fetchSalesForecast() {
    forecastLoading.value = true
    try {
        const { data } = await axios.get('/reports-api/sales-forecast')
        forecastData.value = data
        await nextTick()
        renderForecastChart()
    } catch {
        forecastError.value = 'Failed to load sales forecast data'
    } finally {
        forecastLoading.value = false
    }
}

async function fetchPropertyAnalytics() {
    propertyLoading.value = true
    try {
        const { data } = await axios.get('/reports-api/property-analytics')
        propertyData.value = data
        await nextTick()
        renderPropertyCharts()
    } catch {
        propertyError.value = 'Failed to load property analytics data'
    } finally {
        propertyLoading.value = false
    }
}

// ── Render: Branch P&L ──
function renderBranchPnlCharts() {
    if (pnlChart) pnlChart.destroy()
    if (pnlProfitChart) pnlProfitChart.destroy()
    if (!pnlData.value.length) return

    const labels = pnlData.value.map(b => b.branch.split(' - ')[0] || b.branch)
    const revenues = pnlData.value.map(b => b.totals.revenue)
    const expenses = pnlData.value.map(b => b.totals.expenses)
    const profits = pnlData.value.map(b => b.totals.profit)

    // Grouped bar: Revenue vs Expenses by branch
    if (pnlChartRef.value) {
        pnlChart = new Chart(pnlChartRef.value, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Revenue', data: revenues, backgroundColor: 'rgba(5, 150, 105, 0.8)', borderColor: '#059669', borderWidth: 2, borderRadius: 4 },
                    { label: 'Expenses', data: expenses, backgroundColor: 'rgba(220, 38, 38, 0.8)', borderColor: '#dc2626', borderWidth: 2, borderRadius: 4 },
                ],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { usePointStyle: true, font: { size: 11 } } },
                    title: { display: true, text: 'Revenue vs Expenses by Branch', font: { size: 13, weight: 'bold' } },
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } },
                    x: { grid: { display: false } },
                },
            },
        })
    }

    // Doughnut: Profit distribution
    if (pnlProfitChartRef.value) {
        const colors = ['#059669', '#2563eb', '#D4A853', '#7c3aed', '#ea580c', '#0891b2']
        pnlProfitChart = new Chart(pnlProfitChartRef.value, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: profits.map(v => Math.max(0, v)),
                    backgroundColor: colors.slice(0, labels.length),
                    borderWidth: 2, borderColor: '#fff',
                }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 10, usePointStyle: true, font: { size: 10 } } },
                    title: { display: true, text: 'Profit Contribution', font: { size: 13, weight: 'bold' } },
                },
                cutout: '55%',
            },
        })
    }
}

// ── Render: Agent Performance ──
function renderAgentChart() {
    if (agentChart) agentChart.destroy()
    if (agentRadarChart) agentRadarChart.destroy()
    if (!agentChartRef.value || !agentData.value.length) return

    const topAgents = agentData.value.filter(a => a.deals_closed > 0)
    const labels = topAgents.map(a => a.agent)
    const revs = topAgents.map(a => a.total_revenue)
    const deals = topAgents.map(a => a.deals_closed)

    // Horizontal bar: Revenue ranking (descending)
    agentChart = new Chart(agentChartRef.value, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Revenue (TSh)',
                    data: revs,
                    backgroundColor: 'rgba(84, 26, 26, 0.8)',
                    borderColor: '#541A1A',
                    borderWidth: 2,
                    borderRadius: 6,
                },
            ],
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Agent Revenue Ranking', font: { size: 13, weight: 'bold' } },
            },
            scales: {
                x: { beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } },
                y: { grid: { display: false } },
            },
        },
    })

    // Polar area: Agent metrics composite
    if (agentRadarRef.value) {
        const metricLabels = ['Revenue', 'Deals', 'Conversion', 'Avg Deal']
        const top3 = topAgents.slice(0, 5)
        const polarColors = ['rgba(84, 26, 26, 0.7)', 'rgba(5, 150, 105, 0.7)', 'rgba(37, 99, 235, 0.7)', 'rgba(212, 168, 83, 0.7)', 'rgba(124, 58, 237, 0.7)']
        const maxRev = Math.max(...top3.map(a => a.total_revenue), 1)
        const maxDeals = Math.max(...top3.map(a => a.deals_closed), 1)

        agentRadarChart = new Chart(agentRadarRef.value, {
            type: 'polarArea',
            data: {
                labels: top3.map(a => a.agent),
                datasets: [{
                    data: top3.map(a => (a.total_revenue / maxRev * 50) + (a.deals_closed / maxDeals * 30) + a.conversion_rate * 0.2),
                    backgroundColor: polarColors.slice(0, top3.length),
                    borderWidth: 1, borderColor: '#fff',
                }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 8, usePointStyle: true, font: { size: 10 } } },
                    title: { display: true, text: 'Agent Score (Composite)', font: { size: 11, weight: 'bold' } },
                },
            },
        })
    }
}

// ── Render: Sales Forecast ──
function renderForecastChart() {
    if (forecastChart) forecastChart.destroy()
    if (forecastDoughnutChart) forecastDoughnutChart.destroy()
    if (!forecastChartRef.value || !forecastData.value) return

    const stages = forecastData.value.pipeline
    const stageLabels = stages.map(s => s.stage_label)

    // Stacked bar: Value + Weighted breakdown
    forecastChart = new Chart(forecastChartRef.value, {
        type: 'bar',
        data: {
            labels: stageLabels,
            datasets: [
                {
                    label: 'Remaining Pipeline',
                    data: stages.map(s => s.value - s.weighted_value),
                    backgroundColor: 'rgba(212, 168, 83, 0.6)',
                    borderColor: '#D4A853',
                    borderWidth: 1,
                    borderRadius: 2,
                },
                {
                    label: 'Weighted (Expected)',
                    data: stages.map(s => s.weighted_value),
                    backgroundColor: 'rgba(84, 26, 26, 0.8)',
                    borderColor: '#541A1A',
                    borderWidth: 1,
                    borderRadius: 2,
                },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, font: { size: 11 } } },
                title: { display: true, text: 'Pipeline: Total vs Weighted Value', font: { size: 13, weight: 'bold' } },
            },
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { stacked: true, beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } },
            },
        },
    })

    // Doughnut: Pipeline stage distribution by count
    if (forecastDoughnutRef.value) {
        const doughnutColors = ['#3b82f6', '#06b6d4', '#d97706', '#7c3aed', '#059669']
        forecastDoughnutChart = new Chart(forecastDoughnutRef.value, {
            type: 'doughnut',
            data: {
                labels: stageLabels,
                datasets: [{
                    data: stages.map(s => s.count),
                    backgroundColor: doughnutColors.slice(0, stages.length),
                    borderWidth: 2, borderColor: '#fff',
                }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 10, usePointStyle: true, font: { size: 10 } } },
                    title: { display: true, text: 'Deals by Stage', font: { size: 13, weight: 'bold' } },
                },
                cutout: '55%',
            },
        })
    }
}

// ── Render: Property Analytics ──
function renderPropertyCharts() {
    if (propertyChart) propertyChart.destroy()
    if (propertyPriceChart) propertyPriceChart.destroy()
    if (!propertyData.value) return

    // Doughnut: Status distribution
    if (propertyChartRef.value) {
        propertyChart = new Chart(propertyChartRef.value, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Sold', 'Reserved'],
                datasets: [{
                    data: [propertyData.value.available, propertyData.value.sold, propertyData.value.reserved],
                    backgroundColor: ['#059669', '#2563eb', '#D4A853'],
                    borderWidth: 2, borderColor: '#fff',
                }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true, font: { size: 12, weight: 'bold' } } },
                    title: { display: true, text: 'Property Status', font: { size: 13, weight: 'bold' } },
                },
                cutout: '60%',
            },
        })
    }

    // Horizontal bar: Avg price by property type
    if (propertyPriceRef.value && propertyData.value.by_type) {
        const types = propertyData.value.by_type
        propertyPriceChart = new Chart(propertyPriceRef.value, {
            type: 'bar',
            data: {
                labels: types.map(t => t.type),
                datasets: [
                    { label: 'Avg Price', data: types.map(t => t.avg_price), backgroundColor: 'rgba(84, 26, 26, 0.7)', borderColor: '#541A1A', borderWidth: 2, borderRadius: 6 },
                ],
            },
            options: {
                indexAxis: 'y',
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Avg Price by Type', font: { size: 13, weight: 'bold' } },
                },
                scales: {
                    x: { beginAtZero: true, ticks: { callback: v => 'TSh ' + (v / 1e6).toFixed(0) + 'M' } },
                    y: { grid: { display: false } },
                },
            },
        })
    }
}

onMounted(() => {
    fetchSalesForecast()
    fetchPropertyAnalytics()
})

onUnmounted(() => {
    if (pnlChart) pnlChart.destroy()
    if (pnlProfitChart) pnlProfitChart.destroy()
    if (agentChart) agentChart.destroy()
    if (agentRadarChart) agentRadarChart.destroy()
    if (forecastChart) forecastChart.destroy()
    if (forecastDoughnutChart) forecastDoughnutChart.destroy()
    if (propertyChart) propertyChart.destroy()
    if (propertyPriceChart) propertyPriceChart.destroy()
})
</script>

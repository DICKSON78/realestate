<template>
    <div>

        <div class="space-y-6">
            <PageHeader title="Dashboard" subtitle="Real estate overview at a glance" icon="home" />

            <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Properties</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.totalProperties }}</p>
                            <p class="mt-1 text-xs text-gray-500 flex items-center gap-1">
                                <span class="text-green-600"><i class="fas fa-check-circle"></i></span>
                                <span>{{ stats.availableProperties }} available</span>
                            </p>
                        </div>
                        <div class="stat-icon bg-maroon-100">
                            <i class="fas fa-building text-maroon-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Active Clients</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.activeClients }}</p>
                            <p class="mt-1 text-xs text-gray-500 flex items-center gap-1">
                                <span class="text-blue-600"><i class="fas fa-users"></i></span>
                                <span>{{ stats.totalClients }} total</span>
                            </p>
                        </div>
                        <div class="stat-icon bg-blue-100">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Monthly Revenue</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ formatMoney(stats.monthlyRevenueTotal) }}</p>
                            <p class="mt-1 text-xs text-gray-500 flex items-center gap-1">
                                <span class="text-green-600"><i class="fas fa-calendar"></i></span>
                                <span>This month</span>
                            </p>
                        </div>
                        <div class="stat-icon bg-green-100">
                            <i class="fas fa-hand-holding-usd text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Pending Leads</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-yellow-600">{{ stats.pendingLeads }}</p>
                            <p class="mt-1 text-xs text-gray-500 flex items-center gap-1">
                                <span class="text-orange-500"><i class="fas fa-clock"></i></span>
                                <span>Need follow-up</span>
                            </p>
                        </div>
                        <div class="stat-icon bg-yellow-100">
                            <i class="fas fa-phone text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Contracts</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.totalContracts }}</p>
                        </div>
                        <div class="stat-icon bg-purple-100">
                            <i class="fas fa-file-signature text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Upcoming Visits</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-blue-600">{{ stats.upcomingVisits }}</p>
                        </div>
                        <div class="stat-icon bg-sky-100">
                            <i class="fas fa-calendar-check text-sky-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Sold Properties</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.soldProperties }}</p>
                        </div>
                        <div class="stat-icon bg-emerald-100">
                            <i class="fas fa-award text-emerald-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Open Tickets</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-red-600">{{ stats.openTickets }}</p>
                        </div>
                        <div class="stat-icon bg-red-100">
                            <i class="fas fa-headset text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                    <i class="fas fa-bolt text-gold-500"></i> Quick Actions
                </h3>
                <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-4">
                    <Link href="/clients/create" class="card flex items-center gap-4 p-5 cursor-pointer">
                        <div class="w-12 h-12 bg-maroon-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-plus text-maroon-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 text-sm">Add Client</h4>
                            <p class="text-xs text-gray-500">Register new client</p>
                        </div>
                    </Link>
                    <Link href="/properties/create" class="card flex items-center gap-4 p-5 cursor-pointer">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-plus-circle text-green-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 text-sm">Add Property</h4>
                            <p class="text-xs text-gray-500">List new property</p>
                        </div>
                    </Link>
                    <Link href="/contracts/create" class="card flex items-center gap-4 p-5 cursor-pointer">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-file-signature text-purple-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 text-sm">New Contract</h4>
                            <p class="text-xs text-gray-500">Create contract</p>
                        </div>
                    </Link>
                    <Link href="/site-visits/create" class="card flex items-center gap-4 p-5 cursor-pointer">
                        <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-sky-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 text-sm">Schedule Visit</h4>
                            <p class="text-xs text-gray-500">Arrange site visit</p>
                        </div>
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-chart-bar text-maroon-500"></i> Sales Overview
                    </h3>
                    <div class="h-[250px]"><canvas ref="salesChartRef"></canvas></div>
                    <p v-if="!monthlyRevenue?.length" class="text-center py-8 text-gray-400 text-sm">No revenue data available</p>
                </div>
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-chart-line text-maroon-500"></i> Payment Trends
                    </h3>
                    <div class="h-[250px]"><canvas ref="paymentChartRef"></canvas></div>
                    <p v-if="!monthlyPayments?.length" class="text-center py-8 text-gray-400 text-sm">No payment data available</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-filter text-maroon-500"></i> Lead Pipeline
                    </h3>
                    <div class="flex items-center justify-center">
                        <div class="h-[250px]"><canvas ref="leadChartRef" class="max-w-[280px]"></canvas></div>
                    </div>
                    <p v-if="!leadStages?.length" class="text-center py-8 text-gray-400 text-sm">No lead data available</p>
                </div>
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-building text-maroon-500"></i> Property Status
                    </h3>
                    <div class="flex items-center justify-center">
                        <div class="h-[250px]"><canvas ref="propertyChartRef" class="max-w-[280px]"></canvas></div>
                    </div>
                    <p v-if="!propertyStatuses?.length" class="text-center py-8 text-gray-400 text-sm">No property data available</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-bell text-maroon-500"></i> Recent Activity
                    </h3>
                    <div class="space-y-3">
                        <div v-if="recentActivities.length === 0" class="text-center py-8 text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-2"></i>
                            <p class="text-sm">No recent activity</p>
                        </div>
                        <div v-for="act in recentActivities" :key="act.id" class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-xl transition-colors border-l-4 border-maroon-300">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ act.description }}</p>
                                <p class="text-xs text-gray-500">{{ timeAgo(act.created_at) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-calendar-check text-maroon-500"></i> Upcoming Site Visits
                    </h3>
                    <div class="space-y-3">
                        <div v-if="recentVisits.length === 0" class="text-center py-8 text-gray-400">
                            <i class="fas fa-calendar text-3xl mb-2"></i>
                            <p class="text-sm">No upcoming visits</p>
                        </div>
                        <div v-for="visit in recentVisits" :key="visit.id" class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                            <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-calendar-day text-green-600 text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ visit.client?.first_name }} {{ visit.client?.last_name }}</p>
                                <p class="text-xs text-gray-500">{{ formatDate(visit.scheduled_date) }} &middot; {{ formatTime(visit.scheduled_time) }}</p>
                            </div>
                            <span class="status-badge text-xs" :class="visit.status === 'scheduled' ? 'active' : 'pending'">
                                {{ visit.status }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, formatTime, timeAgo } from '../helpers.js';
import PageHeader from '../Components/PageHeader.vue';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const props = defineProps({
    stats: Object,
    recentVisits: Array,
    recentActivities: Array,
    monthlyRevenue: Array,
    monthlyPayments: Array,
    leadStages: Array,
    propertyStatuses: Array,
});

const salesChartRef = ref(null);
const paymentChartRef = ref(null);
const leadChartRef = ref(null);
const propertyChartRef = ref(null);

const chartColors = {
    maroon: '#541A1A',
    gold: '#D4A853',
    green: '#059669',
    blue: '#2563eb',
    yellow: '#ca8a04',
    orange: '#ea580c',
    purple: '#7c3aed',
    red: '#dc2626',
    gray: '#6b7280',
    indigo: '#4f46e5',
    teal: '#0d9488',
    pink: '#db2777',
};

onMounted(() => {
    if (props.monthlyRevenue?.length && salesChartRef.value) {
        new Chart(salesChartRef.value, {
            type: 'bar',
            data: {
                labels: props.monthlyRevenue.map(r => r.month),
                datasets: [{
                    label: 'Revenue',
                    data: props.monthlyRevenue.map(r => r.total),
                    backgroundColor: 'rgba(84, 26, 26, 0.7)',
                    borderColor: '#541A1A',
                    borderWidth: 2,
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => 'TZS ' + (v / 1000000).toFixed(0) + 'M' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    if (props.monthlyPayments?.length && paymentChartRef.value) {
        new Chart(paymentChartRef.value, {
            type: 'line',
            data: {
                labels: props.monthlyPayments.map(r => r.month),
                datasets: [{
                    label: 'Payments',
                    data: props.monthlyPayments.map(r => r.total),
                    borderColor: '#D4A853',
                    backgroundColor: 'rgba(212, 168, 83, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#D4A853',
                    pointRadius: 4,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => 'TZS ' + (v / 1000000).toFixed(0) + 'M' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    if (props.leadStages?.length && leadChartRef.value) {
        new Chart(leadChartRef.value, {
            type: 'doughnut',
            data: {
                labels: props.leadStages.map(s => s.stage),
                datasets: [{
                    data: props.leadStages.map(s => s.count),
                    backgroundColor: ['#541A1A', '#D4A853', '#059669', '#2563eb', '#ca8a04', '#ea580c', '#7c3aed'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 12, usePointStyle: true, font: { size: 11 } },
                    },
                },
                cutout: '65%',
            },
        });
    }

    if (props.propertyStatuses?.length && propertyChartRef.value) {
        new Chart(propertyChartRef.value, {
            type: 'doughnut',
            data: {
                labels: props.propertyStatuses.map(s => s.status),
                datasets: [{
                    data: props.propertyStatuses.map(s => s.count),
                    backgroundColor: ['#059669', '#2563eb', '#D4A853', '#ea580c', '#6b7280', '#541A1A'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 12, usePointStyle: true, font: { size: 11 } },
                    },
                },
                cutout: '65%',
            },
        });
    }
});
</script>

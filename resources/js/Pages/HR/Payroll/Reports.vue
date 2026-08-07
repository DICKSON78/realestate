<template>
    <div class="space-y-6">
        <PageHeader title="Payroll Reports" :subtitle="`Annual summary for ${year}`" icon="wallet">
            <template #actions>
                <input v-model="reportYear" type="number" class="form-input w-32" :placeholder="year">
                <button @click="changeYear" class="btn-primary">
                    <i class="fas fa-search"></i> View
                </button>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <StatCard label="Gross Pay" :value="annualTotals.gross" color="text-gray-900" bg="bg-gray-100" />
            <StatCard label="Net Pay" :value="annualTotals.net" color="text-green-600" bg="bg-green-100" />
            <StatCard label="PAYE Tax" :value="annualTotals.paye" color="text-red-600" bg="bg-red-100" />
            <StatCard label="NSSF" :value="annualTotals.nssf" color="text-orange-600" bg="bg-orange-100" />
            <StatCard label="Employer Cost" :value="annualTotals.employerCost" color="text-blue-600" bg="bg-blue-100" />
        </div>

        <div class="re-table-wrap">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="section-icon bg-maroon-100 mr-3">
                    <i class="fas fa-chart-line text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Monthly Trend</h3>
                    <p class="section-subtitle-text">Gross vs Net vs Employer cost by month</p>
                </div>
            </div>
            <div class="p-6"><div class="h-[280px]"><canvas ref="trendChartRef"></canvas></div></div>
        </div>

        <div class="re-table-wrap">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="section-icon bg-maroon-100 mr-3">
                    <i class="fas fa-chart-line text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Monthly Breakdown</h3>
                    <p class="section-subtitle-text">Payroll summary by month for {{ year }}</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Period</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-users w-3.5 text-maroon-500"></i>Employees</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Gross Pay</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill-wave w-3.5 text-maroon-500"></i>Net Pay</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-file-invoice w-3.5 text-maroon-500"></i>PAYE</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-piggy-bank w-3.5 text-maroon-500"></i>NSSF</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-heartbeat w-3.5 text-maroon-500"></i>NHIF</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Employer Cost</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="m in monthly" :key="m.period">
                            <td class="re-td-bold">{{ m.period }}</td>
                            <td class="re-td-muted text-right">{{ m.employee_count }}</td>
                            <td class="re-td-price">{{ formatMoney(m.total_gross) }}</td>
                            <td class="re-td-price text-green-700">{{ formatMoney(m.total_net) }}</td>
                            <td class="re-td-price text-red-600">{{ formatMoney(m.total_paye) }}</td>
                            <td class="re-td-price text-orange-600">{{ formatMoney(m.total_nssf) }}</td>
                            <td class="re-td-price text-purple-600">{{ formatMoney(m.total_nhif) }}</td>
                            <td class="re-td-price text-blue-700">{{ formatMoney(m.total_employer_cost) }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-5 py-3.5">Annual Total</td>
                            <td class="px-5 py-3.5 text-right">{{ monthly.reduce((s, m) => s + Number(m.employee_count), 0) }}</td>
                            <td class="px-5 py-3.5 text-right text-maroon-800 font-bold">{{ formatMoney(annualTotals.gross) }}</td>
                            <td class="px-5 py-3.5 text-right text-green-700">{{ formatMoney(annualTotals.net) }}</td>
                            <td class="px-5 py-3.5 text-right text-red-600">{{ formatMoney(annualTotals.paye) }}</td>
                            <td class="px-5 py-3.5 text-right text-orange-600">{{ formatMoney(annualTotals.nssf) }}</td>
                            <td class="px-5 py-3.5 text-right text-purple-600">{{ formatMoney(annualTotals.nhif) }}</td>
                            <td class="px-5 py-3.5 text-right text-blue-700">{{ formatMoney(annualTotals.employerCost) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { Chart, registerables } from 'chart.js';
import { formatMoney } from '../../../helpers.js';
import StatCard from '../../../Components/StatCard.vue';
import PageHeader from '../../../Components/PageHeader.vue';

Chart.register(...registerables);

const props = defineProps({ monthly: Array, annualTotals: Object, year: [String, Number] });
const reportYear = ref(props.year);
const trendChartRef = ref(null);
let chart = null;

function renderChart() {
    if (!trendChartRef.value || !props.monthly?.length) return;
    if (chart) chart.destroy();
    chart = new Chart(trendChartRef.value, {
        type: 'bar',
        data: {
            labels: props.monthly.map(m => m.period),
            datasets: [
                { label: 'Gross Pay', data: props.monthly.map(m => Number(m.total_gross)), backgroundColor: 'rgba(84,26,26,0.75)', borderRadius: 4 },
                { label: 'Net Pay', data: props.monthly.map(m => Number(m.total_net)), backgroundColor: 'rgba(22,163,74,0.75)', borderRadius: 4 },
                { label: 'Employer Cost', data: props.monthly.map(m => Number(m.total_employer_cost)), backgroundColor: 'rgba(37,99,235,0.65)', borderRadius: 4 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: TZS ${Number(ctx.raw).toLocaleString()}` } },
            },
            scales: {
                x: { grid: { display: false } },
                y: { ticks: { callback: (v) => v >= 1000000 ? `${(v / 1000000).toFixed(1)}M` : v >= 1000 ? `${(v / 1000).toFixed(0)}K` : v } },
            },
        },
    });
}

onMounted(renderChart);
watch(() => props.monthly, renderChart);

function changeYear() {
    router.get('/hr/payroll/reports', { year: reportYear.value });
}
</script>

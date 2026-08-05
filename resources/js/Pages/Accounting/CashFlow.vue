<template>
    <div class="space-y-6">
        <PageHeader title="Cash Flow Statement" subtitle="Monthly inflow and outflow tracking" icon="coins" back="/accounting">
            <template #actions>
                <input v-model="filterYear" type="number" class="form-input !w-auto">
                <button @click="applyFilter" class="btn-primary">View</button>
            </template>
        </PageHeader>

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

        <div class="re-table-wrap">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="section-icon bg-cyan-100 mr-3">
                    <i class="fas fa-calendar text-cyan-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Monthly Breakdown</h3>
                    <p class="section-subtitle-text">Cash flow by month</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Month</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-arrow-down w-3.5 text-maroon-500"></i>Inflow</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-arrow-up w-3.5 text-maroon-500"></i>Outflow</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-chart-line w-3.5 text-maroon-500"></i>Net</span></th>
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
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ monthly: Array, totals: Object, year: [String, Number] });
const filterYear = ref(String(props.year));

function applyFilter() { router.get('/accounting/cash-flow', { year: filterYear.value }); }
</script>

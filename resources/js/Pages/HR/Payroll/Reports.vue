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
            <StatCard label="NHIF" :value="annualTotals.nhif" color="text-purple-600" bg="bg-purple-100" />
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
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { formatMoney } from '../../../helpers.js';
import StatCard from '../../../Components/StatCard.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ monthly: Array, annualTotals: Object, year: [String, Number] });
const reportYear = ref(props.year);

function changeYear() {
    router.get('/hr/payroll/reports', { year: reportYear.value });
}
</script>

<template>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Payroll Reports</h1>
                <p class="text-gray-600">Annual summary for {{ year }}</p>
            </div>
            <div class="flex gap-3">
                <input v-model="reportYear" type="number" class="form-input w-32" :placeholder="year">
                <button @click="changeYear" class="px-4 py-2 bg-maroon-800 text-white rounded-lg text-sm font-medium">
                    <i class="fas fa-search mr-2"></i> View
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <StatCard label="Gross Pay" :value="annualTotals.gross" color="text-gray-900" bg="bg-gray-100" />
            <StatCard label="Net Pay" :value="annualTotals.net" color="text-green-600" bg="bg-green-100" />
            <StatCard label="PAYE Tax" :value="annualTotals.paye" color="text-red-600" bg="bg-red-100" />
            <StatCard label="NSSF" :value="annualTotals.nssf" color="text-orange-600" bg="bg-orange-100" />
            <StatCard label="NHIF" :value="annualTotals.nhif" color="text-purple-600" bg="bg-purple-100" />
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-900">Monthly Breakdown</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Period</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Employees</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Gross Pay</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Net Pay</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">PAYE</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">NSSF</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">NHIF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="m in monthly" :key="m.period" class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ m.period }}</td>
                            <td class="px-4 py-3 text-right">{{ m.employee_count }}</td>
                            <td class="px-4 py-3 text-right font-medium">{{ formatMoney(m.total_gross) }}</td>
                            <td class="px-4 py-3 text-right text-green-700">{{ formatMoney(m.total_net) }}</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ formatMoney(m.total_paye) }}</td>
                            <td class="px-4 py-3 text-right text-orange-600">{{ formatMoney(m.total_nssf) }}</td>
                            <td class="px-4 py-3 text-right text-purple-600">{{ formatMoney(m.total_nhif) }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-4 py-3">Annual Total</td>
                            <td class="px-4 py-3 text-right">{{ monthly.reduce((s, m) => s + Number(m.employee_count), 0) }}</td>
                            <td class="px-4 py-3 text-right">{{ formatMoney(annualTotals.gross) }}</td>
                            <td class="px-4 py-3 text-right text-green-700">{{ formatMoney(annualTotals.net) }}</td>
                            <td class="px-4 py-3 text-right text-red-600">{{ formatMoney(annualTotals.paye) }}</td>
                            <td class="px-4 py-3 text-right text-orange-600">{{ formatMoney(annualTotals.nssf) }}</td>
                            <td class="px-4 py-3 text-right text-purple-600">{{ formatMoney(annualTotals.nhif) }}</td>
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

const props = defineProps({ monthly: Array, annualTotals: Object, year: [String, Number] });
const reportYear = ref(props.year);

function changeYear() {
    router.get('/hr/payroll/reports', { year: reportYear.value });
}
</script>

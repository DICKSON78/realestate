<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Payslip</h1>
                <p class="text-gray-600">Period: {{ payroll.period }}</p>
            </div>
            <div class="flex gap-3">
                <Link href="/hr/payroll" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </Link>
                <a :href="`/hr/payroll/${payroll.id}/pdf`" target="_blank" class="px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 text-sm font-medium">
                    <i class="fas fa-download mr-2"></i> Download PDF
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-700 px-6 py-4">
                <div class="flex justify-between items-center text-white">
                    <div>
                        <h2 class="text-xl font-bold">{{ payroll.employee?.first_name }} {{ payroll.employee?.last_name }}</h2>
                        <p class="text-white/70 text-sm">{{ payroll.employee?.position }} · {{ payroll.employee?.department }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-white/70">Employee #{{ payroll.employee?.employee_number }}</p>
                        <p class="text-sm text-white/70">{{ payroll.employee?.branch?.name }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Earnings</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Basic Salary</span><span class="font-medium">{{ formatMoney(payroll.basic_salary) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Housing Allowance</span><span class="font-medium">{{ formatMoney(payroll.housing_allowance) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Transport Allowance</span><span class="font-medium">{{ formatMoney(payroll.transport_allowance) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Medical Allowance</span><span class="font-medium">{{ formatMoney(payroll.medical_allowance) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Meal Allowance</span><span class="font-medium">{{ formatMoney(payroll.meal_allowance) }}</span></div>
                        <div v-if="payroll.other_allowances > 0" class="flex justify-between text-sm"><span class="text-gray-600">Other Allowances</span><span class="font-medium">{{ formatMoney(payroll.other_allowances) }}</span></div>
                        <hr>
                        <div class="flex justify-between font-bold text-base"><span>Gross Pay</span><span class="text-green-700">{{ formatMoney(payroll.gross_pay) }}</span></div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Deductions</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm"><span class="text-gray-600">NSSF (Employee 10%)</span><span class="font-medium text-red-600">{{ formatMoney(payroll.nssf_employee) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">NHIF</span><span class="font-medium text-red-600">{{ formatMoney(payroll.nhif) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">PAYE Tax</span><span class="font-medium text-red-600">{{ formatMoney(payroll.paye_tax) }}</span></div>
                        <div v-if="payroll.other_deductions > 0" class="flex justify-between text-sm"><span class="text-gray-600">Other Deductions</span><span class="font-medium text-red-600">{{ formatMoney(payroll.other_deductions) }}</span></div>
                        <hr>
                        <div class="flex justify-between font-bold text-base"><span>Total Deductions</span><span class="text-red-700">{{ formatMoney(payroll.total_deductions) }}</span></div>
                        <hr class="mt-4">
                        <div class="flex justify-between text-lg font-bold"><span>Net Pay</span><span class="text-green-700">{{ formatMoney(payroll.net_pay) }}</span></div>
                        <div class="flex justify-between text-sm text-gray-500"><span>NSSF (Employer 10%)</span><span>{{ formatMoney(payroll.nssf_employer) }}</span></div>
                    </div>
                </div>
            </div>

            <div v-if="payroll.status === 'paid'" class="bg-green-50 border-t border-green-200 px-6 py-3 flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600"></i>
                <span class="text-sm text-green-800">Paid on {{ formatDate(payroll.paid_at) }}</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Payment Details</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Bank Name</p>
                    <p class="font-medium">{{ payroll.employee?.bank_name || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Account Name</p>
                    <p class="font-medium">{{ payroll.employee?.bank_account_name || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Account Number</p>
                    <p class="font-medium">{{ payroll.employee?.bank_account_number || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Branch</p>
                    <p class="font-medium">{{ payroll.employee?.bank_branch || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">TIN</p>
                    <p class="font-medium">{{ payroll.employee?.tin || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">NSSF Number</p>
                    <p class="font-medium">{{ payroll.employee?.nssf_number || '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">NHIF Number</p>
                    <p class="font-medium">{{ payroll.employee?.nhif_number || '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatDate, formatMoney } from '../../../helpers.js';

defineProps({ payroll: Object });
</script>

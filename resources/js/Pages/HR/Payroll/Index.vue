<template>
    <div class="space-y-6">
        <PageHeader title="Payroll" :subtitle="`Manage employee payroll and statutory deductions`" icon="wallet">
            <template #actions>
                <input v-model="generatePeriod" type="month" class="form-input w-44" placeholder="YYYY-MM">
                <button @click="generatePayroll" class="btn-primary" :disabled="generating">
                    <i class="fas fa-cogs"></i> {{ generating ? 'Generating...' : 'Generate' }}
                </button>
                <a :href="`/hr/payroll/bank-export?period=${currentPeriod}`" class="btn-secondary">
                    <i class="fas fa-file-csv"></i> Bank Export
                </a>
            </template>
        </PageHeader>

        <!-- Period navigation -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1">
                    <button @click="goPeriod(-1)" class="h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-maroon-800 transition-all flex items-center justify-center" title="Previous month">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                    <span class="px-4 h-8 inline-flex items-center rounded-lg bg-maroon-800 text-white text-sm font-semibold min-w-[110px] justify-center">{{ currentPeriod }}</span>
                    <button @click="goPeriod(1)" class="h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-maroon-800 transition-all flex items-center justify-center" title="Next month">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
                <span v-if="filtered.length" class="text-sm text-gray-500 hidden sm:inline">{{ filtered.length }} record{{ filtered.length !== 1 ? 's' : '' }}</span>
            </div>
            <div v-if="stats" class="flex items-center gap-2">
                <span class="badge bg-green-100 text-green-700"><i class="fas fa-check-circle mr-1 text-[10px]"></i>Paid {{ formatMoney(stats.paid) }}</span>
                <span class="badge bg-yellow-100 text-yellow-700"><i class="fas fa-clock mr-1 text-[10px]"></i>Pending {{ formatMoney(stats.pending) }}</span>
            </div>
        </div>

        <!-- Stats -->
        <div v-if="payrolls.data.length" class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="stat-card">
                <div class="stat-icon bg-gray-100"><i class="fas fa-users text-gray-600"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Payroll Entries</p><p class="mt-1 text-2xl font-bold text-gray-900">{{ payrolls.data.length }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-gold-100"><i class="fas fa-coins text-gold-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Gross Pay</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(stats.totalGross) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-green-100"><i class="fas fa-money-bill-wave text-green-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Net Pay</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(stats.totalNet) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-red-100"><i class="fas fa-receipt text-red-600"></i></div>
                <div><p class="text-sm font-medium text-gray-600">PAYE Tax</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(stats.totalPaye) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-blue-100"><i class="fas fa-building text-blue-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Employer Cost</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(stats.totalEmployerCost) }}</p></div>
            </div>
        </div>

        <!-- Payroll table -->
        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th class="w-10"></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Employee</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-coins w-3.5 text-maroon-500"></i>Gross</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-piggy-bank w-3.5 text-maroon-500"></i>NSSF</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-heartbeat w-3.5 text-maroon-500"></i>NHIF</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-receipt w-3.5 text-maroon-500"></i>PAYE</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-minus-circle w-3.5 text-maroon-500"></i>Deductions</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill-wave w-3.5 text-maroon-500"></i>Net Pay</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template v-for="p in pagedItems" :key="p.id">
                            <tr>
                                <td class="py-4 pl-5 pr-0">
                                    <button @click="toggleExpand(p)" class="h-7 w-7 rounded-lg flex items-center justify-center transition-all duration-200"
                                            :class="expandedId === p.id ? 'bg-maroon-100 text-maroon-800' : 'text-gray-400 hover:bg-gray-100 hover:text-gray-600'"
                                            :title="expandedId === p.id ? 'Collapse breakdown' : 'View breakdown'">
                                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': expandedId === p.id }"></i>
                                    </button>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0" :class="avatarColor(p)">
                                            {{ initials(p) }}
                                        </div>
                                        <div class="min-w-0">
                                            <button @click="viewPayslip(p)" class="font-semibold text-gray-900 hover:text-maroon-800 transition-colors text-left truncate block max-w-[180px]">
                                                {{ p.employee?.first_name }} {{ p.employee?.last_name }}
                                            </button>
                                            <p class="text-xs text-gray-400 flex items-center gap-1.5 mt-0.5">
                                                <span>{{ p.payslip_number || '-' }}</span>
                                                <span v-if="p.employee?.department" class="text-gray-300">·</span>
                                                <span v-if="p.employee?.department" class="truncate">{{ p.employee.department }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right font-semibold text-gray-900">{{ formatMoneyExact(p.gross_pay) }}</td>
                                <td class="text-right font-medium text-gray-700">{{ formatMoneyExact(p.nssf_employee) }}</td>
                                <td class="text-right font-medium text-gray-700">{{ formatMoneyExact(p.nhif) }}</td>
                                <td class="text-right font-medium text-gray-700">{{ formatMoneyExact(p.paye_tax) }}</td>
                                <td class="text-right font-medium text-gray-700">{{ formatMoneyExact(p.total_deductions) }}</td>
                                <td class="py-4 px-5">
                                    <div class="flex flex-col items-end">
                                        <span class="font-bold text-gray-900">{{ formatMoneyExact(p.net_pay) }}</span>
                                        <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden mt-1.5" title="Net to gross ratio">
                                            <div class="h-full bg-gray-400 rounded-full transition-all duration-500" :style="{ width: payoutPct(p) + '%' }"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="badge" :class="statusClass(p.status)">{{ p.status }}</span>
                                    <span v-if="p.paid_at" class="block text-xs text-gray-400 mt-1">{{ formatDate(p.paid_at) }}</span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-end gap-1" @click.stop>
                                        <button @click="viewPayslip(p)" class="btn-icon-primary" title="Payslip">
                                            <i class="fas fa-file-invoice"></i>
                                        </button>
                                        <button v-if="p.status === 'pending'" @click="editPayroll(p)" class="btn-icon-blue" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <button v-if="p.status === 'pending'" @click="markPaid(p)" class="btn-icon-green" title="Mark Paid" :disabled="p.processing">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Expandable breakdown -->
                            <tr v-if="expandedId === p.id">
                                <td colspan="10" class="bg-maroon-50/30 !px-0 !py-0">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 border-t border-maroon-100">
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                                <i class="fas fa-arrow-up text-green-600"></i> Earnings
                                            </p>
                                            <div class="space-y-2 text-sm">
                                                <div v-for="row in earningsRows(p)" :key="row.label" class="flex justify-between">
                                                    <span class="text-gray-500">{{ row.label }}</span>
                                                    <span class="font-medium text-gray-800">{{ formatMoney(row.value) }}</span>
                                                </div>
                                                <div class="flex justify-between pt-2 border-t border-gray-200">
                                                    <span class="font-semibold text-gray-900">Gross Pay</span>
                                                    <span class="font-bold text-gray-900">{{ formatMoney(p.gross_pay) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                                <i class="fas fa-arrow-down text-red-600"></i> Deductions
                                            </p>
                                            <div class="space-y-2 text-sm">
                                                <div v-for="row in deductionRows(p)" :key="row.label" class="flex justify-between">
                                                    <span class="text-gray-500">{{ row.label }}</span>
                                                    <span class="font-medium text-gray-700">{{ formatMoney(row.value) }}</span>
                                                </div>
                                                <div class="flex justify-between pt-2 mt-1 border-t border-gray-200">
                                                    <span class="font-semibold text-gray-900">Total Deductions</span>
                                                    <span class="font-bold text-gray-900">{{ formatMoney(p.total_deductions) }}</span>
                                                </div>
                                            </div>
                                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                                <div class="flex justify-between items-center mb-1.5">
                                                    <span class="text-sm font-medium text-gray-600">Net Pay</span>
                                                    <span class="font-bold text-gray-900 text-base">{{ formatMoney(p.net_pay) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                                <i class="fas fa-building text-blue-600"></i> Employer Cost
                                            </p>
                                            <div class="space-y-2 text-sm">
                                                <div class="flex justify-between"><span class="text-gray-500">Gross Pay</span><span class="font-medium text-gray-800">{{ formatMoney(p.gross_pay) }}</span></div>
                                                <div class="flex justify-between"><span class="text-gray-500">NSSF (Employer)</span><span class="font-medium text-gray-800">{{ formatMoney(p.nssf_employer) }}</span></div>
                                                <div class="flex justify-between"><span class="text-gray-500">SDL</span><span class="font-medium text-gray-800">{{ formatMoney(p.sdl) }}</span></div>
                                                <div class="flex justify-between"><span class="text-gray-500">WCF</span><span class="font-medium text-gray-800">{{ formatMoney(p.wcf) }}</span></div>
                                                <div class="flex justify-between pt-2 border-t border-gray-200">
                                                    <span class="font-semibold text-gray-900">Total Employer Cost</span>
                                                    <span class="font-bold text-gray-900">{{ formatMoney(p.employer_cost) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 pb-6">
                                        <div class="text-xs text-gray-500 leading-relaxed">
                                            <p class="font-semibold text-gray-700 mb-1">Verification</p>
                                            <p>Payslip No: <span class="font-medium text-gray-900">{{ p.payslip_number || '-' }}</span> · Period: <span class="font-medium text-gray-900">{{ p.period }}</span></p>
                                            <p>Net Pay: <span class="font-medium text-gray-900">{{ formatMoney(p.net_pay) }}</span> · Employee: <span class="font-medium text-gray-900">{{ p.employee?.first_name }} {{ p.employee?.last_name }}</span></p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div v-if="expandedQr" class="bg-white border border-gray-200 rounded-lg p-1.5 shadow-sm">
                                                <img :src="expandedQr" alt="Payslip QR" class="w-20 h-20">
                                            </div>
                                            <div v-else class="w-20 h-20 flex items-center justify-center bg-gray-50 border border-dashed border-gray-200 rounded-lg text-gray-400">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </div>
                                            <p class="text-[10px] text-gray-400 max-w-[120px] leading-snug">Scan to verify payslip authenticity</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr v-if="!pagedItems.length">
                            <td colspan="10" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-coins"></i></div>
                                    <h3>No Payroll Records</h3>
                                    <p>Select a period above and click "Generate" to create payroll for your employees.</p>
                                    <button @click="generatePeriod = currentPeriod" class="btn-secondary mt-4">
                                        <i class="fas fa-cogs"></i> Generate for {{ currentPeriod }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="filtered.length" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-semibold text-gray-900">{{ pageStart }}</span> to <span class="font-semibold text-gray-900">{{ pageEnd }}</span> of <span class="font-semibold text-gray-900">{{ filtered.length }}</span> entries
                </p>
                <div class="flex items-center gap-1.5">
                    <button @click="goPage(currentPage - 1)" :disabled="currentPage === 1" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button v-for="pg in pageNumbers" :key="pg" @click="goPage(pg)"
                            class="h-8 w-8 rounded-lg text-xs font-medium transition-colors"
                            :class="pg === currentPage ? 'bg-maroon-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                        {{ pg }}
                    </button>
                    <button @click="goPage(currentPage + 1)" :disabled="currentPage === totalPages" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <AppModal :show="editModal" title="Edit Payroll" subtitle="Adjust allowances and deductions" icon="coins" iconBg="bg-maroon-100" iconColor="text-maroon-800" @close="editModal = false">
            <div class="space-y-4" v-if="editing">
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="form-label">Basic Salary</label><p class="text-sm font-medium">{{ formatMoney(editing.basic_salary) }}</p></div>
                    <div><label class="form-label">Gross Pay</label><p class="text-sm font-medium">{{ formatMoney(editing.gross_pay) }}</p></div>
                    <div><label class="form-label">Housing Allowance</label><input type="number" v-model.number="editForm.housing" class="form-input" min="0" step="0.01"></div>
                    <div><label class="form-label">Transport Allowance</label><input type="number" v-model.number="editForm.transport" class="form-input" min="0" step="0.01"></div>
                    <div><label class="form-label">Medical Allowance</label><input type="number" v-model.number="editForm.medical" class="form-input" min="0" step="0.01"></div>
                    <div><label class="form-label">Meal Allowance</label><input type="number" v-model.number="editForm.meal" class="form-input" min="0" step="0.01"></div>
                    <div><label class="form-label">Other Allowances</label><input type="number" v-model.number="editForm.otherAllow" class="form-input" min="0" step="0.01"></div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Additional Earnings</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="form-label">Overtime Hours</label><input type="number" v-model.number="editForm.overtimeHours" class="form-input" min="0" step="0.5"></div>
                        <div><label class="form-label">Overtime Rate (per hr)</label><input type="number" v-model.number="editForm.overtimeRate" class="form-input" min="0" step="0.01"></div>
                        <div><label class="form-label">Bonus</label><input type="number" v-model.number="editForm.bonus" class="form-input" min="0" step="0.01"></div>
                        <div><label class="form-label">Commission</label><input type="number" v-model.number="editForm.commission" class="form-input" min="0" step="0.01"></div>
                    </div>
                    <p v-if="computedOvertime !== editForm.overtimePay" class="text-xs text-blue-600 mt-2">
                        Overtime pay auto-calculates: {{ formatMoney(computedOvertime) }}
                    </p>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Additional Deductions</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="form-label">Salary Advance</label><input type="number" v-model.number="editForm.salaryAdvance" class="form-input" min="0" step="0.01"></div>
                        <div><label class="form-label">Loan Installment</label><input type="number" v-model.number="editForm.loanDeduction" class="form-input" min="0" step="0.01"></div>
                        <div><label class="form-label">Other Deductions</label><input type="number" v-model.number="editForm.otherDed" class="form-input" min="0" step="0.01"></div>
                        <div><label class="form-label">WHT (Allowances)</label><input type="number" v-model.number="editForm.wht" class="form-input" min="0" step="0.01"></div>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 text-sm space-y-1">
                    <p class="flex justify-between"><span>NSSF (Employee):</span><span class="font-medium text-gray-700">{{ formatMoney(editing.nssf_employee) }}</span></p>
                    <p class="flex justify-between"><span>NHIF:</span><span class="font-medium text-gray-700">{{ formatMoney(editing.nhif) }}</span></p>
                    <p class="flex justify-between"><span>PAYE Tax:</span><span class="font-medium text-gray-700">{{ formatMoney(editing.paye_tax) }}</span></p>
                    <p class="flex justify-between"><span>SDL (Employer):</span><span class="font-medium text-gray-700">{{ formatMoney(editing.sdl) }}</span></p>
                    <p class="flex justify-between"><span>WCF (Employer):</span><span class="font-medium text-gray-700">{{ formatMoney(editing.wcf) }}</span></p>
                    <p class="flex justify-between text-base"><span class="font-semibold">Net Pay:</span><span class="font-bold text-gray-900">{{ formatMoney(editing.net_pay) }}</span></p>
                    <p class="flex justify-between text-xs"><span class="text-gray-500">Employer Cost:</span><span class="font-semibold text-gray-700">{{ formatMoney(editing.employer_cost) }}</span></p>
                </div>
            </div>
            <template #footer>
                <button @click="editModal = false" class="btn-secondary">Cancel</button>
                <button @click="savePayroll" class="btn-primary flex items-center gap-2" :disabled="saving">
                    <i class="fas fa-spinner fa-spin" v-if="saving"></i><i class="fas fa-save" v-else></i> {{ saving ? 'Saving...' : 'Save' }}
                </button>
            </template>
        </AppModal>

        <AppModal :show="payslipModal" title="Payslip" :subtitle="`Period: ${payrollView?.period || ''}`" icon="file-invoice" iconBg="bg-maroon-100" iconColor="text-maroon-800" size="2xl" @close="payslipModal = false">
            <div v-if="payslipViewError" class="flex items-center justify-center py-8">
                <div class="text-center"><i class="fas fa-exclamation-triangle text-3xl text-red-400 mb-2"></i><p class="text-red-500 text-sm">{{ payslipViewError }}</p></div>
            </div>
            <div v-else-if="payrollView" class="space-y-5">
                <div class="bg-gradient-to-r from-maroon-800 to-maroon-700 -mx-6 -mt-6 px-6 py-4 mb-4">
                    <div class="flex justify-between items-center text-white">
                        <div class="flex items-center gap-3">
                            <div class="h-11 w-11 rounded-full bg-white/15 flex items-center justify-center font-bold text-white text-sm">{{ initials(payrollView) }}</div>
                            <div>
                                <h2 class="text-lg font-bold">{{ payrollView.employee?.first_name }} {{ payrollView.employee?.last_name }}</h2>
                                <p class="text-white/70 text-xs">{{ payrollView.employee?.position }} · {{ payrollView.employee?.department }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-white/70">#{{ payrollView.employee?.employee_number }}</p>
                            <p class="text-xs text-white/70">{{ payrollView.employee?.branch?.name }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Earnings</h3>
                        <div class="space-y-2 text-sm">
                            <div v-for="row in earningsRows(payrollView)" :key="row.label" class="flex justify-between">
                                <span class="text-gray-600">{{ row.label }}</span><span class="font-medium">{{ formatMoney(row.value) }}</span>
                            </div>
                            <hr>
                            <div class="flex justify-between font-bold"><span>Gross Pay</span><span class="text-gray-900">{{ formatMoney(payrollView.gross_pay) }}</span></div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Deductions</h3>
                        <div class="space-y-2 text-sm">
                            <div v-for="row in deductionRows(payrollView)" :key="row.label" class="flex justify-between">
                                <span class="text-gray-600">{{ row.label }}</span><span class="font-medium text-gray-700">{{ formatMoney(row.value) }}</span>
                            </div>
                            <hr>
                            <div class="flex justify-between font-bold"><span>Total Deductions</span><span class="text-gray-900">{{ formatMoney(payrollView.total_deductions) }}</span></div>
                            <hr class="mt-3">
                            <div class="flex justify-between text-base font-bold"><span>Net Pay</span><span class="text-gray-900">{{ formatMoney(payrollView.net_pay) }}</span></div>
                            <div class="flex justify-between text-xs"><span class="text-gray-500">Employer Cost</span><span class="font-semibold text-gray-700">{{ formatMoney(payrollView.employer_cost) }}</span></div>
                        </div>
                    </div>
                </div>

                <div v-if="payrollView.employee?.bank_name" class="bg-gray-50 rounded-lg p-3 text-xs space-y-1">
                    <p class="font-semibold text-gray-700">Payment Details</p>
                    <p class="text-gray-600">{{ payrollView.employee.bank_name }} · {{ payrollView.employee.bank_account_number }} · {{ payrollView.employee.bank_account_name }} · {{ payrollView.employee.bank_branch }}</p>
                </div>
                <div v-if="payrollView.employee?.tin || payrollView.employee?.nssf_number || payrollView.employee?.nhif_number" class="text-xs text-gray-500 flex gap-4">
                    <span v-if="payrollView.employee.tin">TIN: {{ payrollView.employee.tin }}</span>
                    <span v-if="payrollView.employee.nssf_number">NSSF: {{ payrollView.employee.nssf_number }}</span>
                    <span v-if="payrollView.employee.nhif_number">NHIF: {{ payrollView.employee.nhif_number }}</span>
                </div>
            </div>
            <template #footer>
                <button @click="payslipModal = false" class="btn-secondary">Close</button>
                <a v-if="payrollView" :href="`/hr/payroll/${payrollView.id}/pdf`" target="_blank" class="btn-primary flex items-center gap-2">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import QRCode from 'qrcode';
import { formatDate, formatMoney, formatMoneyExact, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ payrolls: Object, stats: Object, currentPeriod: String });

const pageSize = 10;
const currentPage = ref(1);
const expandedId = ref(null);
const expandedQr = ref('');

function qrData(p) {
    return [
        'PAYSLIP',
        p.payslip_number || String(p.id),
        `${p.employee?.first_name || ''} ${p.employee?.last_name || ''}`,
        p.period,
        Number(p.gross_pay || 0).toFixed(2),
        Number(p.net_pay || 0).toFixed(2),
    ].join('|');
}

async function generateQr(p) {
    expandedQr.value = '';
    try {
        expandedQr.value = await QRCode.toDataURL(qrData(p), {
            margin: 1,
            width: 160,
            color: { dark: '#541A1A', light: '#FFFFFF' },
        });
    } catch {
        expandedQr.value = '';
    }
}

function toggleExpand(p) {
    if (expandedId.value === p.id) {
        expandedId.value = null;
        expandedQr.value = '';
    } else {
        expandedId.value = p.id;
        generateQr(p);
    }
}

const filtered = computed(() => props.payrolls.data || []);

const totalPages = computed(() => Math.max(1, Math.ceil(filtered.value.length / pageSize)));

const pagedItems = computed(() => {
    const start = (currentPage.value - 1) * pageSize;
    return filtered.value.slice(start, start + pageSize);
});

const pageStart = computed(() => filtered.value.length ? (currentPage.value - 1) * pageSize + 1 : 0);
const pageEnd = computed(() => Math.min(currentPage.value * pageSize, filtered.value.length));

const pageNumbers = computed(() => {
    const pages = [];
    for (let i = 1; i <= totalPages.value; i++) pages.push(i);
    return pages;
});

function goPage(pg) {
    if (pg < 1 || pg > totalPages.value) return;
    currentPage.value = pg;
    expandedId.value = null;
    expandedQr.value = '';
}

function goPeriod(offset) {
    const [y, m] = props.currentPeriod.split('-').map(Number);
    const d = new Date(y, m - 1 + offset, 1);
    router.get('/hr/payroll', { period: `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}` });
}

const avatarPalette = ['bg-maroon-800', 'bg-gold-600', 'bg-blue-600', 'bg-green-600', 'bg-purple-600', 'bg-teal-600', 'bg-indigo-600', 'bg-rose-600'];
function avatarColor(p) {
    return avatarPalette[(p.id || 0) % avatarPalette.length];
}
function initials(p) {
    const first = p.employee?.first_name || '';
    const last = p.employee?.last_name || '';
    return ((first.charAt(0) || '') + (last.charAt(0) || '')).toUpperCase() || '?';
}

function payoutPct(p) {
    const gross = Number(p.gross_pay) || 0;
    const net = Number(p.net_pay) || 0;
    return gross > 0 ? Math.min(100, Math.max(0, (net / gross) * 100)) : 0;
}

function earningsRows(p) {
    const rows = [{ label: 'Basic Salary', value: p.basic_salary }];
    if (Number(p.housing_allowance) > 0) rows.push({ label: 'Housing Allowance', value: p.housing_allowance });
    if (Number(p.transport_allowance) > 0) rows.push({ label: 'Transport Allowance', value: p.transport_allowance });
    if (Number(p.medical_allowance) > 0) rows.push({ label: 'Medical Allowance', value: p.medical_allowance });
    if (Number(p.meal_allowance) > 0) rows.push({ label: 'Meal Allowance', value: p.meal_allowance });
    if (Number(p.other_allowances) > 0) rows.push({ label: 'Other Allowances', value: p.other_allowances });
    if (Number(p.overtime_pay) > 0) rows.push({ label: `Overtime (${p.overtime_hours}h @ ${formatMoney(p.overtime_rate)})`, value: p.overtime_pay });
    if (Number(p.bonus) > 0) rows.push({ label: 'Bonus', value: p.bonus });
    if (Number(p.commission) > 0) rows.push({ label: 'Commission', value: p.commission });
    return rows;
}

function deductionRows(p) {
    const rows = [
        { label: 'NSSF (Employee 10%)', value: p.nssf_employee },
        { label: 'NHIF', value: p.nhif },
        { label: 'PAYE Tax', value: p.paye_tax },
    ];
    if (Number(p.wht_tax) > 0) rows.push({ label: 'WHT (Allowances)', value: p.wht_tax });
    if (Number(p.salary_advance) > 0) rows.push({ label: 'Salary Advance', value: p.salary_advance });
    if (Number(p.loan_deduction) > 0) rows.push({ label: 'Loan Installment', value: p.loan_deduction });
    if (Number(p.other_deductions) > 0) rows.push({ label: 'Other Deductions', value: p.other_deductions });
    return rows;
}

const generatePeriod = ref(props.currentPeriod || '');
const generating = ref(false);
const editModal = ref(false);
const editing = ref(null);
const editForm = ref({
    housing: 0, transport: 0, medical: 0, meal: 0, otherAllow: 0, otherDed: 0,
    overtimeHours: 0, overtimeRate: 0, overtimePay: 0, bonus: 0, commission: 0,
    salaryAdvance: 0, loanDeduction: 0, wht: 0,
});
const saving = ref(false);
const payslipModal = ref(false);
const payrollView = ref(null);
const loadingPayslip = ref(false);
const payslipViewError = ref('');

const computedOvertime = computed(() => Number(editForm.value.overtimeHours || 0) * Number(editForm.value.overtimeRate || 0));

function generatePayroll() {
    if (!generatePeriod.value) return;
    generating.value = true;
    router.post('/hr/payroll/generate', { period: generatePeriod.value }, {
        onFinish: () => { generating.value = false; },
    });
}

async function viewPayslip(p) {
    payslipViewError.value = '';
    loadingPayslip.value = true;
    payslipModal.value = true;
    try {
        const res = await fetch(`/hr/payroll/${p.id}`, { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('Failed to load payslip');
        payrollView.value = await res.json();
    } catch {
        payslipViewError.value = 'Failed to load payslip';
    }
    loadingPayslip.value = false;
}

function editPayroll(p) {
    editing.value = p;
    editForm.value = {
        housing: Number(p.housing_allowance),
        transport: Number(p.transport_allowance),
        medical: Number(p.medical_allowance),
        meal: Number(p.meal_allowance),
        otherAllow: Number(p.other_allowances),
        otherDed: Number(p.other_deductions),
        overtimeHours: Number(p.overtime_hours),
        overtimeRate: Number(p.overtime_rate),
        overtimePay: Number(p.overtime_pay),
        bonus: Number(p.bonus),
        commission: Number(p.commission),
        salaryAdvance: Number(p.salary_advance),
        loanDeduction: Number(p.loan_deduction),
        wht: Number(p.wht_tax),
    };
    editModal.value = true;
}

function savePayroll() {
    if (!editing.value) return;
    saving.value = true;
    router.put(`/hr/payroll/${editing.value.id}`, {
        housing_allowance: editForm.value.housing,
        transport_allowance: editForm.value.transport,
        medical_allowance: editForm.value.medical,
        meal_allowance: editForm.value.meal,
        other_allowances: editForm.value.otherAllow,
        other_deductions: editForm.value.otherDed,
        overtime_hours: editForm.value.overtimeHours,
        overtime_rate: editForm.value.overtimeRate,
        bonus: editForm.value.bonus,
        commission: editForm.value.commission,
        salary_advance: editForm.value.salaryAdvance,
        loan_deduction: editForm.value.loanDeduction,
        wht_tax: editForm.value.wht,
    }, {
        onFinish: () => {
            saving.value = false;
            editModal.value = false;
            editing.value = null;
        },
    });
}

function markPaid(p) {
    if (!confirm('Mark this payroll as paid?')) return;
    p.processing = true;
    router.post(`/hr/payroll/${p.id}/mark-paid`, {}, {
        onFinish: () => { p.processing = false; },
    });
}
</script>

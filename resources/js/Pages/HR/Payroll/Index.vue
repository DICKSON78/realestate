<template>
    <div class="space-y-6">
        <PageHeader title="Payroll" :subtitle="`Manage employee payroll — ${currentPeriod}`" icon="wallet">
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

        <div v-if="payrolls.data.length" class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <StatCard label="Gross Pay" :value="stats.totalGross" color="text-gray-900" bg="bg-gray-100" icon="coins" />
            <StatCard label="Net Pay" :value="stats.totalNet" color="text-green-600" bg="bg-green-100" icon="check-circle" />
            <StatCard label="PAYE Tax" :value="stats.totalPaye" color="text-red-600" bg="bg-red-100" icon="receipt" />
            <StatCard label="Employer Cost" :value="stats.totalEmployerCost" color="text-blue-600" bg="bg-blue-100" icon="building" />
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Employee</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Basic</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Allowances</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-clock w-3.5 text-maroon-500"></i>Overtime</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Bonus / Comm.</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Gross</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-piggy-bank w-3.5 text-maroon-500"></i>NSSF</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-heartbeat w-3.5 text-maroon-500"></i>NHIF</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-receipt w-3.5 text-maroon-500"></i>PAYE</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-minus-circle w-3.5 text-maroon-500"></i>Deductions</span></th>
                            <th class="re-th-right"><span class="flex items-center gap-1.5 justify-end"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Net Pay</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="p in pagedItems" :key="p.id">
                            <td class="py-4 px-5">
                                <button @click="viewPayslip(p)" class="hover:text-maroon-800 text-left font-semibold">
                                    {{ p.employee?.first_name }} {{ p.employee?.last_name }}
                                </button>
                                <span class="block text-xs text-gray-400 mt-0.5">{{ p.payslip_number }}</span>
                            </td>
                            <td class="re-td-price">{{ formatMoney(p.basic_salary) }}</td>
                            <td class="re-td-price">{{ formatMoney(Number(p.housing_allowance) + Number(p.transport_allowance) + Number(p.medical_allowance) + Number(p.meal_allowance) + Number(p.other_allowances)) }}</td>
                            <td class="re-td-price">{{ formatMoney(p.overtime_pay) }}</td>
                            <td class="re-td-price">{{ formatMoney(Number(p.bonus) + Number(p.commission)) }}</td>
                            <td class="re-td-price font-semibold">{{ formatMoney(p.gross_pay) }}</td>
                            <td class="re-td-price text-red-600">{{ formatMoney(p.nssf_employee) }}</td>
                            <td class="re-td-price text-red-600">{{ formatMoney(p.nhif) }}</td>
                            <td class="re-td-price text-red-600">{{ formatMoney(p.paye_tax) }}</td>
                            <td class="re-td-price text-red-600">{{ formatMoney(p.total_deductions) }}</td>
                            <td class="re-td-price font-bold text-green-700">{{ formatMoney(p.net_pay) }}</td>
                            <td class="py-4 px-5">
                                <span class="badge" :class="statusClass(p.status)">{{ p.status }}</span>
                                <span v-if="p.paid_at" class="block text-xs text-gray-400 mt-0.5">{{ formatDate(p.paid_at) }}</span>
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
                        <tr v-if="!pagedItems.length">
                            <td colspan="13" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-coins"></i></div>
                                    <h3>No Payroll Records</h3>
                                    <p>Select a period and click "Generate Payroll".</p>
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
                    <p class="flex justify-between"><span>NSSF (Employee):</span><span class="font-medium text-red-600">{{ formatMoney(editing.nssf_employee) }}</span></p>
                    <p class="flex justify-between"><span>NHIF:</span><span class="font-medium text-red-600">{{ formatMoney(editing.nhif) }}</span></p>
                    <p class="flex justify-between"><span>PAYE Tax:</span><span class="font-medium text-red-600">{{ formatMoney(editing.paye_tax) }}</span></p>
                    <p class="flex justify-between"><span>SDL (Employer):</span><span class="font-medium text-orange-600">{{ formatMoney(editing.sdl) }}</span></p>
                    <p class="flex justify-between"><span>WCF (Employer):</span><span class="font-medium text-orange-600">{{ formatMoney(editing.wcf) }}</span></p>
                    <hr class="my-2">
                    <p class="flex justify-between text-base"><span class="font-semibold">Net Pay:</span><span class="font-bold text-green-700">{{ formatMoney(editing.net_pay) }}</span></p>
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
                        <div>
                            <h2 class="text-lg font-bold">{{ payrollView.employee?.first_name }} {{ payrollView.employee?.last_name }}</h2>
                            <p class="text-white/70 text-xs">{{ payrollView.employee?.position }} · {{ payrollView.employee?.department }}</p>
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
                                <div class="flex justify-between"><span class="text-gray-600">Basic Salary</span><span class="font-medium">{{ formatMoney(payrollView.basic_salary) }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-600">Housing Allowance</span><span class="font-medium">{{ formatMoney(payrollView.housing_allowance) }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-600">Transport Allowance</span><span class="font-medium">{{ formatMoney(payrollView.transport_allowance) }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-600">Medical Allowance</span><span class="font-medium">{{ formatMoney(payrollView.medical_allowance) }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-600">Meal Allowance</span><span class="font-medium">{{ formatMoney(payrollView.meal_allowance) }}</span></div>
                                <div v-if="payrollView.other_allowances > 0" class="flex justify-between"><span class="text-gray-600">Other Allowances</span><span class="font-medium">{{ formatMoney(payrollView.other_allowances) }}</span></div>
                                <div v-if="payrollView.overtime_pay > 0" class="flex justify-between"><span class="text-gray-600">Overtime ({{ payrollView.overtime_hours }}h @ {{ formatMoney(payrollView.overtime_rate) }})</span><span class="font-medium">{{ formatMoney(payrollView.overtime_pay) }}</span></div>
                                <div v-if="payrollView.bonus > 0" class="flex justify-between"><span class="text-gray-600">Bonus</span><span class="font-medium">{{ formatMoney(payrollView.bonus) }}</span></div>
                                <div v-if="payrollView.commission > 0" class="flex justify-between"><span class="text-gray-600">Commission</span><span class="font-medium">{{ formatMoney(payrollView.commission) }}</span></div>
                                <hr>
                                <div class="flex justify-between font-bold"><span>Gross Pay</span><span class="text-green-700">{{ formatMoney(payrollView.gross_pay) }}</span></div>
                            </div>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Deductions</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-600">NSSF (10%)</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.nssf_employee) }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-600">NHIF</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.nhif) }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-600">PAYE Tax</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.paye_tax) }}</span></div>
                            <div v-if="payrollView.wht_tax > 0" class="flex justify-between"><span class="text-gray-600">WHT (Allowances)</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.wht_tax) }}</span></div>
                            <div v-if="payrollView.salary_advance > 0" class="flex justify-between"><span class="text-gray-600">Salary Advance</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.salary_advance) }}</span></div>
                            <div v-if="payrollView.loan_deduction > 0" class="flex justify-between"><span class="text-gray-600">Loan Installment</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.loan_deduction) }}</span></div>
                            <div v-if="payrollView.other_deductions > 0" class="flex justify-between"><span class="text-gray-600">Other Deductions</span><span class="font-medium text-red-600">{{ formatMoney(payrollView.other_deductions) }}</span></div>
                            <hr>
                            <div class="flex justify-between font-bold"><span>Total Deductions</span><span class="text-red-700">{{ formatMoney(payrollView.total_deductions) }}</span></div>
                            <hr class="mt-3">
                            <div class="flex justify-between text-base font-bold"><span>Net Pay</span><span class="text-green-700">{{ formatMoney(payrollView.net_pay) }}</span></div>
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
import { formatDate, formatMoney, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';
import StatCard from '../../../Components/StatCard.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ payrolls: Object, stats: Object, currentPeriod: String });

const pageSize = 10;
const currentPage = ref(1);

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

<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <Link href="/finance/reconciliation" class="btn-secondary"><i class="fas fa-arrow-left mr-2"></i> Back</Link>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ statement.bank_account?.bank_name }} — {{ statement.statement_month }}</h1>
                        <p class="text-sm text-gray-500">{{ statement.bank_account?.account_number }} · {{ statement.total_lines }} lines</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge capitalize" :class="reconStatusClass(statement.status)">{{ statement.status.replace('_', ' ') }}</span>
                <button @click="autoMatch" class="btn-primary" :disabled="autoMatching">
                    <i class="fas fa-magic"></i> {{ autoMatching ? 'Matching...' : 'Auto-Match' }}
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="stat-icon bg-blue-100 text-blue-700"><i class="fas fa-arrow-up"></i></div>
                <div><p class="stat-label">Opening Balance</p><p class="stat-value">{{ formatMoney(summary.opening_balance) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-red-100 text-red-700"><i class="fas fa-arrow-down"></i></div>
                <div><p class="stat-label">Closing Balance</p><p class="stat-value">{{ formatMoney(summary.closing_balance) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-calculator"></i></div>
                <div><p class="stat-label">Computed Closing</p><p class="stat-value">{{ formatMoney(summary.computed_closing) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" :class="summary.difference !== 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700'"><i class="fas fa-divide"></i></div>
                <div><p class="stat-label">Difference</p><p class="stat-value" :class="summary.difference !== 0 ? 'text-yellow-700' : 'text-green-700'">{{ formatMoney(summary.difference) }}</p></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Statement Lines</h2>
                        <span class="text-sm text-gray-500">{{ summary.matched_count }} / {{ statement.total_lines }} matched</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th class="re-th-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="line in lines" :key="line.id" :class="line.status === 'excluded' ? 'opacity-50' : ''">
                                    <td class="re-td-muted whitespace-nowrap">{{ formatDate(line.transaction_date) }}</td>
                                    <td class="py-3.5 px-4">
                                        <div class="text-sm text-gray-800">{{ line.description }}</div>
                                        <div v-if="line.reference" class="text-xs text-gray-400">{{ line.reference }}</div>
                                        <div v-if="line.matchable" class="text-xs text-green-700 mt-0.5">
                                            <i class="fas fa-link mr-1"></i>{{ matchedLabel(line.matchable) }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-sm text-red-600 whitespace-nowrap">{{ line.debit ? formatMoney(line.debit) : '—' }}</td>
                                    <td class="py-3.5 px-4 text-sm text-green-700 whitespace-nowrap">{{ line.credit ? formatMoney(line.credit) : '—' }}</td>
                                    <td class="re-td-muted whitespace-nowrap">{{ formatMoney(line.balance) }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="badge capitalize" :class="statusClass(line.status)">{{ line.status }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center justify-end gap-1">
                                            <button v-if="line.status === 'unmatched'" @click="openMatch(line)" class="btn-icon-green" title="Match"><i class="fas fa-link"></i></button>
                                            <button v-if="line.status === 'matched'" @click="unmatch(line)" class="btn-icon-yellow" title="Unmatch"><i class="fas fa-unlink"></i></button>
                                            <button v-if="line.status !== 'excluded'" @click="exclude(line)" class="btn-icon-gray" title="Exclude"><i class="fas fa-eye-slash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!lines.length">
                                    <td colspan="7" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-file-csv"></i></div>
                                            <h3>No Lines</h3>
                                            <p>This statement has no parsed lines.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden sticky top-24">
                    <div class="px-5 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">System Transactions</h2>
                        <p class="text-xs text-gray-500">{{ statement.statement_month }} · {{ system.length }} records</p>
                    </div>
                    <div class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto">
                        <div v-for="(tx, i) in system" :key="tx.source + '-' + tx.model?.id" class="px-5 py-3 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="badge text-[10px]" :class="tx.direction === 'in' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">{{ tx.direction === 'in' ? 'IN' : 'OUT' }}</span>
                                    <span class="text-sm font-medium text-gray-900 truncate">{{ tx.label }}</span>
                                </div>
                                <div class="text-xs text-gray-500 truncate mt-0.5">{{ tx.description }}</div>
                                <div class="text-xs text-gray-400">{{ formatDate(tx.date) }}</div>
                            </div>
                            <div class="text-sm font-semibold whitespace-nowrap" :class="tx.direction === 'in' ? 'text-green-700' : 'text-red-600'">
                                {{ tx.direction === 'in' ? '+' : '−' }}{{ formatMoney(tx.amount) }}
                            </div>
                        </div>
                        <div v-if="!system.length" class="px-5 py-8 text-center">
                            <p class="text-sm text-gray-500">No system transactions for this bank in this month.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="matchModal" :title="`Match Line — ${formatMoney(lineAmount)}`" subtitle="Select the matching system transaction" icon="link" @close="matchModal = false">
            <div v-if="candidates.length" class="space-y-2 max-h-[420px] overflow-y-auto">
                <button v-for="(c, i) in candidates" :key="i" @click="doMatch(c)" class="w-full text-left p-3 rounded-lg border border-gray-200 hover:border-maroon-500 hover:bg-maroon-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="badge text-[10px]" :class="c.direction === 'in' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">{{ c.direction === 'in' ? 'IN' : 'OUT' }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ c.label }}</span>
                        </div>
                        <span class="text-sm font-semibold" :class="c.direction === 'in' ? 'text-green-700' : 'text-red-600'">{{ formatMoney(c.amount) }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ c.description }} · {{ formatDate(c.date) }}</p>
                </button>
            </div>
            <p v-else class="text-sm text-gray-600 py-4 text-center">No matching system transactions found for this line. Try auto-match or check the month.</p>
            <template #footer>
                <button @click="matchModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Close</button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';

const props = defineProps({ statement: Object, lines: Array, system: Array, summary: Object });

const autoMatching = ref(false);
const matchModal = ref(false);
const activeLine = ref(null);

const lineAmount = computed(() => {
    const line = activeLine.value;
    if (!line) return 0;
    return Number(line.credit) > 0 ? Number(line.credit) : -(Number(line.debit));
});

const candidates = computed(() => {
    const line = activeLine.value;
    if (!line) return [];
    const amt = lineAmount.value;
    const lineDate = new Date(line.transaction_date);
    return (props.system || []).filter(tx => {
        const txAmt = tx.direction === 'in' ? Number(tx.amount) : -(Number(tx.amount));
        if (Math.abs(txAmt - amt) > 0.01) return false;
        const diff = Math.abs((new Date(tx.date) - lineDate) / 86400000);
        return diff <= 7;
    });
});

function openMatch(line) {
    activeLine.value = line;
    matchModal.value = true;
}

function doMatch(tx) {
    router.post(`/finance/reconciliation/lines/${activeLine.value.id}/match`, {
        matchable: `${tx.source}:${tx.model.id}`,
    }, { onFinish: () => { matchModal.value = false; } });
}

function autoMatch() {
    autoMatching.value = true;
    router.post(`/finance/reconciliation/${props.statement.id}/auto-match`, {
        onFinish: () => { autoMatching.value = false; },
    });
}

function unmatch(line) {
    router.post(`/finance/reconciliation/lines/${line.id}/unmatch`);
}

function exclude(line) {
    router.post(`/finance/reconciliation/lines/${line.id}/exclude`);
}

function matchedLabel(m) {
    const labels = { payment: 'Payment', expense: 'Expense', payroll: 'Salary', posho: 'Posho' };
    const type = labels[m.matchable_type?.split('\\').pop()?.toLowerCase()] || 'Transaction';
    return `${type} #${m.id}`;
}

function reconStatusClass(status) {
    return {
        reconciled: 'bg-green-100 text-green-700',
        partially_reconciled: 'bg-yellow-100 text-yellow-700',
        pending: 'bg-blue-100 text-blue-700',
    }[status] || 'bg-gray-100 text-gray-700';
}
</script>

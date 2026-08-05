<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <PageHeader title="Installments" subtitle="Payment schedule for this contract" icon="calendar-check" />

        <div class="re-table-wrap">
            <div class="flex items-center p-6 border-b border-gray-200">
                <div class="section-icon bg-maroon-100 mr-3">
                    <i class="fas fa-calendar-alt text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Payment Schedule</h3>
                    <p class="section-subtitle-text">{{ contract.contract_number }} — {{ formatMoney(totalAmount) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ formatMoney(plan?.down_payment || 0) }}</p>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Down Payment</p>
                        </div>
                        <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-money-bill-down"></i></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ formatMoney(plan?.installment_amount || 0) }}</p>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">{{ plan?.number_of_installments || 0 }} Installments</p>
                        </div>
                        <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-list-ol"></i></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-900 capitalize">{{ plan?.frequency || '-' }}</p>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Frequency</p>
                        </div>
                        <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-sync-alt"></i></div>
                    </div>
                </div>
            </div>

            <div v-if="installments.length" class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>#</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Due Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="inst in pagedItems" :key="inst.id">
                            <td class="re-td-bold">{{ inst.installment_number }}</td>
                            <td class="re-td-muted">{{ formatDate(inst.due_date) }}</td>
                            <td class="re-td-price">{{ formatMoney(inst.amount) }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(inst.status)">{{ inst.status }}</span></td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="installments.length" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        Showing <span class="font-semibold text-gray-900">{{ pageStart }}</span> to <span class="font-semibold text-gray-900">{{ pageEnd }}</span> of <span class="font-semibold text-gray-900">{{ installments.length }}</span> entries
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
            <div v-else class="p-12 text-center">
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                    <h3>No Installments</h3>
                    <p>No installment plan set up yet.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ contract: Object, plan: Object, installments: Array });
const totalAmount = computed(() => props.contract.total_amount || 0);

const pageSize = 10;
const currentPage = ref(1);

const totalPages = computed(() => Math.max(1, Math.ceil((props.installments || []).length / pageSize)));

const pagedItems = computed(() => {
    const start = (currentPage.value - 1) * pageSize;
    return (props.installments || []).slice(start, start + pageSize);
});

const pageStart = computed(() => (props.installments || []).length ? (currentPage.value - 1) * pageSize + 1 : 0);
const pageEnd = computed(() => Math.min(currentPage.value * pageSize, (props.installments || []).length));

const pageNumbers = computed(() => {
    const pages = [];
    for (let i = 1; i <= totalPages.value; i++) pages.push(i);
    return pages;
});

function goPage(pg) {
    if (pg < 1 || pg > totalPages.value) return;
    currentPage.value = pg;
}
</script>

<template>
    <div class="space-y-6">
        <PageHeader title="Payments" subtitle="Track all payment transactions" icon="coins">
            <template #actions>
                <Link href="/payments/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Payment
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats?.total_collected || 0) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Collected</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats?.pending || 0) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats?.overdue || 0) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Overdue</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search payments...">
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-receipt w-3.5 text-maroon-500"></i>Receipt</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-file-signature w-3.5 text-maroon-500"></i>Contract</span></th>
                            <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-credit-card w-3.5 text-maroon-500"></i>Method</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="pmt in pagedItems" :key="pmt.id">
                            <td class="py-4 px-5 text-sm font-semibold text-gray-900">
                                <Link :href="`/payments/${pmt.id}`" class="hover:text-maroon-800">{{ pmt.reference_number || '#' + pmt.id }}</Link>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-600 flex-shrink-0">
                                        {{ (pmt.contract?.client?.first_name?.[0] || '?') + (pmt.contract?.client?.last_name?.[0] || '') }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ pmt.contract?.client?.first_name }} {{ pmt.contract?.client?.last_name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <Link :href="`/contracts/${pmt.contract_id}`" class="text-sm font-semibold text-maroon-800 hover:text-maroon-600">{{ pmt.contract?.contract_number }}</Link>
                            </td>
                            <td class="re-td-price">{{ formatMoney(pmt.amount) }}</td>
                            <td class="re-td-muted capitalize">{{ pmt.payment_method?.replace('_', ' ') }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(pmt.status)">{{ pmt.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(pmt.payment_date) }}</td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <button v-if="pmt.status === 'pending'" @click="verify(pmt)" class="btn-icon-green" title="Verify">
                                        <i class="fas fa-check-circle text-sm"></i>
                                    </button>
                                    <Link :href="`/payments/${pmt.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye text-sm"></i></Link>
                                    <Link :href="`/payments/${pmt.id}/edit`" class="btn-icon-blue" title="Edit"><i class="fas fa-edit text-sm"></i></Link>
                                    <button @click="confirmDelete(pmt)" class="btn-icon-red" title="Delete"><i class="fas fa-trash text-sm"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="8" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-coins"></i></div>
                                    <h3>No Payments</h3>
                                    <p>No payments recorded yet.</p>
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

        <AppModal :show="showDeleteModal" title="Delete Payment" subtitle="Are you sure you want to delete this payment record? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete payment <strong>{{ deletingPayment?.reference_number || '#' + deletingPayment?.id }}</strong>. All associated data will be permanently removed.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ payments: Array, stats: Object });

const search = ref('');

const filtered = computed(() => {
    if (!search.value) return props.payments || [];
    const q = search.value.toLowerCase();
    return (props.payments || []).filter(p =>
        p.reference_number?.toLowerCase().includes(q) ||
        p.contract?.contract_number?.toLowerCase().includes(q) ||
        p.contract?.client?.first_name?.toLowerCase().includes(q) ||
        p.contract?.client?.last_name?.toLowerCase().includes(q)
    );
});

const pageSize = 10;
const currentPage = ref(1);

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

watch(search, () => {
    currentPage.value = 1;
});

const showDeleteModal = ref(false);
const deletingPayment = ref(null);
const deleting = ref(false);

function confirmDelete(payment) {
    deletingPayment.value = payment;
    showDeleteModal.value = true;
}

function verify(payment) {
    if (!window.confirm(`Verify payment of ${formatMoney(payment.amount)} for ${payment.contract?.client?.first_name} ${payment.contract?.client?.last_name}?`)) return;
    router.post(`/payments/${payment.id}/verify`);
}

function destroy() {
    if (!deletingPayment.value) return;
    deleting.value = true;
    router.delete(`/payments/${deletingPayment.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingPayment.value = null;
        },
    });
}
</script>

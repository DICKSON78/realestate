<template>
    <div class="space-y-6">
        <PageHeader title="Expenses" subtitle="Track operational expenses per branch" icon="receipt">
            <template #actions>
                <Link href="/expenses/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Expense
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-receipt"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats.total_amount) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Amount</p></div><div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-money-bill"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats.this_month) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">This Month</p></div><div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-calendar"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.categories }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Categories</p></div><div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-tags"></i></div></div></div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="filters.search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search..." @input="debouncedSearch">
                </div>
                <select v-model="filters.category" class="form-input min-w-[150px]" @change="applyFilters"><option value="">All Categories</option><option v-for="c in categories" :key="c" :value="c">{{ c }}</option></select>
                <select v-model="filters.branch" class="form-input min-w-[150px]" @change="applyFilters"><option value="">All Branches</option><option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option></select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-align-left w-3.5 text-maroon-500"></i>Description</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tags w-3.5 text-maroon-500"></i>Category</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Branch</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="e in expenses.data" :key="e.id">
                            <td class="py-4 px-5 text-sm font-semibold text-gray-900">
                                <Link :href="`/expenses/${e.id}`" class="hover:text-maroon-800">{{ e.description }}</Link>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-1 bg-red-50 text-red-600 rounded-lg text-xs font-medium">{{ e.category }}</span>
                            </td>
                            <td class="re-td-muted">{{ e.branch?.name || 'No branch' }}</td>
                            <td class="re-td-price">{{ formatMoney(e.amount) }}</td>
                            <td class="re-td-muted">{{ e.incurred_date }}</td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/expenses/${e.id}`" class="btn-icon-blue"><i class="fas fa-eye text-sm"></i></Link>
                                    <Link :href="`/expenses/${e.id}/edit`" class="btn-icon-primary"><i class="fas fa-pen text-sm"></i></Link>
                                    <button @click="confirmDelete(e)" class="btn-icon-red"><i class="fas fa-trash text-sm"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!expenses.data.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-receipt"></i></div>
                                    <h3>No Expenses</h3>
                                    <p>No expenses found.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="expenses?.meta" class="px-6 py-4 border-t border-gray-100">
                <AppPagination :meta="expenses.meta" />
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Expense" subtitle="Are you sure you want to delete this expense?" icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingExpense?.description }}</strong>.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="btn-secondary">Cancel</button>
                <button @click="destroy" class="btn-danger flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import AppPagination from '../../Components/AppPagination.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ expenses: Object, stats: Object, categories: Array, branches: Array, filters: Object });
const filters = reactive({ search: props.filters?.search || '', category: props.filters?.category || '', branch: props.filters?.branch || '' });
const showDeleteModal = ref(false);
const deletingExpense = ref(null);
const deleting = ref(false);

let debounceTimer = null;
function debouncedSearch() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => applyFilters(), 300);
}

function applyFilters() {
    router.get('/expenses', filters, { preserveState: true, replace: true });
}

function confirmDelete(e) {
    deletingExpense.value = e;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingExpense.value) return;
    deleting.value = true;
    router.delete(`/expenses/${deletingExpense.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingExpense.value = null;
        },
    });
}
</script>

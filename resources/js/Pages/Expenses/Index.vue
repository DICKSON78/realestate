<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div><h1 class="text-3xl font-bold text-gray-900">Expenses</h1><p class="text-gray-600 mt-1">Track operational expenses per branch</p></div>
            <Link href="/expenses/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all text-sm"><i class="fas fa-plus"></i> New Expense</Link>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-receipt"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats.total_amount) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Amount</p></div><div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-money-bill"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ formatMoney(stats.this_month) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">This Month</p></div><div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-calendar"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.categories }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Categories</p></div><div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-tags"></i></div></div></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap items-center gap-4">
                <div class="relative flex-1 max-w-xs"><i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i><input v-model="filters.search" type="text" class="form-input pl-11" placeholder="Search..." @input="debouncedSearch"></div>
                <select v-model="filters.category" class="form-input min-w-[150px]" @change="applyFilters"><option value="">All Categories</option><option v-for="c in categories" :key="c" :value="c">{{ c }}</option></select>
                <select v-model="filters.branch" class="form-input min-w-[150px]" @change="applyFilters"><option value="">All Branches</option><option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option></select>
            </div>
            <div class="divide-y divide-gray-100">
                <div v-for="e in expenses.data" :key="e.id" class="flex items-center justify-between p-5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="h-10 w-10 bg-red-50 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-receipt text-red-600"></i></div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ e.description }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ e.category }} <span class="text-gray-300 mx-1">|</span> {{ e.branch?.name || 'No branch' }} <span class="text-gray-300 mx-1">|</span> {{ e.incurred_date }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right"><p class="font-bold text-gray-900">TZS {{ Number(e.amount).toLocaleString() }}</p></div>
                        <Link :href="`/expenses/${e.id}`" class="action-btn text-blue-600"><i class="fas fa-eye"></i></Link>
                        <Link :href="`/expenses/${e.id}/edit`" class="action-btn text-maroon-600"><i class="fas fa-pen"></i></Link>
                        <button @click="confirmDelete(e)" class="action-btn text-red-500"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <div v-if="!expenses.data.length" class="p-12 text-center text-gray-500">
                    <i class="fas fa-receipt text-5xl text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium">No expenses found</p>
                </div>
            </div>
            <div v-if="expenses?.meta" class="px-6 py-4 border-t border-gray-100">
                <AppPagination :meta="expenses.meta" />
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Expense" subtitle="Are you sure you want to delete this expense?" icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingExpense?.description }}</strong>.</p>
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
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import AppPagination from '../../Components/AppPagination.vue';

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

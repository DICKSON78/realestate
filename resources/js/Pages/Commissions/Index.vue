<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div><h1 class="text-3xl font-bold text-gray-900">Commissions</h1><p class="text-gray-600 mt-1">Track agent commissions on deals</p></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-hand-holding-usd"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-yellow-600">{{ formatMoney(stats.pending_amount) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div><div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-clock"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-green-600">{{ formatMoney(stats.paid_amount) }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Paid</p></div><div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.agents }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Agents</p></div><div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-users"></i></div></div></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-4">
                <select v-model="statusFilter" class="form-input min-w-[150px]">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="paid">Paid</option>
                </select>
                <select v-model="employeeFilter" class="form-input min-w-[200px]">
                    <option value="">All Agents</option>
                    <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.first_name }} {{ e.last_name }}</option>
                </select>
            </div>
            <div class="divide-y divide-gray-100">
                <div v-for="c in filtered" :key="c.id" class="flex items-center justify-between p-5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="h-10 w-10 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-hand-holding-usd text-green-600"></i></div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ c.employee?.first_name }} {{ c.employee?.last_name }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ c.commission_rate }}% on {{ c.deal_type }} #{{ c.deal_reference }} <span class="text-gray-300 mx-1">|</span> {{ c.status }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right"><p class="font-bold text-gray-900">TZS {{ Number(c.commission_amount).toLocaleString() }}</p></div>
                        <button v-if="c.status === 'pending'" @click="approve(c.id)" class="px-3 py-1.5 bg-green-100 text-green-700 text-xs font-semibold rounded-lg hover:bg-green-200">Approve</button>
                        <button v-if="c.status === 'approved'" @click="markPaid(c.id)" class="px-3 py-1.5 bg-maroon-100 text-maroon-800 text-xs font-semibold rounded-lg hover:bg-maroon-200">Mark Paid</button>
                    </div>
                </div>
                <div v-if="!filtered.length" class="p-12 text-center text-gray-500">
                    <i class="fas fa-hand-holding-usd text-5xl text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium">No commissions found</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

const props = defineProps({ commissions: Array, stats: Object, employees: Array });
const statusFilter = ref('');
const employeeFilter = ref('');

const filtered = computed(() => {
    return props.commissions.filter(c => {
        return (!statusFilter.value || c.status === statusFilter.value) &&
            (!employeeFilter.value || c.employee_id == employeeFilter.value);
    });
});

function approve(id) { if (confirm('Approve this commission?')) router.post(`/commissions/${id}/approve`); }
function markPaid(id) { if (confirm('Mark as paid?')) router.post(`/commissions/${id}/pay`); }
</script>

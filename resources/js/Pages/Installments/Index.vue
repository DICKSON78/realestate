<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-3 mb-6">
            <Link :href="`/contracts/${contract.id}`" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Back to Contract
            </Link>
            <h1 class="text-3xl font-bold text-gray-900">Installment Plan</h1>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center mb-6">
                <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-calendar-alt text-maroon-800"></i></div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Payment Schedule</h3>
                    <p class="text-sm text-gray-600">{{ contract.contract_number }} — TZS {{ Number(totalAmount).toLocaleString() }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="p-4 bg-green-50 rounded-xl"><p class="text-xs text-green-700 font-semibold uppercase tracking-wider">Down Payment</p><p class="text-xl font-bold text-green-800 mt-1">TZS {{ Number(plan?.down_payment || 0).toLocaleString() }}</p></div>
                <div class="p-4 bg-maroon-50 rounded-xl"><p class="text-xs text-maroon-700 font-semibold uppercase tracking-wider">{{ plan?.number_of_installments || 0 }} Installments</p><p class="text-xl font-bold text-maroon-800 mt-1">TZS {{ Number(plan?.installment_amount || 0).toLocaleString() }} each</p></div>
                <div class="p-4 bg-blue-50 rounded-xl"><p class="text-xs text-blue-700 font-semibold uppercase tracking-wider">Frequency</p><p class="text-xl font-bold text-blue-800 mt-1 capitalize">{{ plan?.frequency || '-' }}</p></div>
            </div>

            <div v-if="installments.length" class="space-y-3">
                <div v-for="(inst, i) in installments" :key="inst.id" class="flex items-center justify-between p-4 rounded-xl border" :class="inst.status === 'paid' ? 'border-green-200 bg-green-50' : inst.status === 'overdue' ? 'border-red-200 bg-red-50' : 'border-gray-200'">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 rounded-xl flex items-center justify-center" :class="inst.status === 'paid' ? 'bg-green-200 text-green-700' : inst.status === 'overdue' ? 'bg-red-200 text-red-700' : 'bg-gray-100 text-gray-600'">
                            <i class="fas" :class="inst.status === 'paid' ? 'fa-check' : inst.status === 'overdue' ? 'fa-exclamation' : 'fa-clock'"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Installment {{ inst.installment_number }}</p>
                            <p class="text-xs text-gray-500">Due: {{ inst.due_date }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900">TZS {{ Number(inst.amount).toLocaleString() }}</p>
                        <p class="text-xs" :class="inst.status === 'paid' ? 'text-green-600' : inst.status === 'overdue' ? 'text-red-600' : 'text-yellow-600'">{{ inst.status }}</p>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-12 text-gray-500">
                <i class="fas fa-calendar-alt text-5xl text-gray-300 mb-4"></i>
                <p>No installment plan set up yet</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({ contract: Object, plan: Object, installments: Array });
const totalAmount = computed(() => props.contract.total_amount || 0);
</script>

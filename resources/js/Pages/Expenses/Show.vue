<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/expenses" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Expenses
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-receipt text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ expense.description }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-tag mr-1"></i>{{ expense.category }}</span>
                            <span v-if="expense.branch" class="text-white/70"><i class="fas fa-building mr-1"></i>{{ expense.branch.name }}</span>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <Link :href="`/expenses/${expense.id}/edit`" class="px-5 py-2.5 bg-white text-maroon-800 font-semibold rounded-lg hover:bg-gray-100 transition-all text-sm">
                            <i class="fas fa-pen mr-1"></i> Edit
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Expense Details</h3>
                            <p class="text-sm text-gray-600">Amount and dates</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Amount</span>
                            <span class="text-sm font-bold text-gray-900">TZS {{ Number(expense.amount).toLocaleString() }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Incurred Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ expense.incurred_date }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Created</span>
                            <span class="text-sm font-medium text-gray-900">{{ expense.created_at }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Audit Trail</h3>
                            <p class="text-sm text-gray-600">Who created and approved this expense</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Created By</span>
                            <span class="text-sm font-medium text-gray-900">{{ expense.created_by?.name || 'System' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Approved By</span>
                            <span class="text-sm font-medium text-gray-900">{{ expense.approved_by?.name || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Approved At</span>
                            <span class="text-sm font-medium text-gray-900">{{ expense.approved_at || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ expense: Object });
</script>

<template>
    <div class="space-y-6 max-w-3xl mx-auto">
        <div class="flex items-center gap-3 mb-6">
            <Link :href="`/expenses/${expense.id}`" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </Link>
            <h1 class="text-3xl font-bold text-gray-900">Edit Expense</h1>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Branch <span class="text-red-500">*</span></label>
                        <select v-model="form.branch_id" required class="form-input">
                            <option value="">Select branch...</option>
                            <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Category <span class="text-red-500">*</span></label>
                        <select v-model="form.category" required class="form-input">
                            <option value="">Select...</option>
                            <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Amount (TZS) <span class="text-red-500">*</span></label>
                        <input v-model.number="form.amount" type="number" min="0" step="0.01" required class="form-input" placeholder="e.g. 500000">
                    </div>
                    <div>
                        <label class="form-label">Date <span class="text-red-500">*</span></label>
                        <input v-model="form.incurred_date" type="date" required class="form-input">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Description <span class="text-red-500">*</span></label>
                        <input v-model="form.description" type="text" required class="form-input" placeholder="What was this expense for?">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <Link :href="`/expenses/${expense.id}`" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition-all text-sm">Cancel</Link>
                    <button type="submit" class="px-6 py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all text-sm" :disabled="form.processing">
                        <i class="fas fa-save mr-1"></i> Update Expense
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ expense: Object, branches: Array, categories: Array });
const form = useForm({
    branch_id: props.expense.branch_id || '',
    category: props.expense.category,
    amount: props.expense.amount,
    incurred_date: props.expense.incurred_date,
    description: props.expense.description,
});
function submit() { form.put(`/expenses/${props.expense.id}`, { preserveScroll: true }); }
</script>

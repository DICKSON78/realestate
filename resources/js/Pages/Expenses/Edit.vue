<template>
    <div class="space-y-6">
        <PageHeader title="Edit Expense" subtitle="Update expense details" icon="receipt" :back="`/expenses/${expense.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-building text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Details</h3>
                            <p class="text-sm text-gray-600">Branch and category</p>
                        </div>
                    </div>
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
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-money-bill text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Amount & Description</h3>
                            <p class="text-sm text-gray-600">How much and what for</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Amount (TZS) <span class="text-red-500">*</span></label>
                            <input v-model.number="form.amount" type="number" min="0" step="0.01" required class="form-input" placeholder="e.g. 500000">
                        </div>
                        <div>
                            <label class="form-label">Date <span class="text-red-500">*</span></label>
                            <input v-model="form.incurred_date" type="date" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Payment Channel</label>
                            <select v-model="form.payment_channel_id" class="form-input">
                                <option value="">— Select channel —</option>
                                <option v-for="c in channels" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Bank Account</label>
                            <select v-model="form.bank_account_id" class="form-input">
                                <option value="">— Select bank account —</option>
                                <option v-for="b in bankAccounts" :key="b.id" :value="b.id">{{ b.bank_name }} · {{ b.account_number }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Reference Number</label>
                            <input v-model="form.reference_number" type="text" class="form-input" placeholder="e.g. invoice no.">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Description <span class="text-red-500">*</span></label>
                            <input v-model="form.description" type="text" required class="form-input" placeholder="What was this expense for?">
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/expenses/${expense.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="form.processing">
                        <i class="fas fa-save"></i> {{ form.processing ? 'Updating...' : 'Update Expense' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';
const props = defineProps({ expense: Object, branches: Array, categories: Array, channels: Array, bankAccounts: Array });
const form = useForm({
    branch_id: props.expense.branch_id || '',
    category: props.expense.category,
    amount: props.expense.amount,
    incurred_date: props.expense.incurred_date,
    description: props.expense.description,
    payment_channel_id: props.expense.payment_channel_id || '',
    bank_account_id: props.expense.bank_account_id || '',
    reference_number: props.expense.reference_number || '',
});
function submit() { form.put(`/expenses/${props.expense.id}`, { preserveScroll: true }); }
</script>

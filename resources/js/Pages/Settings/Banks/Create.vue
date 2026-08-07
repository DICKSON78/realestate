<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/settings/banks" class="btn-secondary"><i class="fas fa-arrow-left mr-2"></i> Back</Link>
                    <h1 class="text-3xl font-bold text-gray-900">{{ isEdit ? 'Edit' : 'New' }} Bank Account</h1>
                </div>
                <p class="text-gray-600">Company bank account details</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Bank Name *</label>
                        <input v-model="form.bank_name" type="text" class="form-input" placeholder="e.g. CRDB Bank" required>
                    </div>
                    <div>
                        <label class="form-label">Account Number *</label>
                        <input v-model="form.account_number" type="text" class="form-input" placeholder="e.g. 0150xxxxxxx" required>
                    </div>
                    <div>
                        <label class="form-label">Account Name</label>
                        <input v-model="form.account_name" type="text" class="form-input" placeholder="Account holder name">
                    </div>
                    <div>
                        <label class="form-label">Account Type *</label>
                        <select v-model="form.account_type" class="form-input" required>
                            <option value="current">Current</option>
                            <option value="savings">Savings</option>
                            <option value="fixed_deposit">Fixed Deposit</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Branch Name</label>
                        <input v-model="form.branch_name" type="text" class="form-input" placeholder="e.g. Head Office">
                    </div>
                    <div>
                        <label class="form-label">Currency</label>
                        <select v-model="form.currency" class="form-input">
                            <option value="TZS">TZS</option>
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Opening Balance</label>
                        <input v-model="form.opening_balance" type="number" step="0.01" class="form-input" placeholder="0">
                    </div>
                    <div>
                        <label class="form-label">Chart of Accounts (GL)</label>
                        <select v-model="form.chart_account_id" class="form-input">
                            <option value="">— Select —</option>
                            <option v-for="a in chartAccounts" :key="a.id" :value="a.id">{{ a.code }} · {{ a.name }}</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input id="is_active" v-model="form.is_active" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-maroon-600 focus:ring-maroon-500">
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <Link href="/settings/banks" class="btn-secondary"><i class="fas fa-times"></i> Cancel</Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Bank Account' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ account: Object, chartAccounts: Array });
const isEdit = !!props.account;

const form = ref({
    bank_name: props.account?.bank_name || '',
    account_number: props.account?.account_number || '',
    account_name: props.account?.account_name || '',
    account_type: props.account?.account_type || 'current',
    branch_name: props.account?.branch_name || '',
    currency: props.account?.currency || 'TZS',
    opening_balance: props.account?.opening_balance ?? 0,
    chart_account_id: props.account?.chart_account_id || '',
    is_active: props.account?.is_active ?? true,
});

const processing = ref(false);

function submit() {
    processing.value = true;
    const opts = { onFinish: () => { processing.value = false; } };
    if (isEdit) {
        router.put(`/settings/banks/${props.account.id}`, form.value, opts);
    } else {
        router.post('/settings/banks', form.value, opts);
    }
}
</script>

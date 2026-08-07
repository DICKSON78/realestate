<template>
    <div class="space-y-6">
        <PageHeader title="Edit Payment" subtitle="Update payment details" icon="coins" :back="`/payments/${payment.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-signature text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Contract</h3>
                            <p class="text-sm text-gray-600">Which contract this payment belongs to</p>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Contract <span class="text-red-500">*</span></label>
                        <select v-model="form.contract_id" required class="form-input">
                            <option value="">Select contract...</option>
                            <option v-for="c in contracts" :key="c.id" :value="c.id">
                                {{ c.contract_number }} — {{ c.client?.first_name }} {{ c.client?.last_name }} ({{ c.property?.name }})
                            </option>
                        </select>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-money-bill text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Payment Details</h3>
                            <p class="text-sm text-gray-600">Amount, method and reference</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Amount (TZS) <span class="text-red-500">*</span></label>
                            <input v-model.number="form.amount" type="number" min="0.01" step="0.01" required class="form-input" placeholder="e.g. 500000">
                        </div>
                        <div>
                            <label class="form-label">Method <span class="text-red-500">*</span></label>
                            <select v-model="form.payment_method" required class="form-input">
                                <option value="mobile_money">Mobile Money</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="card">Card</option>
                                <option value="cash">Cash</option>
                                <option value="cheque">Cheque</option>
                            </select>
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
                            <label class="form-label">Payment Date <span class="text-red-500">*</span></label>
                            <input v-model="form.payment_date" type="date" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Reference Number</label>
                            <input v-model="form.reference_number" type="text" class="form-input" placeholder="e.g. MPESA XYZ123">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Notes</label>
                            <textarea v-model="form.notes" rows="3" class="form-input" placeholder="Additional notes about this payment"></textarea>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/payments/${payment.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="form.processing">
                        <i class="fas fa-save"></i> {{ form.processing ? 'Updating...' : 'Update Payment' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ payment: Object, contracts: Array, channels: Array, bankAccounts: Array });
const form = useForm({
    contract_id: props.payment.contract_id || '',
    amount: props.payment.amount,
    payment_method: props.payment.payment_method || 'mobile_money',
    payment_channel_id: props.payment.payment_channel_id || '',
    bank_account_id: props.payment.bank_account_id || '',
    payment_date: props.payment.payment_date,
    reference_number: props.payment.reference_number || '',
    notes: props.payment.notes || '',
});
function submit() { form.put(`/payments/${props.payment.id}`, { preserveScroll: true }); }
</script>

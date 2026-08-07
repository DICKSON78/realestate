<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/settings/channels" class="btn-secondary"><i class="fas fa-arrow-left mr-2"></i> Back</Link>
                    <h1 class="text-3xl font-bold text-gray-900">{{ isEdit ? 'Edit' : 'New' }} Payment Channel</h1>
                </div>
                <p class="text-gray-600">How the company receives or sends money</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Channel Name *</label>
                        <input v-model="form.name" type="text" class="form-input" placeholder="e.g. M-Pesa Main Line" required>
                    </div>
                    <div>
                        <label class="form-label">Type *</label>
                        <select v-model="form.channel_type" class="form-input" required>
                            <option v-for="t in channelTypes" :key="t" :value="t">{{ t.replace('_', ' ') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Provider</label>
                        <input v-model="form.provider" type="text" class="form-input" placeholder="e.g. Vodacom">
                    </div>
                    <div>
                        <label class="form-label">Bank Account (settlement)</label>
                        <select v-model="form.bank_account_id" class="form-input">
                            <option value="">— None —</option>
                            <option v-for="b in bankAccounts" :key="b.id" :value="b.id">{{ b.bank_name }} · {{ b.account_number }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Account Name</label>
                        <input v-model="form.account_name" type="text" class="form-input" placeholder="e.g. GGS Collections">
                    </div>
                    <div>
                        <label class="form-label">Account Number</label>
                        <input v-model="form.account_number" type="text" class="form-input" placeholder="e.g. +255 700 000 000">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Description</label>
                        <textarea v-model="form.description" rows="2" class="form-input" placeholder="Optional notes"></textarea>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input id="is_active" v-model="form.is_active" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-maroon-600 focus:ring-maroon-500">
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <Link href="/settings/channels" class="btn-secondary"><i class="fas fa-times"></i> Cancel</Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Channel' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ channel: Object, channelTypes: Array, bankAccounts: Array });
const isEdit = !!props.channel;

const form = ref({
    name: props.channel?.name || '',
    channel_type: props.channel?.channel_type || 'mobile_money',
    provider: props.channel?.provider || '',
    account_name: props.channel?.account_name || '',
    account_number: props.channel?.account_number || '',
    bank_account_id: props.channel?.bank_account_id || '',
    is_active: props.channel?.is_active ?? true,
    description: props.channel?.description || '',
});

const processing = ref(false);

function submit() {
    processing.value = true;
    const opts = { onFinish: () => { processing.value = false; } };
    if (isEdit) {
        router.put(`/settings/channels/${props.channel.id}`, form.value, opts);
    } else {
        router.post('/settings/channels', form.value, opts);
    }
}
</script>

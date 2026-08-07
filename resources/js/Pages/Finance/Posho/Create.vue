<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/finance/posho" class="btn-secondary"><i class="fas fa-arrow-left mr-2"></i> Back</Link>
                    <h1 class="text-3xl font-bold text-gray-900">New Posho</h1>
                </div>
                <p class="text-gray-600">Record a staff allowance or small cash payment</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Employee *</label>
                        <select v-model="form.employee_id" class="form-input" required>
                            <option value="">Select employee</option>
                            <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.full_name }} {{ e.position ? '· ' + e.position : '' }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Payment Date *</label>
                        <input v-model="form.paid_date" type="date" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Amount *</label>
                        <input v-model="form.amount" type="number" step="0.01" min="0.01" class="form-input" placeholder="0.00" required>
                    </div>
                    <div>
                        <label class="form-label">Payment Channel</label>
                        <select v-model="form.payment_channel_id" class="form-input">
                            <option value="">— Select —</option>
                            <option v-for="c in channels" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Purpose *</label>
                        <input v-model="form.purpose" type="text" class="form-input" placeholder="e.g. Transport allowance for site visit" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Notes</label>
                        <textarea v-model="form.notes" rows="2" class="form-input" placeholder="Optional notes"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <Link href="/finance/posho" class="btn-secondary"><i class="fas fa-times"></i> Cancel</Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Posho' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ employees: Array, channels: Array });

const form = ref({ employee_id: '', purpose: '', amount: '', paid_date: '', payment_channel_id: '', notes: '' });
const processing = ref(false);

function submit() {
    processing.value = true;
    router.post('/finance/posho', form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

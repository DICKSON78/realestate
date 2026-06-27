<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-3 mb-6">
            <Link href="/reservations" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </Link>
            <h1 class="text-3xl font-bold text-gray-900">New Reservation</h1>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-calendar-check text-maroon-800"></i></div>
                        <div><h3 class="text-lg font-bold text-gray-900">Reservation Details</h3><p class="text-sm text-gray-600">Property, client and fee information</p></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Client <span class="text-red-500">*</span></label>
                            <select v-model="form.client_id" required class="form-input">
                                <option value="">Select client...</option>
                                <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }} ({{ c.phone }})</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Property <span class="text-red-500">*</span></label>
                            <select v-model="form.property_id" required class="form-input" @change="setFee">
                                <option value="">Select property...</option>
                                <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.name }} - TZS {{ Number(p.price).toLocaleString() }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Reservation Fee (TZS) <span class="text-red-500">*</span></label>
                            <input v-model.number="form.reservation_fee" type="number" min="0" step="0.01" required class="form-input" placeholder="e.g. 500000">
                        </div>
                        <div>
                            <label class="form-label">Expires At <span class="text-red-500">*</span></label>
                            <input v-model="form.expires_at" type="date" required class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Notes</label>
                            <textarea v-model="form.notes" rows="3" class="form-input" placeholder="Additional notes about this reservation"></textarea>
                        </div>
                    </div>
                </div>

                <div class="p-6 flex justify-end gap-3">
                    <Link href="/reservations" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition-all text-sm">Cancel</Link>
                    <button type="submit" class="px-6 py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all text-sm" :disabled="form.processing">
                        <i class="fas fa-save mr-1"></i> Create Reservation
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ clients: Array, properties: Array });

const form = useForm({
    client_id: '', property_id: '', reservation_fee: '', expires_at: '', notes: '',
});

function setFee() {
    const p = props.properties.find(x => x.id == form.property_id);
    if (p && !form.reservation_fee) {
        form.reservation_fee = Math.round(Number(p.price) * 0.05);
    }
}

function submit() {
    form.post('/reservations', { preserveScroll: true });
}
</script>

<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <PageHeader title="Edit Reservation" subtitle="Update reservation details" icon="calendar-check" :back="`/reservations/${reservation.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-calendar-check text-maroon-800"></i></div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Reservation Details</h3>
                            <p class="text-sm text-gray-600">Property, client and fee information</p>
                        </div>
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
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-sticky-note text-maroon-800"></i></div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Notes</h3>
                            <p class="text-sm text-gray-600">Additional remarks (optional)</p>
                        </div>
                    </div>
                    <textarea v-model="form.notes" rows="3" class="form-input" placeholder="Additional notes about this reservation"></textarea>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/reservations/${reservation.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="form.processing">
                        <i class="fas fa-save"></i> {{ form.processing ? 'Updating...' : 'Update Reservation' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ reservation: Object, clients: Array, properties: Array });
const form = useForm({
    client_id: props.reservation.client_id || '',
    property_id: props.reservation.property_id || '',
    reservation_fee: props.reservation.reservation_fee,
    expires_at: props.reservation.expires_at,
    notes: props.reservation.notes || '',
});
function setFee() {
    const p = props.properties.find(x => x.id == form.property_id);
    if (p && !form.reservation_fee) {
        form.reservation_fee = Math.round(Number(p.price) * 0.05);
    }
}
function submit() { form.put(`/reservations/${props.reservation.id}`, { preserveScroll: true }); }
</script>

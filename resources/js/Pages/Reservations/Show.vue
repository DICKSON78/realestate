<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/reservations" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Reservations
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-20 w-20 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-white text-4xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <div class="flex items-center gap-3">
                            <h2 class="text-3xl font-bold">{{ reservation.reservation_number }}</h2>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="statusClass">{{ reservation.status }}</span>
                        </div>
                        <div class="flex items-center gap-4 mt-2 text-white/70">
                            <span><i class="fas fa-user mr-1"></i>{{ reservation.client?.first_name }} {{ reservation.client?.last_name }}</span>
                            <span><i class="fas fa-home mr-1"></i>{{ reservation.property?.name || 'N/A' }}</span>
                            <span v-if="reservation.expires_at"><i class="fas fa-clock mr-1"></i>{{ isExpiring ? 'Expires' : 'Expired' }} {{ reservation.expires_at }}</span>
                        </div>
                    </div>
                    <div class="text-right text-white">
                        <p class="text-sm text-white/60">Reservation Fee</p>
                        <p class="text-3xl font-black">TZS {{ Number(reservation.reservation_fee).toLocaleString() }}</p>
                        <p v-if="reservation.paid_amount > 0" class="text-sm text-green-300">Paid: TZS {{ Number(reservation.paid_amount).toLocaleString() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-4"><div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-info-circle text-maroon-800"></i></div><div><h3 class="text-lg font-bold text-gray-900">Reservation Details</h3></div></div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Property</span><span class="text-sm font-medium text-gray-900">{{ reservation.property?.name || '-' }}</span></div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Property Price</span><span class="text-sm font-medium text-gray-900">{{ reservation.property?.price ? 'TZS ' + Number(reservation.property.price).toLocaleString() : '-' }}</span></div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Location</span><span class="text-sm font-medium text-gray-900">{{ reservation.property?.region || '-' }}</span></div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Reservation Fee</span><span class="text-sm font-bold text-gray-900">TZS {{ Number(reservation.reservation_fee).toLocaleString() }}</span></div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Amount Paid</span><span class="text-sm font-bold" :class="reservation.paid_amount >= reservation.reservation_fee ? 'text-green-600' : 'text-yellow-600'">TZS {{ Number(reservation.paid_amount).toLocaleString() }}</span></div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Expires</span><span class="text-sm font-medium" :class="isExpiring ? 'text-red-600' : 'text-gray-900'">{{ reservation.expires_at }}</span></div>
                        </div>
                    </div>
                </div>

                <div v-if="reservation.notes" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Notes</h3>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ reservation.notes }}</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Actions</h3>
                    <div class="space-y-3">
                        <button v-if="reservation.status === 'pending' && reservation.paid_amount >= reservation.reservation_fee" @click="confirmReservation" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-check"></i> Confirm Reservation
                        </button>
                        <button v-if="reservation.status === 'pending'" @click="cancelReservation" class="w-full py-2.5 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Cancel Reservation
                        </button>
                        <button v-if="reservation.status === 'confirmed'" @click="createContract" class="w-full py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-file-signature"></i> Create Contract
                        </button>
                        <Link href="/contracts/create" class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-file-contract"></i> New Contract (Manual)
                        </Link>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-4"><div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-user text-maroon-800"></i></div><div><h3 class="text-lg font-bold text-gray-900">Client</h3></div></div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Name</span><span class="text-sm font-medium text-gray-900">{{ reservation.client?.first_name }} {{ reservation.client?.last_name }}</span></div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Phone</span><span class="text-sm font-medium text-gray-900">{{ reservation.client?.phone || '-' }}</span></div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Email</span><span class="text-sm font-medium text-gray-900">{{ reservation.client?.email || '-' }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ reservation: Object });

const statusClass = computed(() => {
    const map = { pending: 'bg-yellow-500 text-white', confirmed: 'bg-green-500 text-white', cancelled: 'bg-red-500 text-white', expired: 'bg-gray-500 text-white' };
    return map[props.reservation.status] || 'bg-white/20 text-white';
});

const isExpiring = computed(() => {
    return new Date(props.reservation.expires_at) > new Date();
});

function confirmReservation() {
    if (confirm('Confirm this reservation?')) router.post(`/reservations/${props.reservation.id}/confirm`);
}

function cancelReservation() {
    const reason = prompt('Cancellation reason:');
    if (reason !== null) router.post(`/reservations/${props.reservation.id}/cancel`, { reason });
}

function createContract() {
    router.post(`/reservations/${props.reservation.id}/convert-to-contract`);
}
</script>

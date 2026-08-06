<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/reservations" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ reservation.reservation_number }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ reservation.client?.first_name }} {{ reservation.client?.last_name }}</span>
                        <span v-if="reservation.property">{{ reservation.property.name }}</span>
                        <span v-if="reservation.expires_at">{{ isExpiring ? 'Expires' : 'Expired' }} {{ reservation.expires_at }}</span>
                        <span class="badge" :class="statusClass(reservation.status)">{{ reservation.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/reservations/${reservation.id}/edit`" class="btn-secondary">
                    <i class="fas fa-edit"></i> Edit
                </Link>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Reservation Details</h3>
                            <p class="section-subtitle-text">Property and payment information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <div class="kv-row">
                                    <span class="k">Property</span>
                                    <span class="v">{{ reservation.property?.name || '-' }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="k">Property Price</span>
                                    <span class="v">{{ reservation.property?.price ? 'TZS ' + Number(reservation.property.price).toLocaleString() : '-' }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="k">Location</span>
                                    <span class="v">{{ reservation.property?.region || '-' }}</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="kv-row">
                                    <span class="k">Reservation Fee</span>
                                    <span class="v">TZS {{ Number(reservation.reservation_fee).toLocaleString() }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="k">Amount Paid</span>
                                    <span class="v" :class="reservation.paid_amount >= reservation.reservation_fee ? 'text-green-600' : 'text-yellow-600'">TZS {{ Number(reservation.paid_amount).toLocaleString() }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="k">Expires</span>
                                    <span class="v" :class="isExpiring ? 'text-red-600' : 'text-gray-900'">{{ reservation.expires_at }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="reservation.notes" class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gray-100">
                            <i class="fas fa-sticky-note text-gray-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Notes</h3>
                            <p class="section-subtitle-text">Additional remarks</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ reservation.notes }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-bolt text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Actions</h3>
                            <p class="section-subtitle-text">Manage this reservation</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <button v-if="reservation.status === 'pending' && reservation.paid_amount >= reservation.reservation_fee" @click="confirmReservation" class="btn-primary w-full justify-center">
                            <i class="fas fa-check"></i> Confirm Reservation
                        </button>
                        <button v-if="reservation.status === 'pending'" @click="cancelReservation" class="btn-danger-outline w-full justify-center">
                            <i class="fas fa-times"></i> Cancel Reservation
                        </button>
                        <button v-if="reservation.status === 'confirmed'" @click="createContract" class="btn-primary w-full justify-center">
                            <i class="fas fa-file-signature"></i> Create Contract
                        </button>
                        <Link href="/contracts/create" class="btn-secondary w-full justify-center">
                            <i class="fas fa-file-contract"></i> New Contract (Manual)
                        </Link>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client</h3>
                            <p class="section-subtitle-text">Reservation holder</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-user"></i></div>
                            <div>
                                <p class="info-label">Name</p>
                                <p class="info-value">{{ reservation.client?.first_name }} {{ reservation.client?.last_name }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <p class="info-label">Phone</p>
                                <p class="info-value">{{ reservation.client?.phone || '-' }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <p class="info-label">Email</p>
                                <p class="info-value">{{ reservation.client?.email || '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { statusClass } from '../../helpers.js';

const props = defineProps({ reservation: Object });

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

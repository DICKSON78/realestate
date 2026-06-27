<template>
    <div>
        <h2 class="text-lg font-bold text-gray-900 mb-4">My Reservations</h2>

        <div v-if="reservations?.length" class="space-y-3">
            <div v-for="r in reservations" :key="r.id"
                class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-all">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg flex-shrink-0"
                            :class="iconBg(r.status)">
                            <i class="fas fa-bookmark" :class="iconColor(r.status)"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ r.property?.name || 'Unknown Property' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Ref: {{ r.reservation_number || '#' + r.id }}</p>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                    :class="statusClass(r.status)">{{ r.status }}</span>
                                <span class="text-xs text-gray-400">Fee: TSh {{ formatMoney(r.reservation_fee) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <Link v-if="r.status === 'pending'" :href="'/client/contracts'"
                            class="px-3 py-1.5 text-xs font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700"><i class="fas fa-credit-card mr-1"></i> Pay & Contract</Link>
                    </div>
                </div>
                <p v-if="r.expires_at" class="text-xs text-amber-600 mt-2">Expires: {{ formatDate(r.expires_at) }}</p>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <i class="fas fa-bookmark text-5xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-500">No Reservations</h3>
            <p class="text-sm text-gray-400 mt-1">Reserve a property to hold it for 7 days.</p>
            <Link href="/client/properties" class="inline-flex items-center gap-2 mt-4 px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">
                <i class="fas fa-compass"></i> Browse Properties
            </Link>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';

defineProps({ reservations: Array });

function iconBg(status) {
    const map = { pending: 'bg-amber-100', confirmed: 'bg-green-100', cancelled: 'bg-red-100', expired: 'bg-gray-100' };
    return map[status] || 'bg-gray-100';
}
function iconColor(status) {
    const map = { pending: 'text-amber-600', confirmed: 'text-green-600', cancelled: 'text-red-600', expired: 'text-gray-500' };
    return map[status] || 'text-gray-500';
}
</script>

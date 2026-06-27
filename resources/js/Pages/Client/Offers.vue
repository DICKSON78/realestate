<template>
    <div>
        <div v-if="offers?.length" class="space-y-3">
            <div v-for="o in offers" :key="o.id" class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-sm transition-all">
                <div class="p-5">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-3">
                        <div>
                            <div class="flex items-center gap-3">
                                <h3 class="text-base font-bold text-gray-900">{{ o.property?.name }}</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="offerStatusClass(o.status)">{{ o.status }}</span>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Offered: {{ formatMoney(o.offered_price) }} &middot; {{ formatDate(o.created_at) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <p v-if="o.counter_price" class="text-sm text-blue-700 font-semibold mr-2">Counter: {{ formatMoney(o.counter_price) }}</p>
                            <button v-if="o.status === 'countered'" @click="acceptCounter(o.id)"
                                class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-all flex items-center gap-2">
                                <i class="fas fa-check"></i> Accept Counter
                            </button>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-4 text-xs text-gray-400">
                        <span>Status: <strong class="text-gray-700 capitalize">{{ o.status }}</strong></span>
                        <span v-if="o.client_notes">Note: {{ o.client_notes }}</span>
                        <span v-if="o.responded_at">Responded: {{ formatDate(o.responded_at) }}</span>
                    </div>
                    <div v-if="o.agent_notes" class="mt-3 p-3 bg-blue-50 rounded-lg text-sm text-blue-800">
                        <i class="fas fa-comment mr-1"></i> Agent note: {{ o.agent_notes }}
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="text-center py-20">
            <i class="fas fa-hand-holding-usd text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-bold text-gray-400 mb-1">No Offers Yet</h3>
            <p class="text-sm text-gray-400">You haven't submitted any offers on properties.</p>
            <Link href="/client/properties" class="inline-block mt-4 px-6 py-2.5 bg-maroon-800 text-white rounded-lg text-sm font-medium hover:bg-maroon-700 transition-all">
                Browse Properties
            </Link>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate } from '../../helpers.js';

const props = defineProps({ offers: Array });

function offerStatusClass(s) {
    const map = { pending: 'bg-yellow-100 text-yellow-800', accepted: 'bg-green-100 text-green-800', rejected: 'bg-red-100 text-red-800', countered: 'bg-blue-100 text-blue-800', withdrawn: 'bg-gray-100 text-gray-600' };
    return map[s] || 'bg-gray-100 text-gray-600';
}

function acceptCounter(id) {
    if (!confirm('Accept the counter offer? A contract will be created.')) return;
    router.post(`/client/offers/${id}/accept-counter`, {}, {
        preserveScroll: true,
    });
}
</script>

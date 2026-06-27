<template>
    <div>
        <h2 class="text-lg font-bold text-gray-900 mb-4">My Quotations</h2>

        <div v-if="quotations?.length" class="space-y-3">
            <div v-for="q in quotations" :key="q.id"
                class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-all">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg flex-shrink-0"
                            :class="iconBg(q.status)">
                            <i class="fas fa-file-invoice" :class="iconColor(q.status)"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ q.quotation_number }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ q.property?.name || 'N/A' }}</p>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                    :class="statusClass(q.status)">{{ q.status }}</span>
                                <span class="text-sm font-bold text-maroon-800">{{ formatMoney(q.grand_total || q.total_amount) }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-if="q.status === 'sent'" class="flex gap-2 flex-shrink-0">
                        <button @click="respond(q.id, 'accepted')"
                            class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700"><i class="fas fa-check mr-1"></i> Accept</button>
                        <button @click="respond(q.id, 'rejected')"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200"><i class="fas fa-times mr-1"></i> Reject</button>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <i class="fas fa-file-invoice text-5xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-500">No Quotations</h3>
            <p class="text-sm text-gray-400 mt-1">Quotations from our team will appear here.</p>
        </div>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';

defineProps({ quotations: Array });

function iconBg(status) {
    const map = { draft: 'bg-gray-100', sent: 'bg-blue-100', accepted: 'bg-green-100', rejected: 'bg-red-100', expired: 'bg-amber-100' };
    return map[status] || 'bg-gray-100';
}
function iconColor(status) {
    const map = { draft: 'text-gray-500', sent: 'text-blue-600', accepted: 'text-green-600', rejected: 'text-red-600', expired: 'text-amber-600' };
    return map[status] || 'text-gray-500';
}

function respond(id, action) {
    if (action === 'rejected' && !confirm('Reject this quotation?')) return;
    router.post('/client/quotations/' + id + '/respond', { action }, { preserveScroll: true });
}
</script>

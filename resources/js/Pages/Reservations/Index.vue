<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Reservations</h1>
                <p class="text-gray-600 mt-1">Manage property reservations and deposits</p>
            </div>
            <div class="flex items-center gap-3">
                <Link href="/reservations/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all duration-200 text-sm">
                    <i class="fas fa-plus"></i> New Reservation
                </Link>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div><div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-calendar-check"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-yellow-600">{{ stats.pending }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div><div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-clock"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-green-600">{{ stats.confirmed }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Confirmed</p></div><div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div></div></div>
            <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-2xl font-bold text-gray-500">{{ stats.cancelled + stats.expired }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Closed</p></div><div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div></div></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="form-input pl-11" placeholder="Search reservations...">
                </div>
                <select v-model="statusFilter" class="form-input min-w-[150px] ml-4">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
            <div class="divide-y divide-gray-100" v-if="filtered.length">
                <div v-for="r in filtered" :key="r.id" class="flex items-center justify-between p-5 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4 flex-1 min-w-0">
                        <div class="h-12 w-12 bg-maroon-50 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-check text-maroon-800 text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-3">
                                <Link :href="`/reservations/${r.id}`" class="font-semibold text-gray-900 hover:text-maroon-800 truncate">{{ r.reservation_number }}</Link>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(r.status)">{{ r.status }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-0.5">
                                {{ r.client?.first_name }} {{ r.client?.last_name }}
                                <span class="text-gray-300 mx-1">|</span>
                                {{ r.property?.name || 'N/A' }}
                                <span v-if="r.expires_at" class="text-gray-300 mx-1">|</span>
                                <span v-if="r.expires_at" class="text-xs" :class="isExpiring(r.expires_at) ? 'text-red-500' : 'text-gray-500'">Expires {{ r.expires_at }}</span>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6 flex-shrink-0">
                        <div class="text-right">
                            <p class="font-bold text-gray-900">TZS {{ Number(r.reservation_fee).toLocaleString() }}</p>
                            <p class="text-xs text-gray-500">Fee</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link :href="`/reservations/${r.id}`" class="action-btn"><i class="fas fa-eye"></i></Link>
                            <button @click="downloadCertificate(r)" v-if="r.certificate_path" class="action-btn"><i class="fas fa-file-pdf"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="p-12 text-center text-gray-500">
                <i class="fas fa-calendar-check text-5xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium">No reservations found</p>
                <p class="text-sm mt-1">Create your first reservation to get started</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({ reservations: Array, stats: Object });

const search = ref('');
const statusFilter = ref('');

const filtered = computed(() => {
    return props.reservations.filter(r => {
        const s = search.value.toLowerCase();
        const matchSearch = !s || r.reservation_number.toLowerCase().includes(s) || r.client?.first_name?.toLowerCase().includes(s) || r.client?.last_name?.toLowerCase().includes(s) || r.property?.name?.toLowerCase().includes(s);
        const matchStatus = !statusFilter.value || r.status === statusFilter.value;
        return matchSearch && matchStatus;
    });
});

function statusClass(status) {
    const map = { pending: 'bg-yellow-100 text-yellow-700', confirmed: 'bg-green-100 text-green-700', cancelled: 'bg-red-100 text-red-700', expired: 'bg-gray-200 text-gray-500' };
    return map[status] || 'bg-gray-100 text-gray-700';
}

function isExpiring(date) {
    return new Date(date) < new Date(Date.now() + 86400000 * 3);
}

function downloadCertificate(r) {
    window.open(`/reservations/${r.id}/certificate`, '_blank');
}
</script>

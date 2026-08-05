<template>
    <div class="space-y-6">
        <PageHeader title="Reservations" subtitle="Manage property reservations and deposits" icon="calendar-check">
            <template #actions>
                <Link href="/reservations/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Reservation
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-calendar-check"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.confirmed }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Confirmed</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.cancelled + stats.expired }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Closed</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search reservations...">
                </div>
                <select v-model="statusFilter" class="form-input min-w-[150px]">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Reservation #</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Fee</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Expires</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="r in pagedItems" :key="r.id">
                            <td class="py-4 px-5 text-sm font-semibold text-gray-900">
                                <Link :href="`/reservations/${r.id}`" class="hover:text-maroon-800">{{ r.reservation_number }}</Link>
                            </td>
                            <td class="re-td-muted">{{ r.client?.first_name }} {{ r.client?.last_name }}</td>
                            <td class="re-td-muted">{{ r.property?.name || 'N/A' }}</td>
                            <td class="re-td-price">TZS {{ Number(r.reservation_fee).toLocaleString() }}</td>
                            <td class="py-4 px-5 text-sm" v-if="r.expires_at" :class="isExpiring(r.expires_at) ? 'text-red-500' : 'text-gray-500'">{{ r.expires_at }}</td>
                            <td class="re-td-muted" v-else>-</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(r.status)">{{ r.status }}</span></td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/reservations/${r.id}`" class="btn-icon-blue"><i class="fas fa-eye text-sm"></i></Link>
                                    <button @click="downloadCertificate(r)" v-if="r.certificate_path" class="btn-icon-blue"><i class="fas fa-file-pdf text-sm"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-calendar-check"></i></div>
                                    <h3>No Reservations</h3>
                                    <p>No reservations found.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="filtered.length" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-semibold text-gray-900">{{ pageStart }}</span> to <span class="font-semibold text-gray-900">{{ pageEnd }}</span> of <span class="font-semibold text-gray-900">{{ filtered.length }}</span> entries
                </p>
                <div class="flex items-center gap-1.5">
                    <button @click="goPage(currentPage - 1)" :disabled="currentPage === 1" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button v-for="pg in pageNumbers" :key="pg" @click="goPage(pg)"
                            class="h-8 w-8 rounded-lg text-xs font-medium transition-colors"
                            :class="pg === currentPage ? 'bg-maroon-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                        {{ pg }}
                    </button>
                    <button @click="goPage(currentPage + 1)" :disabled="currentPage === totalPages" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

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

const pageSize = 10;
const currentPage = ref(1);

const totalPages = computed(() => Math.max(1, Math.ceil(filtered.value.length / pageSize)));

const pagedItems = computed(() => {
    const start = (currentPage.value - 1) * pageSize;
    return filtered.value.slice(start, start + pageSize);
});

const pageStart = computed(() => filtered.value.length ? (currentPage.value - 1) * pageSize + 1 : 0);
const pageEnd = computed(() => Math.min(currentPage.value * pageSize, filtered.value.length));

const pageNumbers = computed(() => {
    const pages = [];
    for (let i = 1; i <= totalPages.value; i++) pages.push(i);
    return pages;
});

function goPage(pg) {
    if (pg < 1 || pg > totalPages.value) return;
    currentPage.value = pg;
}

watch([search, statusFilter], () => {
    currentPage.value = 1;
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

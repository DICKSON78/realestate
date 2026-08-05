<template>
    <div class="space-y-6">
        <PageHeader title="Site Visits" subtitle="Schedule and manage property viewings" icon="calendar-alt">
            <template #actions>
                <Link href="/site-visits/create" class="btn-primary">
                    <i class="fas fa-plus"></i> Schedule Visit
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-calendar-check"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.completed }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Completed</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.cancelled }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Cancelled</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search visits...">
                </div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Visit #</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user-tie w-3.5 text-maroon-500"></i>Officer</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="v in pagedItems" :key="v.id">
                            <td class="re-td-bold">{{ v.visit_number }}</td>
                            <td class="py-4 px-5 text-sm font-medium text-gray-900">{{ v.client?.first_name }} {{ v.client?.last_name }}</td>
                            <td class="re-td-muted">{{ v.property?.name || '-' }}</td>
                            <td class="re-td-muted">{{ formatDate(v.scheduled_date) }}</td>
                            <td class="re-td-muted">{{ v.assigned_officer?.name || '-' }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(v.status)">{{ v.status }}</span></td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/site-visits/${v.id}`" class="btn-icon-blue">
                                        <i class="fas fa-eye text-sm"></i>
                                    </Link>
                                    <Link :href="`/site-visits/${v.id}/edit`" class="btn-icon-primary">
                                        <i class="fas fa-pen text-sm"></i>
                                    </Link>
                                    <button @click="confirmDelete(v)" class="btn-icon-red">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-calendar-alt"></i></div>
                                    <h3>No Visits</h3>
                                    <p>No site visits scheduled.</p>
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

        <AppModal :show="showDeleteModal" title="Delete Site Visit" subtitle="Are you sure you want to delete this visit? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete visit <strong>{{ deletingVisit?.visit_number }}</strong>. All associated data will be permanently removed.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="btn-secondary">Cancel</button>
                <button @click="destroy" class="btn-danger flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ visits: Array });

const search = ref('');

const stats = computed(() => {
    const all = props.visits || [];
    return {
        total: all.length,
        completed: all.filter(v => v.status === 'completed').length,
        pending: all.filter(v => v.status === 'scheduled' || v.status === 'pending').length,
        cancelled: all.filter(v => v.status === 'cancelled').length,
    };
});

const filtered = computed(() => {
    if (!search.value) return props.visits || [];
    const q = search.value.toLowerCase();
    return (props.visits || []).filter(v =>
        v.visit_number?.toLowerCase().includes(q) ||
        v.client?.first_name?.toLowerCase().includes(q) ||
        v.client?.last_name?.toLowerCase().includes(q) ||
        v.property?.name?.toLowerCase().includes(q)
    );
});

const showDeleteModal = ref(false);
const deletingVisit = ref(null);
const deleting = ref(false);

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

watch([search], () => {
    currentPage.value = 1;
});

function confirmDelete(visit) {
    deletingVisit.value = visit;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingVisit.value) return;
    deleting.value = true;
    router.delete(`/site-visits/${deletingVisit.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingVisit.value = null;
        },
    });
}
</script>

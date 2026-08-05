<template>
    <div class="space-y-6">
        <PageHeader title="Site Visits" subtitle="Manage scheduled property site visits" icon="calendar-check">
            <template #actions>
                <Link href="/site-visits" class="btn-primary">
                    <i class="fas fa-plus"></i> New Visit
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
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.scheduled }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Scheduled</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-clock"></i></div>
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
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.cancelled }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Cancelled</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="relative max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full pl-11 bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500" placeholder="Search visits...">
                </div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Client</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user-tie w-3.5 text-maroon-500"></i>Officer</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Scheduled</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="v in pagedItems" :key="v.id">
                            <td class="re-td-bold">{{ v.property?.name || '-' }}</td>
                            <td class="re-td-muted">{{ v.client?.full_name || '-' }}</td>
                            <td class="re-td-muted">{{ v.assigned_officer?.name || '-' }}</td>
                            <td class="re-td-muted">{{ formatDate(v.scheduled_date) }}</td>
                            <td><span class="badge" :class="statusClass(v.status)">{{ v.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/site-visits/${v.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye"></i></Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-calendar-check"></i></div>
                                    <h3>No Site Visits</h3>
                                    <p>No site visits found for this branch.</p>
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
import { computed, ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ visits: Object });

const search = ref('');
const pageSize = 10;
const currentPage = ref(1);

const items = computed(() => props.visits?.data || props.visits || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        scheduled: all.filter(v => v.status === 'scheduled').length,
        completed: all.filter(v => v.status === 'completed' || v.status === 'done').length,
        cancelled: all.filter(v => v.status === 'cancelled').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(v =>
        v.property?.name?.toLowerCase().includes(q) ||
        v.client?.full_name?.toLowerCase().includes(q) ||
        v.assigned_officer?.name?.toLowerCase().includes(q)
    );
});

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

watch(search, () => {
    currentPage.value = 1;
});
</script>

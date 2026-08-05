<template>
    <div class="space-y-6">
        <PageHeader title="Leads" subtitle="Manage leads and conversions" icon="phone">
            <template #actions>
                <Link href="/leads/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Lead
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p></div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-phone"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.new }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">New</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-star"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.contacted }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Contacted</p></div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-phone-alt"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.converted }}</p><p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Converted</p></div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="relative max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full pl-11 bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500" placeholder="Search leads...">
                </div>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-phone-alt w-3.5 text-maroon-500"></i>Contact</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user-tie w-3.5 text-maroon-500"></i>Assigned To</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Stage</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Source</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="l in pagedItems" :key="l.id">
                            <td class="re-td-bold">{{ l.name || l.client?.full_name || 'Unknown' }}</td>
                            <td class="re-td-muted">{{ l.phone || '-' }}<br v-if="l.email"><span class="text-xs">{{ l.email }}</span></td>
                            <td class="re-td-muted">{{ l.assigned_to?.name || '-' }}</td>
                            <td><span class="badge" :class="statusClass(l.stage)">{{ l.stage }}</span></td>
                            <td class="re-td-muted">{{ l.source || 'Direct' }}</td>
                            <td class="re-td-muted">{{ formatDate(l.created_at) }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/leads/${l.id}`" class="btn-icon-blue" title="View"><i class="fas fa-eye"></i></Link>
                                    <Link :href="`/leads/${l.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-phone"></i></div>
                                    <h3>No Leads</h3>
                                    <p>No leads found for this branch.</p>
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

const props = defineProps({ leads: Object });

const search = ref('');
const pageSize = 10;
const currentPage = ref(1);

const items = computed(() => props.leads?.data || props.leads || []);
const stats = computed(() => {
    const all = items.value;
    return {
        total: all.length,
        new: all.filter(l => l.stage === 'new').length,
        contacted: all.filter(l => l.stage === 'contacted').length,
        converted: all.filter(l => l.stage === 'converted' || l.stage === 'closed').length,
    };
});
const filtered = computed(() => {
    if (!search.value) return items.value;
    const q = search.value.toLowerCase();
    return items.value.filter(l =>
        l.name?.toLowerCase().includes(q) ||
        l.phone?.includes(q) ||
        l.email?.toLowerCase().includes(q) ||
        l.assigned_to?.name?.toLowerCase().includes(q)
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

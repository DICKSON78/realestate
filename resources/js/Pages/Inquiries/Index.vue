<template>
    <div class="space-y-6">
        <PageHeader title="Inquiries" subtitle="Contact form and property inquiries from the website" icon="envelope-open-text" />

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-envelope-open-text"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.new }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">New</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-bolt"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.contacted }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Contacted</p>
                    </div>
                    <div class="stat-icon bg-yellow-100 text-yellow-700"><i class="fas fa-phone"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.resolved }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Resolved</p>
                    </div>
                    <div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="search" type="text" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-maroon-500/20 focus:border-maroon-500 text-sm" placeholder="Search inquiries...">
                </div>
                <select v-model="statusFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm min-w-[150px]">
                    <option value="">All Statuses</option>
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="resolved">Resolved</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>From</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-phone-alt w-3.5 text-maroon-500"></i>Contact</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-envelope w-3.5 text-maroon-500"></i>Message</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Received</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="i in pagedItems" :key="i.id">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">{{ initials(i.name) }}</div>
                                    <span class="re-td-bold">{{ i.name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <p class="text-sm text-gray-600">{{ i.email }}</p>
                                <p class="text-xs text-gray-400" v-if="i.phone">{{ i.phone }}</p>
                            </td>
                            <td class="re-td-muted">
                                <template v-if="i.property">
                                    {{ i.property.name }}
                                    <span class="block text-xs text-gray-400">{{ i.property.region }}</span>
                                </template>
                                <span v-else class="text-gray-400">—</span>
                            </td>
                            <td class="py-4 px-5">
                                <p class="text-sm text-gray-600 max-w-[220px] truncate">{{ i.message }}</p>
                            </td>
                            <td class="py-4 px-5"><span class="badge" :class="statusClass(i.status)">{{ i.status }}</span></td>
                            <td class="re-td-muted">{{ formatDate(i.created_at) }}</td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/inquiries/${i.id}`" class="btn-icon-blue" title="View">
                                        <i class="fas fa-eye text-sm"></i>
                                    </Link>
                                    <button class="btn-icon-red" title="Delete" @click="confirmDelete(i)">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-envelope-open-text"></i></div>
                                    <h3>No Inquiries</h3>
                                    <p>Contact form submissions from the website will appear here.</p>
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

        <AppModal :show="showDeleteModal" title="Delete Inquiry" subtitle="Are you sure you want to delete this inquiry? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete the inquiry from <strong>{{ deletingInquiry?.name }}</strong>.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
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
import { statusClass, formatDate } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ inquiries: Array });

const search = ref('');
const statusFilter = ref('');
const pageSize = 10;
const currentPage = ref(1);

const stats = computed(() => {
    const all = props.inquiries || [];
    return {
        total: all.length,
        new: all.filter(i => i.status === 'new').length,
        contacted: all.filter(i => i.status === 'contacted').length,
        resolved: all.filter(i => i.status === 'resolved' || i.status === 'closed').length,
    };
});

const filtered = computed(() => {
    let items = props.inquiries || [];
    if (statusFilter.value) items = items.filter(i => i.status === statusFilter.value);
    if (search.value) {
        const q = search.value.toLowerCase();
        items = items.filter(i =>
            i.name?.toLowerCase().includes(q) ||
            i.email?.toLowerCase().includes(q) ||
            i.phone?.includes(q) ||
            i.message?.toLowerCase().includes(q) ||
            i.property?.name?.toLowerCase().includes(q)
        );
    }
    return items;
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

watch([search, statusFilter], () => {
    currentPage.value = 1;
});

function initials(name) {
    return (name || '?').split(' ').map(p => p[0]).join('').slice(0, 2).toUpperCase();
}

const showDeleteModal = ref(false);
const deletingInquiry = ref(null);
const deleting = ref(false);

function confirmDelete(inquiry) {
    deletingInquiry.value = inquiry;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingInquiry.value) return;
    deleting.value = true;
    router.delete(`/inquiries/${deletingInquiry.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingInquiry.value = null;
        },
    });
}
</script>

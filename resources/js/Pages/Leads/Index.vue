<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Leads Pipeline</h1>
                <p class="text-gray-600 mt-1">Track and manage potential clients</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.hot }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Hot</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-fire"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.warm }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Warm</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-sun"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.cold }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Cold</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-snowflake"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search leads...">
                </div>
                <select v-model="stageFilter" class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm min-w-[150px]">
                    <option value="">All Stages</option>
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="qualified">Qualified</option>
                    <option value="negotiation">Negotiation</option>
                    <option value="closed_won">Closed Won</option>
                    <option value="closed_lost">Closed Lost</option>
                </select>
                <Link href="/leads/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Lead
                </Link>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Source</th>
                            <th>Stage</th>
                            <th>Budget</th>
                            <th>Assigned</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="l in filtered" :key="l.id">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">{{ (l.first_name?.[0] || '?') }}{{ l.last_name?.[0] || '' }}</div>
                                    <span class="re-td-bold">{{ l.first_name }} {{ l.last_name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <p class="text-sm text-gray-600">{{ l.phone }}</p>
                                <p class="text-xs text-gray-400" v-if="l.email">{{ l.email }}</p>
                            </td>
                            <td class="re-td-muted capitalize">{{ l.source?.replace('_', ' ') }}</td>
                            <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(l.stage)">{{ l.stage?.replace('_', ' ') }}</span></td>
                            <td class="re-td-bold">{{ l.budget_min ? formatMoney(l.budget_min) + ' - ' + formatMoney(l.budget_max) : '-' }}</td>
                            <td class="re-td-muted">{{ l.assigned_to?.name || 'Unassigned' }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/leads/${l.id}`" class="action-btn">
                                        <i class="fas fa-eye text-xs"></i>
                                    </Link>
                                    <Link :href="`/leads/${l.id}/edit`" class="action-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </Link>
                                    <button @click="confirmDelete(l)" class="action-btn">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-user-plus"></i>
                                <h3>No Leads</h3>
                                <p>No leads match your criteria.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Lead" subtitle="Are you sure you want to delete this lead? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingLead?.first_name }} {{ deletingLead?.last_name }}</strong>. All associated data will be permanently removed.</p>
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
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ leads: Array });

const search = ref('');
const stageFilter = ref('');

const stats = computed(() => {
    const all = props.leads || [];
    return {
        total: all.length,
        hot: all.filter(l => l.stage === 'qualified' || l.stage === 'negotiation').length,
        warm: all.filter(l => l.stage === 'contacted').length,
        cold: all.filter(l => l.stage === 'new').length,
    };
});

const filtered = computed(() => {
    let items = props.leads || [];
    if (stageFilter.value) items = items.filter(l => l.stage === stageFilter.value);
    if (search.value) {
        const q = search.value.toLowerCase();
        items = items.filter(l =>
            l.first_name?.toLowerCase().includes(q) ||
            l.last_name?.toLowerCase().includes(q) ||
            l.phone?.includes(q) ||
            l.email?.toLowerCase().includes(q)
        );
    }
    return items;
});

const showDeleteModal = ref(false);
const deletingLead = ref(null);
const deleting = ref(false);

function confirmDelete(lead) {
    deletingLead.value = lead;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingLead.value) return;
    deleting.value = true;
    router.delete(`/leads/${deletingLead.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingLead.value = null;
        },
    });
}
</script>

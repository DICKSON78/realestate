<template>
    <div class="space-y-6">
        <PageHeader title="Chart of Accounts" subtitle="Manage your account listing" icon="book">
            <template #actions>
                <Link href="/accounting/accounts/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Account
                </Link>
            </template>
        </PageHeader>

        <div v-if="!accounts.length" class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-list"></i></div>
            <h3>No Accounts</h3>
            <p>Click "New Account" to create one</p>
        </div>

        <div v-else class="re-table-wrap">
            <table class="re-table">
                <thead>
                    <tr>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Code</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Name</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-layer-group w-3.5 text-maroon-500"></i>Type</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-folder w-3.5 text-maroon-500"></i>Category</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                        <th class="re-th-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in pagedItems" :key="a.id">
                        <td class="py-4 px-5 font-mono text-xs font-bold text-gray-900">{{ a.code }}</td>
                        <td class="re-td-bold">{{ a.name }}</td>
                        <td class="py-4 px-5"><span class="badge" :class="typeBadge(a.type)">{{ a.type }}</span></td>
                        <td class="re-td-muted">{{ a.category || '-' }}</td>
                        <td class="py-4 px-5"><span class="text-xs font-medium" :class="a.is_active ? 'text-green-600' : 'text-red-600'">{{ a.is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="py-4 px-5">
                            <div class="flex items-center justify-end gap-1">
                                <Link :href="`/accounting/accounts/${a.id}/edit`" class="btn-icon-blue">
                                    <i class="fas fa-pen text-sm"></i>
                                </Link>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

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
import { computed, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import PageHeader from '../../../Components/PageHeader.vue'

const props = defineProps({ accounts: Array })

const typeBadge = (t) => ({ asset: 'bg-blue-100 text-blue-700', liability: 'bg-orange-100 text-orange-700', equity: 'bg-green-100 text-green-700', revenue: 'bg-purple-100 text-purple-700', expense: 'bg-red-100 text-red-700' }[t] || 'bg-gray-100 text-gray-700')

const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => props.accounts || []);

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
</script>

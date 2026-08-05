<template>
    <div class="space-y-6">
        <PageHeader title="Roles" subtitle="Manage system roles and permissions" icon="shield-alt" />

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-shield-alt w-3.5 text-maroon-500"></i>Role Name</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-lock w-3.5 text-maroon-500"></i>Guard</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-users w-3.5 text-maroon-500"></i>Users</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="role in pagedItems" :key="role.id">
                            <td class="py-4 px-5">
                                <span class="text-sm font-medium text-gray-900 capitalize">{{ role.name }}</span>
                            </td>
                            <td class="re-td-muted">{{ role.guard_name }}</td>
                            <td class="py-4 px-5">
                                <span class="badge badge-maroon">{{ role.users_count || 0 }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/settings/roles/${role.id}/edit`" class="btn-icon-primary" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="4" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-shield-alt"></i></div>
                                    <h3>No Roles</h3>
                                    <p>No roles found.</p>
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
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ roles: Array });

const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => props.roles || []);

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

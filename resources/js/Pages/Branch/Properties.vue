<template>
    <div class="space-y-6">
        <PageHeader title="Properties" subtitle="Manage property listings in this branch" icon="building">
            <template #actions>
                <Link href="/branch/properties/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Property
                </Link>
            </template>
        </PageHeader>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt w-3.5 text-maroon-500"></i>Location</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-layer-group w-3.5 text-maroon-500"></i>Project</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Type</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-coins w-3.5 text-maroon-500"></i>Price</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in pagedItems" :key="p.id">
                            <td class="re-td-bold">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-9 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                        <img v-if="p.featured_image" :src="'/storage/' + p.featured_image" :alt="p.name" class="w-full h-full object-cover">
                                        <div v-else class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-image text-sm"></i></div>
                                    </div>
                                    <Link :href="'/branch/properties/' + p.id" class="font-semibold text-gray-900 text-sm hover:text-maroon-800 transition-colors">{{ p.name }}</Link>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ p.district || p.region }}</td>
                            <td class="re-td-muted">{{ p.project?.name || '-' }}</td>
                            <td class="re-td-muted">{{ p.property_type?.name || p.category }}</td>
                            <td class="re-td-price">{{ formatMoney(p.price) }}</td>
                            <td><span class="badge" :class="statusClass(p.status)">{{ p.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="'/branch/properties/' + p.id + '/edit'" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!items.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-building"></i></div>
                                    <h3>No Properties</h3>
                                    <p>Create your first branch property.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="items.length" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-semibold text-gray-900">{{ pageStart }}</span> to <span class="font-semibold text-gray-900">{{ pageEnd }}</span> of <span class="font-semibold text-gray-900">{{ items.length }}</span> entries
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
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ properties: Object });
const items = computed(() => props.properties?.data || props.properties || []);
const pageSize = 10;
const currentPage = ref(1);

const totalPages = computed(() => Math.max(1, Math.ceil(items.value.length / pageSize)));

const pagedItems = computed(() => {
    const start = (currentPage.value - 1) * pageSize;
    return items.value.slice(start, start + pageSize);
});

const pageStart = computed(() => items.value.length ? (currentPage.value - 1) * pageSize + 1 : 0);
const pageEnd = computed(() => Math.min(currentPage.value * pageSize, items.value.length));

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

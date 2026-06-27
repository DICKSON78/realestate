<template>
    <div class="space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.available }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Available</p>
                    </div>
                    <div class="stat-icon bg-emerald-100 text-emerald-600">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.sold }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Sold</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700">
                        <i class="fas fa-file-signature"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Pending</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input v-model="search" type="text" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search properties...">
                </div>
                <Link href="/properties/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                    <i class="fas fa-plus"></i> New Property
                </Link>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Project</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in filtered" :key="p.id">
                            <td class="re-td-bold">
                                <Link :href="`/properties/${p.id}`" class="hover:text-maroon-800">{{ p.name }}</Link>
                            </td>
                            <td class="re-td-muted">{{ p.district }}, {{ p.region }}</td>
                            <td class="re-td-muted">{{ p.project?.name || '-' }}</td>
                            <td class="re-td-price">{{ formatMoney(p.price) }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(p.status)">{{ p.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="`/properties/${p.id}`" class="action-btn" title="View"><i class="fas fa-eye"></i></Link>
                                    <Link :href="`/properties/${p.id}/edit`" class="action-btn" title="Edit"><i class="fas fa-pen"></i></Link>
                                    <button @click="confirmDelete(p)" class="action-btn text-red-500 hover:bg-red-50" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!filtered.length">
                            <td colspan="6" class="re-table-empty">
                                <i class="fas fa-building"></i>
                                <h3>No Properties</h3>
                                <p>No properties match your criteria.</p>
                                <Link href="/properties/create" class="inline-flex items-center px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 text-sm mt-4">
                                    <i class="fas fa-plus mr-2"></i> Add New
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Property" subtitle="Are you sure you want to delete this property? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingProperty?.name }}</strong>. All associated data will be permanently removed.</p>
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

const props = defineProps({ properties: Array });

const search = ref('');

const stats = computed(() => {
    const all = props.properties || [];
    return {
        total: all.length,
        available: all.filter(p => p.status === 'available').length,
        sold: all.filter(p => p.status === 'sold').length,
        pending: all.filter(p => p.status === 'pending').length,
    };
});

const filtered = computed(() => {
    if (!search.value) return props.properties || [];
    const q = search.value.toLowerCase();
    return (props.properties || []).filter(p =>
        p.name.toLowerCase().includes(q) ||
        p.region?.toLowerCase().includes(q) ||
        p.district?.toLowerCase().includes(q) ||
        p.project?.name?.toLowerCase().includes(q)
    );
});

const showDeleteModal = ref(false);
const deletingProperty = ref(null);
const deleting = ref(false);

function confirmDelete(property) {
    deletingProperty.value = property;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingProperty.value) return;
    deleting.value = true;
    router.delete(`/properties/${deletingProperty.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingProperty.value = null;
        },
    });
}
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/clients" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ client.first_name }} {{ client.last_name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ client.phone }}</span>
                        <span v-if="client.email">{{ client.email }}</span>
                        <span class="badge" :class="statusClass(client.status)">{{ client.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/clients/${client.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-address-card text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client Info</h3>
                            <p class="section-subtitle-text">Contact and location</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Phone</span>
                            <span class="v">{{ client.phone }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Email</span>
                            <span class="v">{{ client.email || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Region</span>
                            <span class="v">{{ client.region || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">City</span>
                            <span class="v">{{ client.city || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">National ID</span>
                            <span class="v">{{ client.national_id || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-file-contract text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Contracts</h3>
                            <p class="section-subtitle-text">All contracts for this client</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ client.contracts?.length || 0 }} contracts</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-file-signature w-3.5 text-maroon-500"></i>Contract #</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-building w-3.5 text-maroon-500"></i>Property</span></th>
                                    <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Amount</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                                    <th class="re-th-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="c in client.contracts" :key="c.id">
                                    <td class="re-td-bold">{{ c.contract_number }}</td>
                                    <td class="re-td-muted">{{ c.property?.name || '-' }}</td>
                                    <td class="re-td-price">{{ formatMoney(c.total_amount) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(c.status)">{{ c.status }}</span></td>
                                    <td class="py-4 px-5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <Link :href="`/contracts/${c.id}`" class="btn-icon-blue"><i class="fas fa-eye text-sm"></i></Link>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!client.contracts?.length">
                                    <td colspan="5" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-file-contract"></i></div>
                                            <h3>No Contracts</h3>
                                            <p>This client has no contracts yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Client" subtitle="Are you sure you want to delete this client? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ client.first_name }} {{ client.last_name }}</strong>. All associated data will be permanently removed.</p>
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
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ client: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/clients/${props.client.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

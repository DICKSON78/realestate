<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/leads" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ lead.first_name }} {{ lead.last_name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ lead.phone }}</span>
                        <span v-if="lead.email">{{ lead.email }}</span>
                        <span class="badge" :class="statusClass(lead.stage)">{{ lead.stage?.replace('_', ' ') }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/leads/${lead.id}/edit`" class="btn-secondary">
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
                            <h3 class="section-title-text">Lead Info</h3>
                            <p class="section-subtitle-text">Contact and source details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Source</span>
                            <span class="v capitalize">{{ lead.source?.replace('_', ' ') }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Stage</span>
                            <span class="v"><span class="badge" :class="statusClass(lead.stage)">{{ lead.stage?.replace('_', ' ') }}</span></span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Assigned To</span>
                            <span class="v">{{ lead.assigned_to?.name || 'Unassigned' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Budget</span>
                            <span class="v">{{ lead.budget_min ? formatMoney(lead.budget_min) + ' - ' + formatMoney(lead.budget_max) : '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Preferred Region</span>
                            <span class="v">{{ lead.preferred_region || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-sticky-note text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Notes</h3>
                            <p class="section-subtitle-text">Additional information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ lead.notes || 'No notes recorded.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Lead" subtitle="Are you sure you want to delete this lead? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ lead.first_name }} {{ lead.last_name }}</strong>. All associated data will be permanently removed.</p>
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

const props = defineProps({ lead: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/leads/${props.lead.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

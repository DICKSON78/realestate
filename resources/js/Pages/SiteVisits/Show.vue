<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/site-visits" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ visit.visit_number }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ formatDate(visit.scheduled_date) }}</span>
                        <span>{{ visit.scheduled_time }}</span>
                        <span class="badge" :class="statusClass(visit.status)">{{ visit.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/site-visits/${visit.id}/edit`" class="btn-secondary">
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
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Visit Info</h3>
                            <p class="section-subtitle-text">Scheduling details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Date</span>
                            <span class="v">{{ formatDate(visit.scheduled_date) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Time</span>
                            <span class="v">{{ visit.scheduled_time }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Status</span>
                            <span class="badge" :class="statusClass(visit.status)">{{ visit.status }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Scheduled By</span>
                            <span class="v">{{ visit.scheduled_by?.name || '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client</h3>
                            <p class="section-subtitle-text">Visitor information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-lg font-bold text-blue-600 flex-shrink-0">
                                {{ (visit.client?.first_name?.[0] || '?') + (visit.client?.last_name?.[0] || '') }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ visit.client?.first_name }} {{ visit.client?.last_name }}</p>
                                <p class="text-sm text-gray-500">{{ visit.client?.phone }}</p>
                            </div>
                        </div>
                        <Link :href="`/clients/${visit.client?.id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                            View Profile <i class="fas fa-arrow-right text-xs"></i>
                        </Link>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-emerald-100">
                            <i class="fas fa-building text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Property</h3>
                            <p class="section-subtitle-text">Subject property</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="font-semibold text-gray-900 mb-1">{{ visit.property?.name }}</p>
                        <p class="text-sm text-gray-500 mb-3">{{ visit.property?.district }}, {{ visit.property?.region }}</p>
                        <Link :href="`/properties/${visit.property?.id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                            View Property <i class="fas fa-arrow-right text-xs"></i>
                        </Link>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-user-tie text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Assigned Officer</h3>
                            <p class="section-subtitle-text">Staff member handling this visit</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div v-if="visit.assigned_officer" class="flex items-center gap-3 p-4 bg-purple-50 rounded-lg">
                            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-lg font-bold text-purple-600 flex-shrink-0">
                                {{ (visit.assigned_officer?.name?.[0] || '?') }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ visit.assigned_officer.name }}</p>
                                <p class="text-sm text-gray-500">{{ visit.assigned_officer.email || '' }}</p>
                            </div>
                        </div>
                        <p v-else class="text-sm text-gray-400">No officer assigned.</p>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gray-100">
                            <i class="fas fa-sticky-note text-gray-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Notes</h3>
                            <p class="section-subtitle-text">Additional information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ visit.notes || 'No notes recorded.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Site Visit" subtitle="Are you sure you want to delete this site visit? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ visit.visit_number }}</strong>. All associated data will be permanently removed.</p>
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
import { formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ visit: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/site-visits/${props.visit.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

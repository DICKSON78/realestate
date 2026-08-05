<template>
    <div class="space-y-6">
        <PageHeader title="Activity Log" subtitle="Track all system activities" icon="history" />

        <div class="section-card">
            <div class="p-6">
                <div class="space-y-4">
                    <div v-if="!activities?.data?.length" class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-history"></i></div>
                        <h3>No Activities</h3>
                        <p>No activities recorded yet.</p>
                    </div>
                    <div v-for="act in activities.data" :key="act.id" class="flex items-start gap-4 p-4 hover:bg-gray-50 rounded-xl transition-colors border-l-4 border-maroon-300">
                        <div class="w-10 h-10 rounded-full bg-maroon-100 flex items-center justify-center text-sm font-bold text-maroon-800 flex-shrink-0">
                            {{ act.user?.name?.[0] || '?' }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">
                                <span class="font-semibold">{{ act.user?.name || 'System' }}</span>
                                {{ act.description }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">{{ timeAgo(act.created_at) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppPagination :meta="activities.meta" />
    </div>
</template>

<script setup>
import { timeAgo } from '../helpers.js';
import AppPagination from '../Components/AppPagination.vue';
import PageHeader from '../Components/PageHeader.vue';

defineProps({ activities: Object });
</script>

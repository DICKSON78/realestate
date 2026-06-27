<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Activity Log</h1>
                <p class="text-gray-600 mt-1">Track all system activities</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="space-y-4">
                    <div v-if="!activities?.data?.length" class="text-center py-12 text-gray-400">
                        <i class="fas fa-history text-4xl mb-3"></i>
                        <p class="text-sm">No activities recorded yet.</p>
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

defineProps({ activities: Object });
</script>

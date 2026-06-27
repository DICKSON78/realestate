<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-gray-900">Activity Log</h1>
        <p class="text-gray-500 mt-1">Recent activities across this branch</p>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div v-if="items.length" class="divide-y divide-gray-100">
                <div v-for="a in items" :key="a.id" class="flex items-start gap-4 p-5 hover:bg-gray-50 transition-colors">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 text-sm"
                        :class="iconBg(a.description)">
                        <i :class="iconName(a.description)" class="text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900">
                            <span class="font-medium">{{ a.causer?.name || 'System' }}</span>
                            {{ a.description }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            {{ formatDate(a.created_at) }} · {{ a.log_name || 'system' }}
                        </p>
                    </div>
                    <span class="text-xs text-gray-400 whitespace-nowrap">{{ timeAgo(a.created_at) }}</span>
                </div>
            </div>
            <div v-else class="text-center py-16 text-gray-400">
                <i class="fas fa-history text-4xl mb-3 block"></i>
                <h3 class="text-sm font-medium text-gray-500">No Activity</h3>
                <p class="text-xs">No recent activity for this branch.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { formatDate } from '../../helpers.js';

const props = defineProps({ activities: Array });

const items = computed(() => props.activities || []);

function iconBg(desc = '') {
    const d = desc.toLowerCase();
    if (d.includes('create') || d.includes('add') || d.includes('new')) return 'bg-emerald-100 text-emerald-600';
    if (d.includes('update') || d.includes('edit') || d.includes('change')) return 'bg-blue-100 text-blue-600';
    if (d.includes('delete') || d.includes('remove') || d.includes('cancel')) return 'bg-red-100 text-red-600';
    if (d.includes('login') || d.includes('logout')) return 'bg-gray-100 text-gray-600';
    return 'bg-maroon-100 text-maroon-800';
}

function iconName(desc = '') {
    const d = desc.toLowerCase();
    if (d.includes('create') || d.includes('add') || d.includes('new')) return 'fas fa-plus-circle';
    if (d.includes('update') || d.includes('edit') || d.includes('change')) return 'fas fa-pen';
    if (d.includes('delete') || d.includes('remove') || d.includes('cancel')) return 'fas fa-trash';
    if (d.includes('login')) return 'fas fa-sign-in-alt';
    if (d.includes('logout')) return 'fas fa-sign-out-alt';
    if (d.includes('payment') || d.includes('paid')) return 'fas fa-coins';
    if (d.includes('contract')) return 'fas fa-file-signature';
    if (d.includes('property')) return 'fas fa-building';
    return 'fas fa-circle';
}

function timeAgo(date) {
    if (!date) return '';
    const now = new Date();
    const d = new Date(date);
    const diff = Math.floor((now - d) / 1000);
    if (diff < 60) return 'just now';
    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    if (diff < 604800) return Math.floor(diff / 86400) + 'd ago';
    return formatDate(date);
}
</script>

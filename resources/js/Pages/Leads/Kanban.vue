<template>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Pipeline</h1>
                <p class="text-gray-600 mt-1">Drag leads between stages to update their pipeline status</p>
            </div>
            <Link href="/leads" class="inline-flex items-center gap-2 px-4 py-2.5 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 text-sm shadow-md">
                <i class="fas fa-list"></i> List View
            </Link>
        </div>

        <div class="flex gap-4 pb-4 overflow-x-auto" style="scroll-behavior: smooth;">
            <div v-for="stage in stages" :key="stage.key" class="flex-shrink-0 w-72">
                <div class="rounded-xl overflow-hidden shadow-sm border border-gray-200 bg-white">
                    <div :style="{ background: stage.gradient }" class="px-4 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i :class="stage.icon + ' text-white/80 text-sm'"></i>
                            <h3 class="text-sm font-bold text-white tracking-wide">{{ stage.label }}</h3>
                        </div>
                        <span class="inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full text-xs font-bold" :class="stage.countClass">{{ leadsByStage[stage.key]?.length || 0 }}</span>
                    </div>

                    <div
                        class="p-2 space-y-2 min-h-[120px] transition-colors duration-150"
                        :class="dragOver === stage.key ? 'bg-maroon-50' : 'bg-gray-50'"
                        @dragover.prevent="onDragOver(stage.key)"
                        @dragleave="onDragLeave"
                        @drop.prevent="onDrop(stage.key)"
                    >
                        <div
                            v-for="lead in leadsByStage[stage.key]"
                            :key="lead.id"
                            :draggable="true"
                            @dragstart="onDragStart(lead)"
                            @dragend="onDragEnd"
                            class="bg-white rounded-lg p-3 border border-gray-200 shadow-sm cursor-grab active:cursor-grabbing hover:shadow-md hover:border-maroon-300 transition-all duration-200"
                        >
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 flex-shrink-0">{{ getInitials(lead.first_name, lead.last_name) }}</div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ lead.first_name }} {{ lead.last_name }}</p>
                                        <p class="text-xs text-gray-500">{{ lead.phone }}</p>
                                    </div>
                                </div>
                                <Link :href="`/leads/${lead.id}`" class="shrink-0 h-6 w-6 bg-gray-100 text-gray-500 rounded flex items-center justify-center hover:bg-maroon-100 hover:text-maroon-800 transition-all duration-200">
                                    <i class="fas fa-eye text-xs"></i>
                                </Link>
                            </div>

                            <div v-if="lead.budget_min" class="text-xs font-semibold text-gray-900 mb-2">
                                {{ formatMoney(lead.budget_min) }} - {{ formatMoney(lead.budget_max) }}
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                <span v-if="lead.source" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gold-100 text-gold-700 capitalize">{{ lead.source.replace('_', ' ') }}</span>
                                <span v-if="lead.assigned_to" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-700">
                                    <i class="fas fa-user text-[9px]"></i> {{ lead.assigned_to }}
                                </span>
                            </div>

                            <p class="text-[10px] text-gray-400 mt-2">{{ lead.created_at }}</p>
                        </div>

                        <div v-if="!leadsByStage[stage.key]?.length" class="flex flex-col items-center justify-center py-8 text-gray-400">
                            <i class="fas fa-inbox text-2xl mb-2"></i>
                            <p class="text-xs font-medium">No leads</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

const props = defineProps({ leadsByStage: Object, agents: Array });

const dragging = ref(null);
const dragOver = ref(null);

const stages = [
    { key: 'new', label: 'New', icon: 'fas fa-circle', gradient: 'linear-gradient(135deg, #6b7280, #4b5563)', countClass: 'bg-gray-200 text-gray-800' },
    { key: 'contacted', label: 'Contacted', icon: 'fas fa-phone', gradient: 'linear-gradient(135deg, #3b82f6, #1d4ed8)', countClass: 'bg-blue-200 text-blue-800' },
    { key: 'interested', label: 'Interested', icon: 'fas fa-star', gradient: 'linear-gradient(135deg, #eab308, #a16207)', countClass: 'bg-yellow-200 text-yellow-800' },
    { key: 'site_visit_scheduled', label: 'Site Visit', icon: 'fas fa-calendar-check', gradient: 'linear-gradient(135deg, #8b5cf6, #6d28d9)', countClass: 'bg-purple-200 text-purple-800' },
    { key: 'negotiating', label: 'Negotiating', icon: 'fas fa-handshake', gradient: 'linear-gradient(135deg, #f97316, #c2410c)', countClass: 'bg-orange-200 text-orange-800' },
    { key: 'reserved', label: 'Reserved', icon: 'fas fa-lock', gradient: 'linear-gradient(135deg, #6366f1, #4338ca)', countClass: 'bg-indigo-200 text-indigo-800' },
    { key: 'sold', label: 'Sold', icon: 'fas fa-check-circle', gradient: 'linear-gradient(135deg, #22c55e, #15803d)', countClass: 'bg-green-200 text-green-800' },
    { key: 'lost', label: 'Lost', icon: 'fas fa-times-circle', gradient: 'linear-gradient(135deg, #ef4444, #b91c1c)', countClass: 'bg-red-200 text-red-800' },
];

function getInitials(first, last) {
    return (first?.[0] || '') + (last?.[0] || '');
}

function onDragStart(lead) {
    dragging.value = lead;
    dragOver.value = null;
}

function onDragEnd() {
    dragging.value = null;
    dragOver.value = null;
}

function onDragOver(stage) {
    dragOver.value = stage;
}

function onDragLeave() {
    dragOver.value = null;
}

function onDrop(stage) {
    if (!dragging.value || dragging.value.stage === stage) {
        dragOver.value = null;
        dragging.value = null;
        return;
    }
    router.put(`/leads/${dragging.value.id}/stage`, { stage }, {
        preserveScroll: true,
        onFinish: () => {
            dragOver.value = null;
            dragging.value = null;
        },
    });
}
</script>

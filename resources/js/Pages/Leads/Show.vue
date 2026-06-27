<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/leads" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Leads
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-phone text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ lead.first_name }} {{ lead.last_name }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-phone mr-1"></i>{{ lead.phone }}</span>
                            <span v-if="lead.email" class="text-white/70"><i class="fas fa-envelope mr-1"></i>{{ lead.email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-address-card text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Lead Info</h3>
                            <p class="text-sm text-gray-600">Contact and source details</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Source</span>
                            <span class="text-sm font-medium text-gray-900 capitalize">{{ lead.source?.replace('_', ' ') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Stage</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="statusClass(lead.stage)">{{ lead.stage?.replace('_', ' ') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Assigned To</span>
                            <span class="text-sm font-medium text-gray-900">{{ lead.assigned_to?.name || 'Unassigned' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Budget</span>
                            <span class="text-sm font-medium text-gray-900">{{ lead.budget_min ? formatMoney(lead.budget_min) + ' - ' + formatMoney(lead.budget_max) : '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Preferred Region</span>
                            <span class="text-sm font-medium text-gray-900">{{ lead.preferred_region || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-sticky-note text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Notes</h3>
                            <p class="text-sm text-gray-600">Additional information</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ lead.notes || 'No notes recorded.' }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';

defineProps({ lead: Object });
</script>

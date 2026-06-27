<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/site-visits" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Site Visits
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ visit.visit_number }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-calendar mr-1"></i>{{ formatDate(visit.scheduled_date) }}</span>
                            <span class="text-white/70"><i class="fas fa-clock mr-1"></i>{{ visit.scheduled_time }}</span>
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
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Visit Info</h3>
                            <p class="text-sm text-gray-600">Scheduling details</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Date</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDate(visit.scheduled_date) }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Time</span>
                            <span class="text-sm font-medium text-gray-900">{{ visit.scheduled_time }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Status</span>
                            <span class="text-sm font-medium"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(visit.status)">{{ visit.status }}</span></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Scheduled By</span>
                            <span class="text-sm font-medium text-gray-900">{{ visit.scheduled_by?.name || '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Client</h3>
                            <p class="text-sm text-gray-600">Visitor information</p>
                        </div>
                    </div>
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

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-building text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Property</h3>
                            <p class="text-sm text-gray-600">Subject property</p>
                        </div>
                    </div>
                    <p class="font-semibold text-gray-900 mb-1">{{ visit.property?.name }}</p>
                    <p class="text-sm text-gray-500 mb-3">{{ visit.property?.district }}, {{ visit.property?.region }}</p>
                    <Link :href="`/properties/${visit.property?.id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                        View Property <i class="fas fa-arrow-right text-xs"></i>
                    </Link>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user-tie text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Assigned Officer</h3>
                            <p class="text-sm text-gray-600">Staff member handling this visit</p>
                        </div>
                    </div>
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

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-sticky-note text-gray-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Notes</h3>
                            <p class="text-sm text-gray-600">Additional information</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ visit.notes || 'No notes recorded.' }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';

defineProps({ visit: Object });
</script>

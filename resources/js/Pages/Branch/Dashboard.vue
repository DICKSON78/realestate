<template>
    <div>
        <PageHeader :title="`${branchLocation} Dashboard`" :subtitle="currentDate" icon="tachometer-alt" />

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.properties }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Properties</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800"><i class="fas fa-building"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.clients }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Clients</p>
                    </div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.contracts }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Contracts</p>
                    </div>
                    <div class="stat-icon bg-amber-100 text-amber-700"><i class="fas fa-file-signature"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.leads }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Leads</p>
                    </div>
                    <div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-phone"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.employees }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Staff</p>
                    </div>
                    <div class="stat-icon bg-purple-100 text-purple-600"><i class="fas fa-user-tie"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-maroon-800">{{ formatMoney(stats.revenue) }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Revenue</p>
                    </div>
                    <div class="stat-icon bg-gold-100 text-gold-700"><i class="fas fa-coins"></i></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="section-card">
                <div class="section-card-header">
                    <div class="section-icon bg-maroon-100">
                        <i class="fas fa-phone text-maroon-800"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">Recent Leads</h3>
                        <p class="section-subtitle-text">Latest leads captured</p>
                    </div>
                </div>
                <div v-if="recentLeads?.length" class="p-6 space-y-3">
                    <div v-for="lead in recentLeads" :key="lead.id" class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ lead.name || 'Unknown' }}</p>
                            <p class="text-xs text-gray-500">{{ lead.phone }} · {{ lead.stage }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ formatDate(lead.created_at) }}</span>
                    </div>
                </div>
                <div v-else class="p-6 text-center py-8 text-gray-400 text-sm">No recent leads</div>
            </div>

            <div class="section-card">
                <div class="section-card-header">
                    <div class="section-icon bg-blue-100">
                        <i class="fas fa-calendar-check text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">Upcoming Visits</h3>
                        <p class="section-subtitle-text">Scheduled site visits</p>
                    </div>
                </div>
                <div v-if="recentVisits?.length" class="p-6 space-y-3">
                    <div v-for="visit in recentVisits" :key="visit.id" class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ visit.property?.name }}</p>
                            <p class="text-xs text-gray-500">{{ visit.client?.full_name }} · {{ formatDate(visit.scheduled_date) }}</p>
                        </div>
                        <span class="badge" :class="statusClass(visit.status)">{{ visit.status }}</span>
                    </div>
                </div>
                <div v-else class="p-6 text-center py-8 text-gray-400 text-sm">No upcoming visits</div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({
    stats: Object,
    recentLeads: Array,
    recentVisits: Array,
});

const page = usePage();
const branchLocation = computed(() => page.props.auth?.user?.branch?.region || page.props.auth?.user?.branch?.district || 'Branch');
const currentDate = ref('');

onMounted(() => {
    const now = new Date();
    currentDate.value = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
});
</script>

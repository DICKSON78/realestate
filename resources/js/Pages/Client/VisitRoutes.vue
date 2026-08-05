<template>
    <div class="space-y-6">
        <PageHeader title="Visit Routes" subtitle="Group site visit routes and your bookings" icon="route" />

        <!-- My Bookings -->
        <div v-if="my_bookings?.length" class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-ticket-alt text-maroon-500"></i> My Bookings
            </h3>
            <div class="space-y-2">
                <div v-for="b in my_bookings" :key="b.id"
                    class="bg-gray-50 rounded-xl p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                                :class="b.is_expired ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600'">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ b.visit_route?.title || 'Visit Route' }}</p>
                                <p class="text-xs text-gray-500">{{ b.visit_route?.property?.name }} &middot; {{ formatDate(b.visit_route?.scheduled_date) }} at {{ b.visit_route?.scheduled_time }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <p class="text-xs font-mono text-maroon-800">Ticket: <strong>{{ b.ticket_number }}</strong></p>
                                    <span v-if="b.is_expired" class="badge text-[10px] text-orange-600 bg-orange-50">Expired</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 flex-shrink-0 items-center">
                            <a :href="'/client/routes/ticket/' + b.id"
                                class="px-3 py-1.5 text-xs font-medium rounded-lg transition-all"
                                :class="b.is_expired ? 'text-orange-600 bg-orange-50 hover:bg-orange-100' : 'text-maroon-800 bg-maroon-50 hover:bg-maroon-100'">
                                <i class="fas fa-download mr-1"></i> {{ b.is_expired ? 'Old Ticket' : 'Ticket' }}
                            </a>
                            <span class="badge" :class="statusClass(b.status)">{{ b.status }}</span>
                            <button v-if="b.status === 'confirmed'" @click="unsubscribe(b.visit_route_id)"
                                class="text-xs text-red-600 hover:underline">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Routes Grid -->
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-route text-maroon-500"></i> Available Routes
            </h3>

            <div v-if="routes?.length" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div v-for="r in routes" :key="r.id"
                    class="bg-gray-50 rounded-xl border border-gray-100 p-4 hover:shadow-md transition-all flex flex-col">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-maroon-100 flex items-center justify-center text-maroon-600 flex-shrink-0">
                                <i class="fas fa-bus text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-gray-900 truncate">{{ r.title }}</h3>
                                <p class="text-xs text-gray-400 truncate">{{ r.property_name }}</p>
                            </div>
                        </div>
                        <span v-if="r.is_full" class="badge badge-red flex-shrink-0 ml-2">FULL</span>
                    </div>

                    <!-- Details -->
                    <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs text-gray-600 mb-3 flex-1">
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-calendar w-3.5 text-maroon-600"></i>
                            <span>{{ formatDate(r.scheduled_date) }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-clock w-3.5 text-maroon-600"></i>
                            <span>{{ r.scheduled_time }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 col-span-2">
                            <i class="fas fa-map-pin w-3.5 text-maroon-600"></i>
                            <span class="truncate">{{ r.pickup_point }} @ {{ r.pickup_time }}</span>
                        </div>
                    </div>

                    <!-- Capacity Bar -->
                    <div class="mb-3">
                        <div class="flex items-center justify-between text-[10px] text-gray-500 mb-1">
                            <span><i class="fas fa-users mr-1"></i>{{ r.booked_count }}/{{ r.capacity }}</span>
                            <span>{{ r.available_spots }} left</span>
                        </div>
                        <div class="bg-gray-200 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full rounded-full transition-all"
                                :class="r.is_full ? 'bg-red-500' : 'bg-gradient-to-r from-maroon-800 to-maroon-600'"
                                :style="'width: ' + (r.capacity ? Math.min((r.booked_count / r.capacity) * 100, 100) : 0) + '%'"></div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <p v-if="r.notes" class="text-[10px] text-gray-400 mb-3 leading-relaxed">{{ r.notes }}</p>

                    <!-- Actions -->
                    <div class="flex items-center gap-2 pt-3 border-t border-gray-100 mt-auto">
                        <button v-if="!r.is_mine && !r.is_full" @click="subscribe(r.id)"
                            class="flex-1 px-3 py-2 text-xs font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 transition-all">
                            <i class="fas fa-check mr-1"></i> Subscribe
                        </button>
                        <template v-else-if="r.is_mine">
                            <a :href="'/client/routes/ticket/' + r.my_booking_id"
                                class="flex-1 px-3 py-2 text-xs font-medium text-maroon-800 bg-maroon-50 rounded-lg hover:bg-maroon-100 text-center">
                                <i class="fas fa-download mr-1"></i> Download Ticket
                            </a>
                            <button @click="unsubscribe(r.id)"
                                class="px-3 py-2 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                <i class="fas fa-times"></i>
                            </button>
                        </template>
                        <button v-else disabled
                            class="flex-1 px-3 py-2 text-xs font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            <i class="fas fa-ban mr-1"></i> Full
                        </button>
                    </div>
                </div>
            </div>

            <div v-else class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-route"></i></div>
                <h3>No Visit Routes</h3>
                <p>Branches haven't scheduled any group visits yet.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

defineProps({ routes: Array, my_bookings: Array });

function subscribe(id) {
    router.post('/client/routes/subscribe', { visit_route_id: id }, { preserveScroll: true });
}

function unsubscribe(id) {
    if (confirm('Cancel this route subscription?')) {
        router.post('/client/routes/' + id + '/unsubscribe', {}, { preserveScroll: true });
    }
}
</script>

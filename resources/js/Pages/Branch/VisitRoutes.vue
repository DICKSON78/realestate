<template>
    <div class="space-y-6">
        <PageHeader title="Visit Routes" subtitle="Manage scheduled client visit route events" icon="route">
            <template #actions>
                <Link href="/branch/visit-routes/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Route
                </Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="route in items" :key="route.id" class="section-card p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ route.title }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ route.property?.name || 'N/A' }}</p>
                    </div>
                    <span class="badge" :class="statusClass(route.status)">{{ route.status }}</span>
                </div>

                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-calendar w-4 text-gray-400"></i>
                        <span>{{ route.scheduled_date }}</span>
                        <i class="fas fa-clock w-4 text-gray-400 ml-2"></i>
                        <span>{{ route.scheduled_time }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-location-dot w-4 text-gray-400"></i>
                        <span>{{ route.pickup_point }} @ {{ route.pickup_time }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-users w-4 text-gray-400"></i>
                        <span>{{ route.booked_count }} / {{ route.capacity }} booked</span>
                        <div class="flex-1 ml-2">
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all" :class="route.booked_count >= route.capacity ? 'bg-red-500' : 'bg-maroon-800'" :style="{ width: Math.min(100, (route.booked_count / route.capacity) * 100) + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-1 mt-4 pt-3 border-t border-gray-100">
                    <Link :href="'/branch/visit-routes/' + route.id + '/edit'" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                    <button @click="destroy(route.id)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                </div>
            </div>

            <div v-if="!items.length" class="md:col-span-2 lg:col-span-3">
                <div class="section-card p-12">
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-route"></i></div>
                        <h3>No Visit Routes</h3>
                        <p>Create your first scheduled route event.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ routes: Object });
const items = computed(() => props.routes?.data || props.routes || []);

function destroy(id) {
    if (confirm('Delete this visit route? This will also remove all client bookings.')) {
        router.delete('/branch/visit-routes/' + id, { preserveScroll: true });
    }
}
</script>

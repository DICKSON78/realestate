<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/branch/visit-routes" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Visit Route</h1>
                </div>
                <p class="text-gray-600">Update the scheduled route event</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-route text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Route Details</h3>
                            <p class="text-sm text-gray-600">Property, title, and schedule</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Property <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.property_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select property...</option>
                                <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Weekend Site Tour">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Date <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.scheduled_date" type="date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Time <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.scheduled_time" type="time" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Capacity <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.capacity" type="number" min="1" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.status" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Pickup Information</h3>
                            <p class="text-sm text-gray-600">Where clients will be picked up</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Pickup Point <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.pickup_point" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Mlimani City Bus Stop">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Pickup Time <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.pickup_time" type="time" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-sticky-note text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Notes</h3>
                            <p class="text-sm text-gray-600">Additional instructions or information</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Notes</label>
                            <textarea v-model="form.notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="Additional instructions or information..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link href="/branch/visit-routes" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg text-sm">
                        <i class="fas fa-save"></i> Update Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    route: Object,
    properties: Array,
});

const form = ref({
    property_id: '',
    title: '',
    scheduled_date: '',
    scheduled_time: '',
    pickup_point: '',
    pickup_time: '',
    capacity: 20,
    status: 'scheduled',
    notes: '',
});

onMounted(() => {
    if (props.route) {
        const r = props.route;
        form.value = {
            property_id: r.property_id || '',
            title: r.title || '',
            scheduled_date: r.scheduled_date || '',
            scheduled_time: r.scheduled_time || '',
            pickup_point: r.pickup_point || '',
            pickup_time: r.pickup_time || '',
            capacity: r.capacity || 20,
            status: r.status || 'scheduled',
            notes: r.notes || '',
        };
    }
});

function submit() {
    router.put('/branch/visit-routes/' + props.route.id, form.value, { preserveScroll: true });
}
</script>

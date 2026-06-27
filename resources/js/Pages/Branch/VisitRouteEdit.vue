<template>
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center gap-3">
            <a href="/branch/visit-routes" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg text-sm font-medium transition-all">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit Visit Route</h1>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form @submit.prevent="submit" class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Property <span class="text-red-500">*</span></label>
                        <select v-model="form.property_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            <option value="">Select property...</option>
                            <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Title <span class="text-red-500">*</span></label>
                        <input v-model="form.title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Date <span class="text-red-500">*</span></label>
                        <input v-model="form.scheduled_date" type="date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Time <span class="text-red-500">*</span></label>
                        <input v-model="form.scheduled_time" type="time" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Pickup Point <span class="text-red-500">*</span></label>
                        <input v-model="form.pickup_point" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Pickup Time <span class="text-red-500">*</span></label>
                        <input v-model="form.pickup_time" type="time" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Capacity <span class="text-red-500">*</span></label>
                        <input v-model="form.capacity" type="number" min="1" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Status <span class="text-red-500">*</span></label>
                        <select v-model="form.status" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Notes</label>
                    <textarea v-model="form.notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="/branch/visit-routes" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Update Route</button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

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

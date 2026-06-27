<template>
    <div>
        <h2 class="text-lg font-bold text-gray-900 mb-4">My Site Visits</h2>

        <div v-if="visits?.length" class="space-y-3">
            <div v-for="v in visits" :key="v.id"
                class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-all">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg flex-shrink-0"
                            :class="iconBg(v.status)">
                            <i class="fas fa-calendar-day" :class="iconColor(v.status)"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ v.property?.name || 'Unknown Property' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ formatDate(v.scheduled_date) }} at {{ v.scheduled_time ? formatTime(v.scheduled_time) : 'N/A' }}
                            </p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium mt-1"
                                :class="statusClass(v.status)">{{ v.status }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <button v-if="v.status === 'scheduled' || v.status === 'rescheduled'"
                            @click="openReschedule(v)"
                            class="px-3 py-1.5 text-xs font-medium text-maroon-800 bg-maroon-50 rounded-lg hover:bg-maroon-100"><i class="fas fa-calendar-alt mr-1"></i> Reschedule</button>
                        <button v-if="v.status === 'scheduled' || v.status === 'rescheduled'"
                            @click="cancelVisit(v.id)"
                            class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100"><i class="fas fa-times mr-1"></i> Cancel</button>
                    </div>
                </div>
                <p v-if="v.notes" class="text-xs text-gray-500 mt-2 ml-13">{{ v.notes }}</p>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <i class="fas fa-calendar-times text-5xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-500">No Site Visits</h3>
            <p class="text-sm text-gray-400 mt-1">Browse properties and book a visit to get started.</p>
            <Link href="/client/properties" class="inline-flex items-center gap-2 mt-4 px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">
                <i class="fas fa-compass"></i> Browse Properties
            </Link>
        </div>

        <Teleport to="body">
            <div v-if="showRescheduleModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/40" @click="showRescheduleModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Reschedule Visit</h3>
                        <button @click="showRescheduleModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <form @submit.prevent="submitReschedule">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New Date</label>
                                <input v-model="rescheduleForm.date" type="date" required :min="tomorrow"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New Time</label>
                                <input v-model="rescheduleForm.time" type="time" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showRescheduleModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Reschedule</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate, statusClass } from '../../helpers.js';

const props = defineProps({ visits: Array });

const showRescheduleModal = ref(false);
const reschedulingVisit = ref(null);
const rescheduleForm = ref({ date: '', time: '' });

const tomorrow = computed(() => {
    const d = new Date(); d.setDate(d.getDate() + 1);
    return d.toISOString().split('T')[0];
});

function formatTime(t) {
    if (!t) return '';
    if (typeof t === 'string' && t.includes(':')) {
        const [h, m] = t.split(':');
        return `${h}:${m}`;
    }
    return t;
}

function iconBg(status) {
    const map = { scheduled: 'bg-blue-100', rescheduled: 'bg-amber-100', completed: 'bg-green-100', cancelled: 'bg-red-100' };
    return map[status] || 'bg-gray-100';
}
function iconColor(status) {
    const map = { scheduled: 'text-blue-600', rescheduled: 'text-amber-600', completed: 'text-green-600', cancelled: 'text-red-600' };
    return map[status] || 'text-gray-500';
}

function cancelVisit(id) {
    if (confirm('Cancel this site visit?')) router.post('/client/visits/' + id + '/cancel', {}, { preserveScroll: true });
}

function openReschedule(v) {
    reschedulingVisit.value = v;
    rescheduleForm.value = { date: '', time: '' };
    showRescheduleModal.value = true;
}

function submitReschedule() {
    if (!reschedulingVisit.value) return;
    router.post('/client/visits/' + reschedulingVisit.value.id + '/reschedule', {
        scheduled_date: rescheduleForm.value.date,
        scheduled_time: rescheduleForm.value.time,
    }, {
        preserveScroll: true,
        onFinish: () => showRescheduleModal.value = false,
    });
}
</script>

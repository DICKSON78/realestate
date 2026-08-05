<template>
    <div class="space-y-6">
        <PageHeader title="My Site Visits" subtitle="Your scheduled and past visits" icon="calendar-check">
            <template #actions>
                <Link href="/client/properties" class="btn-primary">
                    <i class="fas fa-calendar-plus"></i> Book Visit
                </Link>
            </template>
        </PageHeader>

        <div v-if="visits?.length" class="space-y-3">
            <div v-for="v in visits" :key="v.id" class="card">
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
                            <span class="badge mt-1" :class="statusClass(v.status)">{{ v.status }}</span>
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

        <div v-else class="card">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-calendar-times"></i></div>
                <h3>No Site Visits</h3>
                <p>Browse properties and book a visit to get started.</p>
                <Link href="/client/properties" class="btn-primary mt-4">
                    <i class="fas fa-compass"></i> Browse Properties
                </Link>
            </div>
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
                                <label class="form-label">New Date</label>
                                <input v-model="rescheduleForm.date" type="date" required :min="tomorrow"
                                    class="form-input">
                            </div>
                            <div>
                                <label class="form-label">New Time</label>
                                <input v-model="rescheduleForm.time" type="time" required
                                    class="form-input">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showRescheduleModal = false" class="btn-secondary">Cancel</button>
                            <button type="submit" class="btn-primary">Reschedule</button>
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
import PageHeader from '../../Components/PageHeader.vue';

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

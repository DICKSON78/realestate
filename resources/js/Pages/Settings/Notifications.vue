<template>
    <div class="space-y-6">
        <PageHeader title="Notification Preferences" subtitle="Manage how and when you receive notifications" icon="bell" />

        <div class="section-card max-w-2xl">
            <div class="section-card-header">
                <div class="section-icon bg-maroon-100 mr-3">
                    <i class="fas fa-broadcast-tower text-maroon-800"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Channels</h3>
                    <p class="section-subtitle-text">Choose how you receive notifications</p>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                                <i class="fas fa-sms"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">SMS</p>
                                <p class="text-sm text-gray-500">Receive notifications via text message</p>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" :checked="preferences.sms_enabled" @change="toggle('sms_enabled')">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Email</p>
                                <p class="text-sm text-gray-500">Receive notifications via email</p>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" :checked="preferences.email_enabled" @change="toggle('email_enabled')">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">WhatsApp</p>
                                <p class="text-sm text-gray-500">Receive notifications via WhatsApp</p>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" :checked="preferences.whatsapp_enabled" @change="toggle('whatsapp_enabled')">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card max-w-2xl">
            <div class="section-card-header">
                <div class="section-icon bg-gold-100 mr-3">
                    <i class="fas fa-bolt text-gold-700"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Events</h3>
                    <p class="section-subtitle-text">Choose which events trigger notifications</p>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-1">
                    <div v-for="event in events" :key="event.key" class="flex items-center justify-between py-3 px-4 rounded-lg hover:bg-gray-50 transition-colors">
                        <div>
                            <p class="font-medium text-gray-900">{{ event.label }}</p>
                            <p class="text-sm text-gray-500">{{ event.description }}</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" :checked="preferences[event.key]" @change="toggle(event.key)">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({
    preferences: Object,
});

const events = [
    { key: 'quotation_sent', label: 'Quotation Sent', description: 'When a quotation is sent to a client' },
    { key: 'reservation_confirmed', label: 'Reservation Confirmed', description: 'When a reservation is confirmed' },
    { key: 'payment_received', label: 'Payment Received', description: 'When a payment is received' },
    { key: 'payment_overdue', label: 'Payment Overdue', description: 'When a payment becomes overdue' },
    { key: 'site_visit_scheduled', label: 'Site Visit Scheduled', description: 'When a site visit is scheduled' },
    { key: 'contract_signed', label: 'Contract Signed', description: 'When a contract is signed' },
    { key: 'installment_reminder', label: 'Installment Reminder', description: 'When an installment payment is due' },
];

function toggle(key) {
    const formData = {};
    for (const [k, v] of Object.entries(props.preferences)) {
        if (typeof v === 'boolean') {
            formData[k] = k === key ? !v : v;
        }
    }
    router.put('/settings/notifications', formData, {
        preserveScroll: true,
        preserveState: true,
    });
}
</script>

<style scoped>
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
    cursor: pointer;
}
.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
}
.toggle-slider {
    position: absolute;
    inset: 0;
    background-color: #d1d5db;
    border-radius: 24px;
    transition: all 0.3s;
}
.toggle-slider::before {
    content: '';
    position: absolute;
    width: 18px;
    height: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    border-radius: 50%;
    transition: all 0.3s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.15);
}
.toggle-switch input:checked + .toggle-slider {
    background-color: #800020;
}
.toggle-switch input:checked + .toggle-slider::before {
    transform: translateX(20px);
}
.toggle-switch input:focus-visible + .toggle-slider {
    box-shadow: 0 0 0 3px rgba(128, 0, 32, 0.2);
}
</style>

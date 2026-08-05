<template>
    <div class="space-y-6">
        <PageHeader title="WhatsApp Settings" subtitle="Configure WhatsApp Cloud API integration" icon="whatsapp" />

        <div class="section-card max-w-2xl">
            <div class="section-card-header">
                <div class="section-icon bg-green-100 mr-3">
                    <i class="fab fa-whatsapp text-green-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Configuration Status</h3>
                    <p class="section-subtitle-text">WhatsApp Cloud API connection</p>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-3 p-4 rounded-lg" :class="configured ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200'">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg" :class="configured ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'">
                        <i :class="configured ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle'"></i>
                    </div>
                    <div>
                        <p class="font-semibold" :class="configured ? 'text-green-800' : 'text-yellow-800'">
                            {{ configured ? 'WhatsApp API is configured' : 'WhatsApp API is not configured' }}
                        </p>
                        <p class="text-sm" :class="configured ? 'text-green-600' : 'text-yellow-600'">
                            {{ configured ? 'WHATSAPP_TOKEN and WHATSAPP_PHONE_NUMBER_ID are set.' : 'Set WHATSAPP_TOKEN and WHATSAPP_PHONE_NUMBER_ID in your .env file.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card max-w-2xl">
            <div class="section-card-header">
                <div class="section-icon bg-blue-100 mr-3">
                    <i class="fas fa-paper-plane text-blue-600"></i>
                </div>
                <div>
                    <h3 class="section-title-text">Send Test Message</h3>
                    <p class="section-subtitle-text">Send a test message to verify the integration</p>
                </div>
            </div>
            <div class="p-6">
                <form @submit.prevent="sendTest" class="space-y-4">
                    <div>
                        <label class="form-label">Phone Number</label>
                        <input v-model="form.phone" type="text" class="form-input" placeholder="e.g. 255700000000">
                    </div>
                    <div>
                        <label class="form-label">Message</label>
                        <textarea v-model="form.message" rows="3" class="form-input" placeholder="Type your test message..."></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="submit" class="btn-primary" :disabled="sending">
                            <i class="fab fa-whatsapp"></i> {{ sending ? 'Sending...' : 'Send Test' }}
                        </button>
                    </div>
                </form>
                <div v-if="result" class="mt-4 p-3 rounded-lg text-sm" :class="result.success ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'">
                    <i :class="result.success ? 'fas fa-check-circle' : 'fas fa-times-circle'" class="mr-2"></i>
                    {{ result.message }}
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({
    configured: Boolean,
});

const form = ref({ phone: '', message: '' });
const sending = ref(false);
const result = ref(null);

function sendTest() {
    if (!form.value.phone || !form.value.message) return;
    sending.value = true;
    result.value = null;
    router.post('/settings/whatsapp/test', form.value, {
        preserveScroll: true,
        onSuccess: () => {
            result.value = { success: true, message: 'Message sent successfully!' };
            form.value = { phone: '', message: '' };
        },
        onError: () => {
            result.value = { success: false, message: 'Failed to send message.' };
        },
        onFinish: () => {
            sending.value = false;
        },
    });
}
</script>

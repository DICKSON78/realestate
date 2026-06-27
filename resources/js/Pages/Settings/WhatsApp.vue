<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">WhatsApp Settings</h1>
                <p class="text-gray-600 mt-1">Configure WhatsApp Cloud API integration</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden max-w-2xl">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Configuration Status</h3>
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

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden max-w-2xl">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Send Test Message</h3>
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
                        <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm" :disabled="sending">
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

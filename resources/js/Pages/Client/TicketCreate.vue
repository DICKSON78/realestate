<template>
    <div class="max-w-xl mx-auto">
        <form @submit.prevent="submitTicket" class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Subject</label>
                <input v-model="form.subject" type="text" required
                    class="w-full px-4 py-3 bg-[#121212] border border-[#2a2a2a] rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 text-sm text-white placeholder-gray-500"
                    placeholder="Brief description of your issue">
                <p v-if="errors.subject" class="mt-1 text-xs text-red-400">{{ errors.subject }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Priority</label>
                <select v-model="form.priority" required
                    class="w-full px-4 py-3 bg-[#121212] border border-[#2a2a2a] rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 text-sm text-white">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
                <p v-if="errors.priority" class="mt-1 text-xs text-red-400">{{ errors.priority }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Message</label>
                <textarea v-model="form.message" rows="6" required
                    class="w-full px-4 py-3 bg-[#121212] border border-[#2a2a2a] rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 text-sm text-white placeholder-gray-500"
                    placeholder="Describe your issue in detail..."></textarea>
                <p v-if="errors.message" class="mt-1 text-xs text-red-400">{{ errors.message }}</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#2a2a2a]">
                <Link href="/client/tickets" class="px-5 py-2.5 text-sm font-medium text-gray-300 bg-[#252525] rounded-lg hover:bg-[#333] transition-all">
                    Cancel
                </Link>
                <button type="submit" :disabled="submitting"
                    class="px-5 py-2.5 text-sm font-semibold text-black bg-gold-500 rounded-lg hover:bg-gold-400 transition-all disabled:opacity-50 flex items-center gap-2">
                    <i v-if="submitting" class="fas fa-spinner fa-spin"></i>
                    {{ submitting ? 'Submitting...' : 'Submit Ticket' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const form = ref({ subject: '', priority: 'medium', message: '' });
const submitting = ref(false);
const errors = ref({});

function submitTicket() {
    submitting.value = true;
    errors.value = {};
    router.post('/client/tickets', form.value, {
        preserveScroll: true,
        onSuccess: () => {
            form.value = { subject: '', priority: 'medium', message: '' };
        },
        onError: (errs) => { errors.value = errs; },
        onFinish: () => { submitting.value = false; },
    });
}
</script>

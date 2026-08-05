<template>
    <div class="space-y-6">
        <PageHeader title="New Ticket" subtitle="Tell us how we can help" icon="headset" back="/client/tickets" />

        <div class="max-w-2xl mx-auto">
            <div class="card">
                <form @submit.prevent="submitTicket" class="space-y-5">
                    <div>
                        <label class="form-label">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.subject" type="text" required
                            class="form-input"
                            placeholder="Brief description of your issue">
                        <p v-if="errors.subject" class="mt-1 text-xs text-red-500">{{ errors.subject }}</p>
                    </div>

                    <div>
                        <label class="form-label">
                            Priority <span class="text-red-500">*</span>
                        </label>
                        <select v-model="form.priority" required
                            class="form-input">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        <p v-if="errors.priority" class="mt-1 text-xs text-red-500">{{ errors.priority }}</p>
                    </div>

                    <div>
                        <label class="form-label">
                            Message <span class="text-red-500">*</span>
                        </label>
                        <textarea v-model="form.message" rows="6" required
                            class="form-input"
                            placeholder="Describe your issue in detail..."></textarea>
                        <p v-if="errors.message" class="mt-1 text-xs text-red-500">{{ errors.message }}</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <Link href="/client/tickets" class="btn-secondary">Cancel</Link>
                        <button type="submit" :disabled="submitting"
                            class="btn-primary">
                            <i v-if="submitting" class="fas fa-spinner fa-spin"></i>
                            {{ submitting ? 'Submitting...' : 'Submit Ticket' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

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

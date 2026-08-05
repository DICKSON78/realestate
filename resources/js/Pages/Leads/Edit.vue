<template>
    <div class="space-y-6">
        <PageHeader title="Edit Lead" subtitle="Update lead information and stage" icon="phone" back="/leads" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Contact Information</h3>
                            <p class="text-sm text-gray-600">Lead name and contact details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.first_name" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.last_name" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">
                                Phone <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.phone" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input v-model="form.email" type="email" class="form-input">
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tasks text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Pipeline & Budget</h3>
                            <p class="text-sm text-gray-600">Stage, source, and budget range</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Source</label>
                            <select v-model="form.source" class="form-input">
                                <option value="">Select source...</option>
                                <option value="website">Website</option>
                                <option value="referral">Referral</option>
                                <option value="social_media">Social Media</option>
                                <option value="walk_in">Walk-in</option>
                                <option value="phone">Phone Inquiry</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Stage</label>
                            <select v-model="form.stage" class="form-input">
                                <option value="new">New</option>
                                <option value="contacted">Contacted</option>
                                <option value="qualified">Qualified</option>
                                <option value="negotiation">Negotiation</option>
                                <option value="closed_won">Closed Won</option>
                                <option value="closed_lost">Closed Lost</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Min Budget</label>
                            <input v-model.number="form.budget_min" type="number" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Max Budget</label>
                            <input v-model.number="form.budget_max" type="number" class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Notes</label>
                            <textarea v-model="form.notes" rows="3" class="form-input"></textarea>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/leads/${lead.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Lead' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ lead: Object });

const form = ref({
    first_name: props.lead.first_name,
    last_name: props.lead.last_name,
    phone: props.lead.phone,
    email: props.lead.email || '',
    source: props.lead.source || '',
    stage: props.lead.stage || 'new',
    budget_min: props.lead.budget_min,
    budget_max: props.lead.budget_max,
    notes: props.lead.notes || '',
});
const processing = ref(false);

function submit() {
    processing.value = true;
    router.put(`/leads/${props.lead.id}`, form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

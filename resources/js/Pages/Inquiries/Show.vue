<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/inquiries" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ inquiry.name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ inquiry.email }}</span>
                        <span v-if="inquiry.phone">{{ inquiry.phone }}</span>
                        <span class="badge" :class="statusClass(inquiry.status)">{{ inquiry.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Inquiry Info</h3>
                            <p class="section-subtitle-text">Submission details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Received</span>
                            <span class="v">{{ formatDate(inquiry.created_at) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Source</span>
                            <span class="v capitalize">{{ inquiry.property ? 'Property Page' : 'Contact Form' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Property</span>
                            <span class="v text-right">
                                <template v-if="inquiry.property">
                                    <Link :href="`/our-properties/${inquiry.property.id}`" class="text-maroon-700 hover:text-maroon-900 font-semibold">
                                        {{ inquiry.property.name }}
                                    </Link>
                                    <span class="block text-xs text-gray-500">{{ formatMoney(inquiry.property.price) }}</span>
                                </template>
                                <span v-else class="text-gray-400">—</span>
                            </span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Client Account</span>
                            <span class="v">{{ inquiry.client ? inquiry.client.first_name + ' ' + (inquiry.client.last_name || '') : 'Guest' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-envelope text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Message</h3>
                            <p class="section-subtitle-text">What the visitor sent</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ inquiry.message || 'No message provided.' }}</p>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-green-100">
                            <i class="fas fa-handshake text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Serve Inquiry</h3>
                            <p class="section-subtitle-text">Update status and add follow-up notes</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <form @submit.prevent="save" class="space-y-4">
                            <div>
                                <label class="form-label">Status</label>
                                <select v-model="form.status" class="form-input">
                                    <option value="new">New</option>
                                    <option value="contacted">Contacted</option>
                                    <option value="resolved">Resolved</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Admin Notes</label>
                                <textarea v-model="form.admin_notes" rows="3" class="form-input" placeholder="e.g. Called client on 0700..., sent property brochure..."></textarea>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <a :href="`mailto:${inquiry.email}`" class="btn-secondary">
                                    <i class="fas fa-reply mr-1"></i> Reply by Email
                                </a>
                                <a :href="inquiry.phone ? `tel:${inquiry.phone}` : '#'" class="btn-secondary">
                                    <i class="fas fa-phone mr-1"></i> Call
                                </a>
                                <button type="submit" class="btn-primary" :disabled="saving">
                                    <i class="fas fa-save mr-1"></i> {{ saving ? 'Saving...' : 'Save Changes' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Inquiry" subtitle="Are you sure you want to delete this inquiry? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete the inquiry from <strong>{{ inquiry.name }}</strong>.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { statusClass, formatDate, formatMoney } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ inquiry: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/inquiries/${props.inquiry.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}

const form = ref({
    status: props.inquiry.status,
    admin_notes: props.inquiry.admin_notes || '',
});
const saving = ref(false);

function save() {
    saving.value = true;
    router.put(`/inquiries/${props.inquiry.id}`, form.value, {
        onFinish: () => { saving.value = false; },
    });
}
</script>

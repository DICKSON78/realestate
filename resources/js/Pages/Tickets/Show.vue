<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/tickets" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ ticket.subject }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ ticket.ticket_number }}</span>
                        <span>{{ ticket.client?.first_name }} {{ ticket.client?.last_name }}</span>
                        <span class="badge" :class="statusClass(ticket.status)">{{ ticket.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/tickets/${ticket.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-align-left text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Description</h3>
                            <p class="section-subtitle-text">Ticket details</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ ticket.description || 'No description provided.' }}</p>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-reply text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Replies</h3>
                            <p class="section-subtitle-text">Conversation thread</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ ticket.replies?.length || 0 }} replies</span>
                    </div>
                    <div class="p-6 space-y-4">
                        <div v-if="ticket.replies?.length">
                            <div v-for="r in ticket.replies" :key="r.id" class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-600">{{ r.user?.name?.[0] || '?' }}</div>
                                        <span class="text-sm font-bold text-gray-900">{{ r.user?.name || 'Unknown' }}</span>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ formatDateTime(r.created_at) }}</span>
                                </div>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ r.message }}</p>
                            </div>
                        </div>
                        <p v-else class="text-sm text-gray-400 text-center py-8">
                            <i class="fas fa-comments text-3xl block mb-2"></i>
                            No replies yet.
                        </p>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-emerald-100">
                            <i class="fas fa-pen text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Add Reply</h3>
                            <p class="section-subtitle-text">Respond to this ticket</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <form @submit.prevent="submitReply">
                            <textarea v-model="reply" rows="3" placeholder="Type your reply..." class="form-input mb-4"></textarea>
                            <button type="submit" class="btn-primary" :disabled="!reply.trim()">
                                <i class="fas fa-paper-plane"></i> Send Reply
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-info-circle text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Details</h3>
                            <p class="section-subtitle-text">Ticket metadata</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Client</span>
                            <span class="v">{{ ticket.client?.first_name }} {{ ticket.client?.last_name }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Priority</span>
                            <span class="badge" :class="priorityClass(ticket.priority)">{{ ticket.priority }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Status</span>
                            <span class="badge" :class="statusClass(ticket.status)">{{ ticket.status }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Category</span>
                            <span class="v capitalize">{{ ticket.category || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Created</span>
                            <span class="v">{{ formatDateTime(ticket.created_at) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Ticket" subtitle="Are you sure you want to delete this ticket? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ ticket.subject }}</strong>. All associated data will be permanently removed.</p>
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
import { formatDateTime, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ ticket: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/tickets/${props.ticket.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}

const reply = ref('');

function priorityClass(priority) {
    const map = { low: 'bg-gray-100 text-gray-700', medium: 'bg-yellow-100 text-yellow-700', high: 'bg-orange-100 text-orange-700', urgent: 'bg-red-100 text-red-700' };
    return map[priority] || 'bg-gray-100 text-gray-700';
}

function submitReply() {
    if (!reply.value.trim()) return;
    router.post(`/tickets/${ticket.id}/reply`, { message: reply.value }, {
        preserveScroll: true,
        onSuccess: () => { reply.value = ''; },
    });
}
</script>

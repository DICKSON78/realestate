<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/tickets" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Tickets
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-headset text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ ticket.subject }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-hashtag mr-1"></i>{{ ticket.ticket_number }}</span>
                            <span class="text-white/70"><i class="fas fa-user mr-1"></i>{{ ticket.client?.first_name }} {{ ticket.client?.last_name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-align-left text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Description</h3>
                            <p class="text-sm text-gray-600">Ticket details</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ ticket.description || 'No description provided.' }}</p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-reply text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Replies</h3>
                            <p class="text-sm text-gray-600">Conversation thread</p>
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

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-pen text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Add Reply</h3>
                            <p class="text-sm text-gray-600">Respond to this ticket</p>
                        </div>
                    </div>
                    <form @submit.prevent="submitReply">
                        <textarea v-model="reply" rows="3" placeholder="Type your reply..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm mb-4"></textarea>
                        <button type="submit" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm" :disabled="!reply.trim()">
                            <i class="fas fa-paper-plane"></i> Send Reply
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-gold-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Details</h3>
                            <p class="text-sm text-gray-600">Ticket metadata</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Client</span>
                            <span class="text-sm font-medium text-gray-900">{{ ticket.client?.first_name }} {{ ticket.client?.last_name }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Priority</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="priorityClass(ticket.priority)">{{ ticket.priority }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Status</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="statusClass(ticket.status)">{{ ticket.status }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Category</span>
                            <span class="text-sm font-medium text-gray-900 capitalize">{{ ticket.category || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Created</span>
                            <span class="text-sm font-medium text-gray-900">{{ formatDateTime(ticket.created_at) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDateTime, statusClass } from '../../helpers.js';

defineProps({ ticket: Object });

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

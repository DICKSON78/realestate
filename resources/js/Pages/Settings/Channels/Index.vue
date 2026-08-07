<template>
    <div class="space-y-6">
        <PageHeader title="Payment Channels" subtitle="M-Pesa, bank transfer and other ways money moves" icon="exchange-alt">
            <template #actions>
                <Link href="/settings/channels/create" class="btn-primary"><i class="fas fa-plus"></i> New Channel</Link>
            </template>
        </PageHeader>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-wallet w-3.5 text-maroon-500"></i>Channel</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Type</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-phone w-3.5 text-maroon-500"></i>Account</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-university w-3.5 text-maroon-500"></i>Bank Account</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="c in channels" :key="c.id">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-lg bg-maroon-100 flex items-center justify-center text-maroon-700 flex-shrink-0">
                                        <i class="fas" :class="channelIcon(c.channel_type)"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ c.name }}</div>
                                        <div v-if="c.provider" class="text-xs text-gray-400">{{ c.provider }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5"><span class="badge badge-maroon">{{ c.channel_type.replace('_', ' ') }}</span></td>
                            <td class="re-td-muted">{{ c.account_name || c.account_number || '—' }}</td>
                            <td class="re-td-muted">{{ c.bank_account?.bank_name || '—' }}</td>
                            <td class="py-4 px-5"><span class="badge" :class="c.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'">{{ c.is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/settings/channels/${c.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                                    <button @click="confirmDelete(c)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!channels?.length">
                            <td colspan="6" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-wallet"></i></div>
                                    <h3>No Channels</h3>
                                    <p>Add payment channels so staff can record how money was received or paid.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Payment Channel" subtitle="Are you sure you want to delete this channel?" icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deleting?.name }}</strong>.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppModal from '../../../Components/AppModal.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ channels: Array });

const showDeleteModal = ref(false);
const deleting = ref(null);
const deletingState = ref(false);

function channelIcon(type) {
    return {
        mobile_money: 'fa-mobile-alt',
        bank_transfer: 'fa-exchange-alt',
        card: 'fa-credit-card',
        cash: 'fa-money-bill-wave',
        cheque: 'fa-money-check',
    }[type] || 'fa-wallet';
}

function confirmDelete(channel) {
    deleting.value = channel;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deleting.value) return;
    deletingState.value = true;
    router.delete(`/settings/channels/${deleting.value.id}`, {
        onFinish: () => {
            deletingState.value = false;
            showDeleteModal.value = false;
            deleting.value = null;
        },
    });
}
</script>

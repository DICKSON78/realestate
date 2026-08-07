<template>
    <div class="space-y-6">
        <PageHeader title="Bank Accounts" subtitle="Company bank accounts for payments and reconciliation" icon="university">
            <template #actions>
                <Link href="/settings/banks/create" class="btn-primary"><i class="fas fa-plus"></i> New Bank Account</Link>
            </template>
        </PageHeader>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="acc in props.accounts" :key="acc.id" class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-maroon-100 flex items-center justify-center text-maroon-700 flex-shrink-0">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <span class="badge" :class="acc.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'">{{ acc.is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">{{ acc.bank_name }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ acc.account_number }}</p>
                <p class="text-xs text-gray-500 capitalize">{{ acc.account_name || '—' }}</p>

                <div class="mt-4 pt-4 border-t border-gray-100 space-y-1.5 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Opening</span><span class="font-medium text-gray-900">{{ formatMoney(acc.opening_balance) }}</span></div>
                    <div class="flex justify-between"><span class="text-green-600"><i class="fas fa-arrow-down text-xs mr-1"></i>In</span><span class="font-medium text-green-700">+{{ formatMoney(acc.system_in) }}</span></div>
                    <div class="flex justify-between"><span class="text-red-500"><i class="fas fa-arrow-up text-xs mr-1"></i>Out</span><span class="font-medium text-red-600">-{{ formatMoney(acc.system_out) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-gray-100"><span class="text-gray-700 font-medium">Balance</span><span class="font-semibold text-maroon-800">{{ formatMoney(acc.computed_balance) }}</span></div>
                </div>

                <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                    <div class="text-xs text-gray-500">
                        <span v-if="acc.chart_account">GL: {{ acc.chart_account.code }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <Link :href="`/settings/banks/${acc.id}/edit`" class="btn-icon-primary" title="Edit"><i class="fas fa-pen"></i></Link>
                        <button @click="confirmDelete(acc)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="!props.accounts?.length" class="re-table-wrap">
            <div class="empty-state py-12">
                <div class="empty-state-icon"><i class="fas fa-university"></i></div>
                <h3>No Bank Accounts</h3>
                <p>Add your company bank accounts to start tracking money in and out.</p>
                <Link href="/settings/banks/create" class="btn-primary mt-3"><i class="fas fa-plus"></i> New Bank Account</Link>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Bank Account" subtitle="Are you sure you want to delete this bank account?" icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deleting?.bank_name }}</strong> ({{ deleting?.account_number }}).</p>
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
import { formatMoney } from '../../../helpers.js';
import AppModal from '../../../Components/AppModal.vue';
import PageHeader from '../../../Components/PageHeader.vue';

const props = defineProps({ accounts: Array });

const showDeleteModal = ref(false);
const deleting = ref(null);
const deletingState = ref(false);

function confirmDelete(account) {
    deleting.value = account;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deleting.value) return;
    deletingState.value = true;
    router.delete(`/settings/banks/${deleting.value.id}`, {
        onFinish: () => {
            deletingState.value = false;
            showDeleteModal.value = false;
            deleting.value = null;
        },
    });
}
</script>

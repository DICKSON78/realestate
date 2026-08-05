<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/expenses" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ expense.description }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span class="capitalize">{{ expense.category }}</span>
                        <span v-if="expense.branch">{{ expense.branch.name }}</span>
                        <span>{{ expense.incurred_date }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/expenses/${expense.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-maroon-100 mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Expense Details</h3>
                            <p class="section-subtitle-text">Amount and dates</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-maroon-50 rounded-lg border border-maroon-200">
                            <span class="text-sm font-semibold text-gray-900">Amount</span>
                            <span class="text-base font-black text-maroon-800">{{ formatMoney(expense.amount) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Incurred Date</span>
                            <span class="v">{{ expense.incurred_date }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Created</span>
                            <span class="v">{{ expense.created_at }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="section-card p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-blue-100 mr-3">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Audit Trail</h3>
                            <p class="section-subtitle-text">Who created and approved this expense</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="kv-row">
                            <span class="k">Created By</span>
                            <span class="v">{{ expense.created_by?.name || 'System' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Approved By</span>
                            <span class="v">{{ expense.approved_by?.name || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Approved At</span>
                            <span class="v">{{ expense.approved_at || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <AppModal :show="showDeleteModal" title="Delete Expense" subtitle="Are you sure you want to delete this expense? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ expense.description }}</strong>. All associated data will be permanently removed.</p>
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
import { formatMoney } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ expense: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/expenses/${props.expense.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

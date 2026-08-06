<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/payments" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ formatMoney(payment.amount) }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ formatDate(payment.payment_date) }}</span>
                        <span class="capitalize">{{ payment.payment_method?.replace('_', ' ') }}</span>
                        <span class="badge" :class="statusClass(payment.status)">{{ payment.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/payments/${payment.id}/edit`" class="btn-secondary">
                    <i class="fas fa-edit"></i> Edit
                </Link>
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
                            <h3 class="section-title-text">Payment Info</h3>
                            <p class="section-subtitle-text">Transaction details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between p-3 bg-maroon-50 rounded-lg border border-maroon-200">
                            <span class="text-sm font-semibold text-gray-900">Amount</span>
                            <span class="text-base font-black text-maroon-800">{{ formatMoney(payment.amount) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Reference</span>
                            <span class="v">{{ payment.reference_number || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Method</span>
                            <span class="v capitalize">{{ payment.payment_method?.replace('_', ' ') }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Date</span>
                            <span class="v">{{ formatDate(payment.payment_date) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Status</span>
                            <span class="v"><span class="badge" :class="statusClass(payment.status)">{{ payment.status }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client</h3>
                            <p class="section-subtitle-text">Payer information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-lg font-bold text-blue-600 flex-shrink-0">
                                {{ (payment.contract?.client?.first_name?.[0] || '?') + (payment.contract?.client?.last_name?.[0] || '') }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ payment.contract?.client?.first_name }} {{ payment.contract?.client?.last_name }}</p>
                                <p class="text-sm text-gray-500">{{ payment.contract?.client?.phone }}</p>
                            </div>
                            <Link v-if="payment.contract?.client" :href="`/clients/${payment.contract.client.id}`" class="ml-auto inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                                View Profile <i class="fas fa-arrow-right text-xs"></i>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-emerald-100">
                            <i class="fas fa-file-signature text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Contract</h3>
                            <p class="section-subtitle-text">Related contract</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-2">
                        <p class="font-semibold text-gray-900">{{ payment.contract?.contract_number }}</p>
                        <p class="text-sm text-gray-500">{{ payment.contract?.property?.name }}</p>
                        <Link :href="`/contracts/${payment.contract_id}`" class="inline-flex items-center gap-1 text-sm font-medium text-maroon-800 hover:text-maroon-600">
                            View Contract <i class="fas fa-arrow-right text-xs"></i>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Payment" subtitle="Are you sure you want to delete this payment record? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete payment <strong>{{ payment.reference_number || '#' + payment.id }}</strong>. All associated data will be permanently removed.</p>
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
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ payment: Object });

const showDeleteModal = ref(false);
const deleting = ref(false);

function destroy() {
    deleting.value = true;
    router.delete(`/payments/${props.payment.id}`, {
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

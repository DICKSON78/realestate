<template>
    <div class="space-y-6">
        <PageHeader title="Bank Reconciliation" subtitle="Upload bank statements and match against system transactions" icon="balance-scale">
            <template #actions>
                <button @click="openModal = true" class="btn-primary"><i class="fas fa-upload"></i> Upload Statement</button>
            </template>
        </PageHeader>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-university w-3.5 text-maroon-500"></i>Bank Account</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Month</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-list w-3.5 text-maroon-500"></i>Lines</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-check-double w-3.5 text-maroon-500"></i>Matched</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-user w-3.5 text-maroon-500"></i>Uploaded By</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="s in statements.data" :key="s.id">
                            <td class="py-4 px-5">
                                <div class="text-sm font-medium text-gray-900">{{ s.bank_account?.bank_name }}</div>
                                <div class="text-xs text-gray-400">{{ s.bank_account?.account_number }}</div>
                            </td>
                            <td class="re-td-muted">{{ s.statement_month }}</td>
                            <td class="re-td-muted">{{ s.total_lines }}</td>
                            <td class="re-td-muted">{{ s.matched_lines }}</td>
                            <td class="py-4 px-5">
                                <span class="badge capitalize" :class="reconStatusClass(s.status)">
                                    {{ s.status.replace('_', ' ') }}
                                </span>
                            </td>
                            <td class="re-td-muted">{{ s.uploader?.name || '—' }}</td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1">
                                    <Link :href="`/finance/reconciliation/${s.id}`" class="btn-icon-primary" title="View"><i class="fas fa-eye"></i></Link>
                                    <button @click="confirmDelete(s)" class="btn-icon-red" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!statements.data?.length">
                            <td colspan="7" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-balance-scale"></i></div>
                                    <h3>No Statements</h3>
                                    <p>Upload a CSV bank statement to start reconciling.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <AppModal :show="openModal" title="Upload Bank Statement" subtitle="CSV file from your bank. Columns: Date, Description, Reference, Debit, Credit, Balance" icon="upload" @close="openModal = false">
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="form-label">Bank Account *</label>
                    <select v-model="form.bank_account_id" class="form-input" required>
                        <option value="">Select bank account</option>
                        <option v-for="b in bankAccounts" :key="b.id" :value="b.id">{{ b.bank_name }} · {{ b.account_number }}</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Statement Month *</label>
                        <input v-model="form.statement_month" type="month" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Statement Date *</label>
                        <input v-model="form.statement_date" type="date" class="form-input" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Opening Balance</label>
                        <input v-model="form.opening_balance" type="number" step="0.01" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Closing Balance</label>
                        <input v-model="form.closing_balance" type="number" step="0.01" class="form-input">
                    </div>
                </div>
                <div>
                    <label class="form-label">CSV File *</label>
                    <input @change="onFile" type="file" accept=".csv,.txt" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-maroon-50 file:text-maroon-700 hover:file:bg-maroon-100" required>
                </div>
                <div>
                    <label class="form-label">Notes</label>
                    <input v-model="form.notes" type="text" class="form-input">
                </div>

                <p v-if="error" class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2">{{ error }}</p>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" @click="openModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-spinner fa-spin" v-if="processing"></i>
                        <i class="fas fa-upload" v-else></i> {{ processing ? 'Uploading...' : 'Upload & Import' }}
                    </button>
                </div>
            </form>
        </AppModal>

        <AppModal :show="showDeleteModal" title="Delete Statement" subtitle="Are you sure you want to delete this statement?" icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">This will remove the statement and all its lines for <strong>{{ deleting?.bank_account?.bank_name }}</strong> ({{ deleting?.statement_month }}).</p>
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

const props = defineProps({ statements: Object, bankAccounts: Array });

const openModal = ref(false);
const form = ref({ bank_account_id: '', statement_month: '', statement_date: '', opening_balance: '', closing_balance: '', notes: '', file: null });
const processing = ref(false);
const error = ref('');

function onFile(e) {
    form.value.file = e.target.files[0];
}

function submit() {
    if (!form.value.file) { error.value = 'Please select a CSV file.'; return; }
    error.value = '';
    processing.value = true;
    const fd = new FormData();
    Object.entries(form.value).forEach(([k, v]) => {
        if (v !== '' && v !== null) fd.append(k, v);
    });
    router.post('/finance/reconciliation', fd, {
        onError: (err) => { error.value = Object.values(err)[0]; },
        onFinish: () => {
            processing.value = false;
            openModal.value = false;
        },
    });
}

function reconStatusClass(status) {
    return {
        reconciled: 'bg-green-100 text-green-700',
        partially_reconciled: 'bg-yellow-100 text-yellow-700',
        pending: 'bg-blue-100 text-blue-700',
    }[status] || 'bg-gray-100 text-gray-700';
}

const showDeleteModal = ref(false);
const deleting = ref(null);
const deletingState = ref(false);

function confirmDelete(s) {
    deleting.value = s;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deleting.value) return;
    deletingState.value = true;
    router.delete(`/finance/reconciliation/${deleting.value.id}`, {
        onFinish: () => {
            deletingState.value = false;
            showDeleteModal.value = false;
            deleting.value = null;
        },
    });
}
</script>

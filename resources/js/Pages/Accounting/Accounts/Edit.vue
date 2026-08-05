<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/accounting/accounts" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Account</h1>
                </div>
                <p class="text-gray-600">Update account details</p>
            </div>
        </div>

        <div v-if="error" class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ error }}</div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="section-icon bg-maroon-100 mr-3">
                            <i class="fas fa-book text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Account Details</h3>
                            <p class="section-subtitle-text">Code, name, and classification</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Code <span class="req">*</span></label>
                            <input v-model="form.code" type="text" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Type <span class="req">*</span></label>
                            <select v-model="form.type" required class="form-input">
                                <option value="asset">Asset</option>
                                <option value="liability">Liability</option>
                                <option value="equity">Equity</option>
                                <option value="revenue">Revenue</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Name <span class="req">*</span></label>
                            <input v-model="form.name" type="text" required class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Category</label>
                            <input v-model="form.category" type="text" class="form-input">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Description</label>
                            <textarea v-model="form.description" class="form-input" rows="2"></textarea>
                        </div>
                        <div class="md:col-span-2 flex items-center gap-2">
                            <input v-model="form.is_active" type="checkbox" id="coa_active" class="rounded border-gray-300 focus:ring-maroon-500 h-4 w-4">
                            <label for="coa_active" class="text-sm text-gray-700 font-medium">Active</label>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/accounting/accounts`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="saving">
                        <i :class="saving ? 'fas fa-spinner fa-spin' : 'fas fa-save'"></i> {{ saving ? 'Saving...' : 'Update Account' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({ account: Object })

const form = reactive({
    code: props.account.code,
    name: props.account.name,
    type: props.account.type,
    category: props.account.category || '',
    description: props.account.description || '',
    is_active: props.account.is_active ?? true,
})
const saving = ref(false)
const error = ref('')

async function submit() {
    error.value = ''
    if (!form.code || !form.name) { error.value = 'Code and name are required'; return }
    saving.value = true
    try {
        const res = await fetch(`/accounting/accounts/${props.account.id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' },
            body: JSON.stringify(form),
        })
        const json = await res.json()
        if (!res.ok) { error.value = json.message || 'Failed to save'; return }
        router.visit('/accounting/accounts')
    } catch { error.value = 'Network error' }
    finally { saving.value = false }
}
</script>

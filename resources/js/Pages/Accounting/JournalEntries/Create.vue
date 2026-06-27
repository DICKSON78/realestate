<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/accounting/journal-entries" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">New Journal Entry</h1>
                </div>
                <p class="text-gray-600">Record a double-entry transaction</p>
            </div>
        </div>

        <div v-if="error" class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ error }}</div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-book text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Transaction Details</h3>
                            <p class="text-sm text-gray-600">Date and description of the entry</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Date <span class="text-red-500">*</span></label>
                            <input v-model="form.date" type="date" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Description <span class="text-red-500">*</span></label>
                        <input v-model="form.description" type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="Brief description of the transaction">
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-list text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Line Items</h3>
                            <p class="text-sm text-gray-600">Debits and credits for each account</p>
                        </div>
                        <button @click="addLine" class="ml-auto px-3 py-1.5 bg-maroon-100 text-maroon-800 rounded-lg text-sm font-medium hover:bg-maroon-200 transition-colors">
                            <i class="fas fa-plus mr-1"></i> Add Line
                        </button>
                    </div>

                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-800 text-white">
                                    <th class="text-left px-4 py-2.5 font-semibold">Account</th>
                                    <th class="text-right px-4 py-2.5 font-semibold">Debit</th>
                                    <th class="text-right px-4 py-2.5 font-semibold">Credit</th>
                                    <th class="w-10"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(line, li) in form.items" :key="li" class="border-t border-gray-100">
                                    <td class="px-4 py-2">
                                        <select v-model="line.account_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                            <option value="">-- Select Account --</option>
                                            <option v-for="a in accounts" :key="a.id" :value="a.id">{{ a.code }} - {{ a.name }}</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-2"><input v-model="line.debit" type="number" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm text-right"></td>
                                    <td class="px-4 py-2"><input v-model="line.credit" type="number" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm text-right"></td>
                                    <td class="px-4 py-2"><button @click="removeLine(li)" v-if="form.items.length > 2" class="text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-bold text-sm">
                                <tr>
                                    <td class="px-4 py-2.5 text-gray-900">Totals</td>
                                    <td class="px-4 py-2.5 text-right text-green-700">{{ formatMoney(totals.debit) }}</td>
                                    <td class="px-4 py-2.5 text-right text-blue-700">{{ formatMoney(totals.credit) }}</td>
                                    <td></td>
                                </tr>
                                <tr v-if="!balanced" class="bg-red-50">
                                    <td colspan="4" class="px-4 py-2 text-red-600 text-xs"><i class="fas fa-exclamation-triangle mr-1"></i> Out of balance by {{ formatMoney(Math.abs(totals.debit - totals.credit)) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                <Link href="/accounting/journal-entries" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                    <i class="fas fa-times"></i> Cancel
                </Link>
                <button @click="submit" :disabled="saving || !balanced" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg text-sm disabled:opacity-50">
                    <i :class="saving ? 'fas fa-spinner fa-spin' : 'fas fa-check'"></i> {{ saving ? 'Posting...' : 'Post Entry' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { formatMoney } from '../../../helpers.js'

const props = defineProps({ accounts: Array })

const today = () => new Date().toISOString().split('T')[0]
const form = reactive({ date: today(), description: '', items: [{ account_id: '', debit: 0, credit: 0 }, { account_id: '', debit: 0, credit: 0 }] })
const saving = ref(false)
const error = ref('')

const totals = computed(() => ({
    debit: form.items.reduce((s, i) => s + Number(i.debit || 0), 0),
    credit: form.items.reduce((s, i) => s + Number(i.credit || 0), 0),
}))
const balanced = computed(() => Math.abs(totals.value.debit - totals.value.credit) < 0.01)

function addLine() { form.items.push({ account_id: '', debit: 0, credit: 0 }) }
function removeLine(i) { if (form.items.length > 2) form.items.splice(i, 1) }

async function submit() {
    error.value = ''
    if (!form.description) { error.value = 'Description is required'; return }
    if (form.items.some(i => !i.account_id)) { error.value = 'All lines must have an account selected'; return }
    if (!balanced.value) { error.value = 'Total debits must equal total credits'; return }
    saving.value = true
    try {
        const res = await fetch('/accounting/journal-entries', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' },
            body: JSON.stringify(form),
        })
        const json = await res.json()
        if (!res.ok) { error.value = json.message || 'Failed to save'; return }
        router.visit('/accounting/journal-entries')
    } catch { error.value = 'Network error' }
    finally { saving.value = false }
}
</script>

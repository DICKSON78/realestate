<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/accounting/journal-entries" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Journal Entries
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 bg-white/20 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-book text-white text-4xl"></i>
                        </div>
                        <div class="text-white">
                            <h2 class="text-3xl font-bold font-mono">{{ entry.entry_number }}</h2>
                            <div class="flex items-center gap-4 mt-2">
                                <span class="text-white/70"><i class="fas fa-calendar mr-1"></i>{{ entry.date }}</span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="entry.status === 'posted' ? 'bg-green-500/30 text-white' : 'bg-yellow-500/30 text-white'">{{ entry.status }}</span>
                            </div>
                        </div>
                    </div>
                    <button @click="deleteEntry" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-align-left text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Description</h3>
                        </div>
                    </div>
                    <p class="text-gray-700 bg-gray-50 rounded-lg p-4">{{ entry.description }}</p>
                </div>

                <div>
                    <div class="flex items-center mb-4">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-list text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Line Items</h3>
                        </div>
                    </div>
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-800 text-white">
                                    <th class="text-left px-4 py-2.5 font-semibold">Account</th>
                                    <th class="text-right px-4 py-2.5 font-semibold">Debit</th>
                                    <th class="text-right px-4 py-2.5 font-semibold">Credit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="item in entry.items" :key="item.id">
                                    <td class="px-4 py-2.5 font-medium text-gray-900">{{ item.account?.code }} - {{ item.account?.name }}</td>
                                    <td class="px-4 py-2.5 text-right font-medium text-green-700">{{ item.debit > 0 ? formatMoney(item.debit) : '-' }}</td>
                                    <td class="px-4 py-2.5 text-right font-medium text-blue-700">{{ item.credit > 0 ? formatMoney(item.credit) : '-' }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-bold text-sm">
                                <tr>
                                    <td class="px-4 py-2.5 text-gray-900">Totals</td>
                                    <td class="px-4 py-2.5 text-right text-green-700">{{ formatMoney(totalDebit) }}</td>
                                    <td class="px-4 py-2.5 text-right text-blue-700">{{ formatMoney(totalCredit) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <p class="text-xs text-gray-400">Created by {{ entry.creator?.name }} · {{ new Date(entry.created_at).toLocaleString() }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { formatMoney } from '../../../helpers.js'

const props = defineProps({ entry: Object })

const totalDebit = computed(() => (props.entry.items || []).reduce((s, i) => s + Number(i.debit || 0), 0))
const totalCredit = computed(() => (props.entry.items || []).reduce((s, i) => s + Number(i.credit || 0), 0))

function deleteEntry() {
    if (!confirm('Delete this journal entry?')) return
    fetch(`/accounting/journal-entries/${props.entry.id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' },
    }).then(() => router.visit('/accounting/journal-entries'))
}
</script>

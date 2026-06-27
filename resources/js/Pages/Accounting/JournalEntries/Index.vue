<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Journal Entries</h1>
                <p class="text-gray-600 mt-1">Double-entry transaction records</p>
            </div>
            <Link href="/accounting/journal-entries/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New Entry
            </Link>
        </div>

        <div v-if="!entries.data.length" class="flex flex-col items-center py-16 text-gray-400">
            <i class="fas fa-book text-5xl mb-4"></i>
            <p class="text-lg font-medium text-gray-500">No journal entries yet</p>
            <p class="text-sm">Click "New Entry" to record a transaction</p>
        </div>

        <div v-else class="re-table-wrap">
            <table class="re-table">
                <thead>
                    <tr>
                        <th>Entry #</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Credit</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="e in entries.data" :key="e.id">
                        <td class="re-td-bold text-xs font-mono">{{ e.entry_number }}</td>
                        <td class="px-5 py-3.5 text-sm">{{ e.date }}</td>
                        <td class="px-5 py-3.5 text-gray-600 text-sm max-w-xs truncate">{{ e.description }}</td>
                        <td class="re-td-price">{{ formatMoney(sumItems(e.items, 'debit')) }}</td>
                        <td class="re-td-price">{{ formatMoney(sumItems(e.items, 'credit')) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="e.status === 'posted' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">{{ e.status }}</span>
                        </td>
                        <td class="text-right">
                            <Link :href="`/accounting/journal-entries/${e.id}`" class="action-btn">
                                <i class="fas fa-eye text-xs"></i>
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="entries.total > entries.per_page" class="flex items-center justify-between text-sm text-gray-500">
            <span>{{ entries.total }} entries total</span>
            <div class="flex gap-2">
                <Link v-if="entries.current_page > 1" :href="`/accounting/journal-entries?page=${entries.current_page - 1}`" class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200 text-gray-700 text-sm font-medium">Previous</Link>
                <Link v-if="entries.current_page < entries.last_page" :href="`/accounting/journal-entries?page=${entries.current_page + 1}`" class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200 text-gray-700 text-sm font-medium">Next</Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { formatMoney } from '../../../helpers.js'

defineProps({ entries: Object })

function sumItems(items, field) {
    return (items || []).reduce((s, i) => s + Number(i[field] || 0), 0)
}
</script>

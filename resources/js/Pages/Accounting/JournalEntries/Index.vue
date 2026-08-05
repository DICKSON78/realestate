<template>
    <div class="space-y-6">
        <PageHeader title="Journal Entries" subtitle="Double-entry transaction records" icon="pen">
            <template #actions>
                <Link href="/accounting/journal-entries/create" class="btn-primary">
                    <i class="fas fa-plus"></i> New Entry
                </Link>
            </template>
        </PageHeader>

        <div v-if="!entries.data.length" class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-book"></i></div>
            <h3>No Journal Entries</h3>
            <p>Click "New Entry" to record a transaction</p>
        </div>

        <div v-else class="re-table-wrap">
            <table class="re-table">
                <thead>
                    <tr>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-hashtag w-3.5 text-maroon-500"></i>Entry #</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Date</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-align-left w-3.5 text-maroon-500"></i>Description</span></th>
                        <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-arrow-up w-3.5 text-maroon-500"></i>Debit</span></th>
                        <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-arrow-down w-3.5 text-maroon-500"></i>Credit</span></th>
                        <th><span class="flex items-center gap-1.5"><i class="fas fa-circle w-3.5 text-maroon-500"></i>Status</span></th>
                        <th class="re-th-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="e in entries.data" :key="e.id">
                        <td class="re-td-bold text-xs font-mono">{{ e.entry_number }}</td>
                        <td class="py-4 px-5 text-sm">{{ e.date }}</td>
                        <td class="py-4 px-5 text-gray-600 text-sm max-w-xs truncate">{{ e.description }}</td>
                        <td class="re-td-price">{{ formatMoney(sumItems(e.items, 'debit')) }}</td>
                        <td class="re-td-price">{{ formatMoney(sumItems(e.items, 'credit')) }}</td>
                        <td class="py-4 px-5">
                            <span class="badge" :class="e.status === 'posted' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'">{{ e.status }}</span>
                        </td>
                        <td class="py-4 px-5">
                            <div class="flex items-center justify-end gap-1">
                                <Link :href="`/accounting/journal-entries/${e.id}`" class="btn-icon-primary"><i class="fas fa-eye text-sm"></i></Link>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="entries.total > entries.per_page" class="flex items-center justify-between text-sm text-gray-500">
            <span>{{ entries.total }} entries total</span>
            <div class="flex gap-2">
                <Link v-if="entries.current_page > 1" :href="`/accounting/journal-entries?page=${entries.current_page - 1}`" class="btn-secondary">Previous</Link>
                <Link v-if="entries.current_page < entries.last_page" :href="`/accounting/journal-entries?page=${entries.current_page + 1}`" class="btn-secondary">Next</Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { formatMoney } from '../../../helpers.js'
import PageHeader from '../../../Components/PageHeader.vue'

defineProps({ entries: Object })

function sumItems(items, field) {
    return (items || []).reduce((s, i) => s + Number(i[field] || 0), 0)
}
</script>

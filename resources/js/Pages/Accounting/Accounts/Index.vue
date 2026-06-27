<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Chart of Accounts</h1>
                <p class="text-gray-600 mt-1">Manage your account listing</p>
            </div>
            <Link href="/accounting/accounts/create" class="px-6 py-3 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm">
                <i class="fas fa-plus"></i> New Account
            </Link>
        </div>

        <div v-if="!accounts.length" class="flex flex-col items-center py-16 text-gray-400">
            <i class="fas fa-list text-5xl mb-4"></i>
            <p class="text-lg font-medium text-gray-500">No accounts yet</p>
            <p class="text-sm">Click "New Account" to create one</p>
        </div>

        <div v-else class="re-table-wrap">
            <table class="re-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in accounts" :key="a.id">
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-gray-900">{{ a.code }}</td>
                        <td class="re-td-bold">{{ a.name }}</td>
                        <td class="px-5 py-3.5"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="typeBadge(a.type)">{{ a.type }}</span></td>
                        <td class="re-td-muted">{{ a.category || '-' }}</td>
                        <td class="px-5 py-3.5"><span class="text-xs font-medium" :class="a.is_active ? 'text-green-600' : 'text-red-600'">{{ a.is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-right">
                            <Link :href="`/accounting/accounts/${a.id}/edit`" class="action-btn">
                                <i class="fas fa-pen text-xs"></i>
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({ accounts: Array })

const typeBadge = (t) => ({ asset: 'bg-blue-100 text-blue-700', liability: 'bg-orange-100 text-orange-700', equity: 'bg-green-100 text-green-700', revenue: 'bg-purple-100 text-purple-700', expense: 'bg-red-100 text-red-700' }[t] || 'bg-gray-100 text-gray-700')
</script>

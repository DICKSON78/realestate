<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/clients" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Clients
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-24 w-24 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-user text-white text-5xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <h2 class="text-3xl font-bold">{{ client.first_name }} {{ client.last_name }}</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-white/70"><i class="fas fa-phone mr-1"></i>{{ client.phone }}</span>
                            <span v-if="client.email" class="text-white/70"><i class="fas fa-envelope mr-1"></i>{{ client.email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-address-card text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Client Info</h3>
                            <p class="text-sm text-gray-600">Contact and location</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Phone</span>
                            <span class="text-sm font-medium text-gray-900">{{ client.phone }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Email</span>
                            <span class="text-sm font-medium text-gray-900">{{ client.email || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">Region</span>
                            <span class="text-sm font-medium text-gray-900">{{ client.region || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">City</span>
                            <span class="text-sm font-medium text-gray-900">{{ client.city || '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm text-gray-700">National ID</span>
                            <span class="text-sm font-medium text-gray-900">{{ client.national_id || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

<div class="lg:col-span-2">
                        <div class="re-table-wrap">
                            <div class="flex items-center p-6 border-b border-gray-200">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-contract text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Contracts</h3>
                            <p class="text-sm text-gray-600">All contracts for this client</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ client.contracts?.length || 0 }} contracts</span>
                    </div>
                    <div class="overflow-x-auto">
<table class="re-table">
                    <thead>
                        <tr>
                            <th>Contract #</th>
                            <th>Property</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="c in client.contracts" :key="c.id">
                                    <td class="re-td-bold">{{ c.contract_number }}</td>
                                    <td class="re-td-muted">{{ c.property?.name || '-' }}</td>
                                    <td class="re-td-price">{{ formatMoney(c.total_amount) }}</td>
                                    <td class="py-4 px-6"><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(c.status)">{{ c.status }}</span></td>
                                    <td class="py-4 px-6 text-right">
                                        <Link :href="`/contracts/${c.id}`" class="action-btn">
                                            <i class="fas fa-eye text-xs"></i>
                                        </Link>
                                    </td>
                                </tr>
                        <tr v-if="!client.contracts?.length">
                            <td colspan="5" class="re-table-empty">
                                <i class="fas fa-file-contract"></i>
                                <h3>No Contracts</h3>
                                <p>This client has no contracts yet.</p>
                            </td>
                        </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';

defineProps({ client: Object });
</script>

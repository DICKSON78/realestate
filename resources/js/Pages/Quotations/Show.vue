<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/quotations" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ quotation.quotation_number }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ quotation.client?.first_name }} {{ quotation.client?.last_name }}</span>
                        <span v-if="quotation.property">{{ quotation.property.name }}</span>
                        <span v-if="quotation.valid_until">Valid until {{ quotation.valid_until }}</span>
                        <span class="badge" :class="statusClass(quotation.status)">{{ quotation.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/quotations/${quotation.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-money-bill-wave text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Items</h3>
                            <p class="section-subtitle-text">Quotation line items</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-list w-3.5 text-maroon-500"></i>Description</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-sort-numeric-down w-3.5 text-maroon-500"></i>Qty</span></th>
                                    <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Unit Price</span></th>
                                    <th class="re-th-right"><span class="flex items-center justify-end gap-1.5"><i class="fas fa-money-bill w-3.5 text-maroon-500"></i>Total</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="(item, i) in items" :key="i">
                                    <td>{{ item.description }}</td>
                                    <td class="re-td-muted">{{ item.qty }}</td>
                                    <td class="re-td-muted">TZS {{ Number(item.unit_price).toLocaleString() }}</td>
                                    <td class="re-td-price">TZS {{ Number(item.qty * item.unit_price).toLocaleString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-5 border-t border-gray-100">
                        <div class="max-w-xs ml-auto space-y-2">
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Subtotal</span><span class="font-medium">TZS {{ Number(quotation.total_amount).toLocaleString() }}</span></div>
                            <div v-if="quotation.discount > 0" class="flex justify-between text-sm"><span class="text-gray-600">Discount</span><span class="font-medium text-green-600">-TZS {{ Number(quotation.discount).toLocaleString() }}</span></div>
                            <div v-if="quotation.tax > 0" class="flex justify-between text-sm"><span class="text-gray-600">Tax</span><span class="font-medium">TZS {{ Number(quotation.tax).toLocaleString() }}</span></div>
                            <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2"><span>Grand Total</span><span class="text-maroon-800">TZS {{ Number(quotation.grand_total).toLocaleString() }}</span></div>
                        </div>
                    </div>
                </div>

                <div v-if="quotation.terms" class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-scroll text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Terms & Conditions</h3>
                            <p class="section-subtitle-text">Payment terms and conditions</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ quotation.terms }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client</h3>
                            <p class="section-subtitle-text">Client contact details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-user"></i></div>
                            <div>
                                <p class="info-label">Name</p>
                                <p class="info-value">{{ quotation.client?.first_name }} {{ quotation.client?.last_name }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <p class="info-label">Phone</p>
                                <p class="info-value">{{ quotation.client?.phone || '-' }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <p class="info-label">Email</p>
                                <p class="info-value">{{ quotation.client?.email || '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-emerald-100">
                            <i class="fas fa-home text-emerald-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Property</h3>
                            <p class="section-subtitle-text">Property details</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Name</span>
                            <span class="v">{{ quotation.property?.name || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Price</span>
                            <span class="v">{{ quotation.property?.price ? 'TZS ' + Number(quotation.property.price).toLocaleString() : '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Location</span>
                            <span class="v">{{ quotation.property?.region || '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-cog text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Actions</h3>
                            <p class="section-subtitle-text">Quotation actions</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <button v-if="quotation.status === 'draft'" @click="sendQuotation" class="btn-primary w-full justify-center">
                            <i class="fas fa-paper-plane"></i> Send to Client
                        </button>
                        <button v-if="quotation.status === 'sent'" @click="acceptQuotation" class="btn-primary w-full justify-center">
                            <i class="fas fa-check"></i> Mark Accepted
                        </button>
                        <button v-if="quotation.status === 'sent'" @click="rejectQuotation" class="btn-danger-outline w-full justify-center">
                            <i class="fas fa-times"></i> Mark Rejected
                        </button>
                        <button @click="downloadPdf" class="btn-secondary w-full justify-center">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <Link v-if="quotation.status === 'accepted'" href="/reservations/create" class="btn-primary w-full justify-center">
                            <i class="fas fa-check-double"></i> Create Reservation
                        </Link>
                        <Link :href="`/quotations/${quotation.id}/edit`" class="btn-secondary w-full justify-center">
                            <i class="fas fa-edit"></i> Edit Quotation
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { statusClass } from '../../helpers.js';

const props = defineProps({ quotation: Object });

const items = computed(() => props.quotation.items || []);

function sendQuotation() { router.post(`/quotations/${props.quotation.id}/send`); }
function acceptQuotation() { if (confirm('Accept this quotation?')) router.post(`/quotations/${props.quotation.id}/accept`); }
function rejectQuotation() { const reason = prompt('Rejection reason:'); if (reason !== null) router.post(`/quotations/${props.quotation.id}/reject`, { reason }); }
function downloadPdf() { window.open(`/quotations/${props.quotation.id}/pdf`, '_blank'); }
</script>

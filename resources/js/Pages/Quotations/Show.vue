<template>
    <div class="space-y-6">
        <div class="mb-6">
            <Link href="/quotations" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-maroon-800 transition-colors font-medium">
                <i class="fas fa-arrow-left"></i> Back to Quotations
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-maroon-800 to-maroon-900 p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="h-20 w-20 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-file-invoice text-white text-4xl"></i>
                    </div>
                    <div class="flex-1 text-white">
                        <div class="flex items-center gap-3">
                            <h2 class="text-3xl font-bold">{{ quotation.quotation_number }}</h2>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="statusClass">{{ quotation.status }}</span>
                        </div>
                        <div class="flex items-center gap-4 mt-2 text-white/70">
                            <span><i class="fas fa-user mr-1"></i>{{ quotation.client?.first_name }} {{ quotation.client?.last_name }}</span>
                            <span><i class="fas fa-home mr-1"></i>{{ quotation.property?.name || 'N/A' }}</span>
                            <span><i class="fas fa-calendar mr-1"></i>Valid until {{ quotation.valid_until }}</span>
                        </div>
                    </div>
                    <div class="text-right text-white">
                        <p class="text-sm text-white/60">Grand Total</p>
                        <p class="text-3xl font-black">TZS {{ Number(quotation.grand_total).toLocaleString() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="re-table-wrap">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Items</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr><th>Description</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="(item, i) in items" :key="i">
                                    <td>{{ item.description }}</td>
                                    <td class="re-td-muted">{{ item.qty }}</td>
                                    <td class="re-td-muted">TZS {{ Number(item.unit_price).toLocaleString() }}</td>
                                    <td>TZS {{ Number(item.qty * item.unit_price).toLocaleString() }}</td>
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

                <div v-if="quotation.terms" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Terms & Conditions</h3>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ quotation.terms }}</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-4"><div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-user text-maroon-800"></i></div><div><h3 class="text-lg font-bold text-gray-900">Client</h3></div></div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Name</span><span class="text-sm font-medium text-gray-900">{{ quotation.client?.first_name }} {{ quotation.client?.last_name }}</span></div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Phone</span><span class="text-sm font-medium text-gray-900">{{ quotation.client?.phone || '-' }}</span></div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Email</span><span class="text-sm font-medium text-gray-900">{{ quotation.client?.email || '-' }}</span></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center mb-4"><div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-home text-maroon-800"></i></div><div><h3 class="text-lg font-bold text-gray-900">Property</h3></div></div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Name</span><span class="text-sm font-medium text-gray-900">{{ quotation.property?.name || '-' }}</span></div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Price</span><span class="text-sm font-medium text-gray-900">{{ quotation.property?.price ? 'TZS ' + Number(quotation.property.price).toLocaleString() : '-' }}</span></div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"><span class="text-sm text-gray-700">Location</span><span class="text-sm font-medium text-gray-900">{{ quotation.property?.region || '-' }}</span></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Actions</h3>
                    <div class="space-y-3">
                        <button v-if="quotation.status === 'draft'" @click="sendQuotation" class="w-full py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-paper-plane"></i> Send to Client
                        </button>
                        <button v-if="quotation.status === 'sent'" @click="acceptQuotation" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-check"></i> Mark Accepted
                        </button>
                        <button v-if="quotation.status === 'sent'" @click="rejectQuotation" class="w-full py-2.5 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Mark Rejected
                        </button>
                        <button @click="downloadPdf" class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <Link v-if="quotation.status === 'accepted'" href="/reservations/create" class="w-full py-2.5 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-check-double"></i> Create Reservation
                        </Link>
                        <Link :href="`/quotations/${quotation.id}/edit`" class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition-all text-sm flex items-center justify-center gap-2">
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

const props = defineProps({ quotation: Object });

const items = computed(() => props.quotation.items || []);

const statusClass = computed(() => {
    const map = { draft: 'bg-white/20 text-white', sent: 'bg-yellow-500 text-white', accepted: 'bg-green-500 text-white', rejected: 'bg-red-500 text-white', expired: 'bg-gray-500 text-white' };
    return map[props.quotation.status] || 'bg-white/20 text-white';
});

function sendQuotation() { router.post(`/quotations/${props.quotation.id}/send`); }
function acceptQuotation() { if (confirm('Accept this quotation?')) router.post(`/quotations/${props.quotation.id}/accept`); }
function rejectQuotation() { const reason = prompt('Rejection reason:'); if (reason !== null) router.post(`/quotations/${props.quotation.id}/reject`, { reason }); }
function downloadPdf() { window.open(`/quotations/${props.quotation.id}/pdf`, '_blank'); }
</script>

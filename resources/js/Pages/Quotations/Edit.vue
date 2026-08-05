<template>
    <div class="space-y-6 max-w-4xl mx-auto">
        <PageHeader title="Edit Quotation" subtitle="Update quotation details and line items" icon="file-invoice-dollar" :back="`/quotations/${quotation.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-file-invoice text-maroon-800"></i></div>
                        <div><h3 class="text-lg font-bold text-gray-900">Quotation Details</h3><p class="text-sm text-gray-600">Client, property and pricing</p></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Client <span class="text-red-500">*</span></label>
                            <select v-model="form.client_id" required class="form-input">
                                <option value="">Select client...</option>
                                <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }} ({{ c.phone }})</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Property <span class="text-red-500">*</span></label>
                            <select v-model="form.property_id" required class="form-input" @change="setPropertyPrice">
                                <option value="">Select property...</option>
                                <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.name }} - TZS {{ Number(p.price).toLocaleString() }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Valid Until <span class="text-red-500">*</span></label>
                            <input v-model="form.valid_until" type="date" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Discount (%)</label>
                            <input v-model.number="form.discount" type="number" min="0" step="0.01" class="form-input" @input="recalculate">
                        </div>
                        <div>
                            <label class="form-label">Tax (%)</label>
                            <input v-model.number="form.tax" type="number" min="0" step="0.01" class="form-input" @input="recalculate">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Terms & Conditions</label>
                            <textarea v-model="form.terms" rows="3" class="form-input" placeholder="Payment terms, delivery terms, etc."></textarea>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-list-ul text-maroon-800"></i></div>
                            <div><h3 class="text-lg font-bold text-gray-900">Line Items</h3><p class="text-sm text-gray-600">Add property fees and other charges</p></div>
                        </div>
                        <button type="button" @click="addItem" class="btn-secondary"><i class="fas fa-plus mr-1"></i> Add Item</button>
                    </div>
                    <div v-for="(item, i) in form.items" :key="i" class="grid grid-cols-12 gap-3 mb-3 p-4 bg-gray-50 rounded-lg">
                        <div class="col-span-6">
                            <label class="text-xs font-semibold text-gray-600 mb-1 block">Description</label>
                            <input v-model="item.description" class="form-input text-sm" placeholder="Item description">
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs font-semibold text-gray-600 mb-1 block">Qty</label>
                            <input v-model.number="item.qty" type="number" min="1" class="form-input text-sm" @input="recalculate">
                        </div>
                        <div class="col-span-3">
                            <label class="text-xs font-semibold text-gray-600 mb-1 block">Unit Price</label>
                            <input v-model.number="item.unit_price" type="number" min="0" step="0.01" class="form-input text-sm" @input="recalculate">
                        </div>
                        <div class="col-span-1 flex items-end justify-center pb-1">
                            <button type="button" @click="removeItem(i)" class="text-red-500 hover:text-red-700 p-1"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3"><i class="fas fa-calculator text-maroon-800"></i></div>
                        <div><h3 class="text-lg font-bold text-gray-900">Summary</h3><p class="text-sm text-gray-600">Pricing summary</p></div>
                    </div>
                    <div class="max-w-xs ml-auto space-y-2">
                        <div class="flex justify-between text-sm"><span class="text-gray-600">Subtotal</span><span class="font-medium">TZS {{ form.total_amount.toLocaleString() }}</span></div>
                        <div v-if="form.discount > 0" class="flex justify-between text-sm"><span class="text-gray-600">Discount ({{ form.discount }}%)</span><span class="font-medium text-green-600">-TZS {{ discountAmount.toLocaleString() }}</span></div>
                        <div v-if="form.tax > 0" class="flex justify-between text-sm"><span class="text-gray-600">Tax ({{ form.tax }}%)</span><span class="font-medium">TZS {{ taxAmount.toLocaleString() }}</span></div>
                        <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2"><span>Grand Total</span><span class="text-maroon-800">TZS {{ form.grand_total.toLocaleString() }}</span></div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/quotations/${quotation.id}`" class="btn-secondary"><i class="fas fa-times"></i> Cancel</Link>
                    <button type="submit" class="btn-primary" :disabled="form.processing">
                        <i class="fas fa-save"></i> Update Quotation
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ quotation: Object, clients: Array, properties: Array });

const form = useForm({
    client_id: props.quotation.client_id, property_id: props.quotation.property_id,
    valid_until: props.quotation.valid_until, discount: Number(props.quotation.discount),
    tax: Number(props.quotation.tax), terms: props.quotation.terms || '',
    items: props.quotation.items?.map(i => ({ ...i })) || [{ description: '', qty: 1, unit_price: 0 }],
    total_amount: Number(props.quotation.total_amount), grand_total: Number(props.quotation.grand_total),
});

const discountAmount = computed(() => form.total_amount * (form.discount / 100));
const taxAmount = computed(() => (form.total_amount - discountAmount.value) * (form.tax / 100));

function recalculate() {
    form.total_amount = form.items.reduce((sum, item) => sum + (Number(item.qty) || 0) * (Number(item.unit_price) || 0), 0);
    const afterDiscount = form.total_amount - discountAmount.value;
    form.grand_total = afterDiscount + taxAmount.value;
}

function addItem() { form.items.push({ description: '', qty: 1, unit_price: 0 }); }
function removeItem(i) { if (form.items.length > 1) form.items.splice(i, 1); recalculate(); }

function setPropertyPrice() {
    const p = props.properties.find(x => x.id == form.property_id);
    if (p && form.items.length === 1 && form.items[0].description === 'Property Price') {
        form.items[0].unit_price = Number(p.price);
        recalculate();
    }
}

function submit() {
    recalculate();
    form.put(`/quotations/${props.quotation.id}`, { preserveScroll: true });
}
</script>

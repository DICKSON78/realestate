<template>
    <div class="space-y-6">
        <PageHeader :title="`Edit Contract ${contract.contract_number}`" subtitle="Update agreement — one contract can cover multiple plots" icon="file-signature" :back="`/contracts/${contract.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-signature text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Parties & Plots</h3>
                            <p class="text-sm text-gray-600">Select client and the plots under this contract</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Client <span class="text-red-500">*</span>
                        </label>
                        <select v-model="form.client_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                            <option value="">Select client...</option>
                            <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }} ({{ c.phone }})</option>
                        </select>
                    </div>

                    <label class="block text-sm font-semibold text-gray-900 mb-2">
                        Select Plots <span class="text-red-500">*</span>
                    </label>

                    <div class="mb-4 p-4 rounded-lg border border-maroon-200 bg-maroon-50" v-if="selectedProperties.length">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-maroon-900">{{ selectedProperties.length }} plot(s) selected</span>
                            <span class="text-sm font-black text-maroon-800">{{ formatNumber(selectedTotal) }} TZS</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="p in selectedProperties" :key="p.id" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white rounded-full border border-maroon-200 text-xs font-semibold text-maroon-900">
                                {{ p.plot_number || p.name }}
                                <button type="button" @click="togglePlot(p.id)" class="text-maroon-400 hover:text-red-600 ml-0.5"><i class="fas fa-times"></i></button>
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                        <div v-for="group in groupedProperties" :key="group.name" class="border border-gray-200 rounded-lg overflow-hidden">
                            <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                                <span class="text-sm font-bold text-gray-800">
                                    <i class="fas fa-folder text-maroon-700 mr-2"></i>{{ group.name }}
                                </span>
                                <span class="text-xs text-gray-500">{{ group.properties.length }} plots</span>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <label v-for="p in group.properties" :key="p.id" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer transition-colors">
                                    <input type="checkbox" :checked="form.property_ids.includes(p.id)" @change="togglePlot(p.id)" class="w-5 h-5 rounded border-gray-300 text-maroon-700 focus:ring-maroon-500">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-900">Plot {{ p.plot_number || p.name }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ p.size ? p.size.toLocaleString() : '—' }} sqm
                                            <span v-if="p.price_per_sqm" class="ml-2">{{ formatNumber(p.price_per_sqm) }}/sqm</span>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-gray-900">{{ formatNumber(p.price) }}</p>
                                        <p v-if="p.is_gift" class="text-xs font-semibold text-green-600">Zawadi</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-balance-scale text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Terms</h3>
                            <p class="text-sm text-gray-600">Contract type, amount and dates</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Contract Type</label>
                            <select v-model="form.type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="sale">Sale</option>
                                <option value="rent">Rent</option>
                                <option value="lease">Lease</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Total Amount (TZS) <span class="text-red-500">*</span>
                            </label>
                            <input v-model.number="form.total_amount" type="number" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Deposit Amount (TZS) <span class="text-red-500">*</span>
                            </label>
                            <input v-model.number="form.deposit_amount" type="number" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Start Date <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.start_date" type="date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/contracts/${contract.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Contract' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatNumber } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ contract: Object, clients: Array, properties: Array });

const currentPlotIds = (props.contract.plot_list || []).map(p => p.id);
if (!currentPlotIds.length && props.contract.property_id) currentPlotIds.push(props.contract.property_id);

const form = ref({
    client_id: props.contract.client_id,
    property_id: props.contract.property_id,
    property_ids: currentPlotIds,
    type: props.contract.type || 'sale',
    total_amount: props.contract.total_amount,
    deposit_amount: props.contract.deposit_amount,
    start_date: props.contract.start_date ? props.contract.start_date.substring(0, 10) : '',
});
const processing = ref(false);

const groupedProperties = computed(() => {
    const groups = [];
    const map = new Map();
    for (const p of props.properties) {
        const key = p.project?.name || 'No Project';
        if (!map.has(key)) {
            map.set(key, { name: key, properties: [] });
            groups.push(map.get(key));
        }
        map.get(key).properties.push(p);
    }
    return groups;
});

const selectedProperties = computed(() => props.properties.filter(p => form.value.property_ids.includes(p.id)));

const selectedTotal = computed(() => selectedProperties.value.reduce((sum, p) => sum + (p.is_gift ? 0 : Number(p.price || 0)), 0));

function togglePlot(id) {
    const i = form.value.property_ids.indexOf(id);
    if (i > -1) {
        form.value.property_ids.splice(i, 1);
    } else {
        form.value.property_ids.push(id);
    }
}

function submit() {
    if (!form.value.property_ids.length) {
        alert('Select at least one plot');
        return;
    }
    processing.value = true;
    const payload = { ...form.value, property_id: form.value.property_ids[0] };
    router.put(`/contracts/${props.contract.id}`, payload, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

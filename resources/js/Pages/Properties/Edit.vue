<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link :href="`/properties/${property.id}`" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Property</h1>
                </div>
                <p class="text-gray-600">Update property listing details</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tag text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Basic Information</h3>
                            <p class="text-sm text-gray-600">Property name, category and type</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Property Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Hilltop Villa">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="land">Land / Plot</option>
                                <option value="house">House</option>
                                <option value="apartment">Apartment</option>
                                <option value="commercial">Commercial</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Property Type</label>
                            <select v-model="form.property_type_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select type...</option>
                                <option v-for="t in propertyTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Location</h3>
                            <p class="text-sm text-gray-600">Region, district and ward details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Region <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.region" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Dar es Salaam">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                District <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.district" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Kinondoni">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Ward</label>
                            <input v-model="form.ward" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Mikocheni">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Plot Number</label>
                            <input v-model="form.plot_number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. PLT-123">
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-ruler-combined text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Specifications</h3>
                            <p class="text-sm text-gray-600">Size, price and project details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Price (TZS) <span class="text-red-500">*</span>
                            </label>
                            <input v-model.number="form.price" type="number" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Price per Sqm (TZS)</label>
                            <input v-model.number="form.price_per_sqm" type="number" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                            <p v-if="autoPrice && !form.is_gift" class="text-xs text-gray-500 mt-1">Auto: {{ autoPrice.toLocaleString() }} ({{ (form.size || 0).toLocaleString() }} sqm × {{ (form.price_per_sqm || 0).toLocaleString() }})</p>
                        </div>
                        <div>
                            <label class="flex items-center gap-3 mt-2 p-3 border border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition-colors">
                                <input type="checkbox" v-model="form.is_gift" class="w-5 h-5 rounded border-gray-300 text-green-600 focus:ring-green-500">
                                <span class="text-sm font-semibold text-gray-900">Zawadi (Gift Plot)</span>
                            </label>
                            <p class="text-xs text-gray-500 mt-1">Gift plots have no price</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Project</label>
                            <select v-model="form.project_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">No project</option>
                                <option v-for="proj in projects" :key="proj.id" :value="proj.id">{{ proj.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Area (SQM)</label>
                            <input v-model.number="form.size" type="number" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Size Unit</label>
                            <select v-model="form.size_unit" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="sq_m">Square Meters</option>
                                <option value="acres">Acres</option>
                                <option value="hectares">Hectares</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Bedrooms</label>
                            <input v-model.number="form.bedrooms" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Bathrooms</label>
                            <input v-model.number="form.bathrooms" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="0">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                            <textarea v-model="form.description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="Describe the property..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/properties/${property.id}`" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg text-sm" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Property' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ property: Object, propertyTypes: Array, projects: Array });

const form = ref({
    name: props.property.name,
    category: props.property.category,
    property_type_id: props.property.property_type_id || '',
    price: props.property.price,
    price_per_sqm: props.property.price_per_sqm,
    is_gift: props.property.is_gift,
    project_id: props.property.project_id || '',
    region: props.property.region,
    district: props.property.district,
    ward: props.property.ward || '',
    plot_number: props.property.plot_number || '',
    size: props.property.size,
    size_unit: props.property.size_unit || 'sq_m',
    bedrooms: props.property.bedrooms,
    bathrooms: props.property.bathrooms,
    description: props.property.description || '',
});
const processing = ref(false);

const autoPrice = computed(() => {
    if (!form.value.price_per_sqm || !form.value.size) return null;
    return Math.round(Number(form.value.price_per_sqm) * Number(form.value.size));
});

watch(() => [form.value.price_per_sqm, form.value.size], () => {
    if (!form.value.is_gift && autoPrice.value) form.value.price = autoPrice.value;
});

watch(() => form.value.is_gift, (gift) => {
    if (gift) form.value.price = 0;
});

function submit() {
    if (form.value.is_gift) form.value.price = 0;
    processing.value = true;
    router.put(`/properties/${props.property.id}`, form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

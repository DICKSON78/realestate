<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/branch/properties" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Property</h1>
                </div>
                <p class="text-gray-600">Update property or plot details</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Basic Information</h3>
                            <p class="text-sm text-gray-600">Property name, type, and classification</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Modern 3-Bedroom Bungalow">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Plot Number</label>
                            <input v-model="form.plot_number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. PLT-001">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Project <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.project_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select project...</option>
                                <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Property Type</label>
                            <select v-model="form.property_type_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select type...</option>
                                <option v-for="t in propertyTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="land">Land</option>
                                <option value="house">House</option>
                                <option value="apartment">Apartment</option>
                                <option value="commercial">Commercial</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.status" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="available">Available</option>
                                <option value="reserved">Reserved</option>
                                <option value="sold">Sold</option>
                                <option value="blocked">Blocked</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tag text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Pricing & Specifications</h3>
                            <p class="text-sm text-gray-600">Price, dimensions, and property details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Price (TSh) <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.price" type="number" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. 150000000">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Size</label>
                            <input v-model="form.size" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. 500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Size Unit</label>
                            <select v-model="form.size_unit" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select...</option>
                                <option value="sqm">Square Meters</option>
                                <option value="acres">Acres</option>
                                <option value="plots">Plots</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Bedrooms</label>
                            <input v-model="form.bedrooms" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. 3">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Bathrooms</label>
                            <input v-model="form.bathrooms" type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. 2">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="Property description..."></textarea>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Location</h3>
                            <p class="text-sm text-gray-600">Address and geographic coordinates</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Region <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.region" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Dar es Salaam">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">District</label>
                            <input v-model="form.district" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Kinondoni">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Ward</label>
                            <input v-model="form.ward" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Mwananyamala">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Latitude</label>
                            <input v-model="form.latitude" type="number" step="any" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. -6.7924">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Longitude</label>
                            <input v-model="form.longitude" type="number" step="any" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. 39.2083">
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Owner Information</h3>
                            <p class="text-sm text-gray-600">Property ownership details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Owner Name</label>
                            <input v-model="form.owner_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="Owner full name">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Owner Phone</label>
                            <input v-model="form.owner_phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="+255 XXX XXX XXX">
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link href="/branch/properties" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg text-sm">
                        <i class="fas fa-save"></i> Update Property
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    property: Object,
    projects: Array,
    propertyTypes: Array,
});

const form = ref({
    project_id: '',
    property_type_id: '',
    name: '',
    description: '',
    category: '',
    status: 'available',
    price: '',
    size: '',
    size_unit: '',
    bedrooms: '',
    bathrooms: '',
    region: '',
    district: '',
    ward: '',
    plot_number: '',
    features: '',
    owner_name: '',
    owner_phone: '',
    ownership_status: '',
    latitude: '',
    longitude: '',
});

onMounted(() => {
    if (props.property) {
        const p = props.property;
        form.value = {
            project_id: p.project_id || '',
            property_type_id: p.property_type_id || '',
            name: p.name || '',
            description: p.description || '',
            category: p.category || '',
            status: p.status || 'available',
            price: p.price || '',
            size: p.size || '',
            size_unit: p.size_unit || '',
            bedrooms: p.bedrooms || '',
            bathrooms: p.bathrooms || '',
            region: p.region || '',
            district: p.district || '',
            ward: p.ward || '',
            plot_number: p.plot_number || '',
            features: p.features ? JSON.stringify(p.features) : '',
            owner_name: p.owner_name || '',
            owner_phone: p.owner_phone || '',
            ownership_status: p.ownership_status || '',
            latitude: p.latitude || '',
            longitude: p.longitude || '',
        };
    }
});

function submit() {
    router.put('/branch/properties/' + props.property.id, form.value, { preserveScroll: true });
}
</script>

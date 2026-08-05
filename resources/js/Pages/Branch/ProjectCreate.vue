<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/branch/projects" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">New Project</h1>
                </div>
                <p class="text-gray-600">Create a new real estate development project</p>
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
                            <p class="text-sm text-gray-600">Project name and description</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Project Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Green Acres Estate">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                            <textarea v-model="form.description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="Describe the project..."></textarea>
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
                            <p class="text-sm text-gray-600">Region and district where the project is located</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Region <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.region" required @change="onRegionChange" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select region...</option>
                                <option v-for="r in regions" :key="r.id" :value="r.name">{{ r.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                District <span class="text-red-500">*</span>
                            </label>
                            <select v-model="form.district" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="">Select district...</option>
                                <option v-for="d in filteredDistricts" :key="d.id" :value="d.name">{{ d.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Ward</label>
                            <input v-model="form.ward" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Mwananyamala">
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-cog text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Settings</h3>
                            <p class="text-sm text-gray-600">Project status and visibility</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Status</label>
                            <select v-model="form.status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="on_hold">On Hold</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="flex items-end pb-3">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" v-model="form.is_featured" class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500">
                                <span class="text-sm font-medium text-gray-700">Featured project</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link href="/branch/projects" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg text-sm" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Project' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    regions: Array,
});

const processing = ref(false);

const form = ref({
    name: '',
    description: '',
    region: '',
    district: '',
    ward: '',
    status: 'active',
    is_featured: false,
});

const filteredDistricts = computed(() => {
    const region = props.regions?.find(r => r.name === form.value.region);
    return region?.districts || [];
});

function onRegionChange() {
    form.value.district = '';
}

function submit() {
    processing.value = true;
    router.post('/branch/projects', form.value, {
        preserveScroll: true,
        onFinish: () => { processing.value = false; },
    });
}
</script>

<template>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center gap-3">
            <a href="/branch/projects" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg text-sm font-medium transition-all">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit Project</h1>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Project Name <span class="text-red-500">*</span></label>
                    <input v-model="form.name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                    <textarea v-model="form.description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Region <span class="text-red-500">*</span></label>
                        <input v-model="form.region" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">District <span class="text-red-500">*</span></label>
                        <input v-model="form.district" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Ward</label>
                    <input v-model="form.ward" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Status</label>
                        <select v-model="form.status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="on_hold">On Hold</option>
                        </select>
                    </div>
                    <div class="flex items-end pb-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" v-model="form.is_featured" class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500">
                            <span class="text-sm font-medium text-gray-700">Featured</span>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="/branch/projects" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({ project: Object });

const form = ref({
    name: '',
    description: '',
    region: '',
    district: '',
    ward: '',
    status: 'active',
    is_featured: false,
});

onMounted(() => {
    if (props.project) {
        form.value = {
            name: props.project.name || '',
            description: props.project.description || '',
            region: props.project.region || '',
            district: props.project.district || '',
            ward: props.project.ward || '',
            status: props.project.status || 'active',
            is_featured: props.project.is_featured || false,
        };
    }
});

function submit() {
    router.put('/branch/projects/' + props.project.id, form.value, { preserveScroll: true });
}
</script>

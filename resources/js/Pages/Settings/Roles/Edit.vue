<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/settings/roles" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900 capitalize">{{ role.name }}</h1>
                </div>
                <p class="text-gray-600">Manage permissions for this role</p>
            </div>
        </div>

        <form @submit.prevent="submit">
            <div class="space-y-6">
                <div v-for="(perms, group) in grouped" :key="group" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 capitalize">{{ group }}</h3>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <span class="text-sm text-gray-600 font-medium">Select All</span>
                            <input type="checkbox" :checked="allSelected(perms)" @change="toggleAll(group, $event.target.checked)" class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500">
                        </label>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <label v-for="perm in perms" :key="perm" class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" :value="perm" v-model="selectedPermissions" class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500">
                            <span class="text-sm text-gray-700 group-hover:text-gray-900 font-medium">{{ formatLabel(perm) }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <div v-if="!Object.keys(grouped).length" class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
                <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Permissions</h3>
                <p class="text-gray-500">This role has no permissions assigned.</p>
            </div>

            <div class="flex justify-end gap-3 pt-6">
                <Link href="/settings/roles" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                    <i class="fas fa-times"></i> Cancel
                </Link>
                <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm" :disabled="processing">
                    <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Permissions' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ role: Object });

const selectedPermissions = ref([...(props.role?.permissions || [])]);
const processing = ref(false);

const grouped = computed(() => {
    const perms = props.role?.permissions || [];
    const groups = {};
    perms.forEach(p => {
        const parts = p.split('-');
        const group = parts.length > 1 ? parts[0] : 'other';
        if (!groups[group]) groups[group] = [];
        groups[group].push(p);
    });
    return groups;
});

function allSelected(perms) {
    return perms.every(p => selectedPermissions.value.includes(p));
}

function toggleAll(group, checked) {
    const perms = grouped.value[group];
    if (checked) {
        const toAdd = perms.filter(p => !selectedPermissions.value.includes(p));
        selectedPermissions.value.push(...toAdd);
    } else {
        selectedPermissions.value = selectedPermissions.value.filter(p => !perms.includes(p));
    }
}

function formatLabel(perm) {
    return perm
        .split('-')
        .map(w => w.charAt(0).toUpperCase() + w.slice(1))
        .join(' ');
}

function submit() {
    processing.value = true;
    router.put(`/settings/roles/${props.role.id}`, { permissions: selectedPermissions.value }, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

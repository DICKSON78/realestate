<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/settings/roles" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Role</h1>
                </div>
                <p class="text-gray-600">Manage permissions for {{ role.name }}</p>
            </div>
        </div>

        <form @submit.prevent="submit">
            <div class="space-y-6">
                <div v-for="(perms, group) in grouped" :key="group" class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100 mr-3">
                            <i class="fas fa-shield-alt text-maroon-800"></i>
                        </div>
                        <h3 class="section-title-text capitalize">{{ group }}</h3>
                        <label class="ml-auto flex items-center gap-2 cursor-pointer">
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

            <div v-if="!Object.keys(grouped).length" class="section-card p-12">
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>No Permissions</h3>
                    <p>This role has no permissions assigned.</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6">
                <Link href="/settings/roles" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </Link>
                <button type="submit" class="btn-primary" :disabled="processing">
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

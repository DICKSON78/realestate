<template>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Projects</h1>
            <a href="/branch/projects/create" class="px-5 py-2.5 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all flex items-center gap-2 text-sm shadow-sm">
                <i class="fas fa-plus"></i> New Project
            </a>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Properties</th>
                            <th>Status</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in items" :key="p.id" class="cursor-pointer hover:bg-gray-50">
                            <td><a :href="'/branch/projects/' + p.id" class="re-td-bold text-maroon-800 hover:underline">{{ p.name }}</a></td>
                            <td class="re-td-muted">{{ p.district }}, {{ p.region }}</td>
                            <td class="re-td-muted">{{ p.properties_count || 0 }}</td>
                            <td>
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium"
                                    :class="p.status === 'active' ? 'bg-emerald-100 text-emerald-700' : p.status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'">
                                    {{ p.status }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="'/branch/projects/' + p.id + '/edit'" class="action-btn text-maroon-600 hover:bg-maroon-50" title="Edit"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!items.length">
                            <td colspan="5" class="re-table-empty">
                                <i class="fas fa-layer-group"></i>
                                <h3>No Projects</h3>
                                <p>Create your first branch project.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({ projects: Object });
const items = computed(() => props.projects?.data || props.projects || []);
</script>

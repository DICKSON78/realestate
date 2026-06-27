<template>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Properties</h1>
            <a href="/branch/properties/create" class="px-5 py-2.5 bg-maroon-800 text-white font-medium rounded-lg hover:bg-maroon-700 transition-all flex items-center gap-2 text-sm shadow-sm">
                <i class="fas fa-plus"></i> New Property
            </a>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Location</th>
                            <th>Project</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in items" :key="p.id">
                            <td class="flex items-center gap-3 py-3">
                                <div class="w-12 h-9 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    <img v-if="p.featured_image" :src="'/storage/' + p.featured_image" :alt="p.name" class="w-full h-full object-cover">
                                    <div v-else class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-image text-sm"></i></div>
                                </div>
                                <a :href="'/branch/properties/' + p.id" class="font-semibold text-gray-900 text-sm hover:text-maroon-800 transition-colors">{{ p.name }}</a>
                            </td>
                            <td class="re-td-muted">{{ p.district || p.region }}</td>
                            <td class="re-td-muted">{{ p.project?.name || '-' }}</td>
                            <td class="re-td-muted">{{ p.property_type?.name || p.category }}</td>
                            <td class="re-td-price">{{ formatMoney(p.price) }}</td>
                            <td><span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium" :class="statusClass(p.status)">{{ p.status }}</span></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="'/branch/properties/' + p.id + '/edit'" class="action-btn text-maroon-600 hover:bg-maroon-50" title="Edit"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!items.length">
                            <td colspan="7" class="re-table-empty">
                                <i class="fas fa-building"></i>
                                <h3>No Properties</h3>
                                <p>Create your first branch property.</p>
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
import { formatMoney, statusClass } from '../../helpers.js';

const props = defineProps({ properties: Object });
const items = computed(() => props.properties?.data || props.properties || []);
</script>

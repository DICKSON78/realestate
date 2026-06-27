<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Roles</h1>
                <p class="text-gray-600 mt-1">Manage system roles and permissions</p>
            </div>
        </div>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th>Role Name</th>
                            <th>Guard</th>
                            <th>Users</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="role in roles" :key="role.id">
                            <td class="py-4 px-6">
                                <span class="text-sm font-medium text-gray-900 capitalize">{{ role.name }}</span>
                            </td>
                            <td class="re-td-muted">{{ role.guard_name }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1.5 bg-maroon-100 text-maroon-800 rounded-lg text-xs font-medium">{{ role.users_count || 0 }}</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                    <Link :href="`/settings/roles/${role.id}/edit`" class="action-btn">
                                    <i class="fas fa-pen text-xs"></i>
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="!roles?.length">
                            <td colspan="4" class="re-table-empty">
                                <i class="fas fa-shield-alt"></i>
                                <h3>No Roles</h3>
                                <p>No roles found.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ roles: Array });
</script>

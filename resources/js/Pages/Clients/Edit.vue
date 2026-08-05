<template>
    <div class="space-y-6">
        <PageHeader title="Edit Client" subtitle="Update client information" icon="users" :back="`/clients/${client.id}`" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Personal Information</h3>
                            <p class="text-sm text-gray-600">Client name and contact details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.first_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. John">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.last_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                Phone <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="+255 700 000 000">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Email</label>
                            <input v-model="form.email" type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="john@example.com">
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Location & Identity</h3>
                            <p class="text-sm text-gray-600">Address and identification details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Region</label>
                            <input v-model="form.region" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Dar es Salaam">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">City</label>
                            <input v-model="form.city" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. Kinondoni">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">National ID</label>
                            <input v-model="form.national_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm" placeholder="e.g. NIDA-123456">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Status</label>
                            <select v-model="form.status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-gray-900 text-sm">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link :href="`/clients/${client.id}`" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="btn-primary" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Update Client' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ client: Object });

const form = ref({
    first_name: props.client.first_name,
    last_name: props.client.last_name,
    email: props.client.email || '',
    phone: props.client.phone,
    region: props.client.region || '',
    city: props.client.city || '',
    national_id: props.client.national_id || '',
    status: props.client.status || 'active',
});
const processing = ref(false);

function submit() {
    processing.value = true;
    router.put(`/clients/${props.client.id}`, form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

<template>
    <div class="space-y-6">
        <PageHeader title="My Profile" subtitle="Manage your personal information" icon="user" back="/client/dashboard" />

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <form @submit.prevent="submit" class="divide-y divide-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Personal Information</h3>
                            <p class="text-sm text-gray-600">Your name and contact details</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.first_name" required class="form-input" placeholder="e.g. John">
                        </div>
                        <div>
                            <label class="form-label">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.last_name" required class="form-input" placeholder="e.g. Doe">
                        </div>
                        <div>
                            <label class="form-label">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.email" type="email" required class="form-input" placeholder="john@example.com">
                        </div>
                        <div>
                            <label class="form-label">
                                Phone <span class="text-red-500">*</span>
                            </label>
                            <input v-model="form.phone" type="tel" required class="form-input" placeholder="+255 700 000 000">
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Address</h3>
                            <p class="text-sm text-gray-600">Where you're located</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="form-label">Address</label>
                            <input v-model="form.address" class="form-input" placeholder="e.g. 123 Main Street">
                        </div>
                        <div>
                            <label class="form-label">City</label>
                            <input v-model="form.city" class="form-input" placeholder="e.g. Kinondoni">
                        </div>
                        <div>
                            <label class="form-label">Region</label>
                            <input v-model="form.region" class="form-input" placeholder="e.g. Dar es Salaam">
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="h-10 w-10 bg-maroon-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-id-card text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Identification</h3>
                            <p class="text-sm text-gray-600">Your identity documents</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">NIDA Number</label>
                            <input v-model="form.nida_number" class="form-input" placeholder="e.g. NIDA-123456">
                        </div>
                        <div>
                            <label class="form-label">Passport Number</label>
                            <input v-model="form.passport_number" class="form-input" placeholder="e.g. AB123456">
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end gap-3">
                    <Link href="/client/dashboard" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" :disabled="processing" class="btn-primary">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const props = defineProps({ client: Object });

const processing = ref(false);

const form = ref({ first_name: '', last_name: '', email: '', phone: '', address: '', city: '', region: '', nida_number: '', passport_number: '' });

watch(() => props.client, (c) => {
    if (c) Object.assign(form.value, {
        first_name: c.first_name || '', last_name: c.last_name || '', email: c.email || '', phone: c.phone || '',
        address: c.address || '', city: c.city || '', region: c.region || '',
        nida_number: c.nida_number || '', passport_number: c.passport_number || '',
    });
}, { immediate: true });

function submit() {
    processing.value = true;
    router.post('/client/profile', form.value, { onFinish: () => { processing.value = false; } });
}
</script>

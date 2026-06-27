<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/settings/users" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">New User</h1>
                </div>
                <p class="text-gray-600">Add a new system user</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden max-w-2xl">
            <form @submit.prevent="submit" class="p-6 space-y-6">
                <div>
                    <label class="form-label">Full Name</label>
                    <input v-model="form.name" type="text" class="form-input" placeholder="Full name" required>
                </div>
                <div>
                    <label class="form-label">Email Address</label>
                    <input v-model="form.email" type="email" class="form-input" placeholder="email@example.com" required>
                </div>
                <div>
                    <label class="form-label">Phone Number</label>
                    <input v-model="form.phone" type="text" class="form-input" placeholder="+255 700 000 000">
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input v-model="form.password" type="password" class="form-input" placeholder="Minimum 8 characters" required>
                </div>
                <div>
                    <label class="form-label">Role</label>
                    <select v-model="form.role" class="form-input" required>
                        <option value="">Select role</option>
                        <option v-for="r in roles" :key="r" :value="r">{{ r.replace('_', ' ') }}</option>
                    </select>
                </div>
                <div v-if="branches?.length">
                    <label class="form-label">Branch</label>
                    <select v-model="form.branch_id" class="form-input">
                        <option value="">Select branch</option>
                        <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <Link href="/settings/users" class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2 text-sm">
                        <i class="fas fa-times"></i> Cancel
                    </Link>
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save User' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({ branches: Array, roles: Array });

const form = ref({ name: '', email: '', phone: '', password: '', role: '', branch_id: '' });
const processing = ref(false);

function submit() {
    processing.value = true;
    router.post('/settings/users', form.value, {
        onFinish: () => { processing.value = false; },
    });
}
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profile Settings</h1>
                <p class="text-gray-600 mt-1">Update your personal information</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden max-w-2xl">
            <form @submit.prevent="submit" class="p-6 space-y-6">
                <div>
                    <label class="form-label">Full Name</label>
                    <input v-model="form.name" type="text" class="form-input" placeholder="Your full name" required>
                </div>
                <div>
                    <label class="form-label">Email Address</label>
                    <input v-model="form.email" type="email" class="form-input" placeholder="your@email.com" required>
                </div>
                <div>
                    <label class="form-label">Phone Number</label>
                    <input v-model="form.phone" type="text" class="form-input" placeholder="+255 700 000 000">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" class="px-8 py-3 bg-maroon-800 text-white font-bold rounded-lg hover:bg-maroon-700 transition-all duration-200 flex items-center gap-2 shadow-md text-sm" :disabled="processing">
                        <i class="fas fa-save"></i> {{ processing ? 'Saving...' : 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = page.props.auth?.user || {};

const form = ref({ name: user.name || '', email: user.email || '', phone: user.phone || '' });
const processing = ref(false);

function submit() {
    processing.value = true;
    router.put('/settings/profile', form.value, {
        onFinish: () => { processing.value = false; },
        onSuccess: () => { /* flash message handled by server */ },
    });
}
</script>

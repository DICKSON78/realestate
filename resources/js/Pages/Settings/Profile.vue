<template>
    <div class="space-y-6">
        <PageHeader title="Profile Settings" subtitle="Update your personal information" icon="user-cog" />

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
                    <button type="submit" class="btn-primary" :disabled="processing">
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
import PageHeader from '../../Components/PageHeader.vue';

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

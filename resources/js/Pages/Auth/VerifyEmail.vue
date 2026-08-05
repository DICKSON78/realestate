<template>
    <div class="min-h-screen flex flex-col items-center justify-center px-4 bg-[#F8FAFC]" style="font-family: 'Poppins', sans-serif;">
        <!-- Verify Email - No Card Design (casfeta pattern) -->
        <div class="w-full max-w-[400px]">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <AuthLogo />
                <span class="text-2xl font-bold" style="color: #541A1A;">REMS</span>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Verify Your Email</h1>
                <p class="text-gray-600 mt-2">We sent a verification link to your email address</p>
            </div>

            <!-- Display Errors -->
            <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> {{ error }}
            </div>
            <div v-if="status" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                <i class="fas fa-check-circle"></i> {{ status }}
            </div>

            <div class="text-center mb-8">
                <div class="h-20 w-20 bg-maroon-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope-open-text text-maroon-800 text-3xl"></i>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Please click the link in the email to activate your account.
                    If you didn't receive it, we can send you another.
                </p>
            </div>

            <form @submit.prevent="resend" class="space-y-4">
                <button type="submit" class="btn-primary w-full text-white py-3 rounded-lg font-medium" :disabled="processing">
                    <span v-if="!processing"><i class="fas fa-paper-plane mr-2"></i> Resend Verification Email</span>
                    <span v-else><i class="fas fa-spinner fa-spin mr-2"></i> Sending...</span>
                </button>
            </form>

            <form @submit.prevent="logout" class="mt-4 text-center">
                <button type="submit" class="text-sm text-gray-400 hover:text-maroon-800 transition-colors">
                    Log out
                </button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthLogo from '../../Components/AuthLogo.vue';

const props = defineProps({ errors: Array, status: String });

const processing = ref(false);
const error = ref(props.errors?.[0] || '');

function resend() {
    processing.value = true;
    error.value = '';
    router.post('/email/verification-notification', {}, {
        onError: (e) => {
            error.value = Object.values(e)[0] || 'Unable to resend verification email.';
            processing.value = false;
        },
        onSuccess: () => { processing.value = false; },
    });
}

function logout() {
    router.post('/logout');
}
</script>

<style scoped>
/* Casfeta primary button pattern (REMS maroon) */
.btn-primary {
    background: #541A1A;
    transition: all 0.2s;
    cursor: pointer;
}
.btn-primary:hover:not(:disabled) {
    background: #8E2222;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(84, 26, 26, 0.3);
}
.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center px-4 bg-[#F8FAFC]" style="font-family: 'Poppins', sans-serif;">
        <!-- Top loading progress bar (casfeta pattern) -->
        <div class="login-progress-container" :class="{ active: processing }">
            <div class="login-progress-bar indeterminate"></div>
        </div>

        <!-- Reset Password Form Only - No Card Design (casfeta pattern) -->
        <div class="w-full max-w-[400px]">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <AuthLogo />
                <span class="text-2xl font-bold" style="color: #541A1A;">REMS</span>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">Set New Password</h1>
                <p class="text-gray-600 mt-2">Choose a strong password for your account</p>
            </div>

            <!-- Display Errors -->
            <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> {{ error }}
            </div>
            <div v-if="status" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm flex items-center gap-2">
                <i class="fas fa-check-circle"></i> {{ status }}
            </div>

            <!-- Reset Password Form -->
            <form @submit.prevent="submit" class="space-y-4" novalidate>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" v-model="form.email" type="email" required
                               class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition bg-white text-gray-800"
                               placeholder="you@example.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" required
                               class="pl-10 pr-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition bg-white text-gray-800"
                               placeholder="At least 8 characters">
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                            <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password_confirmation" v-model="form.password_confirmation" :type="showConfirm ? 'text' : 'password'" required
                               class="pl-10 pr-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition bg-white text-gray-800"
                               placeholder="Confirm your password">
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                            <i :class="showConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full text-white py-3 rounded-lg font-medium mt-4" :disabled="processing">
                    <span v-if="!processing"><i class="fas fa-check-circle mr-2"></i> Reset Password</span>
                    <span v-else><i class="fas fa-spinner fa-spin mr-2"></i> Resetting...</span>
                </button>
            </form>

            <div class="mt-6 text-center">
                <Link href="/login" class="text-sm font-bold transition-colors" style="color:#541A1A;">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Login
                </Link>
            </div>
        </div>

        <!-- Success Alert Modal (casfeta pattern) -->
        <div class="modal" :class="{ active: alertVisible }" @click.self="alertVisible = false">
            <div class="modal-content p-6 text-center">
                <div class="h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-100">
                    <i class="fas fa-check-circle text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ alertTitle }}</h3>
                <p class="text-gray-600 mb-6">{{ alertMessage }}</p>
                <button @click="alertVisible = false" class="w-full px-5 py-2.5 text-sm font-medium text-white rounded-lg transition-all" style="background:#541A1A;">
                    <i class="fas fa-check mr-2"></i>OK, Got It
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AuthLogo from '../../Components/AuthLogo.vue';

const props = defineProps({ token: String, email: String, errors: Array, status: String });

const form = ref({ token: props.token, email: props.email, password: '', password_confirmation: '' });
const showPassword = ref(false);
const showConfirm = ref(false);
const processing = ref(false);
const error = ref(props.errors?.[0] || '');
const alertVisible = ref(false);
const alertTitle = ref('');
const alertMessage = ref('');

function submit() {
    if (processing.value) return;
    processing.value = true;
    error.value = '';
    router.post('/reset-password', { ...form.value }, {
        onError: (e) => {
            error.value = e.email?.[0] || e.password?.[0] || 'Unable to reset password. Please try again.';
            processing.value = false;
        },
        onSuccess: () => { processing.value = false; },
    });
}

onMounted(() => {
    const emailInput = document.getElementById('email');
    if (emailInput) emailInput.focus();
});
</script>

<style scoped>
/* Casfeta login progress bar pattern */
.login-progress-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background-color: rgba(84, 26, 26, 0.1);
    z-index: 9999;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease;
}
.login-progress-container.active { opacity: 1; visibility: visible; }
.login-progress-bar {
    height: 100%;
    width: 100%;
    background: linear-gradient(90deg, #541A1A, #D4A853, #541A1A);
    background-size: 200% 100%;
    animation: progressGradient 1.5s ease infinite, progressIndeterminate 1.5s ease-in-out infinite;
}
@keyframes progressGradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
@keyframes progressIndeterminate {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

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

/* Input focus ring (casfeta pattern, maroon accent) */
.input-focus:focus {
    border-color: #541A1A;
    box-shadow: 0 0 0 3px rgba(84, 26, 26, 0.15);
}

/* Modal (casfeta pattern) */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}
.modal.active { opacity: 1; visibility: visible; }
.modal-content {
    background: white;
    border-radius: 16px;
    max-width: 420px;
    width: 90%;
    transform: scale(0.95);
    transition: transform 0.3s ease;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    overflow: hidden;
}
.modal.active .modal-content { transform: scale(1); }
</style>

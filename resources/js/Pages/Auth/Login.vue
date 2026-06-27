<template>
    <div class="min-h-screen flex bg-[#F8F6F3]">
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden diagonal-boxes" style="background: linear-gradient(155deg, #541A1A 0%, #3d1313 55%, #200a0a 100%);">
            <div class="absolute top-20 left-20">
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 rounded-full px-4 py-2">
                    <span class="w-2 h-2 rounded-full bg-gold-500 animate-pulse"></span>
                    <span class="text-xs font-bold text-white/80 uppercase tracking-widest">REMS</span>
                </div>
            </div>

            <div class="absolute inset-0 flex items-center justify-center p-16">
                <div class="max-w-md">
                    <h1 class="text-6xl font-black text-white tracking-tighter leading-[0.88] mb-6">
                        Real Estate<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-gold-600">Simplified.</span>
                    </h1>
                    <div class="space-y-6 mt-12">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Property Management</h3>
                                <p class="text-white/60 text-sm">Complete lifecycle from listing to sale</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Contract Automation</h3>
                                <p class="text-white/60 text-sm">Digital contracts with e-signatures</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Multi-Branch Support</h3>
                                <p class="text-white/60 text-sm">All of Tanzania &amp; Zanzibar covered</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-6 mt-16 p-6 bg-white/5 rounded-2xl border border-white/10">
                        <div class="text-center">
                            <p class="text-2xl font-black text-white">500+</p>
                            <p class="text-xs text-white/50 uppercase tracking-wider mt-1">Properties</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-black text-white">98%</p>
                            <p class="text-xs text-white/50 uppercase tracking-wider mt-1">Satisfaction</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-black text-white">24/7</p>
                            <p class="text-xs text-white/50 uppercase tracking-wider mt-1">Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 diagonal-boxes-light">
            <div class="w-full max-w-md">
                <div class="bg-white rounded-[40px] shadow-2xl overflow-hidden border border-gray-100">
                    <div class="h-1 bg-gradient-to-r from-maroon-800 via-gold-500 to-maroon-800"></div>
                    <div class="p-8 md:p-10">
                        <div class="inline-flex items-center gap-2 bg-maroon-50 border border-maroon-100 rounded-full px-4 py-1.5 mb-6">
                            <span class="w-2 h-2 rounded-full bg-maroon-800 animate-pulse"></span>
                            <span class="text-[10px] font-bold text-maroon-800 uppercase tracking-widest">Secure Login</span>
                        </div>

                        <h2 class="text-3xl font-black text-text-primary tracking-tighter uppercase mb-2">Welcome Back.</h2>
                        <p class="text-text-secondary text-sm mb-8">Sign in to manage your real estate portfolio</p>

                        <form @submit.prevent="login" class="space-y-5">
                            <div v-if="error" class="p-4 bg-red-50 border border-red-200 rounded-xl">
                                <p class="text-sm text-red-600 flex items-center gap-2">
                                    <i class="fas fa-exclamation-circle"></i> {{ error }}
                                </p>
                            </div>

                            <div>
                                <label class="form-label">Email Address</label>
                                <div class="relative">
                                    <svg class="input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <input v-model="form.email" type="email" class="form-input pl-11" placeholder="you@example.com" required>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Password</label>
                                <div class="relative">
                                    <svg class="input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <input v-model="form.password" :type="showPassword ? 'text' : 'password'" class="form-input pl-11 pr-11" placeholder="Enter your password" required>
                                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                        <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Keep me signed in</span>
                                </label>
                                <a href="#" class="text-xs font-bold text-maroon-800 hover:text-maroon-600 transition-colors uppercase tracking-wider">Forgot password?</a>
                            </div>

                            <button type="submit" class="btn-submit" :disabled="processing">
                                <span v-if="!processing">Sign In</span>
                                <span v-else><i class="fas fa-spinner fa-spin mr-2"></i>Signing in...</span>
                            </button>
                        </form>

                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <p class="text-center text-sm text-gray-500">
                                New to REMS?
                                <Link href="/register" class="font-bold text-maroon-800 hover:text-maroon-600 ml-1">Create Free Account</Link>
                            </p>
                            <Link href="/" class="block text-center text-xs text-gray-400 hover:text-maroon-800 mt-3 transition-colors">
                                <i class="fas fa-arrow-left mr-1"></i> Back to Home
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-8 mt-8">
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Secure &amp; Encrypted</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>24/7 Support</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Verified Riders</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const form = ref({ email: '', password: '' });
const showPassword = ref(false);
const processing = ref(false);
const error = ref(null);

function login() {
    processing.value = true;
    error.value = null;
    router.post('/login', { ...form.value }, {
        onError: (e) => {
            error.value = e.email?.[0] || e.password?.[0] || 'Invalid credentials. Please try again.';
            processing.value = false;
        },
        onFinish: () => { processing.value = false; },
    });
}
</script>

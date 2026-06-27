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
                    <h1 class="text-5xl font-black text-white tracking-tighter leading-[0.88] mb-10">
                        Join the<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-gold-600">Future of Real Estate</span>
                    </h1>

                    <div class="space-y-0 relative">
                        <div class="absolute left-[19px] top-14 bottom-14 w-0.5 bg-white/10"></div>

                        <div class="flex items-start gap-5 relative">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm flex-shrink-0 relative z-10"
                                 :class="step >= 1 ? 'bg-gold-500 text-maroon-900' : 'bg-white/10 text-white/40'">
                                <span v-if="step > 1" class="text-lg">&#10003;</span>
                                <span v-else>1</span>
                            </div>
                            <div class="pb-10">
                                <p class="text-xs text-white/50 uppercase tracking-widest font-semibold">Step 1</p>
                                <p class="text-sm font-bold" :class="step >= 1 ? 'text-white' : 'text-white/40'">Personal Info</p>
                                <p class="text-xs text-white/40 mt-1">Your name and phone number</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-5 relative">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm flex-shrink-0 relative z-10"
                                 :class="step >= 2 ? 'bg-gold-500 text-maroon-900' : 'bg-white/10 text-white/40'">
                                <span v-if="step > 2" class="text-lg">&#10003;</span>
                                <span v-else>2</span>
                            </div>
                            <div class="pb-10">
                                <p class="text-xs text-white/50 uppercase tracking-widest font-semibold">Step 2</p>
                                <p class="text-sm font-bold" :class="step >= 2 ? 'text-white' : 'text-white/40'">Account Setup</p>
                                <p class="text-xs text-white/40 mt-1">Email and secure password</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-5 relative">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm flex-shrink-0 relative z-10"
                                 :class="step >= 3 ? 'bg-gold-500 text-maroon-900' : 'bg-white/10 text-white/40'">
                                3
                            </div>
                            <div>
                                <p class="text-xs text-white/50 uppercase tracking-widest font-semibold">Step 3</p>
                                <p class="text-sm font-bold" :class="step >= 3 ? 'text-white' : 'text-white/40'">Review & Done</p>
                                <p class="text-xs text-white/40 mt-1">Confirm and create account</p>
                            </div>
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
                            <span class="text-[10px] font-bold text-maroon-800 uppercase tracking-widest">Free Account</span>
                        </div>

                        <h2 class="text-3xl font-black text-text-primary tracking-tighter uppercase mb-2">
                            <span v-if="step === 1">Personal Info.</span>
                            <span v-else-if="step === 2">Account Setup.</span>
                            <span v-else>Review & Submit.</span>
                        </h2>
                        <p class="text-text-secondary text-sm mb-8">
                            <span v-if="step === 1">Tell us about yourself</span>
                            <span v-else-if="step === 2">Create your login credentials</span>
                            <span v-else>Confirm your details before submitting</span>
                        </p>

                        <div class="flex items-center gap-2 mb-8">
                            <div class="flex items-center gap-1.5">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black"
                                     :class="step >= 1 ? 'bg-maroon-800 text-white' : 'bg-gray-200 text-gray-400'">1</div>
                                <span class="text-[10px] font-bold uppercase tracking-wider" :class="step >= 1 ? 'text-maroon-800' : 'text-gray-400'">Personal</span>
                            </div>
                            <div class="w-8 h-px" :class="step >= 2 ? 'bg-maroon-800' : 'bg-gray-200'"></div>
                            <div class="flex items-center gap-1.5">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black"
                                     :class="step >= 2 ? 'bg-maroon-800 text-white' : 'bg-gray-200 text-gray-400'">2</div>
                                <span class="text-[10px] font-bold uppercase tracking-wider" :class="step >= 2 ? 'text-maroon-800' : 'text-gray-400'">Account</span>
                            </div>
                            <div class="w-8 h-px" :class="step >= 3 ? 'bg-maroon-800' : 'bg-gray-200'"></div>
                            <div class="flex items-center gap-1.5">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black"
                                     :class="step >= 3 ? 'bg-maroon-800 text-white' : 'bg-gray-200 text-gray-400'">3</div>
                                <span class="text-[10px] font-bold uppercase tracking-wider" :class="step >= 3 ? 'text-maroon-800' : 'text-gray-400'">Review</span>
                            </div>
                        </div>

                        <div v-if="Object.keys(errors).length" class="p-4 bg-red-50 border border-red-200 rounded-xl mb-6">
                            <p v-for="(msg, field) in errors" :key="field" class="text-sm text-red-600 flex items-center gap-2">
                                <i class="fas fa-exclamation-circle"></i> {{ msg[0] || msg }}
                            </p>
                        </div>

                        <form @submit.prevent="submit">
                            <!-- Step 1: Personal Info -->
                            <div v-show="step === 1" class="space-y-4 animate-fadeIn">
                                <div>
                                    <label class="form-label">Full Name</label>
                                    <div class="relative">
                                        <svg class="input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <input v-model="form.name" type="text" class="form-input pl-11" placeholder="John Doe" required>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">Phone Number</label>
                                    <div class="relative">
                                        <svg class="input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <input v-model="form.phone" type="tel" class="form-input pl-11" placeholder="+255 700 000 000">
                                    </div>
                                </div>
                                <button type="button" @click="step = 2" class="btn-submit mt-4">
                                    Continue <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>

                            <!-- Step 2: Account Setup -->
                            <div v-show="step === 2" class="space-y-4 animate-fadeIn">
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
                                        <input v-model="form.password" :type="showPassword ? 'text' : 'password'" class="form-input pl-11 pr-11" placeholder="Min. 8 characters" required>
                                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                            <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        </button>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1.5">Must be at least 8 characters</p>
                                </div>
                                <div>
                                    <label class="form-label">Confirm Password</label>
                                    <div class="relative">
                                        <svg class="input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        <input v-model="form.password_confirmation" :type="showConfirm ? 'text' : 'password'" class="form-input pl-11 pr-11" placeholder="Repeat your password" required>
                                        <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                            <svg v-if="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="flex gap-3 mt-4">
                                    <button type="button" @click="step = 1" class="flex-1 py-4 bg-gray-100 text-gray-600 font-extrabold text-xs uppercase tracking-[0.14em] rounded-2xl hover:bg-gray-200 transition-all duration-300">
                                        <i class="fas fa-arrow-left mr-2"></i> Back
                                    </button>
                                    <button type="button" @click="step = 3" class="flex-[2] py-4 bg-gradient-to-r from-maroon-800 to-maroon-700 text-white font-extrabold text-xs uppercase tracking-[0.14em] rounded-2xl shadow-lg shadow-maroon-800/30 hover:translate-y-[-2px] transition-all duration-300">
                                        Continue <i class="fas fa-arrow-right ml-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Review & Submit -->
                            <div v-show="step === 3" class="animate-fadeIn">
                                <div class="bg-gray-50 rounded-2xl p-6 space-y-4 mb-6">
                                    <div class="flex items-center gap-3 pb-3 border-b border-gray-200">
                                        <div class="w-8 h-8 bg-maroon-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-user text-maroon-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Personal Info</p>
                                            <p class="text-sm font-bold text-gray-900">{{ form.name }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-phone text-green-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Phone</p>
                                            <p class="text-sm font-bold text-gray-900">{{ form.phone || '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 pt-3 border-t border-gray-200">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-envelope text-blue-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Email</p>
                                            <p class="text-sm font-bold text-gray-900">{{ form.email }}</p>
                                        </div>
                                    </div>
                                </div>

                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input type="checkbox" v-model="agree" class="mt-0.5 w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500">
                                    <span class="text-xs text-gray-500">I agree to the <a href="#" class="text-maroon-800 font-semibold">Terms of Service</a> and <a href="#" class="text-maroon-800 font-semibold">Privacy Policy</a></span>
                                </label>

                                <div class="flex gap-3 mt-6">
                                    <button type="button" @click="step = 2" class="flex-1 py-4 bg-gray-100 text-gray-600 font-extrabold text-xs uppercase tracking-[0.14em] rounded-2xl hover:bg-gray-200 transition-all duration-300">
                                        <i class="fas fa-arrow-left mr-2"></i> Back
                                    </button>
                                    <button type="submit" class="flex-[2] py-4 bg-gradient-to-r from-maroon-800 to-maroon-700 text-white font-extrabold text-xs uppercase tracking-[0.14em] rounded-2xl shadow-lg shadow-maroon-800/30 hover:translate-y-[-2px] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                            :disabled="processing || !agree">
                                        <span v-if="!processing">Create Account <i class="fas fa-arrow-right ml-2"></i></span>
                                        <span v-else><i class="fas fa-spinner fa-spin mr-2"></i>Creating...</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <p class="text-center text-sm text-gray-500">
                                Already have an account?
                                <Link href="/login" class="font-bold text-maroon-800 hover:text-maroon-600 ml-1">Sign In</Link>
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
                        <span>Free Account</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Secure & Encrypted</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ errors: Object });

const step = ref(1);
const form = ref({ name: '', email: '', phone: '', password: '', password_confirmation: '' });
const showPassword = ref(false);
const showConfirm = ref(false);
const agree = ref(false);
const processing = ref(false);

function submit() {
    if (!agree.value || step.value !== 3) return;
    processing.value = true;
    router.post('/register', form.value, {
        onFinish: () => { processing.value = false; },
        onError: () => { processing.value = false; },
    });
}
</script>

<style scoped>
.animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

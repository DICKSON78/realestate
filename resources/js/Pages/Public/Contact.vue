<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <p class="eyebrow mb-3">GET IN TOUCH</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">Contact <span class="text-gold-500">Us</span></h1>
                <p class="text-gray-300 text-sm mt-4 max-w-xl">Get in touch with our team — we usually respond within 24 hours.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-3">SEND A MESSAGE</p>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-black mb-6">Let's Talk Property</h2>
                    <form @submit.prevent="submit" class="space-y-5">
                        <div>
                            <label class="form-label">Your Name</label>
                            <input v-model="form.name" placeholder="e.g. Jane Doe" required class="form-input">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Your Email</label>
                                <input v-model="form.email" type="email" placeholder="you@email.com" required class="form-input">
                            </div>
                            <div>
                                <label class="form-label">Phone (optional)</label>
                                <input v-model="form.phone" type="tel" placeholder="+255 700 000 000" class="form-input">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Your Message</label>
                            <textarea v-model="form.message" rows="4" required class="form-input" placeholder="Tell us what you're looking for..."></textarea>
                        </div>
                        <button type="submit" class="btn-pill" :disabled="sending">
                            <i class="fas fa-paper-plane"></i> {{ sending ? 'Sending...' : 'Send Message' }}
                        </button>
                    </form>
                    <div v-if="success" class="mt-6 p-4 bg-green-50 text-green-700 rounded-xl text-sm border border-green-200">
                        <i class="fas fa-check-circle mr-2"></i>{{ success }}
                    </div>
                </div>

                <div>
                    <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-3">OUR OFFICES</p>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-black mb-6">Visit A Branch Near You</h2>
                    <div class="space-y-4">
                        <div v-for="b in branches" :key="b.id" class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-gold-500/40 hover:shadow-lg transition-all flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-[#1a0a0a] flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-building text-gold-500"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-black">{{ b.name }}</h3>
                                <p class="text-sm text-gray-500">{{ b.address || b.district + ', ' + b.region }}</p>
                                <p class="text-sm text-gray-500">{{ b.phone }}</p>
                                <p v-if="b.email" class="text-sm text-maroon-700">{{ b.email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

defineProps({ branches: Array });

const form = ref({ name: '', email: '', phone: '', message: '' });
const success = ref('');
const sending = ref(false);

function submit() {
    sending.value = true;
    router.post('/contact/inquiry', form.value, {
        preserveScroll: true,
        onSuccess: () => {
            success.value = 'Thank you! Your message has been received. We will get back to you shortly.';
            form.value = { name: '', email: '', phone: '', message: '' };
            sending.value = false;
        },
        onFinish: () => { sending.value = false; },
    });
}
</script>

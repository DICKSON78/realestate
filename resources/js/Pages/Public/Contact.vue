<template>
    <div>
        <section class="bg-[#541A1A] text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Contact Us</h1>
                <p class="text-[#E99A9A] text-lg">Get in touch with our team</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div>
                    <h2 class="text-2xl font-bold text-[#541A1A] mb-4">Send us a message</h2>
                    <form @submit.prevent="submit" class="space-y-4">
                        <div><input v-model="form.name" placeholder="Your Name" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#541A1A] focus:border-[#541A1A]"></div>
                        <div><input v-model="form.email" type="email" placeholder="Your Email" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#541A1A] focus:border-[#541A1A]"></div>
                        <div><input v-model="form.phone" type="tel" placeholder="Phone (optional)" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#541A1A] focus:border-[#541A1A]"></div>
                        <div><textarea v-model="form.message" placeholder="Your Message" rows="4" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#541A1A] focus:border-[#541A1A]"></textarea></div>
                        <button type="submit" class="px-6 py-2.5 bg-[#541A1A] text-white font-medium rounded-lg hover:bg-[#8E2222] transition-colors">Send Message</button>
                    </form>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-[#541A1A] mb-4">Our Offices</h2>
                    <div class="space-y-4">
                        <div v-for="b in branches" :key="b.id" class="bg-white p-5 rounded-xl border border-gray-100">
                            <h3 class="font-semibold text-[#541A1A]">{{ b.name }}</h3>
                            <p class="text-sm text-gray-600">{{ b.address || b.district + ', ' + b.region }}</p>
                            <p class="text-sm text-gray-500">{{ b.phone }}</p>
                            <p v-if="b.email" class="text-sm text-[#541A1A]">{{ b.email }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="success" class="mt-8 p-4 bg-green-100 text-green-700 rounded-lg text-sm">{{ success }}</div>
        </section>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({ branches: Array });

const form = ref({ name: '', email: '', phone: '', message: '' });
const success = ref('');

function submit() {
    // Placeholder - will integrate with backend later
    success.value = 'Thank you! Your message has been received. We will get back to you shortly.';
    form.value = { name: '', email: '', phone: '', message: '' };
}
</script>

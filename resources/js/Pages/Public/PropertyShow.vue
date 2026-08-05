<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <Link href="/our-properties" class="text-gold-500 hover:text-white text-sm mb-4 inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left text-xs"></i> Back to Properties
                </Link>
                <p class="eyebrow mb-3 capitalize">{{ property.category || 'Property' }}</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">{{ property.name }}</h1>
                <p class="text-gray-300 text-sm mt-3"><i class="fas fa-map-marker-alt mr-1 text-gold-500"></i>{{ property.region }}{{ property.district ? ', ' + property.district : '' }}</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100">
                        <div class="relative h-[400px] bg-gray-100 flex items-center justify-center">
                            <video
                                v-if="property.video_url"
                                :src="property.video_url"
                                autoplay muted loop playsinline
                                class="w-full h-full object-cover"
                            ></video>
                            <div v-else-if="property.images?.[0]" class="w-full h-full bg-cover bg-center" :style="'background-image: url(/' + property.images[0].path + ')'"></div>
                            <i v-else class="fas fa-building text-8xl text-gray-300"></i>
                            <span v-if="property.video_url" class="absolute top-4 right-4 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/50 text-white flex items-center gap-1">
                                <i class="fas fa-play"></i> Video Tour
                            </span>
                        </div>

                        <div class="p-8">
                            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                                <div>
                                    <h2 class="text-2xl font-extrabold text-black">{{ property.name }}</h2>
                                    <p class="text-gray-500 mt-1"><i class="fas fa-map-marker-alt text-maroon-700 mr-1"></i>{{ property.region }}{{ property.district ? ', ' + property.district : '' }}</p>
                                </div>
                                <p class="text-3xl font-extrabold text-maroon-800">{{ formatMoney(property.price) }}</p>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 p-5 bg-gray-50 rounded-2xl">
                                <div><p class="text-xs text-gray-500 uppercase tracking-wider">Category</p><p class="font-bold text-gray-900 capitalize mt-0.5">{{ property.category }}</p></div>
                                <div v-if="property.bedrooms"><p class="text-xs text-gray-500 uppercase tracking-wider">Bedrooms</p><p class="font-bold text-gray-900 mt-0.5">{{ property.bedrooms }}</p></div>
                                <div v-if="property.bathrooms"><p class="text-xs text-gray-500 uppercase tracking-wider">Bathrooms</p><p class="font-bold text-gray-900 mt-0.5">{{ property.bathrooms }}</p></div>
                                <div v-if="property.size"><p class="text-xs text-gray-500 uppercase tracking-wider">Size</p><p class="font-bold text-gray-900 mt-0.5">{{ property.size }} {{ property.size_unit || 'sqft' }}</p></div>
                                <div><p class="text-xs text-gray-500 uppercase tracking-wider">Status</p><p class="font-bold mt-0.5" :class="property.status === 'available' ? 'text-green-600' : 'text-yellow-600'">{{ property.status }}</p></div>
                            </div>

                            <div v-if="property.description">
                                <h3 class="text-lg font-bold text-black mb-3">Description</h3>
                                <p class="text-gray-700 leading-relaxed">{{ property.description }}</p>
                            </div>

                            <div v-if="featureList.length" class="mt-8">
                                <h3 class="text-lg font-bold text-black mb-3">Features</h3>
                                <div class="flex flex-wrap gap-2">
                                    <span v-for="f in featureList" :key="f" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 text-green-700 text-sm rounded-lg">
                                        <i class="fas fa-check-circle text-green-600"></i> {{ f }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:sticky lg:top-24">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-full bg-[#1a0a0a] flex items-center justify-center">
                                <i class="fas fa-handshake text-gold-500 text-sm"></i>
                            </div>
                            <h3 class="text-lg font-bold text-black">Interested?</h3>
                        </div>
                        <form @submit.prevent="submitInquiry" class="space-y-4">
                            <input v-model="inquiry.name" type="text" class="form-input" placeholder="Your Name" required>
                            <input v-model="inquiry.phone" type="tel" class="form-input" placeholder="Phone Number" required>
                            <input v-model="inquiry.email" type="email" class="form-input" placeholder="Email Address">
                            <textarea v-model="inquiry.message" class="form-input" rows="3" placeholder="Your message..." required></textarea>
                            <button type="submit" class="btn-pill w-full justify-center" :disabled="sending">
                                <i class="fas fa-paper-plane"></i> {{ sending ? 'Sending...' : 'Send Inquiry' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

const props = defineProps({ property: Object });

const featureList = computed(() => {
    const feats = props.property.features;
    if (!feats || typeof feats !== 'object') return [];
    return Object.entries(feats)
        .filter(([, v]) => v)
        .map(([k]) => k.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase()));
});

const inquiry = ref({ name: '', phone: '', email: '', message: `I'm interested in ${props.property.name}` });
const sending = ref(false);

function submitInquiry() {
    sending.value = true;
    router.post('/contact/inquiry', { ...inquiry.value, property_id: props.property.id }, {
        preserveScroll: true,
        onSuccess: () => { inquiry.value = { name: '', phone: '', email: '', message: `I'm interested in ${props.property.name}` }; alert('Thank you! We will contact you shortly.'); },
        onFinish: () => { sending.value = false; },
    });
}
</script>

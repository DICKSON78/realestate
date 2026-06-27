<template>
    <div>
        <section class="relative py-20 bg-warm-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <Link href="/properties" class="inline-flex items-center gap-2 text-sm text-maroon-800 hover:text-maroon-600 font-semibold mb-8">
                    <i class="fas fa-arrow-left"></i> Back to Properties
                </Link>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                            <div class="h-[400px] bg-gray-100 flex items-center justify-center">
                                <div v-if="property.images?.[0]" class="w-full h-full bg-cover bg-center" :style="'background-image: url(/' + property.images[0].path + ')'"></div>
                                <i v-else class="fas fa-building text-8xl text-gray-300"></i>
                            </div>
                            <div class="p-8">
                                <div class="flex items-start justify-between mb-6">
                                    <div>
                                        <h1 class="text-4xl font-black text-gray-900">{{ property.name }}</h1>
                                        <p class="text-gray-500 mt-1"><i class="fas fa-map-marker-alt text-maroon-800 mr-1"></i>{{ property.region }}{{ property.district ? ', ' + property.district : '' }}</p>
                                    </div>
                                    <p class="text-3xl font-black text-maroon-800">TZS {{ Number(property.price).toLocaleString() }}</p>
                                </div>

                                <div class="flex flex-wrap gap-6 mb-8 p-5 bg-gray-50 rounded-xl">
                                    <div><p class="text-xs text-gray-500 uppercase tracking-wider">Category</p><p class="font-semibold text-gray-900 capitalize">{{ property.category }}</p></div>
                                    <div v-if="property.bedrooms"><p class="text-xs text-gray-500 uppercase tracking-wider">Bedrooms</p><p class="font-semibold text-gray-900">{{ property.bedrooms }}</p></div>
                                    <div v-if="property.bathrooms"><p class="text-xs text-gray-500 uppercase tracking-wider">Bathrooms</p><p class="font-semibold text-gray-900">{{ property.bathrooms }}</p></div>
                                    <div v-if="property.size"><p class="text-xs text-gray-500 uppercase tracking-wider">Size</p><p class="font-semibold text-gray-900">{{ property.size }} {{ property.size_unit || 'sqft' }}</p></div>
                                    <div><p class="text-xs text-gray-500 uppercase tracking-wider">Status</p><p class="font-semibold" :class="property.status === 'available' ? 'text-green-600' : 'text-yellow-600'">{{ property.status }}</p></div>
                                </div>

                                <div v-if="property.description" class="prose max-w-none">
                                    <h3 class="text-lg font-bold text-gray-900 mb-3">Description</h3>
                                    <p class="text-gray-700 leading-relaxed">{{ property.description }}</p>
                                </div>

                                <div v-if="property.features?.length" class="mt-8">
                                    <h3 class="text-lg font-bold text-gray-900 mb-3">Features</h3>
                                    <div class="flex flex-wrap gap-2"><span v-for="f in property.features" :key="f" class="px-3 py-1.5 bg-maroon-50 text-maroon-800 text-sm rounded-lg">{{ f }}</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Interested?</h3>
                            <form @submit.prevent="submitInquiry" class="space-y-4">
                                <input v-model="inquiry.name" type="text" class="form-input" placeholder="Your Name" required>
                                <input v-model="inquiry.phone" type="tel" class="form-input" placeholder="Phone Number" required>
                                <input v-model="inquiry.email" type="email" class="form-input" placeholder="Email Address">
                                <textarea v-model="inquiry.message" class="form-input" rows="3" placeholder="Your message..." required></textarea>
                                <button type="submit" class="w-full py-3 bg-maroon-800 hover:bg-maroon-700 text-white font-semibold rounded-xl transition-all" :disabled="sending">
                                    <i class="fas fa-paper-plane mr-2"></i> Send Inquiry
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({ property: Object });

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

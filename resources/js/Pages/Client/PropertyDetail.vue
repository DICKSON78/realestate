<template>
    <div class="flex flex-col lg:flex-row gap-6">
        <div class="flex-1 min-w-0 space-y-4">
            <div class="relative bg-gray-100 rounded-xl overflow-hidden" style="aspect-ratio: 16/9;">
                <div class="flex transition-transform duration-300 ease-out h-full w-full" :style="{ transform: 'translateX(-' + currentImage * 100 + '%)' }">
                    <div v-for="(img, i) in allImages" :key="i" class="min-w-full h-full flex items-center justify-center bg-gray-100">
                        <img v-if="img.path && !imgError[i]" :src="'/storage/' + img.path" :alt="property.name"
                             class="w-full h-full object-cover"
                             @error="imgError[i] = true">
                        <div v-else class="flex flex-col items-center justify-center w-full h-full text-gray-300">
                            <i class="fas fa-image text-7xl"></i>
                            <span class="text-sm text-gray-400 mt-3 capitalize">{{ property.category }} Image</span>
                        </div>
                    </div>
                </div>

                <div v-if="allImages.length > 1" class="absolute inset-x-0 top-1/2 -translate-y-1/2 flex justify-between px-3 z-10">
                    <button @click="prevImage"
                        class="w-10 h-10 bg-white/90 rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-white transition-all">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button @click="nextImage"
                        class="w-10 h-10 bg-white/90 rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-white transition-all">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <div v-if="allImages.length > 1" class="absolute bottom-4 inset-x-0 flex justify-center gap-1.5 z-10">
                    <button v-for="(img, i) in allImages" :key="i" @click="currentImage = i"
                        class="w-2 h-2 rounded-full transition-all"
                        :class="i === currentImage ? 'bg-white w-6' : 'bg-white/50 hover:bg-white/70'">
                    </button>
                </div>

                <div class="absolute top-3 left-3 z-10 flex gap-2">
                    <span class="px-3 py-1 bg-white/90 rounded-md text-xs font-semibold text-gray-800 shadow-sm capitalize">{{ property.category }}</span>
                    <Link v-if="property.project" :href="'/client/projects/' + property.project.id" class="px-3 py-1 bg-black/60 hover:bg-black/80 rounded-md text-xs font-semibold text-white transition-all">{{ property.project.name }}</Link>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-bold uppercase tracking-wider" :class="statusClass(property.status)">
                        {{ property.status }}
                    </span>
                </div>
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900 leading-tight">{{ property.name }}</h1>
                <p class="text-sm text-gray-500 mt-1.5 flex items-center gap-1.5">
                    <i class="fas fa-map-marker-alt text-maroon-600"></i>
                    {{ property.region }}{{ property.district ? ', ' + property.district : '' }}{{ property.ward ? ', ' + property.ward : '' }}
                </p>
                    <div class="flex items-center justify-between gap-4 mt-4 pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <p class="text-2xl font-black text-maroon-800">TSh {{ Number(property.price).toLocaleString() }}</p>
                            <button @click="toggleSave" class="w-9 h-9 rounded-full flex items-center justify-center transition-all"
                                :class="is_saved ? 'text-red-500 bg-red-50' : 'text-gray-400 hover:text-red-500 bg-gray-100 hover:bg-red-50'">
                                <i :class="is_saved ? 'fas' : 'far'" class="fa-heart"></i>
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button @click="openReserve" class="px-4 py-2.5 text-sm font-semibold text-maroon-800 bg-maroon-50 hover:bg-maroon-100 rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-bookmark"></i> Reserve
                            </button>
                            <button @click="openOffer" class="px-4 py-2.5 text-sm font-semibold text-green-700 bg-green-50 hover:bg-green-100 rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-hand-holding-usd"></i> Make Offer
                            </button>
                            <button @click="openInquiry" class="px-4 py-2.5 text-sm font-semibold text-maroon-800 bg-maroon-50 hover:bg-maroon-100 rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-envelope"></i> Inquire
                            </button>
                            <button @click="openVisit" class="px-5 py-2.5 text-sm font-semibold text-white bg-maroon-800 hover:bg-maroon-700 rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-calendar-check"></i> Book Visit
                            </button>
                            <a v-if="hasCoordinates" :href="`https://www.google.com/maps/dir/?api=1&destination=${property.latitude},${property.longitude}`" target="_blank"
                               class="px-4 py-2.5 text-sm font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all flex items-center gap-2">
                                <i class="fas fa-location-arrow"></i> Directions
                            </a>
                        </div>
                    </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-maroon-600"></i> Details
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                    <div v-if="property.property_type_id" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Type</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5 capitalize">{{ property.property_type?.name || property.property_type_id }}</p>
                    </div>
                    <div v-if="property.size" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Size</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.size }} {{ property.size_unit || 'sqm' }}</p>
                    </div>
                    <div v-if="property.plot_number" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Plot No.</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.plot_number }}</p>
                    </div>
                    <div v-if="property.bedrooms" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Bedrooms</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.bedrooms }}</p>
                    </div>
                    <div v-if="property.bathrooms" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Bathrooms</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.bathrooms }}</p>
                    </div>
                    <div v-if="property.region" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Region</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.region }}</p>
                    </div>
                    <div v-if="property.district" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">District</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.district }}</p>
                    </div>
                    <div v-if="property.ward" class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Ward</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ property.ward }}</p>
                    </div>
                </div>
            </div>

            <div v-if="property.description" class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-align-left text-maroon-600"></i> Description
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ property.description }}</p>
            </div>

            <div v-if="visit_routes?.length" class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-route text-maroon-600"></i> Visit Routes
                </h3>
                <div class="space-y-3">
                    <div v-for="r in visit_routes" :key="r.id"
                        class="border border-gray-100 rounded-lg p-3 hover:bg-gray-50 transition-all">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ r.title }}</p>
                                <div class="flex flex-wrap gap-x-3 gap-y-0.5 mt-1 text-xs text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>{{ formatDate(r.scheduled_date) }} @ {{ r.scheduled_time }}</span>
                                    <span><i class="fas fa-map-pin mr-1"></i>{{ r.pickup_point }} @ {{ r.pickup_time }}</span>
                                    <span><i class="fas fa-users mr-1"></i>{{ r.booked_count }}/{{ r.capacity }}</span>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <button v-if="!my_bookings?.includes(r.id) && !r.is_full" @click.stop="subscribeRoute(r.id)"
                                    class="px-3 py-1.5 text-xs font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700"><i class="fas fa-check mr-1"></i> Subscribe</button>
                                <span v-else-if="my_bookings?.includes(r.id)" class="inline-flex items-center px-2.5 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium"><i class="fas fa-check-circle mr-1"></i> Subscribed</span>
                                <span v-else class="inline-flex items-center px-2.5 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-medium">Full</span>
                            </div>
                        </div>
                        <div class="mt-2 w-full bg-gray-100 rounded-full h-1">
                            <div class="bg-gradient-to-r from-maroon-800 to-maroon-600 h-1 rounded-full"
                                :style="'width: ' + (r.capacity ? Math.min((r.booked_count / r.capacity) * 100, 100) : 0) + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-map text-maroon-600"></i> Location Map
                    </h3>
                    <a v-if="hasCoordinates" :href="`https://www.google.com/maps/dir/?api=1&destination=${property.latitude},${property.longitude}`" target="_blank"
                       class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-all">
                        <i class="fas fa-location-arrow mr-1"></i> Directions
                    </a>
                </div>
                <div ref="mapRef" class="w-full rounded-xl overflow-hidden border border-gray-200" style="height: 300px;"></div>
                <p v-if="!hasCoordinates" class="text-xs text-gray-400 mt-2 text-center">Map location approximate based on region</p>
            </div>
        </div>

        <div class="lg:w-80 flex-shrink-0">
            <div class="lg:sticky lg:top-24">
                <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-list text-maroon-600"></i> Related Properties
                </h3>
                <div class="space-y-3">
                    <div v-for="r in related" :key="r.id"
                         @click="openRelated(r.id)"
                         class="group cursor-pointer bg-white rounded-xl overflow-hidden hover:shadow-md transition-all border border-gray-200">
                        <div class="aspect-[16/9] bg-gray-100 relative overflow-hidden">
                            <img v-if="r.featured_image" :src="'/storage/' + r.featured_image" :alt="r.name"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-300">
                                <i class="fas fa-image text-3xl"></i>
                            </div>
                        </div>
                        <div class="p-3">
                            <h4 class="text-xs font-semibold text-gray-900 line-clamp-2 leading-snug">{{ r.name }}</h4>
                            <p class="text-xs text-gray-500 mt-1 truncate">{{ r.region }}</p>
                            <p class="text-xs font-bold text-maroon-800 mt-1">TZS {{ formatCompact(Number(r.price)) }}</p>
                        </div>
                    </div>
                    <div v-if="!related?.length" class="text-center py-8 text-gray-400 text-sm">
                        No related properties found
                    </div>
                </div>
            </div>
        </div>

        <Teleport to="body">
            <div v-if="showInquiryModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showInquiryModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showInquiryModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Inquire</h3>
                        <button @click="showInquiryModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Property: <strong class="text-maroon-800">{{ property.name }}</strong></p>
                    <form @submit.prevent="submitInquiry">
                        <textarea v-model="inquiryMessage" rows="4" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                            placeholder="I'm interested in this property..."></textarea>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showInquiryModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showVisitModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showVisitModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showVisitModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Book Site Visit</h3>
                        <button @click="showVisitModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Property: <strong class="text-maroon-800">{{ property.name }}</strong></p>
                    <form @submit.prevent="submitVisit">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                                <input v-model="visitForm.scheduled_date" type="date" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                                <input v-model="visitForm.scheduled_time" type="time" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showVisitModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" :disabled="visiting" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 disabled:opacity-50">
                                {{ visiting ? 'Booking...' : 'Book Visit' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <Teleport to="body">
            <div v-if="showReserveModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showReserveModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showReserveModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Reserve Property</h3>
                        <button @click="showReserveModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Property: <strong class="text-maroon-800">{{ property.name }}</strong></p>
                    <p class="text-sm text-gray-500 mb-4">A 2% reservation fee (TSh {{ Number(property.price * 0.02).toLocaleString() }}) will apply. The reservation holds the property for 7 days.</p>
                    <div class="flex justify-end gap-3 mt-5">
                        <button type="button" @click="showReserveModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                        <button @click="submitReserve" :disabled="reserving" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700 disabled:opacity-50">
                            {{ reserving ? 'Processing...' : 'Confirm Reservation' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
        <Teleport to="body">
            <div v-if="showOfferModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showOfferModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showOfferModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Make an Offer</h3>
                        <button @click="showOfferModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">Property: <strong class="text-maroon-800">{{ property.name }}</strong></p>
                    <p class="text-sm text-gray-500 mb-4">Listed price: <strong>{{ formatMoney(property.price) }}</strong></p>
                    <form @submit.prevent="submitOffer">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Your Offer Price (TSh)</label>
                                <input v-model="offerForm.offered_price" type="number" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    :placeholder="'e.g. ' + Number(property.price).toLocaleString()">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                                <textarea v-model="offerForm.client_notes" rows="3"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    placeholder="Any conditions or message for the seller..."></textarea>
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showOfferModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" :disabled="offering" class="px-4 py-2 text-sm font-medium text-white bg-green-700 rounded-lg hover:bg-green-600 disabled:opacity-50">
                                {{ offering ? 'Submitting...' : 'Submit Offer' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();

const props = defineProps({
    property: Object,
    related: Array,
    is_saved: { type: Boolean, default: false },
    visit_routes: { type: Array, default: () => [] },
    my_bookings: { type: Array, default: () => [] },
});

const currentImage = ref(0);
const imgError = ref({});
const mapRef = ref(null);

const allImages = computed(() => {
    const imgs = props.property?.images || [];
    return imgs.length ? imgs : [{ path: null }];
});

function prevImage() {
    currentImage.value = currentImage.value > 0 ? currentImage.value - 1 : allImages.value.length - 1;
}

function nextImage() {
    currentImage.value = currentImage.value < allImages.value.length - 1 ? currentImage.value + 1 : 0;
}

const hasCoordinates = computed(() => props.property?.latitude && props.property?.longitude);

function formatCompact(num) {
    if (!num) return '0';
    if (num >= 1e9) return (num / 1e9).toFixed(1) + 'B';
    if (num >= 1e6) return (num / 1e6).toFixed(1) + 'M';
    if (num >= 1e3) return (num / 1e3).toFixed(1) + 'K';
    return Number(num).toLocaleString();
}

function statusClass(status) {
    const map = {
        available: 'bg-green-100 text-green-800',
        sold: 'bg-blue-100 text-blue-800',
        reserved: 'bg-yellow-100 text-yellow-800',
        blocked: 'bg-red-100 text-red-800',
    };
    return map[status] || 'bg-gray-100 text-gray-700';
}

function openRelated(id) {
    router.get('/client/properties/' + id, {}, { preserveScroll: false });
}

onMounted(async () => {
    await nextTick();
    if (mapRef.value && hasCoordinates.value) {
        try {
            const L = await import('leaflet');
            const map = L.map(mapRef.value).setView([props.property.latitude, props.property.longitude], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);
            const goldIcon = L.divIcon({
                html: '<div style="background:#D4A853;width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.3)"></div>',
                iconSize: [16, 16],
                iconAnchor: [8, 8],
                className: '',
            });
            L.marker([props.property.latitude, props.property.longitude], { icon: goldIcon })
                .addTo(map)
                .bindPopup('<b>' + props.property.name + '</b><br>TZS ' + Number(props.property.price).toLocaleString());
        } catch {
            // Map tile loading failed silently
        }
    } else if (mapRef.value) {
        mapRef.value.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400 text-sm"><i class="fas fa-map-marked-alt text-3xl mr-3"></i> Map location not available</div>';
    }
});

const showInquiryModal = ref(false);
const inquiryMessage = ref('');

const showVisitModal = ref(false);
const visitForm = ref({ scheduled_date: '', scheduled_time: '' });
const visiting = ref(false);

const showReserveModal = ref(false);
const reserving = ref(false);

const showOfferModal = ref(false);
const offering = ref(false);
const offerForm = ref({ offered_price: '', client_notes: '' });

function formatMoney(n) {
    if (!n) return 'TSh 0';
    return 'TSh ' + Number(n).toLocaleString();
}

function openOffer() {
    offerForm.value = { offered_price: props.property.price || '', client_notes: '' };
    showOfferModal.value = true;
}

function submitOffer() {
    offering.value = true;
    router.post('/client/offers', {
        property_id: props.property.id,
        offered_price: offerForm.value.offered_price,
        client_notes: offerForm.value.client_notes,
    }, {
        preserveScroll: true,
        onFinish: () => { offering.value = false; showOfferModal.value = false; },
    });
}

function toggleSave() {
    router.post('/client/properties/' + props.property.id + '/save', {}, { preserveScroll: true });
}

function subscribeRoute(id) {
    router.post('/client/routes/subscribe', { visit_route_id: id }, { preserveScroll: true });
}

function openReserve() {
    showReserveModal.value = true;
}

function submitReserve() {
    reserving.value = true;
    router.post('/client/reservations', { property_id: props.property.id }, {
        preserveScroll: true,
        onFinish: () => { reserving.value = false; showReserveModal.value = false; },
    });
}

function openInquiry() {
    inquiryMessage.value = '';
    showInquiryModal.value = true;
}

function submitInquiry() {
    router.post('/contact/inquiry', {
        name: page.props.auth?.user?.name || '',
        email: page.props.auth?.user?.email || '',
        phone: '',
        message: inquiryMessage.value,
        property_id: props.property.id,
    }, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => { showInquiryModal.value = false; },
    });
}

function openVisit() {
    visitForm.value = { scheduled_date: '', scheduled_time: '' };
    showVisitModal.value = true;
}

function submitVisit() {
    visiting.value = true;
    router.post('/client/book-visit', {
        property_id: props.property.id,
        scheduled_date: visitForm.value.scheduled_date,
        scheduled_time: visitForm.value.scheduled_time,
    }, {
        preserveState: true,
        preserveScroll: true,
        onFinish: () => {
            visiting.value = false;
            showVisitModal.value = false;
        },
    });
}
</script>

<style scoped>
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

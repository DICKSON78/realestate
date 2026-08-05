<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <p class="eyebrow mb-3">AVAILABLE PROPERTIES</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">Browse <span class="text-gold-500">Properties</span></h1>
                <p class="text-gray-300 text-sm mt-4 max-w-xl">Find your perfect property across Tanzania.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="flex flex-wrap items-center gap-4 mb-10 p-5 bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="flex-1 min-w-[200px]"><input v-model="filters.search" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-gold-500 focus:border-gold-500 text-sm" placeholder="Search properties..."></div>
                <select v-model="filters.region" class="px-4 py-3 border border-gray-200 rounded-xl text-sm min-w-[140px]"><option value="">All Regions</option><option v-for="r in regions" :key="r" :value="r">{{ r }}</option></select>
                <select v-model="filters.category" class="px-4 py-3 border border-gray-200 rounded-xl text-sm min-w-[140px]"><option value="">All Types</option><option value="land">Land / Plot</option><option value="house">House</option><option value="apartment">Apartment</option><option value="commercial">Commercial</option></select>
                <select v-model="filters.sort" class="px-4 py-3 border border-gray-200 rounded-xl text-sm min-w-[140px]"><option value="newest">Newest First</option><option value="price_low">Price: Low to High</option><option value="price_high">Price: High to Low</option></select>
            </div>

            <div v-if="filtered.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="p in filtered" :key="p.id" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all">
                    <div class="relative h-48 bg-gray-100 overflow-hidden">
                        <div v-if="p.images?.[0]" class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" :style="'background-image: url(/' + p.images[0].path + ')'"></div>
                        <div v-else class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-building text-5xl"></i></div>
                        <div class="absolute top-3 left-3"><span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-500 text-[#1a0a0a]">{{ p.category }}</span></div>
                        <span v-if="p.video_url" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-black/50 backdrop-blur flex items-center justify-center text-white">
                            <i class="fas fa-play text-xs"></i>
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ p.name }}</h3>
                        <p class="text-sm text-gray-500 mb-3"><i class="fas fa-map-marker-alt mr-1 text-maroon-700"></i>{{ p.region }}{{ p.district ? ', ' + p.district : '' }}</p>
                        <div class="flex items-center gap-4 text-xs text-gray-600 mb-4">
                            <span v-if="p.bedrooms"><i class="fas fa-bed mr-1"></i>{{ p.bedrooms }} Beds</span>
                            <span v-if="p.bathrooms"><i class="fas fa-bath mr-1"></i>{{ p.bathrooms }} Baths</span>
                            <span v-if="p.size"><i class="fas fa-vector-square mr-1"></i>{{ p.size }} {{ p.size_unit || 'sqft' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-lg font-extrabold text-maroon-800">{{ formatMoney(p.price) }}</p>
                            <Link :href="`/our-properties/${p.id}`" class="btn-pill btn-pill-sm">View Details</Link>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-20">
                <i class="fas fa-building text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-500">No properties found</h3>
                <p class="text-gray-400">Try adjusting your search filters</p>
            </div>

            <div v-if="props.properties.links?.length > 3" class="flex flex-wrap items-center justify-center gap-2 mt-10">
                <template v-for="(link, i) in props.properties.links" :key="i">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="px-4 py-2 text-sm rounded-xl border transition-colors"
                        :class="link.active ? 'bg-gold-500 border-gold-500 text-[#1a0a0a] font-bold' : 'border-gray-200 text-gray-600 hover:border-gold-500 hover:text-gold-700'"
                        v-html="link.label"
                    ></Link>
                </template>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';

const props = defineProps({ properties: Object, regions: Array });

const filters = ref({ search: '', region: '', category: '', sort: 'newest' });

const filtered = computed(() => {
    let result = [...(props.properties.data || [])];
    const s = filters.value.search.toLowerCase();
    if (s) result = result.filter(p => p.name.toLowerCase().includes(s) || p.region?.toLowerCase().includes(s) || p.description?.toLowerCase().includes(s));
    if (filters.value.region) result = result.filter(p => p.region === filters.value.region);
    if (filters.value.category) result = result.filter(p => p.category === filters.value.category);
    if (filters.value.sort === 'price_low') result.sort((a, b) => a.price - b.price);
    else if (filters.value.sort === 'price_high') result.sort((a, b) => b.price - a.price);
    else result.sort((a, b) => b.id - a.id);
    return result;
});
</script>

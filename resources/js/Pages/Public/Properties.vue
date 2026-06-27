<template>
    <div>
        <section class="relative py-20 bg-warm-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <div class="badge-pill mb-4"><span class="badge-dot"></span> Available Properties</div>
                    <h1 class="text-5xl font-black text-text-primary tracking-tighter">Browse Properties</h1>
                    <p class="text-lg text-text-secondary mt-3">Find your perfect property across Tanzania</p>
                </div>

                <div class="flex flex-wrap items-center gap-4 mb-10 p-4 bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex-1 min-w-[200px]"><input v-model="filters.search" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm" placeholder="Search properties..."></div>
                    <select v-model="filters.region" class="px-4 py-3 border border-gray-200 rounded-xl text-sm min-w-[140px]"><option value="">All Regions</option><option v-for="r in regions" :key="r" :value="r">{{ r }}</option></select>
                    <select v-model="filters.category" class="px-4 py-3 border border-gray-200 rounded-xl text-sm min-w-[140px]"><option value="">All Types</option><option value="land">Land / Plot</option><option value="house">House</option><option value="apartment">Apartment</option><option value="commercial">Commercial</option></select>
                    <select v-model="filters.sort" class="px-4 py-3 border border-gray-200 rounded-xl text-sm min-w-[140px]"><option value="newest">Newest First</option><option value="price_low">Price: Low to High</option><option value="price_high">Price: High to Low</option></select>
                </div>

                <div v-if="filtered.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="p in filtered" :key="p.id" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
                        <div class="relative h-48 bg-gray-100 overflow-hidden">
                            <div v-if="p.images?.[0]" class="w-full h-full bg-cover bg-center transition-transform group-hover:scale-105" :style="'background-image: url(/' + p.images[0].path + ')'"></div>
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-300"><i class="fas fa-building text-5xl"></i></div>
                            <div class="absolute top-3 left-3"><span class="px-3 py-1 bg-white/90 rounded-full text-xs font-semibold text-maroon-800">{{ p.category }}</span></div>
                            <div class="absolute top-3 right-3"><span class="px-3 py-1 rounded-full text-xs font-semibold text-white" :class="p.status === 'available' ? 'bg-green-500' : 'bg-yellow-500'">{{ p.status }}</span></div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ p.name }}</h3>
                            <p class="text-sm text-gray-500 mb-3"><i class="fas fa-map-marker-alt mr-1 text-maroon-800"></i>{{ p.region }}{{ p.district ? ', ' + p.district : '' }}</p>
                            <div class="flex items-center gap-4 text-xs text-gray-600 mb-4">
                                <span v-if="p.bedrooms"><i class="fas fa-bed mr-1"></i>{{ p.bedrooms }} Beds</span>
                                <span v-if="p.bathrooms"><i class="fas fa-bath mr-1"></i>{{ p.bathrooms }} Baths</span>
                                <span v-if="p.size"><i class="fas fa-vector-square mr-1"></i>{{ p.size }} {{ p.size_unit || 'sqft' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-xl font-black text-maroon-800">TZS {{ Number(p.price).toLocaleString() }}</p>
                                <Link :href="`/properties/${p.id}`" class="px-4 py-2 bg-maroon-800 hover:bg-maroon-700 text-white text-sm font-semibold rounded-xl transition-all">View Details</Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-16">
                    <i class="fas fa-building text-6xl text-gray-200 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-500">No properties found</h3>
                    <p class="text-gray-400">Try adjusting your search filters</p>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({ properties: Array, regions: Array });

const filters = ref({ search: '', region: '', category: '', sort: 'newest' });

const filtered = computed(() => {
    let result = [...props.properties];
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

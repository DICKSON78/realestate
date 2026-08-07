<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <p class="eyebrow mb-3">WHO WE ARE</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">About <span class="text-gold-500">GGS</span></h1>
                <p class="text-gray-300 text-sm mt-4 max-w-xl">Global Grid Surveyor Limited (GGS) — Tanzania's trusted property and land services platform.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div class="max-w-3xl mx-auto text-center mb-16">
                <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-3">OUR STORY</p>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-black">Built For Every Tanzanian</h2>
                <p class="text-gray-500 text-sm mt-4 leading-relaxed">
                    Global Grid Surveyor Limited (GGS) is Tanzania's premier property and surveying company, serving clients across Mainland Tanzania and Zanzibar. With our headquarters in Dar es Salaam and regional branches across the country, we offer comprehensive services including land surveying, property sales, rentals, and property management.
                </p>
            </div>

            <div class="mb-16">
                <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-6">OUR BRANCHES</p>
                <h2 class="text-2xl lg:text-3xl font-extrabold text-black mb-8">Where To Find Us</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="b in branches" :key="b.id" class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-gold-500/40 hover:shadow-lg transition-all">
                        <div class="w-12 h-12 rounded-full bg-[#1a0a0a] flex items-center justify-center mb-4">
                            <i class="fas fa-map-marker-alt text-gold-500"></i>
                        </div>
                        <h3 class="font-bold text-black mb-1">{{ b.name }}</h3>
                        <p class="text-sm text-gray-500">{{ b.district }}, {{ b.region }}</p>
                        <p v-if="b.phone" class="text-sm text-gray-400 mt-2">{{ b.phone }}</p>
                        <p v-if="b.email" class="text-sm text-maroon-700">{{ b.email }}</p>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-6">OUR TEAM</p>
                <h2 class="text-2xl lg:text-3xl font-extrabold text-black mb-8">The People Behind GGS</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div v-for="u in users" :key="u.id" class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-gold-500/40 hover:shadow-lg transition-all text-center">
                        <div class="w-16 h-16 bg-maroon-800 rounded-full flex items-center justify-center mx-auto mb-4 border-2 border-gold-500">
                            <span class="text-xl font-bold text-gold-500">{{ u.name.charAt(0) }}</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 text-sm">{{ u.name }}</h3>
                        <p class="text-xs text-gray-500 capitalize">{{ u.role?.replace('_', ' ') }}</p>
                        <p v-if="u.branch" class="text-xs text-gray-400 mt-1">{{ u.branch?.name }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
defineProps({ branches: Array, users: Array });
</script>

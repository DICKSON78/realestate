<template>
    <div>
        <section class="bg-[#541A1A] text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">About REMS</h1>
                <p class="text-[#E99A9A] text-lg">Tanzania's trusted real estate management platform</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="prose max-w-none mb-12">
                <p class="text-gray-700 leading-relaxed">Real Estate Management System (REMS) is Tanzania's premier property management platform, serving clients across Mainland Tanzania and Zanzibar. With our headquarters in Dar es Salaam and regional branches in Arusha, Mwanza, and Zanzibar, we offer comprehensive real estate services including property sales, rentals, and property management.</p>
            </div>

            <div class="mb-12">
                <h2 class="text-2xl font-bold text-[#541A1A] mb-6">Our Branches</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="b in branches" :key="b.id" class="bg-white p-5 rounded-xl border border-gray-100">
                        <h3 class="font-semibold text-[#541A1A] mb-1">{{ b.name }}</h3>
                        <p class="text-sm text-gray-600">{{ b.district }}, {{ b.region }}</p>
                        <p v-if="b.phone" class="text-sm text-gray-500">{{ b.phone }}</p>
                        <p v-if="b.email" class="text-sm text-[#541A1A]">{{ b.email }}</p>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-[#541A1A] mb-6">Our Team</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div v-for="u in users" :key="u.id" class="bg-white p-5 rounded-xl border border-gray-100 text-center">
                        <div class="w-16 h-16 bg-[#541A1A] rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-xl font-bold text-white">{{ u.name.charAt(0) }}</span>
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

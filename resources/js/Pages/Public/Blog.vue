<template>
    <div>
        <section class="bg-[#541A1A] text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Blog</h1>
                <p class="text-[#E99A9A] text-lg">Insights, news, and updates from REMS</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="i in 3" :key="i" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="h-44 bg-gradient-to-br from-[#541A1A] to-[#8E2222] flex items-center justify-center text-white/30 text-6xl font-bold">{{ i }}</div>
                    <div class="p-5">
                        <p class="text-xs text-gray-400 mb-2">Coming Soon</p>
                        <h3 class="font-semibold text-gray-900 mb-2">Blog Post {{ i }}</h3>
                        <p class="text-sm text-gray-600">We are working on bringing you valuable content about real estate in Tanzania. Stay tuned!</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
</script>

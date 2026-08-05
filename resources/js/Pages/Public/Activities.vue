<template>
    <div>
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <p class="eyebrow mb-3">WHAT'S NEW</p>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">Activities <span class="text-gold-500">&amp; Events</span></h1>
                <p class="text-gray-300 text-sm mt-4 max-w-xl">Stay updated with our latest developments and achievements.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
            <div v-if="activities?.length" class="max-w-3xl mx-auto">
                <div v-for="a in activities" :key="a.id" class="relative pl-8 pb-8 border-l-2 border-gold-500/40 last:pb-0">
                    <div class="absolute left-[-9px] top-1 w-4 h-4 rounded-full bg-maroon-800 border-2 border-gold-500"></div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:border-gold-500/30 transition-all">
                        <p class="text-xs text-gray-400 mb-1">{{ formatDate(a.created_at) }}</p>
                        <p class="text-sm text-gray-900 font-medium">{{ a.description }}</p>
                        <p v-if="a.user" class="text-xs text-gray-400 mt-1">By {{ a.user?.name }}</p>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-20">
                <i class="fas fa-calendar-alt text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-500">No activities recorded yet. Check back soon!</p>
            </div>
        </section>
    </div>
</template>

<script setup>
defineProps({ activities: Array });

function formatDate(d) {
    if (!d) return '';
    return new Date(d).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}
</script>

<template>
    <div>
        <section class="bg-[#541A1A] text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Activities & Events</h1>
                <p class="text-[#E99A9A] text-lg">Stay updated with our latest happenings</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div v-if="activities?.length" class="space-y-4">
                <div v-for="a in activities" :key="a.id" class="bg-white p-5 rounded-xl border border-gray-100">
                    <p class="text-xs text-gray-400 mb-1">{{ formatDate(a.created_at) }}</p>
                    <p class="text-sm text-gray-700">{{ a.description }}</p>
                    <p v-if="a.user" class="text-xs text-gray-400 mt-1">By {{ a.user?.name }}</p>
                </div>
            </div>
            <div v-else class="text-center py-16 text-gray-500">
                <p>No activities recorded yet. Check back soon!</p>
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

<template>
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">{{ label }}</p>
                <p class="mt-1 text-2xl md:text-3xl font-bold" :class="color || 'text-gray-900'">{{ value }}</p>
                <p v-if="suffix" class="mt-1 text-xs text-gray-500">{{ suffix }}</p>
            </div>
            <div v-if="icon" class="stat-icon" :class="bg || 'bg-gray-100'">
                <i :class="`fas fa-${icon} text-xl ${color || 'text-gray-600'}`"></i>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({ label: String, value: [String, Number], icon: String, color: String, bg: String, suffix: String });
</script>

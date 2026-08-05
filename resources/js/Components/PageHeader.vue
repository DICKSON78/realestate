<template>
    <div class="page-head">
        <div class="page-head-main">
            <Link v-if="back" :href="back" class="page-head-back">
                <i class="fas fa-arrow-left text-base"></i>
            </Link>
            <div v-if="icon" class="page-icon">
                <i :class="`fas fa-${icon}`"></i>
            </div>
            <div>
                <h1 class="page-title">{{ title }}</h1>
                <p v-if="subtitle" class="page-subtitle">{{ subtitle }}</p>
            </div>
        </div>
        <div v-if="$slots.actions" class="page-head-actions">
            <slot name="actions" />
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: String,
    subtitle: String,
    icon: String,
    back: String,
});
</script>

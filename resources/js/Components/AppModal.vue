<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-[9999]" @click.self="$emit('close')">
            <div class="bg-white rounded-2xl shadow-2xl w-full transform transition-all duration-300" :class="[modalWidth, show ? 'scale-100' : 'scale-95']">
                <div class="sticky top-0 bg-white px-6 py-5 rounded-t-2xl border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div v-if="icon" class="h-12 w-12 rounded-xl flex items-center justify-center mr-3" :class="iconBg">
                                <i :class="`fas fa-${icon} text-xl ${iconColor}`"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ title }}</h3>
                                <p v-if="subtitle" class="text-sm text-gray-600">{{ subtitle }}</p>
                            </div>
                        </div>
                        <button type="button" @click="$emit('close')" class="text-gray-400 hover:text-gray-600 rounded-lg p-1.5 hover:bg-gray-100 transition-all duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <slot />
                </div>
                <div v-if="$slots.footer" class="sticky bottom-0 bg-gray-50 px-6 py-5 rounded-b-xl border-t border-gray-200 flex justify-end gap-3">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    show: Boolean,
    title: String,
    subtitle: String,
    icon: String,
    iconBg: { type: String, default: 'bg-maroon-100' },
    iconColor: { type: String, default: 'text-maroon-800' },
    size: { type: String, default: 'md' },
});

const widths = { sm: 'max-w-sm', md: 'max-w-md', lg: 'max-w-lg', xl: 'max-w-xl', '2xl': 'max-w-2xl', '3xl': 'max-w-3xl', '4xl': 'max-w-4xl', '5xl': 'max-w-5xl' };
const modalWidth = computed(() => widths[props.size] || 'max-w-md');

defineEmits(['close']);
</script>

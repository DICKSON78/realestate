<template>
    <Teleport to="body">
        <div v-if="visible" class="fixed top-6 right-6 z-[99999] max-w-sm w-full">
            <div
                :class="[
                    'flex items-start gap-3 rounded-xl shadow-2xl px-5 py-4 border text-sm font-medium',
                    isError
                        ? 'bg-red-50 border-red-200 text-red-800'
                        : 'bg-emerald-50 border-emerald-200 text-emerald-800',
                ]"
                role="alert"
            >
                <i :class="['fas text-lg mt-0.5', isError ? 'fa-circle-exclamation text-red-500' : 'fa-circle-check text-emerald-500']"></i>
                <div class="flex-1">{{ message }}</div>
                <button type="button" class="opacity-60 hover:opacity-100 transition-opacity" @click="dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const visible = ref(false);
const timer = ref(null);

const message = computed(() => page.props.flash?.success || page.props.flash?.error || '');
const isError = computed(() => !page.props.flash?.success && !!page.props.flash?.error);

watch(message, (value) => {
    if (!value) return;
    visible.value = true;
    clearTimeout(timer.value);
    timer.value = setTimeout(dismiss, 5000);
});

const dismiss = () => {
    visible.value = false;
    clearTimeout(timer.value);
};
</script>

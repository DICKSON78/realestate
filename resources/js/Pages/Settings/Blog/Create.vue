<template>
    <div class="space-y-6 max-w-3xl">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <Link href="/settings/blog" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200 text-sm font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">New Blog Post</h1>
                </div>
                <p class="text-gray-600">Publish an article or property ad on the website</p>
            </div>
        </div>

        <div class="card">
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="form-label">Title <span class="req">*</span></label>
                    <input v-model="form.title" type="text" class="form-input" placeholder="e.g. Why Now Is the Best Time to Buy Land in Tanzania" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Category</label>
                        <input v-model="form.category" type="text" class="form-input" placeholder="e.g. Buying Guide">
                    </div>
                    <div>
                        <label class="form-label">Author Name</label>
                        <input v-model="form.author_name" type="text" class="form-input" placeholder="e.g. REMS Marketing">
                    </div>
                </div>

                <div>
                    <label class="form-label">Excerpt</label>
                    <textarea v-model="form.excerpt" rows="2" class="form-input" placeholder="Short summary shown on cards"></textarea>
                </div>

                <div>
                    <label class="form-label">Body</label>
                    <textarea v-model="form.body" rows="6" class="form-input" placeholder="Full article content"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Image Path</label>
                        <input v-model="form.image_path" type="text" class="form-input" placeholder="/storage/... or full URL">
                    </div>
                    <div>
                        <label class="form-label">Video URL</label>
                        <input v-model="form.video_url" type="text" class="form-input" placeholder="https://...mp4 or YouTube embed">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <Link href="/settings/blog" class="btn-secondary">Cancel</Link>
                    <button type="submit" class="btn-primary" :disabled="saving">
                        <i class="fas fa-paper-plane mr-1"></i> {{ saving ? 'Publishing...' : 'Publish Post' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const form = ref({
    title: '', category: '', excerpt: '', body: '',
    image_path: '', video_url: '', author_name: '',
});
const saving = ref(false);

function submit() {
    saving.value = true;
    router.post('/settings/blog', form.value, {
        onFinish: () => { saving.value = false; },
    });
}
</script>

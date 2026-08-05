<template>
    <div class="space-y-6">
        <PageHeader title="Blog Posts" subtitle="Manage website articles, news and property ads" icon="newspaper">
            <template #actions>
                <Link href="/settings/blog/create" class="btn-primary">
                    <i class="fas fa-plus mr-1"></i> New Post
                </Link>
            </template>
        </PageHeader>

        <div class="re-table-wrap">
            <div class="overflow-x-auto">
                <table class="re-table">
                    <thead>
                        <tr>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-heading w-3.5 text-maroon-500"></i>Title</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-tag w-3.5 text-maroon-500"></i>Category</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-image w-3.5 text-maroon-500"></i>Media</span></th>
                            <th><span class="flex items-center gap-1.5"><i class="fas fa-calendar w-3.5 text-maroon-500"></i>Published</span></th>
                            <th class="re-th-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="post in pagedItems" :key="post.id">
                            <td class="py-4 px-5">
                                <p class="text-sm font-medium text-gray-900">{{ post.title }}</p>
                                <p v-if="post.excerpt" class="text-xs text-gray-400 mt-0.5 max-w-xs truncate">{{ post.excerpt }}</p>
                            </td>
                            <td class="py-4 px-5">
                                <span class="badge badge-maroon">{{ post.category || 'News' }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2">
                                    <span v-if="post.video_url" class="badge badge-gold"><i class="fas fa-video mr-1"></i> Video</span>
                                    <span v-else-if="post.image_path" class="badge badge-blue"><i class="fas fa-image mr-1"></i> Image</span>
                                    <span v-else class="text-xs text-gray-400">None</span>
                                </div>
                            </td>
                            <td class="re-td-muted">{{ formatDate(post.published_at) }}</td>
                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-1" @click.stop>
                                    <Link :href="`/settings/blog/${post.id}/edit`" class="btn-icon-primary" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </Link>
                                    <button class="btn-icon-red" title="Delete" @click="confirmDelete(post)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!pagedItems.length">
                            <td colspan="5" class="re-table-empty">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fas fa-newspaper"></i></div>
                                    <h3>No Blog Posts</h3>
                                    <p>Create your first article or property ad.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="filtered.length" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-semibold text-gray-900">{{ pageStart }}</span> to <span class="font-semibold text-gray-900">{{ pageEnd }}</span> of <span class="font-semibold text-gray-900">{{ filtered.length }}</span> entries
                </p>
                <div class="flex items-center gap-1.5">
                    <button @click="goPage(currentPage - 1)" :disabled="currentPage === 1" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button v-for="pg in pageNumbers" :key="pg" @click="goPage(pg)"
                            class="h-8 w-8 rounded-lg text-xs font-medium transition-colors"
                            :class="pg === currentPage ? 'bg-maroon-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                        {{ pg }}
                    </button>
                    <button @click="goPage(currentPage + 1)" :disabled="currentPage === totalPages" class="btn-ghost text-xs">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <AppModal :show="showDeleteModal" title="Delete Blog Post" subtitle="Are you sure you want to delete this post? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ deletingPost?.title }}</strong>. All associated data will be permanently removed.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import PageHeader from '../../../Components/PageHeader.vue';
import AppModal from '../../../Components/AppModal.vue';
import { formatDate } from '../../../helpers.js';

const props = defineProps({ posts: Array });

const pageSize = 10;
const currentPage = ref(1);

const filtered = computed(() => props.posts || []);

const totalPages = computed(() => Math.max(1, Math.ceil(filtered.value.length / pageSize)));

const pagedItems = computed(() => {
    const start = (currentPage.value - 1) * pageSize;
    return filtered.value.slice(start, start + pageSize);
});

const pageStart = computed(() => filtered.value.length ? (currentPage.value - 1) * pageSize + 1 : 0);
const pageEnd = computed(() => Math.min(currentPage.value * pageSize, filtered.value.length));

const pageNumbers = computed(() => {
    const pages = [];
    for (let i = 1; i <= totalPages.value; i++) pages.push(i);
    return pages;
});

function goPage(pg) {
    if (pg < 1 || pg > totalPages.value) return;
    currentPage.value = pg;
}

const showDeleteModal = ref(false);
const deletingPost = ref(null);
const deleting = ref(false);

function confirmDelete(post) {
    deletingPost.value = post;
    showDeleteModal.value = true;
}

function destroy() {
    if (!deletingPost.value) return;
    deleting.value = true;
    router.delete(`/settings/blog/${deletingPost.value.id}`, {
        onFinish: () => {
            deleting.value = false;
            showDeleteModal.value = false;
            deletingPost.value = null;
        },
    });
}
</script>

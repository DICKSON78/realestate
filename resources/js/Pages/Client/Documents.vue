<template>
    <div class="space-y-6">
        <PageHeader title="Documents" subtitle="Your uploaded documents" icon="folder-open">
            <template #actions>
                <button @click="showUploadModal = true" class="btn-primary">
                    <i class="fas fa-upload"></i> Upload Document
                </button>
            </template>
        </PageHeader>

        <div v-if="documents?.length" class="card space-y-3">
            <div v-for="doc in documents" :key="doc.id"
                 class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-lg flex-shrink-0"
                        :class="iconClass(doc.type)">
                        <i :class="iconName(doc.type)"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ doc.name }}</p>
                        <p class="text-xs text-gray-400">
                            {{ doc.type?.replace('_', ' ') || 'Document' }}
                            <span v-if="doc.notes" class="ml-2">&middot; {{ doc.notes }}</span>
                        </p>
                    </div>
                </div>
                <a v-if="doc.path" :href="'/storage/' + doc.path" target="_blank" class="btn-secondary btn-sm">
                    <i class="fas fa-download"></i> Download
                </a>
                <span v-else class="text-xs text-gray-400">No file</span>
            </div>
        </div>

        <div v-else class="card">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
                <h3>No Documents</h3>
                <p>Upload your documents to keep them organized.</p>
            </div>
        </div>

        <Teleport to="body">
            <div v-if="showUploadModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showUploadModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showUploadModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Upload Document</h3>
                        <button @click="showUploadModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <form @submit.prevent="submitUpload" enctype="multipart/form-data">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Document Name <span class="text-red-500">*</span></label>
                                <input v-model="uploadForm.name" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    placeholder="e.g. My National ID">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                                <select v-model="uploadForm.type" required
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                                    <option value="">Select type...</option>
                                    <option value="identification">Identification</option>
                                    <option value="agreement">Agreement</option>
                                    <option value="receipt">Receipt</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">File (PDF, JPG, PNG) <span class="text-red-500">*</span></label>
                                <input ref="fileInput" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" @change="onFileChange"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                                <input v-model="uploadForm.notes"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                                    placeholder="Any additional info">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showUploadModal = false" class="btn-secondary">Cancel</button>
                            <button type="submit" :disabled="uploading" class="btn-primary">
                                {{ uploading ? 'Uploading...' : 'Upload' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

defineProps({ documents: Array });

const showUploadModal = ref(false);
const uploading = ref(false);
const fileInput = ref(null);
const uploadForm = ref({ name: '', type: '', notes: '' });
const selectedFile = ref(null);

function iconClass(type) {
    const map = { contract: 'bg-maroon-100 text-maroon-600', receipt: 'bg-green-100 text-green-600', invoice: 'bg-blue-100 text-blue-600', identification: 'bg-purple-100 text-purple-600', agreement: 'bg-gold-100 text-gold-700' };
    return map[type] || 'bg-gray-100 text-gray-500';
}
function iconName(type) {
    const map = { contract: 'fas fa-file-signature', receipt: 'fas fa-receipt', invoice: 'fas fa-file-invoice', identification: 'fas fa-id-card', agreement: 'fas fa-handshake' };
    return map[type] || 'fas fa-file';
}

function onFileChange(e) {
    selectedFile.value = e.target.files[0];
}

function submitUpload() {
    if (!selectedFile.value) return;
    uploading.value = true;
    const formData = new FormData();
    formData.append('file', selectedFile.value);
    formData.append('name', uploadForm.value.name);
    formData.append('type', uploadForm.value.type);
    if (uploadForm.value.notes) formData.append('notes', uploadForm.value.notes);

    router.post('/client/documents/upload', formData, {
        preserveScroll: true,
        onFinish: () => {
            uploading.value = false;
            showUploadModal.value = false;
            uploadForm.value = { name: '', type: '', notes: '' };
            selectedFile.value = null;
            if (fileInput.value) fileInput.value.value = '';
        },
    });
}
</script>

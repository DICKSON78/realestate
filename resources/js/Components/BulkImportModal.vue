<template>
    <AppModal :show="show" :title="title" :subtitle="subtitle" icon="file-import" @close="$emit('close')">
        <div class="space-y-5">
            <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="h-9 w-9 rounded-lg bg-maroon-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-file-csv text-maroon-700"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">CSV file required</p>
                        <p class="text-xs text-gray-500 mt-0.5">First row must be headers. Any cells named below are mapped automatically (spaces and case-insensitive).</p>
                        <div class="mt-2">
                            <button type="button" @click="downloadTemplate" class="inline-flex items-center gap-1.5 text-xs font-semibold text-maroon-700 hover:text-maroon-900">
                                <i class="fas fa-download"></i> Download template
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <span v-for="col in columns" :key="col.key"
                      class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-medium"
                      :class="col.required ? 'bg-maroon-100 text-maroon-800' : 'bg-gray-100 text-gray-600'">
                    <i v-if="col.required" class="fas fa-asterisk text-[8px] text-maroon-600"></i>
                    {{ col.label }}
                </span>
            </div>

            <div>
                <label class="form-label">Choose CSV file</label>
                <input type="file" accept=".csv,.txt" @change="onFileChange"
                       class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-maroon-100 file:text-maroon-800 hover:file:bg-maroon-200">
                <p v-if="fileName" class="text-xs text-gray-500 mt-1.5"><i class="fas fa-check-circle text-emerald-500 mr-1"></i>{{ fileName }}</p>
            </div>

            <div v-if="error" class="rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-sm text-red-700">
                <i class="fas fa-exclamation-triangle mr-1.5"></i>{{ error }}
            </div>
        </div>

        <template #footer>
            <button @click="$emit('close')" class="btn-secondary">Cancel</button>
            <button @click="submit" class="btn-primary flex items-center gap-2" :disabled="importing || !file">
                <i class="fas fa-spinner fa-spin" v-if="importing"></i>
                <i class="fas fa-file-import" v-else></i> {{ importing ? 'Importing...' : 'Import' }}
            </button>
        </template>
    </AppModal>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppModal from './AppModal.vue';

const props = defineProps({
    show: Boolean,
    title: { type: String, default: 'Bulk Import' },
    subtitle: String,
    endpoint: { type: String, required: true },
    columns: { type: Array, required: true },
});

defineEmits(['close']);

const file = ref(null);
const fileName = ref('');
const importing = ref(false);
const error = ref('');

function onFileChange(e) {
    file.value = e.target.files[0] || null;
    fileName.value = file.value?.name || '';
    error.value = '';
}

function downloadTemplate() {
    const headers = props.columns.map(c => c.label);
    const csv = headers.join(',') + '\n';
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'import-template.csv';
    a.click();
    URL.revokeObjectURL(url);
}

function submit() {
    if (!file.value) return;
    importing.value = true;
    error.value = '';

    const form = new FormData();
    form.append('file', file.value);

    router.post(props.endpoint, form, {
        forceFormData: true,
        preserveScroll: true,
        onError: (errors) => {
            error.value = errors.file || Object.values(errors)[0] || 'Import failed. Please check the file.';
            importing.value = false;
        },
        onFinish: () => {
            importing.value = false;
        },
    });
}
</script>

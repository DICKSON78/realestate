<template>
    <div>
        <div class="flex gap-2 overflow-x-auto pb-3 mb-5 scroll-thin">
            <button @click="clearFilters"
                class="px-3.5 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition-all"
                :class="!hasActiveFilters ? 'bg-maroon-800 text-white' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'">
                All
            </button>
            <button v-for="c in categories" :key="c" @click="setFilter('type', c)"
                class="px-3.5 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition-all"
                :class="filterType === c ? 'bg-maroon-800 text-white' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'">
                {{ c }}
            </button>
            <button v-for="r in regions" :key="r" @click="setFilter('region', r)"
                class="px-3.5 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition-all"
                :class="filterRegion === r ? 'bg-maroon-800 text-white' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'">
                {{ r }}
            </button>
        </div>

        <div class="flex items-center justify-between mb-4">
            <p class="text-sm text-gray-500">{{ properties?.total || 0 }} results</p>
            <select v-model="filterSort" @change="applyFilters"
                class="text-sm bg-white text-gray-600 border border-gray-200 rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-maroon-500 outline-none">
                <option value="">Sort by</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="price_desc">Price: High to Low</option>
                <option value="newest">Newest First</option>
            </select>
        </div>

        <div v-if="properties?.data?.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <div v-for="p in properties.data" :key="p.id"
                 @click="openProperty(p.id)"
                 class="group cursor-pointer bg-white rounded-xl overflow-hidden hover:shadow-lg transition-all border border-gray-200">
                    <div class="relative aspect-video bg-gray-100 overflow-hidden">
                        <img v-if="p.featured_image" :src="'/storage/' + p.featured_image" :alt="p.name"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div v-else class="absolute inset-0 flex items-center justify-center text-gray-300">
                            <i class="fas fa-image text-3xl"></i>
                        </div>
                        <div class="absolute top-2 right-2">
                            <button @click.stop="toggleSave(p.id)"
                                class="w-8 h-8 rounded-full bg-white/90 flex items-center justify-center transition-all shadow-sm"
                                :class="isSaved(p.id) ? 'text-red-500' : 'text-gray-400 hover:text-red-500'">
                                <i :class="isSaved(p.id) ? 'fas' : 'far'" class="fa-heart"></i>
                            </button>
                        </div>
                    <div class="absolute top-2 left-2 flex gap-1.5">
                        <span class="px-2.5 py-0.5 bg-white/90 rounded text-xs font-medium text-maroon-800 shadow-sm">{{ p.category }}</span>
                        <span v-if="p.project" @click.stop="openProject(p.project.id)" class="px-2.5 py-0.5 bg-maroon-800/90 rounded text-xs font-medium text-white hover:bg-maroon-700 cursor-pointer">{{ p.project.name }}</span>
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="text-sm font-semibold text-gray-900 leading-tight mb-1 line-clamp-2">{{ p.name }}</h3>
                    <p class="text-xs text-gray-500 mb-2 flex items-center gap-1">
                        <i class="fas fa-map-marker-alt text-maroon-600 text-[10px]"></i>
                        {{ p.region }}{{ p.district ? ', ' + p.district : '' }}
                    </p>
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <span v-if="p.size"><i class="fas fa-vector-square mr-0.5"></i>{{ p.size }} {{ p.size_unit || 'sqm' }}</span>
                        <span v-if="p.bedrooms"><i class="fas fa-bed mr-0.5"></i>{{ p.bedrooms }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <p class="text-sm font-bold text-maroon-800">TZS {{ formatCompact(Number(p.price)) }}</p>
                        <button @click.stop="openInquiry(p)" class="text-xs text-maroon-600 hover:text-maroon-800 font-medium">Inquire</button>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-20">
            <i class="fas fa-search text-5xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-500">No results found</h3>
            <p class="text-sm text-gray-400 mt-1">Try different filters or search terms</p>
        </div>

        <div v-if="properties?.last_page && properties.last_page > 1" class="flex justify-center gap-1.5 mt-8">
            <button v-for="page in properties.last_page" :key="page"
                    @click="goToPage(page)"
                    class="w-9 h-9 rounded-lg text-sm font-medium transition-all"
                    :class="page === properties.current_page ? 'bg-maroon-800 text-white font-semibold shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'">
                {{ page }}
            </button>
        </div>

        <Teleport to="body">
            <div v-if="showInquiryModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showInquiryModal = false">
                <div class="fixed inset-0 bg-black/40" @click="showInquiryModal = false"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Inquire</h3>
                        <button @click="showInquiryModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Property: <strong class="text-maroon-800">{{ inquiryProperty?.name }}</strong></p>
                    <form @submit.prevent="submitInquiry">
                        <textarea v-model="inquiryMessage" rows="4" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 text-sm"
                            placeholder="I'm interested in this property..."></textarea>
                        <div class="flex justify-end gap-3 mt-5">
                            <button type="button" @click="showInquiryModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const page = usePage();

const props = defineProps({
    properties: Object,
    regions: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    projects: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    saved_ids: { type: Array, default: () => [] },
});

function isSaved(id) { return props.saved_ids?.includes(id); }
function toggleSave(id) { router.post('/client/properties/' + id + '/save', {}, { preserveScroll: true }); }

const searchQuery = ref(props.filters?.search || '');
const filterRegion = ref(props.filters?.region || '');
const filterType = ref(props.filters?.type || '');
const filterProject = ref(props.filters?.project_id || '');
const filterMaxPrice = ref(props.filters?.max_price || '');
const filterSort = ref('');

const hasActiveFilters = computed(() => filterRegion.value || filterType.value || filterProject.value || filterMaxPrice.value);

function setFilter(key, value) {
    if (key === 'type') filterType.value = filterType.value === value ? '' : value;
    if (key === 'region') filterRegion.value = filterRegion.value === value ? '' : value;
    applyFilters();
}

function applyFilters() {
    const params = {};
    if (filterRegion.value) params.region = filterRegion.value;
    if (filterType.value) params.type = filterType.value;
    if (filterMaxPrice.value) params.max_price = filterMaxPrice.value;
    if (filterSort.value) params.sort = filterSort.value;
    router.get('/client/properties', params, { preserveState: true, preserveScroll: true });
}

function clearFilters() {
    filterRegion.value = '';
    filterType.value = '';
    filterProject.value = '';
    filterMaxPrice.value = '';
    filterSort.value = '';
    router.get('/client/properties', {}, { preserveState: true });
}

function goToPage(pageNum) {
    const params = { page: pageNum };
    if (filterRegion.value) params.region = filterRegion.value;
    if (filterType.value) params.type = filterType.value;
    if (filterSort.value) params.sort = filterSort.value;
    router.get('/client/properties', params, { preserveState: true, preserveScroll: true });
}

function openProperty(id) {
    router.get('/client/properties/' + id);
}

function openProject(id) {
    router.get('/client/projects/' + id);
}

function formatCompact(num) {
    if (!num) return '0';
    if (num >= 1e9) return (num / 1e9).toFixed(1) + 'B';
    if (num >= 1e6) return (num / 1e6).toFixed(1) + 'M';
    if (num >= 1e3) return (num / 1e3).toFixed(1) + 'K';
    return Number(num).toLocaleString();
}

const showInquiryModal = ref(false);
const inquiryProperty = ref(null);
const inquiryMessage = ref('');

function openInquiry(property) {
    inquiryProperty.value = property;
    inquiryMessage.value = '';
    showInquiryModal.value = true;
}

function submitInquiry() {
    router.post('/contact/inquiry', {
        name: page.props.auth?.user?.name || '',
        email: page.props.auth?.user?.email || '',
        phone: '',
        message: inquiryMessage.value,
        property_id: inquiryProperty.value.id,
    }, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => { showInquiryModal.value = false; },
    });
}
</script>

<style scoped>
.scroll-thin::-webkit-scrollbar { height: 4px; }
.scroll-thin::-webkit-scrollbar-track { background: transparent; }
.scroll-thin::-webkit-scrollbar-thumb { background: rgba(84,26,26,0.15); border-radius: 4px; }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

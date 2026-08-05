<template>
    <div class="space-y-6">
        <PageHeader title="Dashboard" subtitle="Your property portfolio at a glance" icon="home" />

        <div v-if="featured_projects?.length" class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-layer-group text-maroon-500"></i> Featured Projects
            </h3>
            <div class="flex gap-3 overflow-x-auto pb-2 scroll-thin">
                <div v-for="project in featured_projects" :key="project.id"
                     @click="goToProject(project.id)"
                     class="flex-shrink-0 w-64 bg-white rounded-xl p-4 cursor-pointer hover:shadow-md transition-all border border-gray-200">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="stat-icon bg-maroon-100">
                            <i class="fas fa-layer-group text-maroon-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 text-sm">{{ project.name }}</h4>
                            <p class="text-xs text-gray-500">{{ project.properties_count }} plots</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 line-clamp-2">{{ project.description }}</p>
                    <p class="text-xs text-maroon-600 mt-2"><i class="fas fa-map-marker-alt mr-1"></i>{{ project.location }}</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                    <i class="fas fa-building text-maroon-500"></i> Available Properties
                </h3>
                <span class="text-xs text-gray-500">{{ stats?.total_properties || 0 }} properties</span>
            </div>

            <div v-if="featured_properties?.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <div v-for="p in featured_properties" :key="p.id"
                 @click="openProperty(p.id)"
                 class="group cursor-pointer bg-white rounded-xl overflow-hidden hover:shadow-lg transition-all border border-gray-200">
                <div class="relative aspect-video bg-gray-100 overflow-hidden">
                    <img v-if="p.featured_image" :src="'/storage/' + p.featured_image" :alt="p.name"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div v-else class="absolute inset-0 flex items-center justify-center text-gray-300">
                        <i class="fas fa-image text-3xl"></i>
                    </div>
                    <div class="absolute top-2 left-2 flex gap-1.5">
                        <span class="badge bg-white/90 text-maroon-800 shadow-sm">{{ p.category }}</span>
                        <span v-if="p.project" class="badge bg-maroon-800/90 text-white">{{ p.project.name }}</span>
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
                        <button @click.stop="openInquiry(p)" class="text-xs text-maroon-600 hover:text-maroon-800 font-medium">
                            Inquire
                        </button>
                    </div>
                </div>
            </div>
        </div>
            <div v-else class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>No Properties</h3>
                <p>No properties available yet</p>
            </div>
        </div>

        <div v-if="stats?.total_contracts > 0" class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-chart-pie text-maroon-500"></i> Your Portfolio
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Contracts</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.total_contracts }}</p>
                            <p class="mt-1 text-xs text-gray-500 flex items-center gap-1">
                                <span class="text-green-600"><i class="fas fa-check-circle"></i></span>
                                <span>{{ stats.active_contracts }} active</span>
                            </p>
                        </div>
                        <div class="stat-icon bg-maroon-100">
                            <i class="fas fa-file-signature text-maroon-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Paid</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ formatCompact(stats.total_paid) }}</p>
                            <p class="mt-1 text-xs text-gray-500 flex items-center gap-1">
                                <span class="text-yellow-600"><i class="fas fa-coins"></i></span>
                                <span>{{ formatCompact(stats.pending_payments) }} pending</span>
                            </p>
                        </div>
                        <div class="stat-icon bg-green-100">
                            <i class="fas fa-coins text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Documents</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.documents_count }}</p>
                        </div>
                        <div class="stat-icon bg-blue-100">
                            <i class="fas fa-folder-open text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Upcoming Visits</p>
                            <p class="mt-1 text-2xl md:text-3xl font-bold text-gray-900">{{ stats.upcoming_visits }}</p>
                        </div>
                        <div class="stat-icon bg-purple-100">
                            <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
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
                            <button type="button" @click="showInquiryModal = false" class="btn-secondary">Cancel</button>
                            <button type="submit" class="btn-primary">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import PageHeader from '../../Components/PageHeader.vue';

const page = usePage();

const props = defineProps({
    stats: Object,
    recent_contracts: Array,
    recent_payments: Array,
    featured_properties: Array,
    featured_projects: Array,
});

function goToProject(projectId) {
    router.get('/client/projects/' + projectId);
}

function openProperty(id) {
    router.get('/client/properties/' + id);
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

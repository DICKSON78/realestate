<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="page-head">
            <div class="page-head-main">
                <Link href="/branch/properties" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ property.name }}</h1>
                    <p class="page-subtitle">{{ property.property_id }} · {{ property.plot_number || 'No plot #' }}</p>
                </div>
            </div>
            <div class="page-head-actions">
                <Link :href="'/branch/properties/' + property.id + '/edit'" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex gap-6 border-b border-gray-200">
            <button v-for="t in tabs" :key="t.key" @click="activeTab = t.key"
                class="pb-3 text-sm font-semibold transition-all border-b-2 -mb-px"
                :class="activeTab === t.key ? 'text-maroon-800 border-maroon-800' : 'text-gray-500 border-transparent hover:text-gray-700'">
                <i :class="t.icon" class="mr-1.5"></i>{{ t.label }}
            </button>
        </div>

        <!-- Tab: Details -->
        <div v-if="activeTab === 'details'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-info-circle text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Property Details</h3>
                            <p class="section-subtitle-text">General property information</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
                            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Price</p><p class="text-sm font-bold text-gray-900 mt-0.5">{{ formatMoney(property.price) }}</p></div>
                            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Status</p><p class="mt-0.5"><span class="badge" :class="statusClass(property.status)">{{ property.status }}</span></p></div>
                            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Size</p><p class="text-sm font-bold text-gray-900 mt-0.5">{{ property.size ? property.size + ' ' + (property.size_unit || 'sqm') : '-' }}</p></div>
                            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Project</p><p class="text-sm font-bold text-gray-900 mt-0.5">{{ property.project?.name || '-' }}</p></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div><span class="text-gray-500">Plot Number</span><p class="font-semibold">{{ property.plot_number || '-' }}</p></div>
                            <div><span class="text-gray-500">Category</span><p class="font-semibold capitalize">{{ property.category }}</p></div>
                            <div><span class="text-gray-500">Type</span><p class="font-semibold">{{ property.property_type?.name || '-' }}</p></div>
                            <div><span class="text-gray-500">Listed By</span><p class="font-semibold">{{ property.listed_by?.name || '-' }}</p></div>
                            <div><span class="text-gray-500">Region</span><p class="font-semibold">{{ property.region }}</p></div>
                            <div><span class="text-gray-500">District</span><p class="font-semibold">{{ property.district || '-' }}</p></div>
                            <div><span class="text-gray-500">Ward</span><p class="font-semibold">{{ property.ward || '-' }}</p></div>
                            <div><span class="text-gray-500">Coordinates</span><p class="font-semibold text-xs font-mono">{{ property.latitude ? Number(property.latitude).toFixed(5) + ', ' + Number(property.longitude).toFixed(5) : '-' }}</p></div>
                            <div v-if="property.sold_at" class="col-span-2"><span class="text-gray-500">Sold Date</span><p class="font-semibold text-red-600">{{ property.sold_at }}</p></div>
                        </div>
                        <p v-if="property.description" class="text-sm text-gray-600 mt-4 leading-relaxed">{{ property.description }}</p>
                    </div>
                </div>
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-map text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Location Map</h3>
                            <p class="section-subtitle-text">Property location and boundary</p>
                        </div>
                        <div class="flex gap-2 ml-auto">
                            <template v-if="!drawMode && !hasDrawnPolygon">
                                <button @click="toggleDrawMode"
                                    class="text-xs font-medium px-3 py-1.5 rounded-lg transition-all bg-gray-100 text-gray-600 hover:bg-gray-200">
                                    <i class="fas fa-draw-polygon mr-1"></i> Draw Boundary
                                </button>
                            </template>
                            <template v-else>
                                <button @click="undoBoundary"
                                    class="text-xs font-medium px-3 py-1.5 rounded-lg transition-all bg-gray-100 text-gray-600 hover:bg-gray-200">
                                    <i class="fas fa-undo mr-1"></i> Undo
                                </button>
                                <button @click="saveBoundary"
                                    class="text-xs font-medium px-3 py-1.5 rounded-lg transition-all bg-maroon-800 text-white hover:bg-maroon-700">
                                    <i class="fas fa-save mr-1"></i> Save Boundary
                                </button>
                            </template>
                            <a v-if="property.latitude" :href="`https://www.google.com/maps/dir/?api=1&destination=${property.latitude},${property.longitude}`" target="_blank"
                                class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">
                                <i class="fas fa-location-arrow mr-1"></i> Directions
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div ref="detailMapRef" class="h-[350px] rounded-lg z-0"></div>
                        <p v-if="!property.latitude" class="text-xs text-gray-400 mt-2 text-center">No coordinates set for this property.</p>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-user-tie text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Assigned Agents</h3>
                            <p class="section-subtitle-text">Agents responsible for this property</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <div v-if="property.assignments?.length" class="space-y-2">
                            <div v-for="a in property.assignments" :key="a.id" class="flex items-center justify-between p-2.5 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ a.employee?.first_name }} {{ a.employee?.last_name }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ a.role.replace('_', ' ') }}</p>
                                </div>
                                <button @click="removeAssignment(a.id)" class="text-red-400 hover:text-red-600 text-xs"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                        <p v-else class="text-sm text-gray-400 text-center py-3">No agents assigned</p>
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <div class="flex gap-2">
                                <select v-model="assignForm.employee_id" class="flex-1 text-xs border border-gray-300 rounded-lg px-2 py-1.5">
                                    <option value="">Select agent...</option>
                                    <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.first_name }} {{ e.last_name }} ({{ e.position }})</option>
                                </select>
                            </div>
                            <div class="flex gap-2 mt-2">
                                <button v-for="r in roles" :key="r.value" @click="assignAgent(r.value)"
                                    class="flex-1 text-xs font-medium py-1.5 rounded-lg transition-all"
                                    :class="assignForm.role === r.value ? 'bg-maroon-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                                    {{ r.label }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-red-100">
                            <i class="fas fa-file-alt text-red-600"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Documents</h3>
                            <p class="section-subtitle-text">Property documents and files</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <div v-if="property.property_documents?.length" class="space-y-2">
                            <div v-for="d in property.property_documents" :key="d.id" class="flex items-center justify-between p-2.5 bg-gray-50 rounded-lg">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fas fa-file-pdf text-red-400 text-xs"></i>
                                        <a :href="'/storage/' + d.file_path" target="_blank" class="text-sm font-medium text-gray-900 hover:text-maroon-800 truncate">{{ d.name }}</a>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ d.document_type.replace('_', ' ') }} · {{ d.uploader?.name }} · {{ timeAgo(d.created_at) }}</p>
                                </div>
                                <button @click="deleteDocument(d.id)" class="text-red-300 hover:text-red-500 ml-2"><i class="fas fa-trash text-xs"></i></button>
                            </div>
                        </div>
                        <p v-else class="text-sm text-gray-400 text-center py-3">No documents uploaded</p>
                        <button @click="showDocModal = true" class="mt-3 w-full py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-all">
                            <i class="fas fa-upload mr-1"></i> Upload Document
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Offers -->
        <div v-if="activeTab === 'offers'" class="space-y-4">
            <div v-if="property.offers?.length">
                <div v-for="o in property.offers" :key="o.id" class="section-card p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-gray-900">{{ formatMoney(o.offered_price) }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                    :class="offerStatusClass(o.status)">
                                    {{ o.status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">by {{ o.client?.first_name }} {{ o.client?.last_name }} · {{ timeAgo(o.created_at) }}</p>
                            <p v-if="o.client_notes" class="text-sm text-gray-600 mt-2 italic">"{{ o.client_notes }}"</p>
                            <p v-if="o.counter_price" class="text-sm text-gray-700 mt-1"><span class="font-medium">Counter:</span> {{ formatMoney(o.counter_price) }}</p>
                            <p v-if="o.agent_notes" class="text-sm text-gray-600 mt-1">Note: {{ o.agent_notes }}</p>
                            <p v-if="o.responded_at" class="text-xs text-gray-400 mt-1">Responded by {{ o.responder?.name }} · {{ timeAgo(o.responded_at) }}</p>
                        </div>
                        <div v-if="o.status === 'pending'" class="flex gap-2">
                            <button @click="respondOffer(o.id, 'accepted')" class="px-3 py-1.5 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Accept</button>
                            <button @click="showCounter(o)" class="px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100">Counter</button>
                            <button @click="respondOffer(o.id, 'rejected')" class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 rounded-lg hover:bg-red-100">Reject</button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-16">
                <i class="fas fa-hand-holding-usd text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-sm">No offers yet for this property.</p>
            </div>
        </div>

        <!-- Tab: Price History -->
        <div v-if="activeTab === 'price_history'" class="space-y-3">
            <div v-if="property.price_history?.length">
                <div v-for="h in property.price_history" :key="h.id" class="section-card p-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span v-if="h.old_price" class="text-sm text-gray-400 line-through">{{ formatMoney(h.old_price) }}</span>
                            <i class="fas fa-arrow-right text-xs text-gray-300"></i>
                            <span class="text-sm font-bold text-maroon-800">{{ formatMoney(h.new_price) }}</span>
                        </div>
                        <p v-if="h.reason" class="text-xs text-gray-500 mt-0.5">{{ h.reason }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ h.changer?.name }} · {{ timeAgo(h.created_at) }}</p>
                    </div>
                    <span v-if="h.old_price && h.new_price > h.old_price" class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+{{ ((h.new_price - h.old_price) / h.old_price * 100).toFixed(1) }}%</span>
                    <span v-else-if="h.old_price && h.new_price < h.old_price" class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded">{{ ((h.new_price - h.old_price) / h.old_price * 100).toFixed(1) }}%</span>
                </div>
            </div>
            <div v-else class="text-center py-16">
                <i class="fas fa-chart-line text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-sm">Price history will be recorded automatically when price changes.</p>
            </div>
        </div>

        <!-- Tab: Activity Log -->
        <div v-if="activeTab === 'activity_log'" class="space-y-3">
            <div v-if="property.activity_logs?.length" class="space-y-2">
                <div v-for="log in property.activity_logs" :key="log.id" class="section-card p-4 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                        :class="iconBg(log.action)">
                        <i :class="iconClass(log.action)" class="text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ log.description }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ log.user?.name || 'System' }} · {{ timeAgo(log.created_at) }}</p>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-16">
                <i class="fas fa-history text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-sm">No activity logged yet for this property.</p>
            </div>
        </div>

        <!-- Upload Document Modal -->
        <Teleport to="body">
            <div v-if="showDocModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showDocModal = false">
                <div class="fixed inset-0 bg-black/40"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Upload Document</h3>
                    <form @submit.prevent="uploadDocument" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-1">Document Type</label>
                            <select v-model="docForm.document_type" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
                                <option value="">Select type...</option>
                                <option value="title_deed">Title Deed</option>
                                <option value="survey_plan">Survey Plan</option>
                                <option value="site_plan">Site Plan</option>
                                <option value="map">Map</option>
                                <option value="agreement">Agreement</option>
                                <option value="valuation_report">Valuation Report</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-1">Name</label>
                            <input v-model="docForm.name" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm" placeholder="e.g. Title Deed - Plot A01">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-1">File (PDF, DOC, JPG, PNG)</label>
                            <input ref="fileInput" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required class="w-full text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-1">Notes (optional)</label>
                            <textarea v-model="docForm.notes" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm" rows="2"></textarea>
                        </div>
                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" @click="showDocModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- Counter Offer Modal -->
        <Teleport to="body">
            <div v-if="showCounterModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showCounterModal = false">
                <div class="fixed inset-0 bg-black/40"></div>
                <div class="relative bg-white rounded-2xl w-full max-w-md p-6 z-10 shadow-xl">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Counter Offer</h3>
                    <p class="text-sm text-gray-500 mb-4">Client offered <strong>{{ formatMoney(counterOffer.offered_price) }}</strong></p>
                    <form @submit.prevent="submitCounter" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-1">Your Counter Price</label>
                            <input v-model="counterForm.counter_price" type="number" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-1">Notes</label>
                            <textarea v-model="counterForm.agent_notes" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm" rows="2"></textarea>
                        </div>
                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" @click="showCounterModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">Submit Counter</button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import { formatMoney, statusClass, timeAgo } from '../../helpers.js';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-draw';
import 'leaflet-draw/dist/leaflet.draw.css';

const props = defineProps({ property: Object, employees: Array });

const activeTab = ref('details');
const tabs = [
    { key: 'details', label: 'Details', icon: 'fas fa-info-circle' },
    { key: 'offers', label: 'Offers', icon: 'fas fa-hand-holding-usd' },
    { key: 'price_history', label: 'Price History', icon: 'fas fa-chart-line' },
    { key: 'activity_log', label: 'Activity Log', icon: 'fas fa-history' },
];

const detailMapRef = ref(null);
const drawMode = ref(false);
let detailMap = null;
let drawnItems = null;

const hasDrawnPolygon = computed(() => drawnItems?.getLayers().length > 0);

function iconBg(action) {
    const map = { created: 'bg-green-100', updated: 'bg-blue-100', deleted: 'bg-red-100', document: 'bg-purple-100', assignment: 'bg-orange-100', offer: 'bg-yellow-100', boundary: 'bg-teal-100' };
    return map[action] || 'bg-gray-100';
}
function iconClass(action) {
    const map = { created: 'fas fa-plus-circle text-green-600', updated: 'fas fa-pen text-blue-600', deleted: 'fas fa-trash text-red-600', document: 'fas fa-file text-purple-600', assignment: 'fas fa-user-tag text-orange-600', offer: 'fas fa-hand-holding-usd text-yellow-600', boundary: 'fas fa-draw-polygon text-teal-600' };
    return map[action] || 'fas fa-circle text-gray-400';
}

onMounted(async () => {
    await nextTick();
    initDetailMap();
});

function initDetailMap() {
    if (!detailMapRef.value || !props.property.latitude) return;

    detailMap = L.map(detailMapRef.value).setView(
        [props.property.latitude, props.property.longitude], 16
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(detailMap);

    const marker = L.marker([props.property.latitude, props.property.longitude]).addTo(detailMap);
    const dirs = `https://www.google.com/maps/dir/?api=1&destination=${props.property.latitude},${props.property.longitude}`;
    marker.bindPopup(`<b>${props.property.plot_number || props.property.name}</b><br>${formatMoney(props.property.price)}<br><a href="${dirs}" target="_blank" style="display:inline-block;margin-top:6px;padding:4px 10px;background:#00225f;color:#fff;border-radius:4px;text-decoration:none;font-size:11px;">\u{1F4CD} Directions</a>`);

    drawnItems = new L.FeatureGroup();
    detailMap.addLayer(drawnItems);

    const bounds = props.property.boundary_coordinates;
    if (bounds && bounds.length >= 3) {
        const poly = L.polygon(bounds, { color: '#d4a017', weight: 2, fillOpacity: 0.15 });
        drawnItems.addLayer(poly);
        detailMap.fitBounds(bounds, { padding: [20, 20] });
    }
}

function toggleDrawMode() {
    if (!detailMap) return;
    drawnItems.clearLayers();
    drawMode.value = true;

    const drawControl = new L.Draw.Polygon(detailMap, {
        shapeOptions: { color: '#d4a017', weight: 2, fillOpacity: 0.15 },
    });
    drawControl.enable();

    detailMap.on(L.Draw.Event.CREATED, (e) => {
        drawnItems.addLayer(e.layer);
        drawControl.disable();
        drawMode.value = false;
    });
}

function undoBoundary() {
    drawnItems.clearLayers();
    drawMode.value = false;
}

async function saveBoundary() {
    const layers = drawnItems.getLayers();
    if (!layers.length) { drawMode.value = false; return; }

    const latlngs = layers[0].getLatLngs()[0];
    const coords = latlngs.map(ll => [ll.lat, ll.lng]);

    if (coords.length < 3) { drawMode.value = false; return; }

    router.put(`/branch/properties/${props.property.id}/boundary`, {
        boundary_coordinates: coords,
    }, {
        preserveScroll: true,
        onSuccess: () => { drawMode.value = false; },
        onError: () => { drawMode.value = false; },
    });
}

// ─── Documents ───

const showDocModal = ref(false);
const fileInput = ref(null);
const docForm = ref({ document_type: '', name: '', notes: '' });

function uploadDocument() {
    const formData = new FormData();
    formData.append('document_type', docForm.value.document_type);
    formData.append('name', docForm.value.name);
    formData.append('notes', docForm.value.notes);
    formData.append('file', fileInput.value.files[0]);

    router.post(`/branch/properties/${props.property.id}/documents`, formData, {
        preserveScroll: true,
        onSuccess: () => { showDocModal.value = false; docForm.value = { document_type: '', name: '', notes: '' }; },
    });
}

function deleteDocument(id) {
    if (confirm('Delete this document?')) {
        router.delete(`/branch/properties/documents/${id}`, { preserveScroll: true });
    }
}

// ─── Agent Assignments ───

const assignForm = ref({ employee_id: '', role: 'listing_agent' });
const roles = [
    { value: 'listing_agent', label: 'Listing Agent' },
    { value: 'selling_agent', label: 'Selling Agent' },
    { value: 'co_agent', label: 'Co-Agent' },
];

function assignAgent(role) {
    assignForm.value.role = role;
    if (!assignForm.value.employee_id) return;
    router.post(`/branch/properties/${props.property.id}/assignments`, assignForm.value, {
        preserveScroll: true,
        onSuccess: () => { assignForm.value.employee_id = ''; },
    });
}

function removeAssignment(id) {
    if (confirm('Remove this agent assignment?')) {
        router.delete(`/branch/properties/assignments/${id}`, { preserveScroll: true });
    }
}

// ─── Offers ───

const showCounterModal = ref(false);
const counterOffer = ref(null);
const counterForm = ref({ counter_price: '', agent_notes: '' });

function showCounter(offer) {
    counterOffer.value = offer;
    counterForm.value = { counter_price: offer.offered_price, agent_notes: '' };
    showCounterModal.value = true;
}

function respondOffer(id, status) {
    if (status === 'accepted' && !confirm('Accept this offer? This may trigger a contract.')) return;
    if (status === 'rejected' && !confirm('Reject this offer?')) return;

    router.post(`/branch/properties/offers/${id}/respond`, {
        status,
        agent_notes: '',
    }, { preserveScroll: true });
}

function submitCounter() {
    router.post(`/branch/properties/offers/${counterOffer.value.id}/respond`, {
        status: 'countered',
        counter_price: counterForm.value.counter_price,
        agent_notes: counterForm.value.agent_notes,
    }, {
        preserveScroll: true,
        onSuccess: () => { showCounterModal.value = false; },
    });
}

function offerStatusClass(s) {
    const map = { pending: 'bg-yellow-100 text-yellow-800', accepted: 'bg-green-100 text-green-800', rejected: 'bg-red-100 text-red-800', countered: 'bg-blue-100 text-blue-800', withdrawn: 'bg-gray-100 text-gray-600' };
    return map[s] || 'bg-gray-100 text-gray-600';
}
</script>

<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="page-head">
            <div class="page-head-main">
                <Link href="/branch/projects" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ project.name }}</h1>
                    <p class="page-subtitle">{{ project.region }}, {{ project.district }}</p>
                </div>
            </div>
            <div class="page-head-actions">
                <Link :href="'/branch/projects/' + project.id + '/edit'" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p><p class="text-xs text-gray-500 font-semibold uppercase mt-1">Total Plots</p></div>
                    <div class="stat-icon bg-blue-100 text-blue-600"><i class="fas fa-th"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-green-600">{{ stats.available }}</p><p class="text-xs text-gray-500 font-semibold uppercase mt-1">Available</p></div>
                    <div class="stat-icon bg-green-100 text-green-600"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-yellow-600">{{ stats.reserved }}</p><p class="text-xs text-gray-500 font-semibold uppercase mt-1">Reserved</p></div>
                    <div class="stat-icon bg-yellow-100 text-yellow-600"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-2xl font-bold text-red-600">{{ stats.sold }}</p><p class="text-xs text-gray-500 font-semibold uppercase mt-1">Sold</p></div>
                    <div class="stat-icon bg-red-100 text-red-600"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
        </div>

        <!-- Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Left: Slot Panel -->
            <div class="lg:col-span-1 space-y-4">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-th-large text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Slots</h3>
                            <p class="section-subtitle-text">{{ plots.length }} total plots</p>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="relative mb-3">
                            <i class="fas fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                            <input v-model="searchQuery" @input="onSearchInput" class="w-full pl-7 pr-2 py-1.5 text-xs border border-gray-200 rounded-lg focus:ring-1 focus:ring-maroon-500 focus:border-maroon-500" placeholder="Search plot # or name...">
                        </div>
                        <div class="space-y-1 max-h-[500px] overflow-y-auto">
                            <div v-for="p in filteredPlots" :key="p.id" @click="flyToPlot(p)"
                                class="flex items-center justify-between px-2.5 py-2 rounded-lg cursor-pointer transition-all"
                                :class="selectedPlotId === p.id ? 'bg-maroon-50 border border-maroon-200' : 'hover:bg-gray-50 border border-transparent'">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-2 h-2 rounded-full flex-shrink-0" :class="statusDot(p.status)"></div>
                                    <span class="text-xs font-semibold text-gray-900 truncate">{{ p.plot_number || p.name }}</span>
                                </div>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium flex-shrink-0" :class="statusBadge(p.status)">{{ p.status }}</span>
                            </div>
                            <div v-if="!filteredPlots.length" class="text-center py-6 text-gray-400 text-xs">
                                <i class="fas fa-search text-lg block mb-1"></i>
                                No plots match your search
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project Info + Agents -->
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-gold-100">
                            <i class="fas fa-info-circle text-gold-700"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Project Details</h3>
                            <p class="section-subtitle-text">Info and assigned agents</p>
                        </div>
                    </div>
                    <div class="p-4">
                        <dl class="space-y-1.5 text-xs">
                            <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd><span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium" :class="statusClass(project.status)">{{ project.status }}</span></dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Region</dt><dd class="font-medium">{{ project.region }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">District</dt><dd class="font-medium">{{ project.district }}</dd></div>
                            <div v-if="project.ward" class="flex justify-between"><dt class="text-gray-500">Ward</dt><dd class="font-medium">{{ project.ward }}</dd></div>
                        </dl>
                        <div class="border-t border-gray-100 mt-3 pt-3">
                            <h4 class="text-xs font-bold text-gray-900 mb-2"><i class="fas fa-user-tie text-maroon-600 mr-1"></i>Agents</h4>
                            <div v-if="project.assignments?.length" class="space-y-1">
                                <div v-for="a in project.assignments" :key="a.id" class="flex items-center justify-between py-1 px-2 bg-gray-50 rounded-lg">
                                    <div><p class="text-xs font-semibold text-gray-900">{{ a.employee?.first_name }} {{ a.employee?.last_name }}</p><p class="text-[10px] text-gray-500 capitalize">{{ a.role.replace('_', ' ') }}</p></div>
                                    <button @click="removePrjAssignment(a.id)" class="text-red-400 hover:text-red-600 text-[10px]"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <p v-else class="text-[10px] text-gray-400 py-1 text-center">No agents assigned</p>
                            <div class="mt-2 pt-2 border-t border-gray-100">
                                <select v-model="prjAssignForm.employee_id" class="w-full text-[10px] border border-gray-200 rounded-lg px-2 py-1.5 mb-1.5">
                                    <option value="">Select agent...</option>
                                    <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.first_name }} {{ e.last_name }}</option>
                                </select>
                                <div class="flex gap-1">
                                    <button v-for="r in roles" :key="r.value" @click="assignPrjAgent(r.value)" class="flex-1 text-[10px] font-medium py-1 rounded-lg transition-all" :class="prjAssignForm.role === r.value ? 'bg-maroon-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">{{ r.label }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Map Area -->
            <div class="lg:col-span-3 space-y-4">
                <!-- Plot Detail Bar -->
                <div v-if="selectedPlot" class="section-card p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-900">{{ selectedPlot.plot_number || selectedPlot.name }}</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium" :class="statusBadge(selectedPlot.status)">{{ selectedPlot.status }}</span>
                            <span class="text-maroon-800 font-bold text-sm">{{ formatMoney(selectedPlot.price) }}</span>
                            <a v-if="selectedPlot.latitude" :href="navigateUrl(selectedPlot)" target="_blank" class="text-blue-600 hover:text-blue-800 ml-2 text-xs"><i class="fas fa-location-arrow"></i> Navigate</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link :href="'/branch/properties/' + selectedPlot.id" class="text-xs font-medium text-maroon-800 hover:text-maroon-600"><i class="fas fa-external-link-alt mr-1"></i>Details</Link>
                            <button @click="selectedPlotId = null; clearHighlight()" class="text-gray-400 hover:text-gray-600 text-xs"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-3 mt-2 text-xs text-gray-600">
                        <div><span class="text-gray-400">Size:</span> {{ selectedPlot.size ? selectedPlot.size + ' ' + (selectedPlot.size_unit || 'sqm') : '-' }}</div>
                        <div><span class="text-gray-400">Type:</span> {{ selectedPlot.type || selectedPlot.category || '-' }}</div>
                        <div><span class="text-gray-400">Coords:</span> {{ selectedPlot.latitude ? Number(selectedPlot.latitude).toFixed(5) + ', ' + Number(selectedPlot.longitude).toFixed(5) : '-' }}</div>
                    </div>
                </div>

                <!-- Map Actions -->
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="flex items-center gap-2">
                        <!-- Upload map image -->
                        <label class="text-xs font-medium text-maroon-700 bg-maroon-50 hover:bg-maroon-100 px-3 py-1.5 rounded-lg cursor-pointer transition-all" :class="{'opacity-50 pointer-events-none': settingCorners}">
                            <i class="fas fa-upload mr-1"></i> {{ project.map_image_path ? 'Change Map' : 'Upload Map Image' }}
                            <input type="file" accept="image/*" @change="uploadMapImage" class="hidden">
                        </label>
                        <button v-if="project.map_image_path" @click="removeMapImage" class="text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-all">
                            <i class="fas fa-trash mr-1"></i> Remove
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <!-- Corners mode -->
                        <button v-if="project.map_image_path && !project.map_corners && !settingCorners" @click="startSetCorners" class="text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-all">
                            <i class="fas fa-crosshairs mr-1"></i> Set Map Position
                        </button>
                        <template v-if="settingCorners">
                            <span class="text-xs text-gray-600"><i class="fas fa-mouse-pointer text-blue-500 mr-1"></i>{{ cornerStep === 1 ? 'Click SW corner on map' : 'Click NE corner on map' }}</span>
                            <button @click="cancelSetCorners" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-all">Cancel</button>
                        </template>
                        <!-- Adjust / Save corners -->
                        <template v-if="project.map_image_path && project.map_corners && !settingCorners">
                            <button @click="startAdjustCorners" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-all">
                                <i class="fas fa-arrows-alt mr-1"></i> Adjust Corners
                            </button>
                        </template>
                        <template v-if="adjustingCorners">
                            <span class="text-xs text-gray-600">Drag markers to adjust position</span>
                            <button @click="saveCorners" class="text-xs font-medium text-green-600 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-all">
                                <i class="fas fa-check mr-1"></i> Save
                            </button>
                            <button @click="cancelAdjustCorners" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-all">Cancel</button>
                        </template>
                    </div>
                </div>

                <!-- Map -->
                <div class="section-card p-1">
                    <div v-if="showMap" ref="mapContainer" class="h-[550px] rounded-lg z-0"></div>
                    <div v-else class="flex items-center justify-center h-[300px] text-gray-400 text-sm">
                        <div class="text-center"><i class="fas fa-map-marked-alt text-3xl block mb-2"></i>No plots with coordinates yet. Add plots or upload a map image.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const props = defineProps({ project: Object, plots: Array, stats: Object, employees: Array });

const mapContainer = ref(null);
const searchQuery = ref('');
const selectedPlotId = ref(null);
const settingCorners = ref(false);
const adjustingCorners = ref(false);
const cornerStep = ref(1);

let map = null;
let imageOverlay = null;
let plotLayers = [];
let cornerSW = null;
let cornerNE = null;
let swMarker = null;
let neMarker = null;
let cornerGuide = null;

// ── Agent Assignments ──
const prjAssignForm = ref({ employee_id: '', role: 'listing_agent' });
const roles = [
    { value: 'listing_agent', label: 'Listing' },
    { value: 'selling_agent', label: 'Selling' },
    { value: 'co_agent', label: 'Co-Agent' },
];
function assignPrjAgent(role) {
    prjAssignForm.value.role = role;
    if (!prjAssignForm.value.employee_id) return;
    router.post(`/branch/projects/${props.project.id}/assignments`, prjAssignForm.value, {
        preserveScroll: true,
        onSuccess: () => { prjAssignForm.value.employee_id = ''; },
    });
}
function removePrjAssignment(id) {
    if (confirm('Remove this agent?')) router.delete(`/branch/projects/assignments/${id}`, { preserveScroll: true });
}

// ── Plot helpers ──
const filteredPlots = computed(() => {
    if (!searchQuery.value) return props.plots;
    const q = searchQuery.value.toLowerCase();
    return props.plots.filter(p => (p.plot_number && p.plot_number.toLowerCase().includes(q)) || (p.name && p.name.toLowerCase().includes(q)));
});
const selectedPlot = computed(() => props.plots.find(p => p.id === selectedPlotId.value));
const plotsWithCoords = computed(() => props.plots.filter(p => p.latitude && p.longitude));
const showMap = computed(() => plotsWithCoords.value.length > 0 || props.project.map_image_path);

// ── Map Init ──
onMounted(async () => {
    await nextTick();
    if (!mapContainer.value) return;
    initMap();
});

function initMap() {
    const center = [-6.7924, 39.2083];
    map = L.map(mapContainer.value).setView(center, 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OSM',
        maxZoom: 19,
    }).addTo(map);

    // Image overlay
    if (props.project.map_image_path && props.project.map_corners) {
        const corners = props.project.map_corners;
        imageOverlay = L.imageOverlay('/storage/' + props.project.map_image_path, corners, { opacity: 0.7 }).addTo(map);
        map.fitBounds(corners, { padding: [20, 20] });
    } else if (props.project.map_image_path) {
        // Image exists but no corners yet — just center on project area
        const approx = plotsWithCoords.value.length ? plotsWithCoords.value[0] : null;
        if (approx) map.setView([approx.latitude, approx.longitude], 15);
    }

    renderPlots();

    // Click handler for setting corners
    map.on('click', onMapClick);
}

// ── Plots ──
function renderPlots() {
    plotLayers.forEach(l => map?.removeLayer(l));
    plotLayers = [];
    const bounds = [];

    plotsWithCoords.value.forEach(p => {
        let layer;
        if (p.boundary_coordinates && p.boundary_coordinates.length >= 3) {
            layer = L.polygon(p.boundary_coordinates, { color: statusColor(p.status), weight: 2, fillOpacity: 0.2 });
            p.boundary_coordinates.forEach(c => bounds.push(c));
        } else {
            layer = L.circleMarker([p.latitude, p.longitude], { radius: 8, color: statusColor(p.status), fillOpacity: 0.8 });
            bounds.push([p.latitude, p.longitude]);
        }
        layer.bindPopup(popupHtml(p));
        layer.on('click', () => { selectedPlotId.value = p.id; highlightPlot(p.id); });
        layer._plotId = p.id;
        layer.addTo(map);
        plotLayers.push(layer);
    });

    if (bounds.length && !imageOverlay) map.fitBounds(bounds, { padding: [30, 30] });
}

function popupHtml(p) {
    const size = p.size ? p.size + ' ' + (p.size_unit || 'sqm') + '<br>' : '';
    return `
        <div style="min-width:160px">
            <b style="font-size:13px">${p.plot_number || p.name}</b><br>
            <span style="font-size:11px;color:#666">${size}${formatMoney(p.price)}</span><br>
            <span style="display:inline-block;margin-top:4px;padding:2px 8px;border-radius:4px;font-size:10px;font-weight:600;background:${statusBg(p.status)};color:${statusText(p.status)}">${p.status}</span><br>
            <a href="/branch/properties/${p.id}" style="display:inline-block;margin-top:6px;padding:3px 8px;background:#541A1A;color:#fff;border-radius:4px;text-decoration:none;font-size:10px;">Details</a>
        </div>
    `;
}

function flyToPlot(p) {
    selectedPlotId.value = p.id;
    if (!map) return;
    if (p.boundary_coordinates?.length >= 3) {
        map.fitBounds(p.boundary_coordinates, { padding: [50, 50] });
    } else if (p.latitude) {
        map.setView([p.latitude, p.longitude], 17);
    }
    highlightPlot(p.id);
}

function highlightPlot(id) {
    plotLayers.forEach(l => {
        const s = l._plotId === id ? { weight: 4, fillOpacity: 0.35 } : { weight: 2, fillOpacity: 0.2 };
        const orig = plotsWithCoords.value.find(p => p.id === l._plotId);
        if (orig) Object.assign(s, { color: statusColor(orig.status) });
        l.setStyle(s);
    });
}

function clearHighlight() { highlightPlot(null); }

function onSearchInput() {
    if (filteredPlots.value.length === 1) flyToPlot(filteredPlots.value[0]);
}

// ── Map Image Upload ──
async function uploadMapImage(e) {
    const file = e.target.files[0];
    if (!file) return;
    const formData = new FormData();
    formData.append('map_image', file);
    router.post(`/branch/projects/${props.project.id}/map-image`, formData, {
        preserveScroll: true,
        onSuccess: () => { window.location.reload(); },
    });
}

function removeMapImage() {
    if (!confirm('Remove the map image?')) return;
    router.delete(`/branch/projects/${props.project.id}/map-image`, { preserveScroll: true, onSuccess: () => { window.location.reload(); } });
}

// ── Set Corners (interactive) ──
function startSetCorners() {
    settingCorners.value = true;
    cornerStep.value = 1;
    cornerSW = null;
    cornerNE = null;
    map.getContainer().style.cursor = 'crosshair';
}

function cancelSetCorners() {
    settingCorners.value = false;
    map.getContainer().style.cursor = '';
    if (swMarker) { map.removeLayer(swMarker); swMarker = null; }
    if (neMarker) { map.removeLayer(neMarker); neMarker = null; }
    if (cornerGuide) { map.removeLayer(cornerGuide); cornerGuide = null; }
    cornerSW = null;
    cornerNE = null;
}

function onMapClick(e) {
    if (!settingCorners.value && !adjustingCorners.value) return;
    if (adjustingCorners.value) return; // markers are draggable

    const latlng = e.latlng;
    if (cornerStep.value === 1) {
        // Place SW marker
        cornerSW = latlng;
        if (swMarker) map.removeLayer(swMarker);
        swMarker = L.marker(latlng, {
            draggable: false,
            icon: L.divIcon({
                className: '',
                html: '<div style="background:#00225f;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:bold;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="fas fa-arrows-alt" style="font-size:11px"></i></div>',
                iconSize: [28, 28],
                iconAnchor: [14, 14],
            })
        }).addTo(map).bindTooltip('SW Corner', { permanent: true, direction: 'top', offset: [0, -16], className: 'corner-tooltip' });

        cornerStep.value = 2;
    } else {
        // Place NE marker
        cornerNE = latlng;
        if (neMarker) map.removeLayer(neMarker);
        neMarker = L.marker(latlng, {
            draggable: false,
            icon: L.divIcon({
                className: '',
                html: '<div style="background:#d71a20;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:bold;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="fas fa-arrows-alt" style="font-size:11px"></i></div>',
                iconSize: [28, 28],
                iconAnchor: [14, 14],
            })
        }).addTo(map).bindTooltip('NE Corner', { permanent: true, direction: 'top', offset: [0, -16], className: 'corner-tooltip' });

        // Create/update image overlay
        const bounds = [cornerSW, cornerNE];
        if (imageOverlay) map.removeLayer(imageOverlay);
        imageOverlay = L.imageOverlay('/storage/' + props.project.map_image_path, bounds, { opacity: 0.7 }).addTo(map);
        map.fitBounds(bounds, { padding: [20, 20] });

        // Guide rectangle
        if (cornerGuide) map.removeLayer(cornerGuide);
        cornerGuide = L.rectangle(bounds, { color: '#00225f', weight: 2, fill: false, dashArray: '6, 4' }).addTo(map);

        // Save
        saveCornersToServer(bounds);
    }
}

// ── Adjust Corners (draggable markers) ──
function startAdjustCorners() {
    adjustingCorners.value = true;
    const c = props.project.map_corners;
    cornerSW = L.latLng(c[0]);
    cornerNE = L.latLng(c[1]);

    if (swMarker) map.removeLayer(swMarker);
    swMarker = L.marker(cornerSW, {
        draggable: true,
        icon: L.divIcon({
            className: '',
            html: '<div style="background:#00225f;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:bold;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="fas fa-arrows-alt" style="font-size:11px"></i></div>',
            iconSize: [28, 28],
            iconAnchor: [14, 14],
        })
    }).addTo(map).bindTooltip('SW', { permanent: true, direction: 'top', offset: [0, -16], className: 'corner-tooltip' });

    if (neMarker) map.removeLayer(neMarker);
    neMarker = L.marker(cornerNE, {
        draggable: true,
        icon: L.divIcon({
            className: '',
            html: '<div style="background:#d71a20;color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:bold;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="fas fa-arrows-alt" style="font-size:11px"></i></div>',
            iconSize: [28, 28],
            iconAnchor: [14, 14],
        })
    }).addTo(map).bindTooltip('NE', { permanent: true, direction: 'top', offset: [0, -16], className: 'corner-tooltip' });

    if (cornerGuide) map.removeLayer(cornerGuide);
    cornerGuide = L.rectangle([cornerSW, cornerNE], { color: '#00225f', weight: 2, fill: false, dashArray: '6, 4' }).addTo(map);

    swMarker.on('drag', updateOverlayFromDrag);
    neMarker.on('drag', updateOverlayFromDrag);
    map.getContainer().style.cursor = 'grab';
}

function updateOverlayFromDrag() {
    const sw = swMarker.getLatLng();
    const ne = neMarker.getLatLng();
    const bounds = [sw, ne];
    if (imageOverlay) map.removeLayer(imageOverlay);
    imageOverlay = L.imageOverlay('/storage/' + props.project.map_image_path, bounds, { opacity: 0.7 }).addTo(map);
    if (cornerGuide) map.removeLayer(cornerGuide);
    cornerGuide = L.rectangle(bounds, { color: '#00225f', weight: 2, fill: false, dashArray: '6, 4' }).addTo(map);
    cornerSW = sw;
    cornerNE = ne;
}

function saveCorners() {
    const bounds = [cornerSW, cornerNE];
    saveCornersToServer(bounds);
}

function saveCornersToServer(bounds) {
    const formData = new FormData();
    formData.append('map_corners', JSON.stringify(bounds));
    formData.append('_method', 'POST');
    router.post(`/branch/projects/${props.project.id}/map-image`, formData, {
        preserveScroll: true,
        onSuccess: () => {
            settingCorners.value = false;
            adjustingCorners.value = false;
            map.getContainer().style.cursor = '';
            cornerSW = null;
            cornerNE = null;
            if (swMarker) { map.removeLayer(swMarker); swMarker = null; }
            if (neMarker) { map.removeLayer(neMarker); neMarker = null; }
            if (cornerGuide) { map.removeLayer(cornerGuide); cornerGuide = null; }
            window.location.reload();
        },
    });
}

function cancelAdjustCorners() {
    adjustingCorners.value = false;
    map.getContainer().style.cursor = '';
    if (swMarker) { map.removeLayer(swMarker); swMarker = null; }
    if (neMarker) { map.removeLayer(neMarker); neMarker = null; }
    if (cornerGuide) { map.removeLayer(cornerGuide); cornerGuide = null; }
    // Re-render image from project props
    if (imageOverlay) map.removeLayer(imageOverlay);
    imageOverlay = null;
    if (props.project.map_image_path && props.project.map_corners) {
        imageOverlay = L.imageOverlay('/storage/' + props.project.map_image_path, props.project.map_corners, { opacity: 0.7 }).addTo(map);
    }
    cornerSW = null;
    cornerNE = null;
}

// ── Visual helpers ──
function statusColor(s) {
    return s === 'available' ? '#16a34a' : s === 'sold' ? '#dc2626' : s === 'reserved' ? '#ca8a04' : '#6b7280';
}
function statusBg(s) {
    return s === 'available' ? '#dcfce7' : s === 'sold' ? '#fee2e2' : s === 'reserved' ? '#fef9c3' : '#f3f4f6';
}
function statusText(s) {
    return s === 'available' ? '#166534' : s === 'sold' ? '#991b1b' : s === 'reserved' ? '#854d0e' : '#374151';
}
function statusDot(s) {
    return s === 'available' ? 'bg-green-500' : s === 'sold' ? 'bg-red-500' : s === 'reserved' ? 'bg-yellow-500' : 'bg-gray-400';
}
function statusBadge(s) {
    return s === 'available' ? 'bg-green-100 text-green-800' : s === 'sold' ? 'bg-red-100 text-red-800' : s === 'reserved' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-600';
}
function navigateUrl(p) {
    return `https://www.google.com/maps/dir/?api=1&destination=${p.latitude},${p.longitude}`;
}
</script>

<style>
.corner-tooltip {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    font-weight: 700 !important;
    font-size: 10px !important;
    color: #00225f !important;
    text-shadow: 0 0 4px #fff, 0 0 4px #fff, 0 0 4px #fff;
}
.corner-tooltip::before { display: none !important; }
</style>

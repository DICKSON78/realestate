<template>
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-bold text-maroon-800">Property Map</h1>
                <p class="text-sm text-gray-500">{{ filteredProperties.length }} properties mapped</p>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden bg-maroon-800 text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 shadow-md hover:bg-maroon-700 transition-all">
                <i class="fas" :class="sidebarOpen ? 'fa-times' : 'fa-filter'"></i>
                {{ sidebarOpen ? 'Close' : 'Filters' }}
            </button>
        </div>

        <div class="relative overflow-hidden rounded-xl border border-gray-200 shadow-sm bg-gray-100" style="min-height: calc(100vh - 200px);">
            <div v-if="sidebarOpen" class="fixed inset-0 bg-black/40 z-[999] lg:hidden" @click="sidebarOpen = false"></div>

            <aside class="absolute left-0 top-0 bottom-0 w-80 bg-white/95 backdrop-blur-sm border-r border-gray-200 z-[1000] overflow-y-auto transition-transform duration-300 -translate-x-full lg:translate-x-0 flex flex-col"
                :class="{ 'translate-x-0 shadow-xl': sidebarOpen }">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="text-xs font-bold text-maroon-800 uppercase tracking-[0.12em] mb-4">Filters</h3>
                    <div class="mb-5">
                        <h4 class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2.5">Status</h4>
                        <div class="space-y-2.5">
                            <label v-for="s in statuses" :key="s" class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="checkbox" :value="s" v-model="selectedStatuses"
                                    class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500 focus:ring-offset-0 cursor-pointer">
                                <span class="text-sm text-gray-700 group-hover:text-gray-900 capitalize">{{ s.replace('_', ' ') }}</span>
                            </label>
                        </div>
                    </div>
                    <div v-if="types.length">
                        <h4 class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2.5">Property Type</h4>
                        <div class="space-y-2.5">
                            <label v-for="t in types" :key="t" class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="checkbox" :value="t" v-model="selectedTypes"
                                    class="w-4 h-4 rounded border-gray-300 text-maroon-800 focus:ring-maroon-500 focus:ring-offset-0 cursor-pointer">
                                <span class="text-sm text-gray-700 group-hover:text-gray-900">{{ t }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto">
                    <div class="p-5">
                        <h3 class="text-xs font-bold text-maroon-800 uppercase tracking-[0.12em] mb-3 flex items-center gap-2">
                            <i class="fas fa-list text-[11px]"></i>
                            Properties
                            <span class="ml-auto text-[11px] font-normal text-gray-400 normal-case">{{ filteredProperties.length }}</span>
                        </h3>
                        <div class="space-y-2.5">
                            <button v-for="p in filteredProperties" :key="p.id"
                                @click="focusProperty(p)"
                                class="w-full flex gap-3 p-3 rounded-lg cursor-pointer hover:bg-maroon-50 transition-colors border border-gray-100 hover:border-maroon-200 text-left">
                                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                                    <img v-if="p.image" :src="`/storage/${p.image}`" :alt="p.name" class="w-full h-full object-cover">
                                    <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-lg">
                                        <i class="fas fa-building"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-semibold text-gray-900 truncate leading-snug">{{ p.name }}</h4>
                                    <p class="text-xs font-bold text-maroon-700 mt-1">{{ formatMoney(p.price) }}</p>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold mt-1.5 capitalize" :class="statusClass(p.status)">{{ p.status.replace('_', ' ') }}</span>
                                </div>
                            </button>
                            <div v-if="!filteredProperties.length" class="text-center py-12 text-gray-400">
                                <i class="fas fa-search text-2xl mb-3 block"></i>
                                <p class="text-sm">No properties match</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <div ref="mapContainer" class="w-full h-full absolute inset-0"></div>

            <div class="absolute bottom-4 left-4 z-[500] flex gap-2" v-if="markers.length">
                <button @click="resetBounds"
                    class="bg-white shadow-md rounded-lg px-3 py-2 text-xs font-semibold text-gray-600 hover:text-maroon-800 hover:shadow-lg transition-all flex items-center gap-1.5">
                    <i class="fas fa-expand-arrows-alt text-[10px]"></i>
                    Reset View
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, statusClass } from '../../helpers.js';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

const props = defineProps({
    properties: Array,
});

const mapContainer = ref(null);
const selectedStatuses = ref(['available', 'sold', 'reserved']);
const selectedTypes = ref([]);
const sidebarOpen = ref(false);
const markers = ref([]);
const mapInstance = ref(null);

const statuses = ['available', 'sold', 'reserved'];

const types = computed(() => {
    const t = new Set();
    props.properties?.forEach(p => { if (p.type) t.add(p.type); });
    return [...t].sort();
});

const filteredProperties = computed(() => {
    return (props.properties || []).filter(p => {
        const statusMatch = !selectedStatuses.value.length || selectedStatuses.value.includes(p.status);
        const typeMatch = !selectedTypes.value.length || (p.type && selectedTypes.value.includes(p.type));
        return statusMatch && typeMatch;
    });
});

function createMarkerIcon(status) {
    const dotColors = {
        available: '#059669',
        sold: '#2563eb',
        reserved: '#D4A853',
    };
    const dotColor = dotColors[status] || '#D4A853';
    return L.divIcon({
        className: '',
        html: `<div style="
            width:32px;height:32px;
            background:linear-gradient(135deg,#541A1A,#8e2222);
            border:3px solid #fff;
            border-radius:50%;
            box-shadow:0 2px 8px rgba(0,0,0,0.3);
            display:flex;align-items:center;justify-content:center;
            cursor:pointer;
            transition:transform 0.2s;
        "><div style="
            width:8px;height:8px;
            background:${dotColor};
            border-radius:50%;
            box-shadow:0 0 4px rgba(0,0,0,0.2);
        "></div></div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 16],
        popupAnchor: [0, -16],
    });
}

function createPopupContent(p) {
    const imgHtml = p.image
        ? `<img src="/storage/${p.image}" alt="${p.name}" style="width:100%;height:130px;object-fit:cover;border-radius:10px;margin-bottom:10px;">`
        : `<div style="width:100%;height:80px;background:#f3f4f6;border-radius:10px;margin-bottom:10px;display:flex;align-items:center;justify-content:center;color:#d1d5db;font-size:28px;"><i class="fas fa-building"></i></div>`;

    const statusColors = {
        available: 'background:#d1fae5;color:#065f46;',
        sold: 'background:#dbeafe;color:#1e40af;',
        reserved: 'background:#fef3c7;color:#92400e;',
    };
    const st = statusColors[p.status] || 'background:#f3f4f6;color:#374151;';

    return `<div style="min-width:220px;font-family:Poppins,sans-serif;">
        ${imgHtml}
        <h3 style="font-size:15px;font-weight:600;color:#1a1a1a;margin:0 0 4px;line-height:1.3;">${p.name}</h3>
        <p style="font-size:14px;font-weight:700;color:#541A1A;margin:0 0 8px;">${formatMoney(p.price)}</p>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
            <span style="display:inline-flex;padding:3px 12px;border-radius:999px;font-size:11px;font-weight:600;text-transform:capitalize;${st}">${p.status.replace('_', ' ')}</span>
            ${p.bedrooms ? `<span style="font-size:11px;color:#6b7280;"><i class="fas fa-bed" style="margin-right:3px;"></i>${p.bedrooms} bed</span>` : ''}
        </div>
        ${p.project ? `<p style="font-size:11px;color:#6b7280;margin:0 0 10px;"><i class="fas fa-layer-group" style="margin-right:4px;color:#D4A853;"></i>${p.project}</p>` : ''}
        <a href="/properties/${p.id}" style="display:inline-block;padding:8px 20px;background:#541A1A;color:white;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;transition:background 0.2s;" onmouseover="this.style.background='#8e2222'" onmouseout="this.style.background='#541A1A'">View Details <i class="fas fa-arrow-right" style="margin-left:6px;font-size:10px;"></i></a>
    </div>`;
}

function initMap() {
    if (!mapContainer.value) return;

    mapInstance.value = L.map(mapContainer.value, {
        center: [-6.3690, 34.8888],
        zoom: 7,
        zoomControl: true,
        attributionControl: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(mapInstance.value);

    nextTick(() => {
        updateMarkers();
        mapInstance.value.invalidateSize();
    });
}

function updateMarkers() {
    if (!mapInstance.value) return;
    markers.value.forEach(m => mapInstance.value.removeLayer(m));
    markers.value = [];

    const bounds = [];

    filteredProperties.value.forEach(p => {
        if (!p.latitude || !p.longitude) return;
        const lat = parseFloat(p.latitude);
        const lng = parseFloat(p.longitude);
        if (isNaN(lat) || isNaN(lng)) return;

        const marker = L.marker([lat, lng], {
            icon: createMarkerIcon(p.status),
        }).addTo(mapInstance.value)
          .bindPopup(createPopupContent(p), {
              maxWidth: 280,
              className: 'property-popup',
              closeButton: true,
          });

        marker._propertyId = p.id;
        markers.value.push(marker);
        bounds.push([lat, lng]);
    });

    if (bounds.length > 0) {
        mapInstance.value.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
    }
}

function focusProperty(p) {
    if (!mapInstance.value || !p.latitude || !p.longitude) return;
    sidebarOpen.value = false;

    const marker = markers.value.find(m => m._propertyId === p.id);
    if (marker) {
        mapInstance.value.setView([p.latitude, p.longitude], 15, { animate: true });
        marker.openPopup();
    }
}

function resetBounds() {
    if (!mapInstance.value || !markers.value.length) return;
    const bounds = markers.value.map(m => m.getLatLng());
    mapInstance.value.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
}

let resizeObserver = null;

onMounted(() => {
    initMap();

    if (mapContainer.value) {
        resizeObserver = new ResizeObserver(() => {
            if (mapInstance.value) mapInstance.value.invalidateSize();
        });
        resizeObserver.observe(mapContainer.value);
    }
});

onUnmounted(() => {
    if (resizeObserver) resizeObserver.disconnect();
    if (mapInstance.value) {
        mapInstance.value.remove();
        mapInstance.value = null;
    }
});

watch(filteredProperties, () => {
    if (mapInstance.value) {
        updateMarkers();
    }
});
</script>

<style>
.property-popup .leaflet-popup-content-wrapper {
    border-radius: 14px;
    padding: 4px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(84, 26, 26, 0.1);
}
.property-popup .leaflet-popup-content {
    margin: 12px 16px;
}
.property-popup .leaflet-popup-tip {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
.property-popup .leaflet-popup-close-button {
    color: #541A1A !important;
    font-size: 18px !important;
    top: 10px !important;
    right: 10px !important;
    opacity: 0.6;
    transition: opacity 0.2s;
}
.property-popup .leaflet-popup-close-button:hover {
    opacity: 1;
}
</style>

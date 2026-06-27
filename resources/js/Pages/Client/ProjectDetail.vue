<template>
    <div>
        <div class="flex items-center gap-3 mb-6">
            <Link href="/client/properties" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg text-sm font-medium transition-all">
                <i class="fas fa-arrow-left mr-2"></i> Browse
            </Link>
            <h1 class="text-xl font-bold text-gray-900">{{ project.name }}</h1>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                <p class="text-xs text-gray-500 mt-1">Total Plots</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <p class="text-2xl font-bold text-green-600">{{ stats.available }}</p>
                <p class="text-xs text-gray-500 mt-1">Available</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <p class="text-2xl font-bold text-yellow-600">{{ stats.reserved }}</p>
                <p class="text-xs text-gray-500 mt-1">Reserved</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
                <p class="text-2xl font-bold text-red-600">{{ stats.sold }}</p>
                <p class="text-xs text-gray-500 mt-1">Sold</p>
            </div>
        </div>

        <!-- Map -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
            <div class="flex items-center gap-2 mb-3">
                <i class="fas fa-map-marked-alt text-maroon-800"></i>
                <h2 class="text-sm font-bold text-gray-900">Plot Map</h2>
            </div>
            <div v-if="plotsWithCoords.length" ref="mapContainer" class="h-[350px] rounded-lg z-0"></div>
            <p v-else class="text-sm text-gray-400 text-center py-12">
                <i class="fas fa-map-marked-alt text-3xl block mb-2"></i>
                No plot coordinates available yet.
            </p>
        </div>

        <!-- Plots Grid -->
        <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-5 bg-maroon-800 rounded-full"></div>
            <h2 class="text-sm font-bold text-gray-700">Available Plots ({{ stats.available }})</h2>
        </div>

        <div v-if="availablePlots.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            <div v-for="p in availablePlots" :key="p.id"
                class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition-all">
                <div class="flex items-start gap-3 mb-2">
                    <div class="w-10 h-10 rounded-lg bg-maroon-100 flex items-center justify-center text-maroon-800 font-bold text-sm flex-shrink-0">
                        {{ p.plot_number ? p.plot_number.replace(/[^0-9]/g, '').slice(-2) : '#' }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-gray-900 truncate">{{ p.name }}</p>
                        <p class="text-xs text-gray-400">Plot #{{ p.plot_number || 'N/A' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs text-gray-600 mb-3">
                    <div v-if="p.size"><i class="fas fa-vector-square w-3.5 text-gray-400 mr-1"></i>{{ p.size }} {{ p.size_unit || 'sqm' }}</div>
                    <div><i class="fas fa-tag w-3.5 text-gray-400 mr-1"></i>{{ p.category }}</div>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="text-sm font-bold text-maroon-800">{{ formatMoney(p.price) }}</span>
                    <div class="flex gap-1.5">
                        <a v-if="p.latitude && p.longitude" :href="navigateUrl(p)" target="_blank"
                           class="px-2.5 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-all"
                           title="Get Directions">
                            <i class="fas fa-location-arrow"></i>
                        </a>
                        <Link :href="'/client/properties/' + p.id" class="px-3 py-1.5 text-xs font-medium text-white bg-maroon-800 rounded-lg hover:bg-maroon-700">
                            <i class="fas fa-eye mr-1"></i> View
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-16">
            <i class="fas fa-th text-5xl text-gray-300 mb-3"></i>
            <p class="text-gray-500 text-sm">No available plots in this project.</p>
        </div>

        <!-- Project Info -->
        <div class="mt-6 bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-bold text-gray-900 mb-3">About This Project</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Location</span><p class="font-medium">{{ project.district }}, {{ project.region }}</p></div>
                <div><span class="text-gray-500">Status</span><p class="font-medium capitalize">{{ project.status }}</p></div>
            </div>
            <p v-if="project.description" class="text-sm text-gray-600 mt-3 leading-relaxed">{{ project.description }}</p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const props = defineProps({ project: Object, plots: Array, stats: Object });

const mapContainer = ref(null);

const plotsWithCoords = computed(() => props.plots.filter(p => p.latitude && p.longitude));
const availablePlots = computed(() => props.plots.filter(p => p.status === 'available'));

onMounted(async () => {
    await nextTick();
    if (!plotsWithCoords.value.length || !mapContainer.value) return;

    const map = L.map(mapContainer.value).setView(
        [plotsWithCoords.value[0].latitude, plotsWithCoords.value[0].longitude], 15
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);

    const bounds = [];
    const goldIcon = L.divIcon({
        html: '<div style="background:#d4a017;width:14px;height:14px;border-radius:50%;border:2px solid white;box-shadow:0 1px 3px rgba(0,0,0,.3)"></div>',
        iconSize: [14, 14],
        iconAnchor: [7, 7],
        className: '',
    });

    plotsWithCoords.value.forEach(p => {
        const icon = p.status === 'available' ? goldIcon :
            L.divIcon({
                html: `<div style="background:${p.status === 'sold' ? '#dc2626' : '#f59e0b'};width:14px;height:14px;border-radius:50%;border:2px solid white;box-shadow:0 1px 3px rgba(0,0,0,.3)"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7],
                className: '',
            });
        const marker = L.marker([p.latitude, p.longitude], { icon }).addTo(map);
        marker.bindPopup(`
            <b>${p.plot_number || p.name}</b><br>
            ${p.size ? p.size + ' ' + (p.size_unit || 'sqm') + '<br>' : ''}
            TSh ${Number(p.price).toLocaleString()}<br>
            <span style="color:${p.status === 'available' ? 'green' : p.status === 'sold' ? 'red' : 'orange'}">${p.status}</span><br>
            <a href="${navigateUrl(p)}" target="_blank" style="display:inline-block;margin-top:6px;padding:4px 10px;background:#00225f;color:#fff;border-radius:4px;text-decoration:none;font-size:11px;">
                <i class="fas fa-location-arrow"></i> Directions
            </a>
        `);
        bounds.push([p.latitude, p.longitude]);
    });

    if (bounds.length > 1) map.fitBounds(bounds, { padding: [30, 30] });
});

function navigateUrl(p) {
    return `https://www.google.com/maps/dir/?api=1&destination=${p.latitude},${p.longitude}`;
}
</script>

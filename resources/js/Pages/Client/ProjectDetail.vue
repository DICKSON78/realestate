<template>
    <div class="space-y-6">
        <PageHeader :title="project.name" :subtitle="project.district + ', ' + project.region" icon="layer-group" back="/client/properties" />

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Total Plots</p>
                    </div>
                    <div class="stat-icon bg-maroon-100 text-maroon-800">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-600">{{ stats.available }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Available</p>
                    </div>
                    <div class="stat-icon bg-green-100 text-green-600">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-yellow-600">{{ stats.reserved }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Reserved</p>
                    </div>
                    <div class="stat-icon bg-yellow-100 text-yellow-600">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-red-600">{{ stats.sold }}</p>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-1">Sold</p>
                    </div>
                    <div class="stat-icon bg-red-100 text-red-600">
                        <i class="fas fa-file-signature"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-map-marked-alt text-maroon-500"></i> Plot Map
            </h3>
            <div v-if="plotsWithCoords.length" ref="mapContainer" class="h-[350px] rounded-lg z-0"></div>
            <div v-else class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>No Plot Map</h3>
                <p>No plot coordinates available yet.</p>
            </div>
        </div>

        <!-- Plots Grid -->
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-th text-maroon-500"></i> Available Plots ({{ stats.available }})
            </h3>

            <div v-if="availablePlots.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                <div v-for="p in availablePlots" :key="p.id"
                    class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition-all">
                    <div class="flex items-start gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-maroon-100 flex items-center justify-center text-maroon-800 font-bold text-sm flex-shrink-0">
                            {{ p.plot_number ? p.plot_number.replace(/[^0-9]/g, '').slice(-2) : '#' }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ p.name }}</p>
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

            <div v-else class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-th"></i></div>
                <h3>No Available Plots</h3>
                <p>No available plots in this project.</p>
            </div>
        </div>

        <!-- Project Info -->
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                <i class="fas fa-info-circle text-maroon-500"></i> About This Project
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="kv-row">
                    <span class="k"><i class="fas fa-map-marker-alt w-4 text-maroon-500 mr-1"></i>Location</span>
                    <span class="v">{{ project.district }}, {{ project.region }}</span>
                </div>
                <div class="kv-row">
                    <span class="k"><i class="fas fa-circle w-4 text-maroon-500 mr-1"></i>Status</span>
                    <span class="v capitalize">{{ project.status }}</span>
                </div>
            </div>
            <p v-if="project.description" class="text-sm text-gray-600 mt-4 leading-relaxed">{{ project.description }}</p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney } from '../../helpers.js';
import PageHeader from '../../Components/PageHeader.vue';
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

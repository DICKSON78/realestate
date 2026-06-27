<template>
    <div>
        <div ref="mapContainer" class="h-80 rounded-lg z-0" style="min-height: 320px;"></div>
        <p v-if="!lat" class="text-sm text-gray-500 mt-2">No map coordinates available for this property.</p>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const props = defineProps({
    lat: { type: Number, default: null },
    lng: { type: Number, default: null },
    popupText: { type: String, default: '' },
    zoom: { type: Number, default: 15 },
});

const mapContainer = ref(null);
let map = null;

function initMap() {
    if (!mapContainer.value || !props.lat || !props.lng) return;

    delete L.Icon.Default.prototype._getIconUrl;
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: new URL('leaflet/dist/images/marker-icon-2x.png', import.meta.url).href,
        iconUrl: new URL('leaflet/dist/images/marker-icon.png', import.meta.url).href,
        shadowUrl: new URL('leaflet/dist/images/marker-shadow.png', import.meta.url).href,
    });

    if (map) map.remove();
    map = L.map(mapContainer.value).setView([props.lat, props.lng], props.zoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);

    L.marker([props.lat, props.lng]).addTo(map)
        .bindPopup(props.popupText || 'Property Location');
}

onMounted(initMap);
watch(() => [props.lat, props.lng], initMap);
</script>

<template>
    <div class="space-y-4">
        <!-- Stats + Legend -->
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                Sold
                <span class="bg-red-100 text-red-800 rounded-full px-2 py-0.5 text-[11px] font-bold">{{ stats.sold }}</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                Reserved
                <span class="bg-amber-100 text-amber-800 rounded-full px-2 py-0.5 text-[11px] font-bold">{{ stats.reserved }}</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-green-600"></span>
                Available
                <span class="bg-green-100 text-green-800 rounded-full px-2 py-0.5 text-[11px] font-bold">{{ stats.available }}</span>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
                <i class="fas fa-layer-group text-maroon-700"></i>
                {{ plots.length }} plots
            </div>
            <div v-if="sections.length" class="flex items-center gap-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
                <i class="fas fa-map-marked-alt text-emerald-700"></i>
                {{ sections.length }} survey map{{ sections.length > 1 ? 's' : '' }} merged
            </div>
        </div>

        <!-- Schematic Survey Plan (SVG) -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 px-6 py-4 border-b border-gray-200 bg-gray-50/50">
                <div class="flex items-center gap-3">
                    <div class="section-icon bg-maroon-100">
                        <i class="fas fa-draw-polygon text-maroon-800"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">Survey Site Plan</h3>
                        <p class="section-subtitle-text">Parcels drawn to scale by plot size, colored by status ({{ project.district }}, {{ project.region }}) — click any piece for its details</p>
                    </div>
                </div>
            </div>

            <div ref="planWrap" class="relative">
                <svg :viewBox="`0 0 ${W} ${H}`" preserveAspectRatio="xMidYMid meet" class="w-full h-auto" role="img" aria-label="Site plan" @click="closeTooltip">
                    <rect x="0" y="0" :width="W" :height="H" fill="#f7f3e9"/>
                    <rect x="14" y="14" :width="W-28" :height="H-28" fill="none" stroke="#2d2a26" stroke-width="3"/>
                    <rect x="20" y="20" :width="W-40" :height="H-40" fill="none" stroke="#2d2a26" stroke-width="1"/>

                    <text :x="W/2" y="58" text-anchor="middle" font-family="Georgia, serif" font-size="30" font-weight="bold" fill="#541A1A" letter-spacing="3">{{ project.name.toUpperCase() }}</text>
                    <text :x="W/2" y="82" text-anchor="middle" font-family="Georgia, serif" font-size="13" fill="#3d3a36" letter-spacing="2">SITE PLAN &nbsp;·&nbsp; PARCEL SURVEY &nbsp;·&nbsp; {{ (project.district || '').toUpperCase() }}, {{ (project.region || '').toUpperCase() }}</text>
                    <line :x1="W/2-180" :x2="W/2+180" y1="90" y2="90" stroke="#541A1A" stroke-width="2"/>
                    <line :x1="W/2-160" :x2="W/2+160" y1="93" y2="93" stroke="#541A1A" stroke-width="1"/>

                    <g transform="translate(45,145)">
                        <polygon points="0,-28 10,10 0,2 -10,10" fill="#541A1A"/>
                        <text y="-34" text-anchor="middle" font-family="Georgia, serif" font-size="14" font-weight="bold" fill="#541A1A">N</text>
                    </g>

                    <!-- Parcel streets -->
                    <g v-for="(s, si) in streets" :key="'st'+si">
                        <rect :x="s.x" :y="s.y" :width="s.w" :height="s.h" fill="#ece6d6" stroke="#c9c0ab" stroke-width="1"/>
                        <text v-if="s.horizontal" :x="s.x + s.w/2" :y="s.y + ROAD/2 + 3" text-anchor="middle" font-size="8" fill="#8a8068" font-family="Georgia, serif" letter-spacing="2">ROAD</text>
                        <text v-else :x="s.x + ROAD/2" :y="s.y + 10" text-anchor="middle" font-size="8" fill="#8a8068" font-family="Georgia, serif" letter-spacing="1" :transform="`rotate(-90, ${s.x + ROAD/2}, ${s.y + 10})`">RD</text>
                    </g>

                    <!-- Parcels -->
                    <g v-for="cell in cells" :key="cell.p.id" @click.stop="openCell(cell, $event)">
                        <rect :x="cell.x" :y="cell.y" :width="cell.w" :height="cell.h" rx="2"
                              :fill="fillFor(cell.p.status)" stroke="#ffffff" stroke-width="1.5" class="plot-cell">
                            <title>{{ titleFor(cell.p) }}</title>
                        </rect>
                        <text v-if="cell.w >= 34 && cell.h >= 18" :x="cell.x + cell.w/2" :y="cell.y + cell.h/2"
                              text-anchor="middle" dominant-baseline="central" pointer-events="none"
                              :font-size="Math.min(11, cell.h / 3.5)" font-weight="bold"
                              :fill="textFor(cell.p.status)" font-family="Arial, sans-serif">{{ shortLabel(cell.p) }}</text>
                    </g>

                    <!-- Legend (drawn on top like a real survey map) -->
                    <g :transform="`translate(${W-275},160)`" font-family="Arial, sans-serif" font-size="12">
                        <rect x="0" y="-16" width="235" height="130" fill="#ffffff" stroke="#2d2a26" stroke-width="1.5" rx="4"/>
                        <text x="117" y="6" text-anchor="middle" font-weight="bold" font-size="12" fill="#2d2a26" letter-spacing="1">LEGEND</text>
                        <rect x="14" y="20" width="16" height="16" fill="#b91c1c"/>
                        <text x="38" y="33" fill="#2d2a26">Sold ({{ stats.sold }})</text>
                        <rect x="14" y="46" width="16" height="16" fill="#eab308"/>
                        <text x="38" y="59" fill="#2d2a26">Reserved ({{ stats.reserved }})</text>
                        <rect x="14" y="72" width="16" height="16" fill="#15803d"/>
                        <text x="38" y="85" fill="#2d2a26">Available ({{ stats.available }})</text>
                        <line x1="14" y1="100" x2="221" y2="100" stroke="#c9c0ab" stroke-width="1" stroke-dasharray="4,2"/>
                        <text x="14" y="114" fill="#6b655c" font-size="10">Click a piece for its details & image</text>
                    </g>

                    <g :transform="`translate(${W-250},${H-70})`" font-family="Arial, sans-serif" font-size="10" fill="#2d2a26">
                        <rect x="0" y="-6" width="180" height="8" fill="none" stroke="#2d2a26" stroke-width="1"/>
                        <rect x="0" y="-6" width="45" height="8" fill="#2d2a26"/>
                        <text x="0" y="-12">0</text>
                        <text x="180" y="-12" text-anchor="end">SCALE 1 : 2500</text>
                    </g>

                    <text x="40" :y="H-34" font-family="Georgia, serif" font-size="11" fill="#6b655c" letter-spacing="1">PREPARED BY REALESTATE CO — SURVEY UNIT · STATUS MAP · {{ today }}</text>
                </svg>

                <!-- Piece tooltip -->
                <div v-if="tooltip" class="plot-tooltip" :style="tooltipStyle" @click.stop>
                    <button class="plot-tooltip-close" @click="closeTooltip"><i class="fas fa-times"></i></button>
                    <div class="plot-tooltip-piece">
                        <svg :viewBox="`0 0 ${piece.w} ${piece.h}`" class="w-full h-auto" role="img" :aria-label="'Piece drawing of ' + tooltip.p.plot_number">
                            <rect :x="1.5" :y="1.5" :width="piece.w-3" :height="piece.h-3" :fill="fillFor(tooltip.p.status)" stroke="#2d2a26" stroke-width="2.5"/>
                            <text :x="piece.w/2" :y="piece.h/2" text-anchor="middle" dominant-baseline="central"
                                  :font-size="Math.min(14, piece.h / 4)" font-weight="bold"
                                  :fill="textFor(tooltip.p.status)" font-family="Arial, sans-serif">{{ shortLabel(tooltip.p) }}</text>
                        </svg>
                        <span class="plot-tooltip-piece-label">{{ tooltip.p.size }} {{ tooltip.p.size_unit || 'sqm' }}</span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-sm text-gray-900 truncate">{{ tooltip.p.plot_number || tooltip.p.name }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase" :style="badgeStyle(tooltip.p.status)">{{ tooltip.p.status }}</span>
                        </div>
                        <p class="text-xs text-gray-500 truncate mt-0.5">{{ tooltip.p.name }}</p>
                        <dl class="mt-2 space-y-1 text-xs">
                            <div class="flex justify-between"><dt class="text-gray-400">Size</dt><dd class="font-semibold text-gray-800">{{ tooltip.p.size }} {{ tooltip.p.size_unit || 'sqm' }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-400">Price</dt><dd class="font-bold text-maroon-800">{{ formatMoney(tooltip.p.price) }}</dd></div>
                        </dl>
                        <Link :href="`${detailsBase}/${tooltip.p.id}`" class="mt-3 w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-white bg-maroon-800 hover:bg-maroon-700 rounded-lg transition-all">
                            <i class="fas fa-eye"></i> View Details &amp; Photos
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Real survey map (Leaflet) with merged sections -->
        <div v-if="mapAvailable" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 px-6 py-4 border-b border-gray-200 bg-gray-50/50">
                <div class="flex items-center gap-3">
                    <div class="section-icon bg-emerald-100">
                        <i class="fas fa-map-marked-alt text-emerald-700"></i>
                    </div>
                    <div>
                        <h3 class="section-title-text">Surveyor Drawing — Merged Overlay</h3>
                        <p class="section-subtitle-text">Each uploaded survey map section is georeferenced onto the real map with plot boundaries colored by status</p>
                    </div>
                </div>
                <div v-if="editable" class="flex items-center gap-2 flex-wrap">
                    <label class="btn-secondary !text-xs !px-3 !py-2 cursor-pointer">
                        <i class="fas fa-upload"></i> Upload Survey Section (PNG)
                        <input type="file" accept="image/*" @change="uploadSection" class="hidden">
                    </label>
                </div>
            </div>

            <div v-if="editable && sections.length" class="flex flex-wrap items-center gap-2 px-6 py-3 border-b border-gray-200 bg-gray-50/50">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Merged sections:</span>
                <div v-for="s in sections" :key="s.id" class="flex items-center gap-2 bg-white border border-gray-200 rounded-full pl-3 pr-1.5 py-1">
                    <span class="text-xs font-medium text-gray-700">{{ s.label || ('Section #' + s.id) }}</span>
                    <span v-if="s.corners" class="w-1.5 h-1.5 rounded-full bg-green-500" title="Positioned"></span>
                    <span v-else class="w-1.5 h-1.5 rounded-full bg-amber-500" title="Needs position"></span>
                    <button v-if="!s.corners" @click="startPosition(s)" class="text-[10px] font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded-full">
                        <i class="fas fa-crosshairs mr-0.5"></i>Set Position
                    </button>
                    <button v-else @click="startAdjustSection(s)" class="text-[10px] font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded-full">
                        <i class="fas fa-arrows-alt mr-0.5"></i>Adjust
                    </button>
                    <button @click="removeSection(s)" class="text-[10px] text-red-500 hover:bg-red-50 px-2 py-1 rounded-full"><i class="fas fa-times"></i></button>
                </div>
                <span v-if="positioning" class="text-xs text-gray-600 flex items-center gap-1.5">
                    <i class="fas fa-mouse-pointer text-blue-500"></i>
                    {{ cornerStep === 1 ? 'Click the SW corner of the section on the map' : 'Now click the NE corner' }}
                    <button @click="cancelPosition" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded-lg">Cancel</button>
                </span>
            </div>

            <div ref="mapContainer" class="h-[480px] rounded-b-xl z-0"></div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { formatMoney } from '../helpers.js';

const props = defineProps({
    project: { type: Object, required: true },
    plots: { type: Array, default: () => [] },
    editable: { type: Boolean, default: false },
    detailsBase: { type: String, default: '/properties' },
    uploadBase: { type: String, default: '/projects' },
});

const W = 1200;
const H = 760;
const ROAD = 16;
const plotArea = { x: 70, y: 150, w: W - 140, h: H - 260 };

const today = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).toUpperCase();

const sections = computed(() => props.project.map_sections || []);

const stats = computed(() => ({
    sold: props.plots.filter(p => p.status === 'sold').length,
    reserved: props.plots.filter(p => p.status === 'reserved').length,
    available: props.plots.filter(p => p.status === 'available').length,
}));

const plotsSorted = computed(() => {
    return [...props.plots].sort((a, b) => {
        const na = parseInt(String(a.plot_number || '0').split(/[^0-9]/)[0] || '0', 10);
        const nb = parseInt(String(b.plot_number || '0').split(/[^0-9]/)[0] || '0', 10);
        return na - nb;
    });
});

// Squarified treemap: parcels sized proportional to real plot area → designed map, not a uniform grid
function squarifyTreemap(items, area) {
    const total = items.reduce((a, v) => a + v.value, 0) || 1;
    const cells = [];
    const streets = [];
    let i = 0;
    let cx = area.x, cy = area.y, cw = area.w, ch = area.h;

    const worst = (row) => {
        const s = row.reduce((a, v) => a + v.value, 0);
        if (!row.length || s === 0) return Infinity;
        const side = Math.min(cw, ch);
        const rmax = Math.max(...row.map(v => v.value));
        const rmin = Math.min(...row.map(v => v.value));
        return Math.max((side * side * rmax) / (s * s), (s * s) / (side * side * rmin));
    };

    while (i < items.length) {
        const row = [];
        while (i < items.length) {
            const cand = items[i];
            if (!row.length || worst([...row, cand]) <= worst(row)) { row.push(cand); i++; }
            else break;
        }
        const rowSum = row.reduce((a, v) => a + v.value, 0);
        if (cw >= ch) {
            const rw = (rowSum / total) * cw;
            let ty = cy;
            for (const it of row) {
                const rh = (it.value / rowSum) * ch;
                cells.push({ x: cx, y: ty, w: rw, h: rh, p: it.p });
                ty += rh;
            }
            if (i < items.length) streets.push({ x: cx + rw, y: cy, w: ROAD, h: ch, horizontal: false });
            cx += rw + ROAD; cw -= rw + ROAD;
        } else {
            const rh = (rowSum / total) * ch;
            let tx = cx;
            for (const it of row) {
                const rw = (it.value / rowSum) * cw;
                cells.push({ x: tx, y: cy, w: rw, h: rh, p: it.p });
                tx += rw;
            }
            if (i < items.length) streets.push({ x: cx, y: cy + rh, w: cw, h: ROAD, horizontal: true });
            cy += rh + ROAD; ch -= rh + ROAD;
        }
    }
    return { cells, streets };
}

const layout = computed(() => squarifyTreemap(
    plotsSorted.value.map(p => ({ value: Math.max(Number(p.size) || 1000, 1000), p })),
    plotArea,
));
const cells = computed(() => layout.value.cells);
const streets = computed(() => layout.value.streets);

function fillFor(status) {
    return status === 'available' ? '#15803d' : status === 'sold' ? '#b91c1c' : status === 'reserved' ? '#eab308' : '#6b7280';
}
function textFor(status) {
    return status === 'reserved' ? '#3f2d00' : '#ffffff';
}
function titleFor(p) {
    const size = p.size ? `${p.size} ${p.size_unit || 'sqm'}` : '';
    return `${p.plot_number || p.name} — ${p.status}${size ? ' — ' + size : ''}`;
}
function shortLabel(p) {
    const t = String(p.plot_number || p.name || '?');
    return t.length > 12 ? t.slice(0, 12) + '…' : t;
}
function badgeStyle(s) {
    return s === 'available'
        ? 'background:#dcfce7;color:#166534'
        : s === 'reserved'
            ? 'background:#fef9c3;color:#854d0e'
            : 'background:#fee2e2;color:#991b1b';
}

// ── Piece tooltip (click a parcel → info + surveyor-style piece drawing) ──
const planWrap = ref(null);
const tooltip = ref(null);

const piece = computed(() => {
    if (!tooltip.value) return { w: 150, h: 90 };
    const c = tooltip.value.cell;
    const s = Math.min(150 / c.w, 90 / c.h);
    return {
        w: Math.max(Math.min(c.w * s, 150), 70),
        h: Math.max(Math.min(c.h * s, 90), 44),
    };
});

const tooltipStyle = computed(() => {
    if (!tooltip.value) return {};
    const wrapW = planWrap.value?.clientWidth || 600;
    const x = Math.min(Math.max(tooltip.value.x, 120), wrapW - 120);
    const above = tooltip.value.y > 200;
    return {
        left: x + 'px',
        top: tooltip.value.y + 'px',
        transform: above ? 'translate(-50%, calc(-100% - 12px))' : 'translate(-50%, 14px)',
    };
});

function openCell(cell, e) {
    const rect = planWrap.value?.getBoundingClientRect();
    if (!rect) return;
    tooltip.value = {
        p: cell.p,
        cell,
        x: e.clientX - rect.left,
        y: e.clientY - rect.top,
    };
}
function closeTooltip() {
    tooltip.value = null;
}

// ── Leaflet merged overlay ──
const mapContainer = ref(null);
const positioning = ref(false);
const cornerStep = ref(1);
let map = null;
let overlayLayers = [];
let plotLayers = [];
let cornerSW = null;
let cornerNE = null;
let swMarker = null;
let neMarker = null;
let cornerGuide = null;
let activeSection = null;

const plotsWithCoords = computed(() => props.plots.filter(p => p.latitude && p.longitude));
const placedOverlays = computed(() => {
    const ov = sections.value.filter(s => s.corners).map(s => ({ image_path: s.image_path, corners: s.corners }));
    if (props.project.map_image_path && props.project.map_corners) {
        ov.push({ image_path: props.project.map_image_path, corners: props.project.map_corners });
    }
    return ov;
});
const mapAvailable = computed(() => plotsWithCoords.value.length > 0 || placedOverlays.value.length > 0 || sections.value.some(s => s.corners));

function statusColor(s) {
    return s === 'available' ? '#16a34a' : s === 'sold' ? '#dc2626' : s === 'reserved' ? '#ca8a04' : '#6b7280';
}
function statusBg(s) {
    return s === 'available' ? '#dcfce7' : s === 'sold' ? '#fee2e2' : s === 'reserved' ? '#fef9c3' : '#f3f4f6';
}
function statusText(s) {
    return s === 'available' ? '#166534' : s === 'sold' ? '#991b1b' : s === 'reserved' ? '#854d0e' : '#374151';
}

onMounted(async () => {
    await nextTick();
    if (mapAvailable.value && mapContainer.value) initMap();
});
onUnmounted(() => {
    if (map) map.remove();
    map = null;
});

function initMap() {
    delete L.Icon.Default.prototype._getIconUrl;
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: new URL('leaflet/dist/images/marker-icon-2x.png', import.meta.url).href,
        iconUrl: new URL('leaflet/dist/images/marker-icon.png', import.meta.url).href,
        shadowUrl: new URL('leaflet/dist/images/marker-shadow.png', import.meta.url).href,
    });

    map = L.map(mapContainer.value).setView([-6.7924, 39.2083], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OSM', maxZoom: 19 }).addTo(map);

    renderOverlays();
    renderPlots();
    map.on('click', onMapClick);
}

function renderOverlays() {
    overlayLayers.forEach(l => map?.removeLayer(l));
    overlayLayers = [];
    const bounds = [];
    placedOverlays.value.forEach(ov => {
        const layer = L.imageOverlay('/storage/' + ov.image_path, ov.corners, { opacity: 0.7 });
        layer.addTo(map);
        overlayLayers.push(layer);
        ov.corners.forEach(c => bounds.push(c));
    });
    if (bounds.length) map.fitBounds(bounds, { padding: [20, 20] });
}

function renderPlots() {
    plotLayers.forEach(l => map?.removeLayer(l));
    plotLayers = [];
    const bounds = [];
    plotsWithCoords.value.forEach(p => {
        let layer;
        if (p.boundary_coordinates && p.boundary_coordinates.length >= 3) {
            layer = L.polygon(p.boundary_coordinates, { color: statusColor(p.status), weight: 2, fillOpacity: 0.25 });
            p.boundary_coordinates.forEach(c => bounds.push(c));
        } else {
            layer = L.circleMarker([p.latitude, p.longitude], { radius: 8, color: statusColor(p.status), fillOpacity: 0.8 });
            bounds.push([p.latitude, p.longitude]);
        }
        layer.bindPopup(popupHtml(p));
        layer.addTo(map);
        plotLayers.push(layer);
    });
}

function popupHtml(p) {
    const size = p.size ? p.size + ' ' + (p.size_unit || 'sqm') + '<br>' : '';
    return `
        <div style="min-width:160px">
            <b style="font-size:13px">${p.plot_number || p.name}</b><br>
            <span style="font-size:11px;color:#666">${size}${formatMoney(p.price)}</span><br>
            <span style="display:inline-block;margin-top:4px;padding:2px 8px;border-radius:4px;font-size:10px;font-weight:600;background:${statusBg(p.status)};color:${statusText(p.status)}">${p.status}</span><br>
            <a href="${props.detailsBase}/${p.id}" style="display:inline-block;margin-top:6px;padding:3px 8px;background:#541A1A;color:#fff;border-radius:4px;text-decoration:none;font-size:10px;">Details</a>
        </div>
    `;
}

// ── Upload a survey section (PNG) ──
async function uploadSection(e) {
    const file = e.target.files[0];
    if (!file) return;
    const formData = new FormData();
    formData.append('map_image', file);
    const label = window.prompt('Label for this survey section (e.g. "Block A — Surveyor drawing"):', 'Section ' + (sections.value.length + 1));
    if (label) formData.append('label', label);
    router.post(`${props.uploadBase}/${props.project.id}/map-sections`, formData, {
        preserveScroll: true,
        onSuccess: () => window.location.reload(),
    });
}

// ── Position / adjust a section on the map ──
function startPosition(s) {
    activeSection = s;
    positioning.value = true;
    cornerStep.value = 1;
    cornerSW = null;
    cornerNE = null;
    map.getContainer().style.cursor = 'crosshair';
}
function startAdjustSection(s) {
    activeSection = s;
    positioning.value = true;
    cornerStep.value = 1;
    cornerSW = L.latLng(s.corners[0]);
    cornerNE = L.latLng(s.corners[1]);
    placeCornerMarker('sw', cornerSW, true);
    placeCornerMarker('ne', cornerNE, true);
    cornerGuide = L.rectangle([cornerSW, cornerNE], { color: '#00225f', weight: 2, fill: false, dashArray: '6, 4' }).addTo(map);
    swMarker.on('drag', updateOverlayFromDrag);
    neMarker.on('drag', updateOverlayFromDrag);
    map.getContainer().style.cursor = 'grab';
}
function cancelPosition() {
    positioning.value = false;
    map.getContainer().style.cursor = '';
    removeCornerMarkers();
    cornerSW = null;
    cornerNE = null;
    activeSection = null;
}
function removeCornerMarkers() {
    [swMarker, neMarker, cornerGuide].forEach(l => { if (l) map.removeLayer(l); });
    swMarker = null; neMarker = null; cornerGuide = null;
}
function placeCornerMarker(which, latlng, draggable) {
    const color = which === 'sw' ? '#00225f' : '#d71a20';
    const m = L.marker(latlng, {
        draggable,
        icon: L.divIcon({
            className: '',
            html: `<div style="background:${color};color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:bold;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="fas fa-arrows-alt" style="font-size:11px"></i></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14],
        })
    }).addTo(map).bindTooltip(which.toUpperCase(), { permanent: true, direction: 'top', offset: [0, -16], className: 'corner-tooltip' });
    if (which === 'sw') swMarker = m; else neMarker = m;
}
function onMapClick(e) {
    if (!positioning.value || !activeSection) return;
    if (cornerStep.value === 1) {
        cornerSW = e.latlng;
        if (swMarker) map.removeLayer(swMarker);
        placeCornerMarker('sw', e.latlng, false);
        cornerStep.value = 2;
    } else {
        cornerNE = e.latlng;
        if (neMarker) map.removeLayer(neMarker);
        placeCornerMarker('ne', e.latlng, false);
        previewOverlay([cornerSW, cornerNE]);
        saveSectionCorners([cornerSW, cornerNE]);
    }
}
function updateOverlayFromDrag() {
    const sw = swMarker.getLatLng();
    const ne = neMarker.getLatLng();
    cornerSW = sw;
    cornerNE = ne;
    previewOverlay([sw, ne]);
}
function previewOverlay(bounds) {
    if (cornerGuide) map.removeLayer(cornerGuide);
    cornerGuide = L.rectangle(bounds, { color: '#00225f', weight: 2, fill: false, dashArray: '6, 4' }).addTo(map);
    map.fitBounds(bounds, { padding: [30, 30] });
}
function saveSectionCorners(bounds) {
    const formData = new FormData();
    formData.append('map_corners', JSON.stringify(bounds));
    formData.append('_method', 'PUT');
    router.post(`${props.uploadBase}/${props.project.id}/map-sections/${activeSection.id}`, formData, {
        preserveScroll: true,
        onSuccess: () => {
            positioning.value = false;
            map.getContainer().style.cursor = '';
            removeCornerMarkers();
            cornerSW = null;
            cornerNE = null;
            activeSection = null;
            window.location.reload();
        },
    });
}
function removeSection(s) {
    if (!confirm(`Remove survey section "${s.label || ('#' + s.id)}"?`)) return;
    router.delete(`${props.uploadBase}/${props.project.id}/map-sections/${s.id}`, { preserveScroll: true, onSuccess: () => window.location.reload() });
}
</script>

<style scoped>
.plot-cell { cursor: pointer; transition: opacity 0.15s; }
.plot-cell:hover { opacity: 0.72; }
.plot-tooltip {
    position: absolute;
    z-index: 30;
    width: 220px;
    padding: 12px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
}
.plot-tooltip-close {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    border-radius: 6px;
    transition: all 0.15s;
}
.plot-tooltip-close:hover { background: #f3f4f6; color: #374151; }
.plot-tooltip-piece {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 6px;
    background: #f7f3e9;
    border: 1px solid #e5dfcf;
    border-radius: 8px;
}
.plot-tooltip-piece-label { font-size: 10px; font-weight: 700; color: #6b655c; letter-spacing: 0.5px; }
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

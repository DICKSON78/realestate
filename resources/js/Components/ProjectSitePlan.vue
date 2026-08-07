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
                        <p class="section-subtitle-text">Schematic subdivision plan — plots colored by status ({{ project.district }}, {{ project.region }}) — click any piece for its details</p>
                    </div>
                </div>
            </div>

            <div ref="planWrap" class="relative">
                <svg :viewBox="`0 0 ${W} ${H}`" preserveAspectRatio="xMidYMid meet" class="w-full h-auto" role="img" aria-label="Site plan" @click="closeTooltip">
                    <rect x="0" y="0" :width="W" :height="H" fill="#f7f3e9"/>
                    <rect x="14" y="14" :width="W-28" :height="H-28" fill="none" stroke="#2d2a26" stroke-width="3"/>
                    <rect x="20" y="20" :width="W-40" :height="H-40" fill="none" stroke="#2d2a26" stroke-width="1"/>

                <g stroke="#2d2a26" stroke-opacity="0.06" stroke-width="1">
                    <template v-for="gx in gridLinesX" :key="'gx'+gx"><line :x1="gx" :x2="gx" y1="20" :y2="H-20"/></template>
                    <template v-for="gy in gridLinesY" :key="'gy'+gy"><line x1="20" :y1="gy" x2="W-20" :y2="gy"/></template>
                </g>

                <text :x="W/2" y="58" text-anchor="middle" font-family="Georgia, serif" font-size="30" font-weight="bold" fill="#541A1A" letter-spacing="3">{{ project.name.toUpperCase() }}</text>
                <text :x="W/2" y="82" text-anchor="middle" font-family="Georgia, serif" font-size="13" fill="#3d3a36" letter-spacing="2">SITE PLAN &nbsp;·&nbsp; SUBDIVISION SCHEME &nbsp;·&nbsp; {{ (project.district || '').toUpperCase() }}, {{ (project.region || '').toUpperCase() }}</text>
                <line :x1="W/2-180" :x2="W/2+180" y1="90" y2="90" stroke="#541A1A" stroke-width="2"/>
                <line :x1="W/2-160" :x2="W/2+160" y1="93" y2="93" stroke="#541A1A" stroke-width="1"/>

                <g transform="translate(45,145)">
                    <polygon points="0,-28 10,10 0,2 -10,10" fill="#541A1A"/>
                    <text y="-34" text-anchor="middle" font-family="Georgia, serif" font-size="14" font-weight="bold" fill="#541A1A">N</text>
                </g>

                <g v-for="(r, ri) in roadCols" :key="'rc'+ri">
                    <rect :x="r" y="120" :width="ROAD" :height="H-180" fill="#e8e2d4" stroke="#c9c0ab" stroke-width="1"/>
                    <text :x="r+ROAD/2" y="118" text-anchor="middle" font-size="9" fill="#8a8068" font-family="Georgia, serif">RD</text>
                </g>
                <g v-for="(r, ri) in roadRows" :key="'rr'+ri">
                    <rect x="80" :y="r" :width="W-160" :height="ROAD" fill="#e8e2d4" stroke="#c9c0ab" stroke-width="1"/>
                    <text :x="W/2" :y="r+12" text-anchor="middle" font-size="9" fill="#8a8068" font-family="Georgia, serif">ROAD</text>
                </g>

                <!-- Parcels -->
                <g v-for="cell in cells" :key="cell.p.id">
                    <rect :x="cell.x" :y="cell.y" :width="CELL_W" :height="CELL_H" rx="3"
                          :fill="fillFor(cell.p.status)" stroke="#ffffff" stroke-width="2"
                          class="plot-cell" @click.stop="openCell(cell, $event)">
                        <title>{{ titleFor(cell.p) }}</title>
                    </rect>
                    <g :transform="`translate(${cell.x + CELL_W/2},${cell.y + CELL_H/2})`" pointer-events="none" text-anchor="middle">
                        <text v-for="(ln, li) in labelFor(cell.p)" :key="li"
                              :y="(li - (labelFor(cell.p).length - 1) / 2) * 11"
                              :font-size="labelFor(cell.p).length > 1 ? 9 : 11"
                              font-weight="bold" :fill="textFor(cell.p.status)" font-family="Arial, sans-serif">{{ ln }}</text>
                    </g>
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
                                  :fill="textFor(tooltip.p.status)" font-family="Arial, sans-serif">{{ tooltip.p.plot_number || tooltip.p.name }}</text>
                        </svg>
                        <span class="plot-tooltip-piece-label">{{ tooltip.p.size }} {{ tooltip.p.size_unit || 'sqm' }}</span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-sm text-gray-900">{{ tooltip.p.plot_number || tooltip.p.name }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase" :style="badgeStyle(tooltip.p.status)">{{ tooltip.p.status }}</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">{{ tooltip.p.name }}</p>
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
const CELL_W = 84;
const CELL_H = 56;
const GAP = 4;
const ROAD = 18;
const ROAD_EVERY_COL = 6;
const ROAD_EVERY_ROW = 6;

const today = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).toUpperCase();

const sections = computed(() => props.project.map_sections || []);

const stats = computed(() => ({
    sold: props.plots.filter(p => p.status === 'sold').length,
    reserved: props.plots.filter(p => p.status === 'reserved').length,
    available: props.plots.filter(p => p.status === 'available').length,
}));

const gridLinesX = computed(() => {
    const lines = [];
    for (let x = 40; x < W - 40; x += 60) lines.push(x);
    return lines;
});
const gridLinesY = computed(() => {
    const lines = [];
    for (let y = 120; y < H - 40; y += 60) lines.push(y);
    return lines;
});

const plotsSorted = computed(() => {
    return [...props.plots].sort((a, b) => {
        const na = parseInt(String(a.plot_number || '0').split(/[^0-9]/)[0] || '0', 10);
        const nb = parseInt(String(b.plot_number || '0').split(/[^0-9]/)[0] || '0', 10);
        return na - nb;
    });
});

// Uniform grid: equal parcel cells with roads every N rows/columns
const grid = computed(() => {
    const n = plotsSorted.value.length || 1;
    const cols = Math.max(1, Math.ceil(Math.sqrt(n * 1.6)));
    const rows = Math.ceil(n / cols);
    return { cols, rows };
});

const gridWidth = computed(() => grid.value.cols * CELL_W + (grid.value.cols - 1) * GAP + Math.floor((grid.value.cols - 1) / ROAD_EVERY_COL) * ROAD);
const gridHeight = computed(() => grid.value.rows * CELL_H + (grid.value.rows - 1) * GAP + Math.floor((grid.value.rows - 1) / ROAD_EVERY_ROW) * ROAD);
const originX = computed(() => Math.round((W - gridWidth.value) / 2));
const originY = computed(() => Math.round((620 - gridHeight.value) / 2));

const cells = computed(() => plotsSorted.value.map((p, i) => {
    const col = i % grid.value.cols;
    const row = Math.floor(i / grid.value.cols);
    const roadCols = Math.floor(col / ROAD_EVERY_COL);
    const roadRows = Math.floor(row / ROAD_EVERY_ROW);
    return {
        p,
        x: originX.value + col * (CELL_W + GAP) + roadCols * ROAD,
        y: originY.value + row * (CELL_H + GAP) + roadRows * ROAD,
    };
}));

const roadCols = computed(() => {
    const xs = [];
    for (let c = ROAD_EVERY_COL - 1; c < grid.value.cols - 1; c += ROAD_EVERY_COL) {
        const roadColsCount = Math.floor(c / ROAD_EVERY_COL);
        xs.push(originX.value + (c + 1) * CELL_W + c * GAP + roadColsCount * ROAD);
    }
    return xs;
});

const roadRows = computed(() => {
    const ys = [];
    for (let r = ROAD_EVERY_ROW - 1; r < grid.value.rows - 1; r += ROAD_EVERY_ROW) {
        const roadRowsCount = Math.floor(r / ROAD_EVERY_ROW);
        ys.push(originY.value + (r + 1) * CELL_H + r * GAP + roadRowsCount * ROAD);
    }
    return ys;
});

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
function labelFor(p) {
    const t = String(p.plot_number || p.name || '?');
    if (t.length <= 9) return [t];
    const words = t.split(/\s+/);
    const lines = [];
    let cur = '';
    for (const w of words) {
        if ((cur + ' ' + w).trim().length > 9 && cur) { lines.push(cur.trim()); cur = w; }
        else cur = (cur + ' ' + w).trim();
    }
    if (cur) lines.push(cur.trim());
    return lines.slice(0, 2);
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
    const s = Math.min(150 / CELL_W, 90 / CELL_H);
    return {
        w: Math.max(Math.min(CELL_W * s, 150), 70),
        h: Math.max(Math.min(CELL_H * s, 90), 44),
    };
});

const tooltipStyle = computed(() => {
    if (!tooltip.value) return {};
    const wrapW = planWrap.value?.clientWidth || 600;
    const half = 160;
    const x = Math.min(Math.max(tooltip.value.x, half), wrapW - half);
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
        const lat = parseFloat(p.latitude);
        const lng = parseFloat(p.longitude);
        if (isNaN(lat) || isNaN(lng)) return;
        let layer;
        if (p.boundary_coordinates && p.boundary_coordinates.length >= 3) {
            layer = L.polygon(p.boundary_coordinates, { color: statusColor(p.status), weight: 2, fillOpacity: 0.25 });
            p.boundary_coordinates.forEach(c => bounds.push(c));
        } else {
            layer = L.polygon(defaultBox(lat, lng, p), { color: statusColor(p.status), weight: 2, fillOpacity: 0.25 });
            bounds.push([lat, lng]);
        }
        layer.bindPopup(popupHtml(p));
        layer.bindTooltip(String(p.plot_number || p.name || ''), { permanent: true, direction: 'center', className: 'plot-label' });
        layer.addTo(map);
        plotLayers.push(layer);
    });
    if (bounds.length) map.fitBounds(bounds, { padding: [20, 20] });
}

// Dynamic box for plots without drawn boundaries: a square around lat/lng
// sized from the plot area (or a default) so every registered plot shows as a box.
function defaultBox(lat, lng, p) {
    const METERS_PER_DEG_LAT = 111320;
    const metersPerDegLng = METERS_PER_DEG_LAT * Math.cos((lat * Math.PI) / 180);
    let side = 12;
    if (p.size && parseFloat(p.size) > 0) {
        const size = parseFloat(p.size);
        const unit = String(p.size_unit || 'sqm').toLowerCase();
        const sqm = unit.includes('acre') ? size * 4046.86 : unit.includes('hec') ? size * 10000 : size;
        side = Math.max(6, Math.sqrt(sqm));
    }
    const latOff = side / (2 * METERS_PER_DEG_LAT);
    const lngOff = side / (2 * metersPerDegLng);
    return [
        [lat - latOff, lng - lngOff],
        [lat - latOff, lng + lngOff],
        [lat + latOff, lng + lngOff],
        [lat + latOff, lng - lngOff],
    ];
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
    width: 320px;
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
.plot-label {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid rgba(0, 0, 0, 0.2);
    border-radius: 4px;
    padding: 1px 5px;
    font-size: 10px;
    font-weight: 700;
    color: #111827;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
}
.plot-label::before { display: none !important; }
</style>

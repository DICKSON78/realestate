<template>
    <div>
        <!-- ── HERO (video background) ── -->
        <section class="relative py-24 lg:py-32 overflow-hidden bg-[#1a0a0a]" id="hero">
            <div class="absolute inset-0 z-0">
                <video
                    v-if="heroVideo"
                    autoplay muted loop playsinline
                    class="w-full h-full object-cover"
                    poster="/images/hero-fallback.jpg"
                >
                    <source :src="heroVideo" type="video/mp4">
                </video>
                <div class="absolute inset-0 bg-[#1a0a0a]/70"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-[#1a0a0a]"></div>
            </div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <p class="text-gold-500 text-xs font-bold tracking-[2px] uppercase mb-3">TANZANIA'S #1 REAL ESTATE PLATFORM</p>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.1] tracking-tight">
                            FIND YOUR<br />
                            <span class="text-gold-500">DREAM PROPERTY</span>
                        </h1>
                        <p class="text-gray-300 text-sm mt-6 leading-relaxed max-w-md">
                            The most comprehensive real estate management platform in Tanzania. From Dar es Salaam to Zanzibar, we connect you with premier properties.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 mt-8">
                            <Link href="/our-properties" class="btn-pill">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                Explore Properties
                            </Link>
                            <Link href="/our-projects" class="btn-pill-gold">
                                Our Projects
                            </Link>
                        </div>
                        <div class="flex items-center gap-8 mt-12">
                            <div>
                                <p class="text-3xl font-extrabold text-white">{{ properties.length }}+</p>
                                <p class="text-gray-400 text-xs uppercase tracking-wider">Featured Listings</p>
                            </div>
                            <div class="h-10 w-px bg-white/20"></div>
                            <div>
                                <p class="text-3xl font-extrabold text-white">{{ projects.length }}+</p>
                                <p class="text-gray-400 text-xs uppercase tracking-wider">Active Projects</p>
                            </div>
                            <div class="h-10 w-px bg-white/20"></div>
                            <div>
                                <p class="text-3xl font-extrabold text-white">500+</p>
                                <p class="text-gray-400 text-xs uppercase tracking-wider">Happy Clients</p>
                            </div>
                        </div>
                    </div>

                    <div class="hidden lg:block space-y-4">
                        <div class="bg-white rounded-2xl shadow-xl p-5 flex items-center gap-4">
                            <div class="w-11 h-11 rounded-full bg-maroon-800 border-2 border-gold-500 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">Good morning,</p>
                                <p class="text-black font-extrabold text-xl">Future Homeowner</p>
                            </div>
                            <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-key text-gray-500 text-sm"></i>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-maroon-800 to-maroon-950 rounded-2xl shadow-xl p-5 border border-gold-500/30">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-gray-300 text-[10px] font-bold uppercase tracking-wider">Top Listing Today</p>
                                <span class="px-2 py-0.5 rounded-full bg-gold-500 text-[#1a0a0a] text-[9px] font-bold uppercase tracking-wider">
                                    <i class="fas fa-fire mr-0.5"></i> Hot
                                </span>
                            </div>
                            <p class="text-white text-3xl font-extrabold">{{ firstPrice }}</p>
                            <p class="text-gold-500 text-xs mt-1.5 font-semibold">&uarr; {{ topListingName }}</p>
                        </div>

                        <div class="bg-white rounded-2xl shadow-xl p-5">
                            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider mb-3">Quick Stats</p>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="text-center py-2 bg-gray-50 rounded-xl">
                                    <p class="text-2xl font-extrabold text-maroon-800">{{ totalBedrooms }}+</p>
                                    <p class="text-gray-400 text-[10px] mt-0.5">Bedrooms</p>
                                </div>
                                <div class="text-center py-2 bg-gray-50 rounded-xl">
                                    <p class="text-2xl font-extrabold text-maroon-800">{{ regionsCount }}</p>
                                    <p class="text-gray-400 text-[10px] mt-0.5">Regions</p>
                                </div>
                                <div class="text-center py-2 bg-gray-50 rounded-xl">
                                    <p class="text-2xl font-extrabold text-maroon-800">{{ properties.length }}+</p>
                                    <p class="text-gray-400 text-[10px] mt-0.5">Listings</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-xl p-5">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-gray-500 text-xs font-bold">Featured Properties</p>
                                <Link href="/our-properties" class="text-gold-600 text-[10px] font-bold uppercase tracking-wider hover:text-gold-700">View all</Link>
                            </div>
                            <div class="space-y-2">
                                <div v-for="p in properties.slice(0, 3)" :key="p.id" class="flex items-center justify-between gap-3 py-2.5 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100 shrink-0">
                                            <div v-if="p.images?.[0]" class="w-full h-full bg-cover bg-center" :style="'background-image: url(/' + p.images[0].path + ')'"></div>
                                            <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-xs"><i class="fas fa-building"></i></div>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-black text-xs font-bold truncate">{{ p.name }}</p>
                                            <p class="text-gray-400 text-[10px] truncate">{{ p.region }}</p>
                                        </div>
                                    </div>
                                    <p class="text-black font-extrabold text-xs shrink-0">{{ formatMoney(p.price) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── WHY CHOOSE REMS ── -->
        <section class="bg-gray-50 py-20 lg:py-28" id="why">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-14">
                    <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-3">WHY CHOOSE REMS</p>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-black">Built for Tanzania</h2>
                    <p class="text-gray-500 text-sm mt-4 max-w-xl mx-auto">
                        A trustworthy partner that helps you own property across Mainland Tanzania and Zanzibar.
                    </p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div v-for="reason in reasons" :key="reason.title" class="bg-white p-6 rounded-2xl border border-gray-100 hover:border-gold-500/40 transition-all group">
                        <div class="w-12 h-12 rounded-full bg-[#1a0a0a] flex items-center justify-center mb-5 group-hover:bg-gold-500 transition-colors">
                            <i class="fas text-white text-lg" :class="reason.icon"></i>
                        </div>
                        <h3 class="text-black font-bold text-lg mb-2">{{ reason.title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">{{ reason.desc }}</p>
                    </div>
                </div>
                <div class="text-center mt-10">
                    <Link href="/about" class="btn-pill">
                        LEARN MORE
                    </Link>
                </div>
            </div>
        </section>

        <!-- ── STORY ── -->
        <section class="bg-white py-20 lg:py-28 overflow-hidden" id="story">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    <div class="relative">
                        <div class="rounded-2xl overflow-hidden shadow-xl">
                            <div v-if="storyImage" class="w-full h-80 lg:h-96 bg-cover bg-center" :style="'background-image: url(' + storyImage + ')'"></div>
                            <div v-else class="w-full h-80 lg:h-96 bg-gradient-to-br from-maroon-800 to-maroon-900 flex items-center justify-center">
                                <i class="fas fa-home text-white/20 text-8xl"></i>
                            </div>
                        </div>
                        <div class="absolute -bottom-5 -right-5 bg-gold-500 p-5 rounded-2xl shadow-lg hidden sm:block">
                            <p class="text-[#1a0a0a] text-3xl font-extrabold">{{ projects.length }}+</p>
                            <p class="text-[#1a0a0a]/80 text-xs font-semibold">Active Projects</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-3">OUR STORY</p>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-black leading-tight">
                            The Road to Your Dream Home.
                        </h2>
                        <div class="mt-6 space-y-4 text-gray-500 text-sm leading-relaxed max-w-lg">
                            <p>
                                We are on a mission to make property ownership accessible across Tanzania, connecting buyers with verified land, homes and apartments.
                            </p>
                            <p>
                                Our platform empowers buyers, sellers and agents with the tools they need — transparent pricing, digital contracts and flexible payment plans.
                            </p>
                        </div>
                        <div class="mt-8">
                            <Link href="/about" class="btn-pill">
                                ABOUT US
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── FEATURED PROPERTIES (dark products grid) ── -->
        <section v-if="properties.length" class="bg-[#1a0a0a] py-16 lg:py-24" id="properties">
            <div class="max-w-7xl mx-auto px-6">
                <p class="eyebrow mb-2">FEATURED LISTINGS</p>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-white mb-10 max-w-2xl">
                    Properties That Fuel Your <span class="text-gold-500">Future</span>.
                </h2>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <Link v-for="p in properties.slice(0, 4)" :key="p.id" :href="`/our-properties/${p.id}`"
                        class="group relative overflow-hidden bg-white/5 border border-white/10 hover:border-gold-500/50 transition-colors duration-300">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <div v-if="p.images?.[0]" class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" :style="'background-image: url(/' + p.images[0].path + ')'"></div>
                            <div v-else class="w-full h-full flex items-center justify-center text-white/20 text-4xl">
                                <i class="fas fa-building"></i>
                            </div>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-500 text-[#1a0a0a]">{{ p.category }}</span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-white font-bold text-base mb-3 pb-3 border-b border-white/20 truncate">{{ p.name }}</h3>
                            <p class="text-gray-400 text-[11px] mb-2"><i class="fas fa-map-marker-alt mr-1 text-gold-500"></i>{{ p.region }}{{ p.district ? ', ' + p.district : '' }}</p>
                            <div class="flex items-center justify-between">
                                <p class="text-gold-500 font-bold text-sm">{{ formatMoney(p.price) }}</p>
                                <i class="fas fa-arrow-right text-white/40 group-hover:text-gold-500 group-hover:translate-x-1 transition-all"></i>
                            </div>
                        </div>
                    </Link>
                </div>

                <div class="flex justify-center mt-10">
                    <Link href="/our-properties" class="btn-pill-gold">
                        <i class="fas fa-search"></i>
                        BROWSE ALL PROPERTIES
                    </Link>
                </div>
            </div>
        </section>

        <!-- ── NEWS / BLOG (advertising space) ── -->
        <section class="bg-gray-50 py-16 lg:py-24" id="newsroom">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-2">NEWS & MEDIA</p>
                        <h2 class="text-3xl lg:text-4xl font-extrabold text-black">Making The News</h2>
                    </div>
                    <Link href="/blog" class="btn-pill btn-pill-sm hidden sm:inline-flex">VIEW BLOG</Link>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    <article v-for="post in posts" :key="post.id" class="group cursor-pointer">
                        <div class="aspect-[16/10] bg-gray-100 overflow-hidden mb-4 relative">
                            <video
                                v-if="post.video_url"
                                :src="post.video_url"
                                autoplay muted loop playsinline
                                class="w-full h-full object-cover"
                            ></video>
                            <img
                                v-else-if="post.image_path"
                                :src="post.image_path"
                                :alt="post.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                            <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-maroon-800 to-maroon-900 text-white/30 text-5xl">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <span v-if="post.video_url" class="absolute top-3 right-3 w-10 h-10 rounded-full bg-black/50 backdrop-blur flex items-center justify-center text-white">
                                <i class="fas fa-play text-xs"></i>
                            </span>
                            <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/90 text-maroon-800">{{ post.category || 'News' }}</span>
                        </div>
                        <p class="text-xs text-gray-400 font-semibold tracking-[1px] uppercase mb-1">{{ post.author_name || 'REMS' }} · {{ formatDate(post.published_at) }}</p>
                        <h3 class="text-sm font-bold text-black leading-relaxed">{{ post.title }}</h3>
                    </article>
                </div>

                <div class="text-center mt-10">
                    <Link href="/blog" class="btn-pill sm:hidden">VIEW BLOG</Link>
                </div>
            </div>
        </section>

        <!-- ── MAIN CTA ── -->
        <section class="bg-[#1a0a0a] py-20 lg:py-28 text-center" id="cta">
            <div class="max-w-7xl mx-auto px-6">
                <div class="max-w-3xl mx-auto">
                    <p class="eyebrow mb-3">DON'T WAIT</p>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                        Own Your Property <span class="text-gold-500">Today</span>
                    </h2>
                    <p class="text-gray-400 text-sm mt-6 leading-relaxed max-w-xl mx-auto">
                        Take control of your real estate journey with our all-in-one platform. Join hundreds of clients already building with REMS.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4 justify-center">
                        <Link href="/our-properties" class="btn-pill">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            BROWSE PROPERTIES
                        </Link>
                        <Link href="/contact" class="btn-pill-gold">Contact Us</Link>
                    </div>
                    <p class="text-gold-500 text-sm font-bold mt-8 tracking-wider">#YourDreamProperty</p>
                </div>
            </div>
        </section>

        <!-- ── TESTIMONIAL / VIDEO ── -->
        <section class="bg-[#1a0a0a] py-16 lg:py-24" id="testimonial">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <p class="eyebrow mb-3">CLIENT STORY</p>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                            Fast & Reliable <span class="text-gold-500">Property Handover</span>.
                        </h2>
                        <p class="text-gray-300 text-base mt-6 leading-relaxed max-w-md">
                            &ldquo;REMS transformed how I found and financed my plot. From first site visit to signing the contract, everything was seamless and transparent.&rdquo;
                        </p>
                        <div class="mt-8">
                            <Link href="/our-properties" class="btn-pill">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                GET STARTED
                            </Link>
                        </div>
                    </div>
                    <div class="flex justify-center lg:justify-end">
                        <div class="relative border border-white/15 rounded-lg overflow-hidden w-full max-w-md aspect-video bg-black">
                            <video
                                :src="testimonialVideo"
                                autoplay muted loop playsinline
                                class="w-full h-full object-cover"
                            ></video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── PROJECTS ── -->
        <section v-if="projects.length" class="bg-white py-16 lg:py-24" id="how">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-12">
                    <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-2">OUR PROJECTS</p>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-black mb-12">Developments Across Tanzania</h2>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <Link v-for="p in projects" :key="p.id" :href="`/our-projects/${p.id}`"
                        class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
                            <div v-if="p.map_image_path" class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" :style="'background-image: url(/storage/' + p.map_image_path + ')'"></div>
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-6xl">
                                <i class="fas fa-building"></i>
                            </div>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-500 text-[#1a0a0a]">{{ p.status }}</span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-black font-bold text-base mb-3 pb-3 border-b border-gray-100 truncate">{{ p.name }}</h3>
                            <p class="text-gray-500 text-sm mb-4"><i class="fas fa-map-marker-alt mr-1 text-maroon-700"></i>{{ p.district }}, {{ p.region }}</p>
                            <div class="flex items-center justify-between">
                                <p class="text-gray-400 text-xs font-semibold">{{ p.properties_count || 0 }} properties</p>
                                <span class="inline-flex items-center gap-1 text-sm font-bold text-maroon-800 group-hover:text-gold-600 uppercase tracking-wider">
                                    View Details <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </span>
                            </div>
                        </div>
                    </Link>
                </div>
                <div class="flex justify-center mt-12">
                    <Link href="/our-projects" class="btn-pill">
                        VIEW ALL PROJECTS
                    </Link>
                </div>
            </div>
        </section>

        <!-- ── HOW IT WORKS ── -->
        <section class="bg-gray-50 py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-2">HOW IT WORKS</p>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-black mb-12">4 Simple Steps</h2>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">
                    <div v-for="(step, i) in steps" :key="i" class="text-center">
                        <div class="flex items-center justify-center gap-3 mb-4">
                            <div class="w-9 h-9 rounded-full bg-gold-500 flex items-center justify-center">
                                <i class="fas fa-check text-white text-sm"></i>
                            </div>
                            <div class="w-9 h-9 rounded-full border-2 border-gray-300 flex items-center justify-center">
                                <span class="text-gray-700 font-bold text-sm">{{ i + 1 }}</span>
                            </div>
                        </div>
                        <h3 class="text-black font-bold text-lg mb-2">{{ step.title }}</h3>
                        <p class="text-gray-500 text-xs leading-relaxed max-w-[260px] mx-auto">{{ step.desc }}</p>
                    </div>
                </div>

                <div class="mt-12">
                    <Link href="/register" class="btn-pill">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                        GET STARTED
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate } from '../../helpers.js';

const props = defineProps({
    projects: Array,
    properties: Array,
    posts: Array,
    activities: Array,
});

const heroVideo = 'https://cdn.pixabay.com/video/2021/01/05/61193-497862950_large.mp4';
const testimonialVideo = 'https://cdn.pixabay.com/video/2022/05/04/115980-706323936_large.mp4';
const storyImage = props.properties?.[0]?.images?.[0] ? '/' + props.properties[0].images[0].path : null;

const firstPrice = computed(() => props.properties?.[0] ? formatMoney(props.properties[0].price) : 'TSh 0');
const topListingName = computed(() => props.properties?.[0]?.name || 'Premium Plot, Prime Location');
const totalBedrooms = computed(() => (props.properties || []).reduce((s, p) => s + (Number(p.bedrooms) || 0), 0));
const regionsCount = computed(() => new Set((props.properties || []).map(p => p.region).filter(Boolean)).size);

const reasons = [
    {
        title: 'Multi-Branch Coverage',
        desc: 'Head office in Dar es Salaam with branches across all regions of Mainland Tanzania and Zanzibar.',
        icon: 'fa-building',
    },
    {
        title: 'Verified Properties',
        desc: 'Every plot and home is verified with clean titles, survey plans and transparent documentation.',
        icon: 'fa-file-contract',
    },
    {
        title: 'Flexible Payments',
        desc: 'Reserve with a small deposit and spread the balance over instalment plans that fit your budget.',
        icon: 'fa-coins',
    },
    {
        title: 'Digital Contracts',
        desc: 'Secure e-signatures, transparent payment tracking and 24/7 support at every step.',
        icon: 'fa-shield-alt',
    },
];

const steps = [
    {
        title: 'Create Your Account',
        desc: 'Sign up in minutes and verify your details to start your property journey.',
    },
    {
        title: 'Browse Properties',
        desc: 'Explore verified plots, homes and apartments with real images and transparent pricing.',
    },
    {
        title: 'Book a Site Visit',
        desc: 'Visit the property with our team and see it for yourself before you decide.',
    },
    {
        title: 'Own Your Property',
        desc: 'Sign your digital contract, set up flexible payments and receive your keys.',
    },
];
</script>

<template>
    <div>
        <!-- ── Page hero ── -->
        <section class="bg-[#1a0a0a] py-16 lg:py-20 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <p class="eyebrow mb-3">NEWS, MEDIA & ADS</p>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight">
                    The <span class="text-gold-500">REMS</span> Blog
                </h1>
                <p class="text-gray-300 text-sm mt-4 max-w-xl">
                    Insights, guides and featured listings. A space for property news and advertising from across Tanzania.
                </p>
            </div>
        </section>

        <!-- ── Featured property ads ── -->
        <section v-if="properties.length" class="bg-gray-50 py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-2">FEATURED ADS</p>
                        <h2 class="text-3xl lg:text-4xl font-extrabold text-black">Properties On Sale Now</h2>
                    </div>
                    <Link href="/our-properties" class="btn-pill btn-pill-sm hidden sm:inline-flex">VIEW ALL</Link>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <Link v-for="p in properties" :key="p.id" :href="`/our-properties/${p.id}`"
                        class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all">
                        <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
                            <video
                                v-if="p.video_url"
                                :src="p.video_url"
                                autoplay muted loop playsinline
                                class="w-full h-full object-cover"
                            ></video>
                            <div v-else-if="p.images?.[0]" class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" :style="'background-image: url(/' + p.images[0].path + ')'"></div>
                            <div v-else class="w-full h-full flex items-center justify-center text-gray-300 text-4xl">
                                <i class="fas fa-building"></i>
                            </div>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-maroon-800 text-white">{{ p.category }}</span>
                            <span v-if="p.video_url" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-black/50 backdrop-blur flex items-center justify-center text-white">
                                <i class="fas fa-play text-xs"></i>
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-sm font-bold text-black truncate">{{ p.name }}</h3>
                            <p class="text-xs text-gray-500 mt-1"><i class="fas fa-map-marker-alt mr-1 text-maroon-700"></i>{{ p.region }}{{ p.district ? ', ' + p.district : '' }}</p>
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-gold-700 font-extrabold text-sm">{{ formatMoney(p.price) }}</p>
                                <span class="text-xs font-bold text-maroon-800 uppercase tracking-wider">View <i class="fas fa-arrow-right ml-1"></i></span>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ── Blog posts grid ── -->
        <section class="bg-white py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-maroon-700 text-xs font-bold tracking-[2px] uppercase mb-2">LATEST ARTICLES</p>
                        <h2 class="text-3xl lg:text-4xl font-extrabold text-black">From The Blog</h2>
                    </div>
                </div>

                <div v-if="posts.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <article v-for="post in posts" :key="post.id" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all flex flex-col">
                        <div class="aspect-[16/10] bg-gray-100 overflow-hidden relative">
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
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-700">{{ post.category || 'News' }}</span>
                                <span class="text-xs text-gray-400">{{ formatDate(post.published_at) }}</span>
                            </div>
                            <h3 class="text-base font-bold text-black leading-relaxed mb-2">{{ post.title }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed mb-4 flex-1">{{ post.excerpt || post.body?.substring(0, 140) }}</p>
                            <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">{{ post.author_name || 'REMS' }}</p>
                        </div>
                    </article>
                </div>

                <div v-else class="text-center py-20">
                    <i class="fas fa-newspaper text-6xl text-gray-200 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-500">No articles yet</h3>
                    <p class="text-gray-400 mt-1">Check back soon for new content.</p>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { formatMoney, formatDate } from '../../helpers.js';

defineProps({
    posts: Array,
    properties: Array,
});
</script>

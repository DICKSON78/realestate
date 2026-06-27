<template>
    <div>
        <section class="relative min-h-[90vh] flex items-center bg-warm-50 overflow-hidden diagonal-boxes-light">
            <div class="absolute top-[-120px] right-[-120px] w-[400px] h-[400px] bg-maroon-800/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-80px] left-[-80px] w-[300px] h-[300px] bg-gold-500/10 rounded-full blur-[100px]"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="badge-pill mb-6">
                            <span class="badge-dot"></span>
                            Tanzania's #1 Real Estate Platform
                        </div>
                        <h1 class="text-6xl md:text-7xl font-black text-text-primary tracking-tighter leading-[0.88] mb-6">
                            Find Your<br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-maroon-800 to-maroon-600">Dream Property</span>
                        </h1>
                        <p class="text-xl text-text-secondary mb-8 max-w-lg">
                            The most comprehensive real estate management platform in Tanzania. From Dar es Salaam to Zanzibar, we connect you with premier properties.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <Link href="/our-projects" class="btn-primary inline-flex items-center gap-3 px-10 py-5 text-sm shadow-2xl shadow-maroon-800/30">
                                Explore Projects
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </Link>
                            <Link href="/about" class="btn-outline inline-flex items-center gap-3 px-10 py-5 text-sm">
                                Learn More
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </Link>
                        </div>
                        <div class="flex items-center gap-6 mt-10">
                            <div class="flex -space-x-3">
                                <div v-for="n in 4" :key="n" class="w-10 h-10 rounded-full border-2 border-white bg-maroon-100 flex items-center justify-center text-xs font-bold text-maroon-800 shadow-sm">
                                    {{ ['JD', 'MK', 'AS', 'ZN'][n-1] }}
                                </div>
                            </div>
                            <div>
                                <p class="text-2xl font-black text-text-primary">500+</p>
                                <p class="text-xs text-text-secondary uppercase tracking-wider">Happy Clients</p>
                            </div>
                            <div class="h-10 w-px bg-gray-200"></div>
                            <div>
                                <p class="text-2xl font-black text-text-primary">4.9</p>
                                <p class="text-xs text-text-secondary uppercase tracking-wider">Avg Rating</p>
                            </div>
                        </div>
                    </div>

                    <div class="hidden lg:grid grid-cols-2 gap-4">
                        <div class="bg-white rounded-[32px] p-8 shadow-xl shadow-black/5 border border-gray-100/50">
                            <div class="w-14 h-14 bg-maroon-100 rounded-2xl flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-maroon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <p class="text-3xl font-black text-text-primary">{{ projects.length }}+</p>
                            <p class="text-sm text-text-secondary mt-1">Active Projects</p>
                        </div>
                        <div class="bg-maroon-800 rounded-[32px] p-8 shadow-xl shadow-maroon-800/20 text-white -mt-8">
                            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                            <p class="text-3xl font-black">Multi-Branch</p>
                            <p class="text-sm text-white/70 mt-1">Across Tanzania</p>
                        </div>
                        <div class="bg-white rounded-[32px] p-8 shadow-xl shadow-black/5 border border-gray-100/50 -ml-4">
                            <div class="w-14 h-14 bg-gold-100 rounded-2xl flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-3xl font-black text-text-primary">Flexible</p>
                            <p class="text-sm text-text-secondary mt-1">Payment Plans</p>
                        </div>
                        <div class="bg-white rounded-[32px] p-8 shadow-xl shadow-black/5 border border-gray-100/50">
                            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <p class="text-3xl font-black text-text-primary">100%</p>
                            <p class="text-sm text-text-secondary mt-1">Secure Process</p>
                        </div>
                    </div>
                </div>
            </div>

            <svg class="absolute bottom-0 left-0 right-0 w-full" viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path fill="#FFFFFF" d="M0,50 C360,100 1080,0 1440,50 L1440,100 L0,100 Z"></path>
            </svg>
        </section>

        <section v-if="projects.length" class="py-24 bg-white relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <div class="badge-pill justify-center mx-auto mb-4">
                        <span class="badge-dot"></span>
                        Featured Projects
                    </div>
                    <h2 class="section-title">Discover Premium Properties</h2>
                    <p class="section-subtitle mx-auto">Explore our hand-picked selection of premier real estate projects across Tanzania</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="p in projects" :key="p.id" class="group relative bg-white rounded-[32px] p-8 hover:bg-maroon-800 transition-all duration-500 overflow-hidden cursor-pointer shadow-xl shadow-black/5 border border-gray-100/50">
                        <span class="absolute top-6 right-6 text-7xl font-black text-gray-100 group-hover:text-white/5 transition-colors duration-500 select-none">{{ String(p.id).padStart(2, '0') }}</span>
                        <div class="w-14 h-14 bg-maroon-100 group-hover:bg-white/20 rounded-2xl flex items-center justify-center mb-6 transition-all duration-500">
                            <svg class="w-7 h-7 text-maroon-600 group-hover:text-white transition-all duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-text-primary group-hover:text-white transition-all duration-500 premium-text">{{ p.name }}</h3>
                        <p class="text-sm text-text-secondary group-hover:text-white/70 mt-2 premium-muted">{{ p.region }}{{ p.district ? ', ' + p.district : '' }}</p>
                        <div class="flex items-center gap-4 mt-4 text-sm">
                            <span class="text-text-secondary group-hover:text-white/70 premium-muted">
                                <i class="fas fa-building mr-1"></i> {{ p.properties_count || 0 }} properties
                            </span>
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-100 group-hover:border-white/10 transition-all duration-500">
                            <Link :href="`/our-projects/${p.id}`" class="text-sm font-bold text-maroon-800 group-hover:text-gold-400 transition-all duration-500 uppercase tracking-wider">
                                View Details <i class="fas fa-arrow-right ml-2"></i>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-12">
                    <Link href="/our-projects" class="btn-primary inline-flex items-center gap-3 px-10 py-4 text-sm">
                        View All Projects
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </Link>
                </div>
            </div>
        </section>

        <section class="py-24 bg-warm-50 diagonal-boxes-light relative overflow-hidden">
            <div class="absolute top-20 right-20 w-60 h-60 bg-gold-500/5 rounded-full blur-[80px]"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <div class="badge-pill justify-center mx-auto mb-4">
                        <span class="badge-dot"></span>
                        Why Choose REMS
                    </div>
                    <h2 class="section-title">Built for Tanzania</h2>
                    <p class="section-subtitle mx-auto">The most comprehensive real estate solution covering Mainland Tanzania and Zanzibar</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="card-premium group">
                        <span class="text-6xl font-black text-gray-100 group-hover:text-white/10 transition-colors absolute top-4 right-6">01</span>
                        <div class="w-14 h-14 bg-maroon-100 premium-icon rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-maroon-600 group-hover:text-white transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-primary premium-text">Multi-Branch Coverage</h3>
                        <p class="text-sm text-text-secondary mt-3 premium-muted">Head office in Dar es Salaam with branches across all regions of Tanzania Mainland and Zanzibar.</p>
                    </div>

                    <div class="card-premium group">
                        <span class="text-6xl font-black text-gray-100 group-hover:text-white/10 transition-colors absolute top-4 right-6">02</span>
                        <div class="w-14 h-14 bg-gold-100 premium-icon rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-gold-600 group-hover:text-white transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-primary premium-text">Secure Transactions</h3>
                        <p class="text-sm text-text-secondary mt-3 premium-muted">Every transaction is documented with digital contracts, e-signatures, and transparent payment tracking.</p>
                    </div>

                    <div class="card-premium group">
                        <span class="text-6xl font-black text-gray-100 group-hover:text-white/10 transition-colors absolute top-4 right-6">03</span>
                        <div class="w-14 h-14 bg-blue-100 premium-icon rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-primary premium-text">Real-Time Analytics</h3>
                        <p class="text-sm text-text-secondary mt-3 premium-muted">Comprehensive dashboards with real-time KPIs, revenue tracking, and performance metrics.</p>
                    </div>

                    <div class="card-premium group">
                        <span class="text-6xl font-black text-gray-100 group-hover:text-white/10 transition-colors absolute top-4 right-6">04</span>
                        <div class="w-14 h-14 bg-green-100 premium-icon rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-green-600 group-hover:text-white transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-text-primary premium-text">24/7 Support</h3>
                        <p class="text-sm text-text-secondary mt-3 premium-muted">Dedicated support team available around the clock to assist with all your real estate needs.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <p class="text-5xl font-black text-maroon-800">500+</p>
                        <p class="text-sm text-text-secondary uppercase tracking-wider mt-2">Properties Listed</p>
                    </div>
                    <div class="text-center">
                        <p class="text-5xl font-black text-maroon-800">50+</p>
                        <p class="text-sm text-text-secondary uppercase tracking-wider mt-2">Active Projects</p>
                    </div>
                    <div class="text-center">
                        <p class="text-5xl font-black text-maroon-800">98%</p>
                        <p class="text-sm text-text-secondary uppercase tracking-wider mt-2">Client Satisfaction</p>
                    </div>
                    <div class="text-center">
                        <p class="text-5xl font-black text-maroon-800">10+</p>
                        <p class="text-sm text-text-secondary uppercase tracking-wider mt-2">Branch Offices</p>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="activities.length" class="py-24 bg-warm-50 diagonal-boxes-light">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <div class="badge-pill justify-center mx-auto mb-4">
                        <span class="badge-dot"></span>
                        Latest Updates
                    </div>
                    <h2 class="section-title">Recent Activities</h2>
                    <p class="section-subtitle mx-auto">Stay updated with our latest developments and achievements</p>
                </div>
                <div class="max-w-3xl mx-auto">
                    <div v-for="act in activities" :key="act.id" class="relative pl-8 pb-8 border-l-2 border-maroon-200 last:pb-0">
                        <div class="absolute left-[-9px] top-1 w-4 h-4 rounded-full bg-maroon-800 border-2 border-white"></div>
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <p class="text-sm text-gray-900 font-medium">{{ act.description }}</p>
                            <p class="text-xs text-gray-500 mt-2">{{ timeAgo(act.created_at) }}</p>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-12">
                    <Link href="/activities" class="btn-outline inline-flex items-center gap-3 px-8 py-3 text-xs">View All Activities</Link>
                </div>
            </div>
        </section>

        <section class="py-24 bg-gradient-to-r from-maroon-800 to-maroon-700 relative overflow-hidden diagonal-boxes">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-gold-500/5 rounded-full blur-[150px]"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-5xl md:text-6xl font-black text-white tracking-tighter uppercase leading-none mb-6">
                    Ready to Find Your<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-gold-600">Dream Property?</span>
                </h2>
                <p class="text-xl text-white/70 max-w-2xl mx-auto mb-10">Join hundreds of satisfied clients who have found their perfect property through REMS</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <Link href="/our-projects" class="inline-flex items-center gap-3 px-10 py-5 bg-white text-maroon-800 font-extrabold rounded-xl text-sm uppercase tracking-widest shadow-2xl shadow-black/20 hover:bg-gold-50 hover:translate-y-[-2px] transition-all duration-300">
                        Browse Properties
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </Link>
                    <Link href="/contact" class="inline-flex items-center gap-3 px-10 py-5 bg-white/10 text-white font-bold rounded-xl text-sm uppercase tracking-widest border border-white/20 hover:bg-white/20 hover:translate-y-[-2px] transition-all duration-300">
                        Contact Us
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </Link>
                </div>
                <div class="flex items-center justify-center gap-8 mt-12">
                    <div class="flex items-center gap-2 text-white/50 text-xs uppercase tracking-wider">
                        <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        No Hidden Fees
                    </div>
                    <div class="flex items-center gap-2 text-white/50 text-xs uppercase tracking-wider">
                        <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Digital Contracts
                    </div>
                    <div class="flex items-center gap-2 text-white/50 text-xs uppercase tracking-wider">
                        <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        E-Signatures
                    </div>
                    <div class="flex items-center gap-2 text-white/50 text-xs uppercase tracking-wider">
                        <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        24/7 Support
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { timeAgo } from '../../helpers.js';

defineProps({
    projects: Array,
    activities: Array,
});
</script>

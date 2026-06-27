<template>
    <div class="min-h-screen bg-warm-50">
        <header class="fixed top-0 left-0 right-0 z-[1000] bg-white/90 backdrop-blur-xl border-b border-gray-200/50 shadow-sm transition-all duration-500">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <Link href="/" class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-maroon-800 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <span class="text-xl font-black text-maroon-800 tracking-tighter uppercase">REMS</span>
                    </Link>

                    <nav class="hidden lg:flex items-center gap-10">
                        <Link href="/" class="text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">Home</Link>
                        <Link href="/our-projects" class="text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">Projects</Link>
                        <Link href="/activities" class="text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">Activities</Link>
                        <Link href="/blog" class="text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">Blog</Link>
                        <Link href="/about" class="text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">About</Link>
                        <Link href="/contact" class="text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">Contact</Link>
                    </nav>

                    <div class="flex items-center gap-4">
                        <Link href="/login" class="hidden lg:inline-flex text-xs font-black uppercase tracking-widest text-text-secondary hover:text-maroon-800 transition-colors">Login</Link>
                        <Link href="/register" class="btn-primary px-6 py-3 text-[10px]">Get Started</Link>
                        <button @click="mobileOpen = !mobileOpen" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-100 transition-colors">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="mobileOpen ? 'M6 18L18 6M6 6l12 12' : 'M4 6h16M4 12h16M4 18h16'"/></svg>
                        </button>
                    </div>
                </div>

                <div v-show="mobileOpen" class="lg:hidden border-t border-gray-100 py-4 space-y-1">
                    <Link href="/" class="block px-3 py-2.5 text-sm font-bold text-text-secondary hover:text-maroon-800 hover:bg-maroon-50 rounded-xl transition-colors uppercase tracking-wider">Home</Link>
                    <Link href="/our-projects" class="block px-3 py-2.5 text-sm font-bold text-text-secondary hover:text-maroon-800 hover:bg-maroon-50 rounded-xl transition-colors uppercase tracking-wider">Projects</Link>
                    <Link href="/activities" class="block px-3 py-2.5 text-sm font-bold text-text-secondary hover:text-maroon-800 hover:bg-maroon-50 rounded-xl transition-colors uppercase tracking-wider">Activities</Link>
                    <Link href="/blog" class="block px-3 py-2.5 text-sm font-bold text-text-secondary hover:text-maroon-800 hover:bg-maroon-50 rounded-xl transition-colors uppercase tracking-wider">Blog</Link>
                    <Link href="/about" class="block px-3 py-2.5 text-sm font-bold text-text-secondary hover:text-maroon-800 hover:bg-maroon-50 rounded-xl transition-colors uppercase tracking-wider">About</Link>
                    <Link href="/contact" class="block px-3 py-2.5 text-sm font-bold text-text-secondary hover:text-maroon-800 hover:bg-maroon-50 rounded-xl transition-colors uppercase tracking-wider">Contact</Link>
                    <div class="border-t border-gray-100 pt-3 mt-3">
                        <Link href="/login" class="block px-3 py-2.5 text-sm font-bold text-maroon-800 rounded-xl transition-colors uppercase tracking-wider">Login</Link>
                        <Link href="/register" class="block px-3 py-2.5 text-sm font-bold text-white bg-maroon-800 rounded-xl text-center mt-2 uppercase tracking-wider">Get Started</Link>
                    </div>
                </div>
            </div>
        </header>

        <main class="pt-20">
            <slot />
        </main>

        <footer class="bg-maroon-900 text-white relative overflow-hidden diagonal-boxes">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-gold-500 to-transparent opacity-60"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                            <span class="text-xl font-black tracking-tighter uppercase">REMS</span>
                        </div>
                        <p class="text-white/60 text-sm leading-relaxed">Tanzania's premier real estate management platform. Connecting buyers with their dream properties across Mainland and Zanzibar.</p>
                        <div class="flex gap-3 mt-6">
                            <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white/40 hover:bg-white/20 hover:text-white transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg></a>
                            <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white/40 hover:bg-white/20 hover:text-white transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg></a>
                            <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white/40 hover:bg-white/20 hover:text-white transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-white/40 mb-6">Quick Links</h4>
                        <ul class="space-y-4">
                            <li><Link href="/our-projects" class="text-sm text-white/60 hover:text-white transition-colors">Our Projects</Link></li>
                            <li><Link href="/about" class="text-sm text-white/60 hover:text-white transition-colors">About Us</Link></li>
                            <li><Link href="/blog" class="text-sm text-white/60 hover:text-white transition-colors">Blog</Link></li>
                            <li><Link href="/contact" class="text-sm text-white/60 hover:text-white transition-colors">Contact</Link></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-white/40 mb-6">Services</h4>
                        <ul class="space-y-4">
                            <li><a href="#" class="text-sm text-white/60 hover:text-white transition-colors">Property Sales</a></li>
                            <li><a href="#" class="text-sm text-white/60 hover:text-white transition-colors">Property Rentals</a></li>
                            <li><a href="#" class="text-sm text-white/60 hover:text-white transition-colors">Valuation</a></li>
                            <li><a href="#" class="text-sm text-white/60 hover:text-white transition-colors">Consultancy</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-white/40 mb-6">Contact</h4>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <svg class="w-4 h-4 text-white/40 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="text-sm text-white/60">Dar es Salaam, Tanzania</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-4 h-4 text-white/40 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="text-sm text-white/60">+255 700 000 000</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-4 h-4 text-white/40 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span class="text-sm text-white/60">info@rems.co.tz</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-white/40">&copy; {{ new Date().getFullYear() }} REMS. All rights reserved.</p>
                    <div class="flex gap-6">
                        <a href="#" class="text-xs text-white/40 hover:text-white transition-colors">Privacy Policy</a>
                        <a href="#" class="text-xs text-white/40 hover:text-white transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const mobileOpen = ref(false);
</script>

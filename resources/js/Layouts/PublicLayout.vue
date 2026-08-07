<template>
    <div class="min-h-screen bg-white flex flex-col">
        <nav
            class="fixed top-0 left-0 right-0 z-[1000] transition-all duration-300"
            :class="scrolled ? 'bg-[#1a0a0a]/85 backdrop-blur-lg shadow-lg' : 'bg-[#1a0a0a]'"
        >
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-between h-[76px]">
                    <Link href="/" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-maroon-800 border-2 border-gold-500 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <span class="text-gold-500 font-bold text-lg tracking-wide">GGS</span>
                    </Link>

                    <div class="hidden lg:flex items-center gap-8">
                        <ul class="flex items-center gap-8">
                            <li v-for="link in navLinks" :key="link.to">
                                <Link
                                    :href="link.to"
                                    class="text-xs font-semibold tracking-[1px] transition-colors duration-300"
                                    :class="isActive(link.to) ? 'text-gold-500' : 'text-white/80 hover:text-white'"
                                >
                                    {{ link.label }}
                                </Link>
                            </li>
                        </ul>
                        <Link
                            v-if="authUser"
                            :href="authUser.role === 'client' ? '/client/dashboard' : '/dashboard'"
                            class="text-white/80 hover:text-white px-4 py-2.5 text-xs font-bold tracking-wider transition-all duration-300"
                        >
                            MY PORTAL
                        </Link>
                        <Link
                            v-else
                            href="/login"
                            class="text-white/80 hover:text-white px-4 py-2.5 text-xs font-bold tracking-wider transition-all duration-300"
                        >
                            SIGN IN
                        </Link>
                        <Link
                            v-if="authUser"
                            href="/logout"
                            method="post"
                            as="button"
                            class="bg-gold-500 hover:bg-gold-600 text-[#1a0a0a] px-6 py-2.5 text-xs font-bold tracking-wider transition-all duration-300 rounded-full"
                        >
                            LOGOUT
                        </Link>
                        <Link
                            v-else
                            href="/register"
                            class="bg-gold-500 hover:bg-gold-600 text-[#1a0a0a] px-6 py-2.5 text-xs font-bold tracking-wider transition-all duration-300 rounded-full"
                        >
                            GET STARTED
                        </Link>
                    </div>

                    <button class="lg:hidden text-white text-xl p-2" @click="mobileOpen = !mobileOpen">
                        <i class="fas" :class="mobileOpen ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>

            <div v-if="mobileOpen" class="lg:hidden bg-[#241010]/95 backdrop-blur-lg px-6 py-6">
                <ul class="flex flex-col gap-4 mb-6">
                    <li v-for="link in navLinks" :key="link.to">
                        <Link
                            :href="link.to"
                            @click="mobileOpen = false"
                            class="text-sm font-semibold tracking-wider transition-colors"
                            :class="isActive(link.to) ? 'text-gold-500' : 'text-white/80 hover:text-white'"
                        >
                            {{ link.label }}
                        </Link>
                    </li>
                </ul>
                <template v-if="authUser">
                    <Link :href="authUser.role === 'client' ? '/client/dashboard' : '/dashboard'" @click="mobileOpen = false" class="bg-white/10 text-white px-6 py-3 text-xs font-bold tracking-wider inline-block text-center w-full">
                        MY PORTAL
                    </Link>
                    <Link href="/logout" method="post" as="button" class="bg-gold-500 text-[#1a0a0a] px-6 py-3 text-xs font-bold tracking-wider inline-block text-center w-full mt-2">
                        LOGOUT
                    </Link>
                </template>
                <template v-else>
                    <Link href="/login" @click="mobileOpen = false" class="bg-white/10 text-white px-6 py-3 text-xs font-bold tracking-wider inline-block text-center w-full">
                        SIGN IN
                    </Link>
                    <Link href="/register" @click="mobileOpen = false" class="bg-gold-500 text-[#1a0a0a] px-6 py-3 text-xs font-bold tracking-wider inline-block text-center w-full mt-2">
                        GET STARTED
                    </Link>
                </template>
            </div>
        </nav>

        <main class="flex-1 pt-[76px]">
            <slot />
        </main>

        <footer class="bg-[#1a0a0a] text-white py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
                    <div>
                        <h4 class="eyebrow mb-5">OFFICES</h4>
                        <ul class="space-y-2 text-gray-400 text-sm">
                            <li v-for="b in branches" :key="b.id">
                                <span class="text-white font-semibold">{{ b.name }}</span> · {{ b.district }}, {{ b.region }}
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="eyebrow mb-5">COMPANY</h4>
                        <ul class="space-y-3 text-sm">
                            <li v-for="link in footerLinks" :key="link.to">
                                <Link :href="link.to" class="text-gray-400 hover:text-white transition-colors">{{ link.label }}</Link>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="eyebrow mb-5">KEEP IN TOUCH</h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li>
                                <a href="tel:+255700000000" class="hover:text-white transition-colors">+255 700 000 000</a>
                            </li>
                            <li>
                                <a href="mailto:info@rems.co.tz" class="hover:text-white transition-colors">info@rems.co.tz</a>
                            </li>
                        </ul>
                        <div class="flex gap-3 mt-5">
                            <a href="#" class="w-9 h-9 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-gold-500 hover:text-gold-500 transition-all">
                                <i class="fab fa-facebook-f text-xs"></i>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-gold-500 hover:text-gold-500 transition-all">
                                <i class="fab fa-instagram text-xs"></i>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-gold-500 hover:text-gold-500 transition-all">
                                <i class="fab fa-linkedin-in text-xs"></i>
                            </a>
                            <a href="#" class="w-9 h-9 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-gold-500 hover:text-gold-500 transition-all">
                                <i class="fab fa-youtube text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div>
                        <Link href="/" class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-maroon-800 border-2 border-gold-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                            <span class="text-gold-500 font-bold text-lg tracking-wide">GGS</span>
                        </Link>
                        <p class="text-gray-500 text-xs mt-4 leading-relaxed">
                            Global Grid Surveyor Limited (GGS) — Tanzania's premier real estate platform. Connecting you with dream properties across the Mainland and Zanzibar.
                        </p>
                    </div>
                </div>

                <div class="border-t border-white/10 mt-10 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-gray-500">
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                        <span>|</span>
                        <a href="#" class="hover:text-white transition-colors">Terms of Use</a>
                    </div>
                    <p>&copy; {{ new Date().getFullYear() }} Global Grid Surveyor Limited. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <button
            @click="scrollTop"
            class="fixed bottom-8 right-8 z-[900] w-12 h-12 rounded-full bg-gold-500 text-[#1a0a0a] shadow-lg hover:bg-gold-600 transition-all duration-300 flex items-center justify-center"
            :class="scrolled ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4 pointer-events-none'"
        >
            <i class="fas fa-chevron-up"></i>
        </button>

        <FlashToast />
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import FlashToast from '../Components/FlashToast.vue';

const props = defineProps({});
const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const branches = computed(() => page.props.publicBranches || []);

const navLinks = [
    { label: 'HOME', to: '/' },
    { label: 'PROJECTS', to: '/our-projects' },
    { label: 'PROPERTIES', to: '/our-properties' },
    { label: 'ACTIVITIES', to: '/activities' },
    { label: 'BLOG', to: '/blog' },
    { label: 'ABOUT', to: '/about' },
    { label: 'CONTACT', to: '/contact' },
];

const footerLinks = [
    { label: 'Our Projects', to: '/our-projects' },
    { label: 'Properties', to: '/our-properties' },
    { label: 'About Us', to: '/about' },
    { label: 'Blog', to: '/blog' },
    { label: 'Activities', to: '/activities' },
    { label: 'Contact', to: '/contact' },
];

const mobileOpen = ref(false);
const scrolled = ref(false);

function isActive(path) {
    const url = page.url || '';
    if (path === '/') return url === '/';
    return url.startsWith(path);
}

function scrollTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function onScroll() {
    scrolled.value = window.scrollY > 50;
}

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', onScroll));
</script>

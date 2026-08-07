<template>
    <div class="min-h-screen" style="background: #F8F6F3;">
        <div class="sidebar-overlay" :class="{ active: mobileOpen }" @click="mobileOpen = false"></div>

        <aside class="sidebar" :class="{ collapsed: sidebarCollapsed, 'mobile-expanded': mobileOpen }">
            <div class="sidebar-logo">
                <div class="logo-icon">
                    <svg class="w-5 h-5 text-maroon-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <span class="logo-text">RealEstate Co</span>
            </div>

            <nav class="sidebar-nav">
                <Link href="/client/dashboard" class="yt-link" :class="{ active: isActive('/client/dashboard') }">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </Link>
                <Link href="/client/properties" class="yt-link" :class="{ active: isActive('/client/properties') }">
                    <i class="fas fa-compass"></i>
                    <span>Explore</span>
                </Link>

                <div class="yt-divider"></div>
                <div class="yt-label">My Stuff</div>
                <Link href="/client/contracts" class="yt-link" :class="{ active: isActive('/client/contracts') }">
                    <i class="fas fa-file-signature"></i>
                    <span>My Contracts</span>
                </Link>
                <Link href="/client/reservations" class="yt-link" :class="{ active: isActive('/client/reservations') }">
                    <i class="fas fa-bookmark"></i>
                    <span>Reservations</span>
                </Link>
                <Link href="/client/offers" class="yt-link" :class="{ active: isActive('/client/offers') }">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>My Offers</span>
                </Link>
                <Link href="/client/visits" class="yt-link" :class="{ active: isActive('/client/visits') }">
                    <i class="fas fa-calendar-check"></i>
                    <span>Site Visits</span>
                </Link>
                <Link href="/client/routes" class="yt-link" :class="{ active: isActive('/client/routes') }">
                    <i class="fas fa-route"></i>
                    <span>Visit Routes</span>
                </Link>
                <Link href="/client/documents" class="yt-link" :class="{ active: isActive('/client/documents') }">
                    <i class="fas fa-folder-open"></i>
                    <span>Documents</span>
                </Link>

                <div class="yt-divider"></div>
                <div class="yt-label">Support</div>
                <Link href="/client/tickets" class="yt-link" :class="{ active: isActive('/client/tickets') }">
                    <i class="fas fa-headset"></i>
                    <span>Help &amp; Support</span>
                </Link>
                <Link href="/client/profile" class="yt-link" :class="{ active: isActive('/client/profile') }">
                    <i class="fas fa-user-cog"></i>
                    <span>Profile</span>
                </Link>
            </nav>
        </aside>

        <main class="main-content" :class="{ 'sidebar-collapsed': sidebarCollapsed }">
            <header class="yt-header">
                <div class="yt-header-left">
                    <button class="yt-btn" @click="toggleSidebar" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <button class="yt-btn mobile-menu-btn" @click="mobileOpen = true">
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="/client/dashboard" class="yt-logo-mobile">
                        <div class="logo-icon-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                    </a>
                    <div class="header-context">
                        <span class="header-branch" v-if="branchName">{{ branchName }}</span>
                        <span class="header-date" v-if="currentDate">{{ currentDate }}</span>
                    </div>
                </div>
                <div class="yt-header-center">
                    <div class="yt-search">
                        <input v-model="globalSearch" @keyup.enter="doSearch" type="text" placeholder="Search" class="yt-search-input">
                        <button class="yt-search-btn" @click="doSearch">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <button class="yt-btn yt-search-mobile-btn" @click="mobileSearch = !mobileSearch">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="yt-header-right">
                    <div class="relative" @click.away="showNotifications = false">
                        <button @click="showNotifications = !showNotifications" class="yt-btn relative" title="Notifications">
                            <i class="fas fa-bell"></i>
                            <span v-if="unreadCount" class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-sm">{{ unreadCount > 9 ? '9+' : unreadCount }}</span>
                        </button>
                        <div v-if="showNotifications"
                            class="absolute right-0 top-full mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-200 z-50 max-h-96 overflow-y-auto">
                            <div class="p-3 border-b border-gray-100">
                                <h4 class="text-sm font-bold text-gray-900">Notifications</h4>
                            </div>
                            <div v-if="notifications?.length" class="divide-y divide-gray-50">
                                <a v-for="n in notifications" :key="n.id" :href="n.url || '#'"
                                    class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                    <p class="text-xs font-semibold text-gray-900">{{ n.title || n.description }}</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">{{ timeAgo(n.created_at) }}</p>
                                </a>
                            </div>
                            <div v-else class="text-center py-6">
                                <i class="fas fa-bell-slash text-gray-300 text-xl mb-1"></i>
                                <p class="text-xs text-gray-400">No notifications</p>
                            </div>
                        </div>
                    </div>
                    <a href="/" class="yt-btn" title="View Website">
                        <i class="fas fa-globe"></i>
                    </a>
                    <div class="yt-user-icon">
                        <span>{{ userInitial }}</span>
                    </div>
                    <form @submit.prevent="logout" class="m-0">
                        <button type="submit" class="yt-btn" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </header>

            <div v-if="mobileSearch" class="yt-mobile-search">
                <div class="yt-search" style="max-width:100%">
                    <input v-model="globalSearch" @keyup.enter="doSearch; mobileSearch = false" type="text" placeholder="Search" class="yt-search-input">
                    <button class="yt-search-btn" @click="doSearch; mobileSearch = false">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <div class="content-area">
                <slot />
            </div>
        </main>
        <FlashToast />
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import FlashToast from '../Components/FlashToast.vue';

const sidebarCollapsed = ref(false);
const mobileOpen = ref(false);
const mobileSearch = ref(false);
const globalSearch = ref('');
const showNotifications = ref(false);
const page = usePage();

const notifications = computed(() => page.props.notifications || []);
const unreadCount = computed(() => notifications.value.filter(n => !n.read_at).length);
const branchName = computed(() => page.props.auth?.user?.branch?.name || page.props.auth?.user?.branch?.region || page.props.auth?.user?.branch?.district || '');
const currentDate = ref('');

const userInitial = computed(() => {
    const name = page.props.auth?.user?.name || 'C';
    return name.charAt(0).toUpperCase();
});

function timeAgo(date) {
    if (!date) return '';
    const diff = Math.floor((new Date() - new Date(date)) / 1000);
    if (diff < 60) return 'just now';
    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    if (diff < 2592000) return Math.floor(diff / 86400) + 'd ago';
    return new Date(date).toLocaleDateString();
}

onMounted(() => {
    const saved = localStorage.getItem('clientSidebarCollapsed');
    if (saved === 'true') sidebarCollapsed.value = true;
    currentDate.value = new Date().toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
});

function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value;
    localStorage.setItem('clientSidebarCollapsed', sidebarCollapsed.value);
}

function logout() {
    router.post('/logout');
}

function isActive(path) {
    const url = page.url;
    if (url === path) return true;
    if (path === '/client/dashboard') return false;
    return url.startsWith(path + '/') || url.startsWith(path + '?');
}

function doSearch() {
    if (globalSearch.value.trim()) {
        router.get('/client/properties', { search: globalSearch.value });
    }
}
</script>

<style scoped>
* { box-sizing: border-box; }

/* ─── Header ─── */
.yt-header {
    position: fixed; top: 0; left: 280px; right: 0; height: 56px;
    background: #fff; border-bottom: 1px solid #e5e7eb;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 16px; z-index: 100; transition: left 0.3s;
}
.main-content.sidebar-collapsed .yt-header { left: 72px; }
.yt-header-left { display: flex; align-items: center; gap: 8px; min-width: 180px; }
.yt-header-center { display: flex; align-items: center; justify-content: center; flex: 1; max-width: 640px; margin: 0 auto; }
.yt-header-right { display: flex; align-items: center; gap: 8px; min-width: 180px; justify-content: flex-end; }
.yt-btn {
    width: 40px; height: 40px; border: none; background: transparent; color: #541A1A;
    border-radius: 50%; cursor: pointer; display: flex; align-items: center;
    justify-content: center; transition: background 0.2s; font-size: 1.125rem;
}
.yt-btn:hover { background: #FEF2F2; }

.yt-search {
    display: flex; align-items: center; flex: 1; max-width: 600px; height: 40px;
}
.yt-search-input {
    flex: 1; height: 100%; padding: 0 14px;
    background: #F8F6F3; border: 1px solid #e5e7eb; border-right: none;
    border-radius: 20px 0 0 20px; color: #1f2937; font-size: 0.9375rem;
    outline: none; transition: border-color 0.2s;
}
.yt-search-input:focus { border-color: #541A1A; }
.yt-search-input::placeholder { color: #9ca3af; }
.yt-search-btn {
    height: 100%; padding: 0 18px; background: #F8F6F3;
    border: 1px solid #e5e7eb; border-radius: 0 20px 20px 0;
    color: #541A1A; cursor: pointer; display: flex; align-items: center;
    transition: background 0.2s;
}
.yt-search-btn:hover { background: #FEF2F2; }
.yt-search-mobile-btn { display: none; }
.yt-mobile-search { display: none; position: fixed; top: 56px; left: 72px; right: 0; background: #fff; padding: 8px 16px 12px; z-index: 99; border-bottom: 1px solid #e5e7eb; }

.yt-user-icon {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, #D4A853, #b8912e);
    color: #541A1A; display: flex; align-items: center;
    justify-content: center; font-size: 0.8125rem; font-weight: 700; cursor: pointer;
}
.yt-logo-mobile { display: none; }
.mobile-menu-btn { display: none; }
.header-context {
    display: flex; flex-direction: column; justify-content: center;
    margin-left: 14px; min-width: 0;
}
.header-branch {
    font-size: 0.875rem; font-weight: 600; color: #374151;
    white-space: nowrap; line-height: 1.15;
}
.header-date { font-size: 0.75rem; color: #9ca3af; white-space: nowrap; }

/* ─── Sidebar ─── */
.sidebar {
    position: fixed; left: 0; top: 0; height: 100vh; width: 280px;
    background: linear-gradient(180deg, #541A1A 0%, #3d1313 50%, #200a0a 100%);
    transition: width 0.3s, transform 0.3s; z-index: 1000;
    display: flex; flex-direction: column; overflow-y: auto; overflow-x: hidden;
}
.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }
.sidebar-nav { flex: 1; padding: 8px 12px; overflow-y: auto; }
.sidebar-logo {
    display: flex; align-items: center; padding: 18px 24px 14px 16px; height: 56px; flex-shrink: 0;
}
.logo-icon {
    width: 28px; height: 28px; background: linear-gradient(135deg, #D4A853, #b8912e);
    border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.logo-text { margin-left: 20px; font-size: 1.25rem; font-weight: 700; color: #fff; white-space: nowrap; letter-spacing: -0.02em; }
.yt-label {
    font-size: 0.75rem; font-weight: 600; color: rgba(255,255,255,0.4);
    text-transform: uppercase; letter-spacing: 0.05em; padding: 8px 12px 4px; white-space: nowrap;
}
.yt-link {
    display: flex; align-items: center; gap: 20px; padding: 8px 12px; margin-bottom: 2px;
    color: rgba(255,255,255,0.85); text-decoration: none; border-radius: 10px;
    transition: background 0.15s; font-size: 0.9375rem; font-weight: 450; white-space: nowrap; cursor: pointer;
}
.yt-link:hover { background: rgba(212,168,83,0.15); color: #D4A853; }
.yt-link.active { background: rgba(212,168,83,0.2); color: #D4A853; font-weight: 600; }
.yt-link i { width: 24px; text-align: center; flex-shrink: 0; font-size: 1.125rem; }
.yt-divider { height: 1px; background: rgba(255,255,255,0.1); margin: 8px 12px; }

.main-content { margin-left: 280px; padding-top: 56px; transition: margin-left 0.3s; }
.main-content.sidebar-collapsed { margin-left: 72px; }
.content-area { padding: 24px 36px; min-height: calc(100vh - 56px); }

.sidebar.collapsed { width: 72px; }
.sidebar.collapsed .yt-link span,
.sidebar.collapsed .yt-label,
.sidebar.collapsed .logo-text { display: none; }
.sidebar.collapsed .sidebar-logo { padding: 18px 12px 14px; justify-content: center; }
.sidebar.collapsed .yt-link { justify-content: center; padding: 10px; width: 48px; margin: 2px auto; border-radius: 12px; }
.sidebar.collapsed .yt-link i { font-size: 1.25rem; margin: 0; }
.sidebar.collapsed .yt-divider { margin: 8px 16px; }
.sidebar.collapsed .yt-label { display: none; }

@media (max-width: 1024px) {
    .sidebar { transform: translateX(-100%); width: 280px; }
    .sidebar.mobile-expanded { transform: translateX(0); }
    .main-content { margin-left: 0 !important; }
    .yt-header { left: 0 !important; }
    .sidebar.collapsed { width: 280px; }
    .sidebar.collapsed .yt-link span,
    .sidebar.collapsed .logo-text,
    .sidebar.collapsed .yt-label { display: inline; }
    .sidebar.collapsed .sidebar-logo { justify-content: flex-start; padding: 18px 24px 14px 16px; }
    .sidebar.collapsed .yt-link { justify-content: flex-start; padding: 8px 12px; width: auto; margin: 2px 0; border-radius: 10px; }
    .sidebar.collapsed .yt-link i { font-size: 1.125rem; margin: 0; }
    .sidebar.collapsed .yt-divider { margin: 8px 12px; }
    .sidebar-overlay { display: block; opacity: 0; visibility: hidden; transition: all 0.3s; }
    .sidebar-overlay.active { opacity: 1; visibility: visible; }
    .yt-header-center .yt-search { display: none; }
    .yt-search-mobile-btn { display: flex !important; }
    .yt-mobile-search { display: block; }
    .yt-logo-mobile { display: flex !important; }
    .yt-header-left { min-width: auto; }
    .yt-header-right { min-width: auto; }
    #sidebarToggle { display: none; }
    .mobile-menu-btn { display: flex !important; }
    .content-area { padding: 16px; }
}

.sidebar-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; display: none; }
@media (max-width: 1024px) { .sidebar-overlay { display: block; } }
</style>

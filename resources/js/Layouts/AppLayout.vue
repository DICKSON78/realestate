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
                <div class="yt-label">CRM</div>
                <Link href="/dashboard" class="yt-link" :class="{ active: isActive('/dashboard') }">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </Link>
                <Link v-if="canManageClients" href="/clients" class="yt-link" :class="{ active: isActive('/clients') }">
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
                </Link>
                <Link href="/projects" class="yt-link" :class="{ active: isActive('/projects') }">
                    <i class="fas fa-layer-group"></i>
                    <span>Projects</span>
                </Link>
                <Link href="/properties" class="yt-link" :class="{ active: isActive('/properties') }">
                    <i class="fas fa-building"></i>
                    <span>Properties</span>
                </Link>
                <Link v-if="canManageContracts" href="/contracts" class="yt-link" :class="{ active: isActive('/contracts') }">
                    <i class="fas fa-file-signature"></i>
                    <span>Contracts</span>
                </Link>
                <Link v-if="canManageContracts" href="/quotations" class="yt-link" :class="{ active: isActive('/quotations') }">
                    <i class="fas fa-file-invoice"></i>
                    <span>Quotations</span>
                </Link>
                <Link v-if="canViewFinance" href="/payments" class="yt-link" :class="{ active: isActive('/payments') }">
                    <i class="fas fa-coins"></i>
                    <span>Payments</span>
                </Link>
                <Link v-if="canManageLeads" href="/leads" class="yt-link" :class="{ active: isActive('/leads') }">
                    <i class="fas fa-phone"></i>
                    <span>Leads</span>
                </Link>
                <Link href="/inquiries" class="yt-link" :class="{ active: isActive('/inquiries') }">
                    <i class="fas fa-envelope-open-text"></i>
                    <span>Inquiries</span>
                </Link>
                <Link href="/site-visits" class="yt-link" :class="{ active: isActive('/site-visits') }">
                    <i class="fas fa-calendar-check"></i>
                    <span>Site Visits</span>
                </Link>
                <Link v-if="canManageContracts" href="/reservations" class="yt-link" :class="{ active: isActive('/reservations') }">
                    <i class="fas fa-calendar-check"></i>
                    <span>Reservations</span>
                </Link>

                <div v-if="isAdminOrManager" class="yt-divider"></div>
                <div v-if="isAdminOrManager" class="yt-label">HR</div>
                <Link href="/hr/employees" v-if="isAdminOrManager" class="yt-link" :class="{ active: isActive('/hr/employees') }">
                    <i class="fas fa-users"></i>
                    <span>Employees</span>
                </Link>
                <Link href="/hr/attendance" v-if="isAdminOrManager" class="yt-link" :class="{ active: isActive('/hr/attendance') }">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Attendance</span>
                </Link>
                <Link href="/hr/leaves" v-if="isAdminOrManager" class="yt-link" :class="{ active: isActive('/hr/leaves') }">
                    <i class="fas fa-clock"></i>
                    <span>Leave</span>
                </Link>
                <Link href="/hr/payroll" v-if="isAdminOrManager" class="yt-link" :class="{ active: isActive('/hr/payroll') }">
                    <i class="fas fa-coins"></i>
                    <span>Payroll</span>
                </Link>

                <div v-if="canViewFinance" class="yt-divider"></div>
                <div v-if="canViewFinance" class="yt-label">Finance</div>
                <Link v-if="canViewFinance" href="/expenses" class="yt-link" :class="{ active: isActive('/expenses') }">
                    <i class="fas fa-receipt"></i>
                    <span>Expenses</span>
                </Link>
                <Link v-if="canViewFinance" href="/finance/posho" class="yt-link" :class="{ active: isActive('/finance/posho') }">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Posho</span>
                </Link>
                <Link v-if="canViewFinance" href="/commissions" class="yt-link" :class="{ active: isActive('/commissions') }">
                    <i class="fas fa-percentage"></i>
                    <span>Commissions</span>
                </Link>
                <Link v-if="canViewFinance" href="/finance/reconciliation" class="yt-link" :class="{ active: isActive('/finance/reconciliation') }">
                    <i class="fas fa-balance-scale"></i>
                    <span>Reconciliation</span>
                </Link>
                <Link v-if="canViewFinance" href="/accounting" class="yt-link" :class="{ active: isActive('/accounting') }">
                    <i class="fas fa-book"></i>
                    <span>Accounting</span>
                </Link>

                <div v-if="isAdmin" class="yt-divider"></div>
                <div v-if="isAdmin" class="yt-label">System</div>
                <Link v-if="isAdmin" href="/reports" class="yt-link" :class="{ active: isActive('/reports') }">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </Link>
                <Link href="/activity-log" class="yt-link" :class="{ active: isActive('/activity-log') }">
                    <i class="fas fa-history"></i>
                    <span>Activity Log</span>
                </Link>
                <Link v-if="isAdmin" href="/settings/blog" class="yt-link" :class="{ active: isActive('/settings/blog') }">
                    <i class="fas fa-newspaper"></i>
                    <span>Blog</span>
                </Link>
                <Link v-if="isAdmin" href="/settings/banks" class="yt-link" :class="{ active: isActive('/settings/banks') }">
                    <i class="fas fa-university"></i>
                    <span>Banks</span>
                </Link>
                <Link v-if="isAdmin" href="/settings/channels" class="yt-link" :class="{ active: isActive('/settings/channels') }">
                    <i class="fas fa-wallet"></i>
                    <span>Channels</span>
                </Link>
                <Link v-if="isAdmin" href="/settings/profile" class="yt-link" :class="{ active: isActive('/settings') }">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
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
                    <a href="/dashboard" class="yt-logo-mobile">
                        <div class="logo-icon-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                    </a>
                </div>
                <div class="yt-header-center">
                    <div class="header-date" v-if="currentDate">{{ currentDate }}</div>
                </div>
                <div class="yt-header-right">
                    <a href="/" class="yt-btn" title="View Website">
                        <i class="fas fa-globe"></i>
                    </a>
                    <button class="lang-btn" @click="toggleLang" :title="currentLang === 'en' ? 'Switch to Swahili' : 'Switch to English'">
                        <span class="font-bold text-xs">{{ currentLang === 'en' ? 'SW' : 'EN' }}</span>
                    </button>

                    <div class="relative" ref="notifRef">
                        <button class="notif-btn" @click.stop="notifOpen = !notifOpen">
                            <i class="fas fa-bell"></i>
                            <span v-if="notifications.length" class="notif-badge">{{ notifications.length }}</span>
                        </button>
                        <div v-show="notifOpen" class="notif-dropdown">
                            <div class="notif-header">Notifications</div>
                            <div v-if="!notifications.length" class="notif-empty">No new notifications</div>
                            <div v-for="n in notifications" :key="n.id" class="notif-item">
                                <div class="notif-dot"></div>
                                <div class="notif-content">
                                    <p class="notif-text">{{ n.description }}</p>
                                    <p class="notif-time">{{ timeAgo(n.created_at) }}</p>
                                </div>
                            </div>
                            <Link href="/activity-log" class="notif-footer">View All Activity</Link>
                        </div>
                    </div>

                    <div class="relative" ref="userRef">
                        <button class="user-btn" @click.stop="userOpen = !userOpen">
                            <span class="yt-user-icon">{{ userInitial }}</span>
                            <span class="hidden md:block text-sm font-semibold text-gray-800 max-w-[140px] truncate">{{ userName }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-gray-400 transition-transform" :class="{ 'rotate-180': userOpen }"></i>
                        </button>
                        <div v-show="userOpen" class="user-dropdown">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900">{{ userName }}</p>
                                <p class="text-xs text-gray-500">{{ userEmail }}</p>
                            </div>
                            <div class="py-1">
                                <Link href="/settings/profile" class="dropdown-item" @click="userOpen = false">
                                    <i class="fas fa-user text-sm"></i> My Profile
                                </Link>
                                <Link href="/activity-log" class="dropdown-item" @click="userOpen = false">
                                    <i class="fas fa-history text-sm"></i> Activity Log
                                </Link>
                            </div>
                            <div class="h-px bg-gray-100 my-1"></div>
                            <button @click="logout" class="dropdown-item w-full text-red-600 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt text-sm"></i> Sign Out
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content-area">
                <div class="page-header" v-if="$slots.title">
                    <h2><slot name="title">Dashboard</slot></h2>
                    <p><slot name="subtitle">Welcome back</slot></p>
                </div>
                <slot />
            </div>
        </main>
        <FlashToast />
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import FlashToast from '../Components/FlashToast.vue';

const sidebarCollapsed = ref(false);
const mobileOpen = ref(false);
const currentDate = ref('');
const page = usePage();
const notifOpen = ref(false);
const notifRef = ref(null);
const userOpen = ref(false);
const userRef = ref(null);
const currentLang = ref(localStorage.getItem('locale') || 'en');

function toggleLang() {
    currentLang.value = currentLang.value === 'en' ? 'sw' : 'en';
    localStorage.setItem('locale', currentLang.value);
    window.location.reload();
}

const notifications = computed(() => page.props.notifications || []);

const userName = computed(() => page.props.auth?.user?.name || 'User');
const userEmail = computed(() => page.props.auth?.user?.email || '');

const userInitial = computed(() => {
    const name = userName.value;
    const parts = name.split(' ').filter(Boolean);
    if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
    return name.charAt(0).toUpperCase();
});

function timeAgo(date) {
    const diff = Date.now() - new Date(date).getTime();
    const mins = Math.floor(diff / 60000);
    if (mins < 1) return 'just now';
    if (mins < 60) return mins + 'm ago';
    const hrs = Math.floor(mins / 60);
    if (hrs < 24) return hrs + 'h ago';
    const days = Math.floor(hrs / 24);
    if (days < 7) return days + 'd ago';
    return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

function onClickOutside(e) {
    if (notifRef.value && !notifRef.value.contains(e.target)) notifOpen.value = false;
    if (userRef.value && !userRef.value.contains(e.target)) userOpen.value = false;
}

onMounted(() => {
    const saved = localStorage.getItem('sidebarCollapsed');
    if (saved === 'true') sidebarCollapsed.value = true;
    const now = new Date();
    currentDate.value = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
    document.addEventListener('click', onClickOutside);
});

onUnmounted(() => document.removeEventListener('click', onClickOutside));

const userRole = computed(() => page.props.auth?.user?.role || '');

const isAdmin = computed(() => ['super_admin', 'ceo', 'director'].includes(userRole.value));
const isAdminOrManager = computed(() => ['super_admin', 'ceo', 'director', 'branch_manager'].includes(userRole.value));
const canManageClients = computed(() => !['agent', 'sales_officer', 'site_officer', 'receptionist', 'customer_support'].includes(userRole.value));
const canManageContracts = computed(() => isAdminOrManager.value);
const canManageLeads = computed(() => !['accountant'].includes(userRole.value));
const canViewFinance = computed(() => ['super_admin', 'ceo', 'director', 'branch_manager', 'accountant'].includes(userRole.value));

function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value;
    localStorage.setItem('sidebarCollapsed', sidebarCollapsed.value);
}

function logout() {
    router.post('/logout');
}

function isActive(path) {
    const url = page.url;
    if (url === path) return true;
    if (path === '/dashboard') return false;
    return url.startsWith(path + '/') || url.startsWith(path + '?');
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

.yt-user-icon {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, #D4A853, #b8912e);
    color: #541A1A; display: flex; align-items: center;
    justify-content: center; font-size: 0.8125rem; font-weight: 700; cursor: pointer;
}
.user-btn {
    display: flex; align-items: center; gap: 8px;
    padding: 3px 10px 3px 4px; border-radius: 9999px;
    background: transparent; border: none; cursor: pointer;
    transition: background 0.2s;
}
.user-btn:hover { background: #f5f5f5; }
.user-btn span { white-space: nowrap; }
.user-dropdown {
    position: absolute; right: 0; top: calc(100% + 8px); width: 240px;
    background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    border: 1px solid #e5e7eb; z-index: 1000; overflow: hidden;
    padding: 4px 0;
}
.dropdown-item {
    display: flex; align-items: center; gap: 10px; width: 100%;
    padding: 9px 16px; font-size: 0.8125rem; color: #374151;
    text-decoration: none; transition: background 0.2s; cursor: pointer;
    background: transparent; border: none; text-align: left;
}
.dropdown-item:hover { background: #f9fafb; }
.yt-logo-mobile { display: none; }
.mobile-menu-btn { display: none; }
.header-date { font-size: 0.875rem; color: #6b7280; white-space: nowrap; }

.lang-btn {
    width: 36px; height: 36px; background: transparent; border: 1px solid #e5e7eb;
    cursor: pointer; border-radius: 50%; display: flex;
    align-items: center; justify-content: center; transition: all 0.2s;
    color: #541A1A; font-family: inherit; flex-shrink: 0;
}
.lang-btn:hover { background: #FEF2F2; border-color: #541A1A; }

.notif-btn {
    width: 36px; height: 36px; background: transparent; border: none;
    cursor: pointer; border-radius: 50%; display: flex;
    align-items: center; justify-content: center; transition: all 0.2s;
    color: #6b7280; position: relative; flex-shrink: 0;
}
.notif-btn:hover { background: #FEF2F2; color: #541A1A; }
.notif-badge {
    position: absolute; top: 4px; right: 4px; width: 16px; height: 16px;
    background: #ef4444; color: white; font-size: 0.5625rem; font-weight: 700;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    box-shadow: 0 2px 4px rgba(239,68,68,0.3);
}
.notif-dropdown {
    position: absolute; right: 0; top: calc(100% + 8px); width: 320px;
    background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    border: 1px solid #e5e7eb; z-index: 1000; overflow: hidden;
}
.notif-header {
    padding: 0.875rem 1rem; font-size: 0.8125rem; font-weight: 700;
    color: #541A1A; border-bottom: 1px solid #f3f4f6;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.notif-empty { padding: 1.5rem; text-align: center; color: #9ca3af; font-size: 0.875rem; }
.notif-item {
    display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.75rem 1rem;
    border-bottom: 1px solid #f3f4f6; transition: background 0.2s; cursor: pointer;
}
.notif-item:last-child { border-bottom: none; }
.notif-item:hover { background: #fffbeb; }
.notif-dot {
    width: 8px; height: 8px; border-radius: 50%; background: #D4A853;
    margin-top: 6px; flex-shrink: 0;
}
.notif-content { flex: 1; min-width: 0; }
.notif-text { font-size: 0.8125rem; color: #1f2937; line-height: 1.4; }
.notif-time { font-size: 0.6875rem; color: #9ca3af; margin-top: 2px; }
.notif-footer {
    display: block; padding: 0.75rem 1rem; text-align: center;
    font-size: 0.8125rem; font-weight: 600; color: #541A1A;
    border-top: 1px solid #f3f4f6; text-decoration: none;
    transition: background 0.2s;
}
.notif-footer:hover { background: #FEF2F2; }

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

.sidebar-chevron.open { transform: rotate(180deg); }

.main-content { margin-left: 280px; padding-top: 56px; transition: margin-left 0.3s; }
.main-content.sidebar-collapsed { margin-left: 72px; }
.content-area { padding: 24px 36px; min-height: calc(100vh - 56px); }

.page-header { margin-bottom: 24px; }
.page-header h2 { font-size: 1.625rem; font-weight: 600; color: #541A1A; }
.page-header p { font-size: 0.875rem; color: #6b7280; margin-top: 2px; }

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

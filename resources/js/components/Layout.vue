<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import axios from 'axios';
import { useRouter, useRoute } from 'vue-router';
import { store, can } from '../store';

const router = useRouter();
const route = useRoute();
const open = ref(false);
const sidebar = ref(false);
const menuRef = ref(null);
const now = ref(new Date());
const time = computed(() => now.value.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' }));
const date = computed(() => now.value.toLocaleDateString('en-GB', { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric' }));
let tick;

const menu = [
    { to: '/admin', label: 'Dashboard', icon: '▦', perm: 'dashboard.view', exact: true },
    {
        key: 'website', label: 'Website', icon: '🌐',
        children: [
            { to: '/admin/banners', label: 'Banners', perm: 'banners.view' },
            { to: '/admin/faqs', label: 'FAQs', perm: 'faqs.view' },
            { to: '/admin/reviews', label: 'Reviews', perm: 'reviews.view' },
            { to: '/admin/messages', label: 'Messages', perm: 'messages.view' },
            { to: '/admin/settings', label: 'Settings', perm: 'settings.view' },
        ],
    },
    {
        key: 'about', label: 'About Us', icon: 'ℹ',
        children: [
            { to: '/admin/about', label: 'Who We Are', perm: 'about.view' },
            { to: '/admin/missions', label: 'Mission & Vision', perm: 'missions.view' },
        ],
    },
    { to: '/admin/services', label: 'Services', icon: '🩺', perm: 'services.view' },
    { to: '/admin/packages', label: 'Packages', icon: '📦', perm: 'packages.view' },
    { to: '/admin/membership', label: 'Membership', icon: '💰', perm: 'settings.view|payment-methods.view' },
    { to: '/admin/employees', label: 'Employees', icon: '👔', perm: 'employees.view' },
    { to: '/admin/customers', label: 'Customers', icon: '💳', perm: 'customers.view' },
    { to: '/admin/wallets', label: 'Wallets', icon: '👛', perm: 'purchases.view|commissions.view|health-points.view' },
    {
        key: 'usermgmt', label: 'User Management', icon: '👥',
        children: [
            { to: '/admin/users', label: 'Users', perm: 'users.view' },
            { to: '/admin/roles', label: 'Roles & Permissions', perm: 'roles.view' },
        ],
    },
];

// Hide items the user cannot see, and groups left with no visible children.
const nav = computed(() => menu
    .map((n) => (n.children ? { ...n, children: n.children.filter((c) => can(c.perm)) } : n))
    .filter((n) => (n.children ? n.children.length : can(n.perm))));

const active = (n) => (n.exact ? route.path === n.to : route.path.startsWith(n.to));
const groupActive = (g) => g.children.some(active);

// Groups the user opened/closed by hand; a group with the current page inside is open by default.
const toggled = ref({});
const isOpen = (g) => toggled.value[g.key] ?? groupActive(g);
const toggleGroup = (g) => (toggled.value[g.key] = !isOpen(g));

async function logout() {
    await axios.post('logout').catch(() => {});
    store.user = null;
    router.push({ name: 'login' });
}

function go(query) {
    open.value = false;
    router.push({ name: 'profile', query });
}

const outside = (e) => { if (menuRef.value && !menuRef.value.contains(e.target)) open.value = false; };
onMounted(() => { document.addEventListener('click', outside); tick = setInterval(() => (now.value = new Date()), 1000); });
onBeforeUnmount(() => { document.removeEventListener('click', outside); clearInterval(tick); });
</script>

<template>
    <div class="shell" :class="{ 'side-open': sidebar }">
        <aside class="sidebar">
            <div class="brand"><span class="avatar"><img :src="store.branding.header_logo_url" alt="" /></span><span>Admin Panel</span></div>
            <nav>
                <template v-for="n in nav" :key="n.to || n.key">
                    <router-link v-if="!n.children" :to="n.to" :class="{ active: active(n) }" @click="sidebar = false">
                        <span class="ico">{{ n.icon }}</span>{{ n.label }}
                    </router-link>
                    <div v-else class="group" :class="{ open: isOpen(n) }">
                        <button type="button" class="group-head" :class="{ active: groupActive(n) }" @click="toggleGroup(n)">
                            <span class="ico">{{ n.icon }}</span>{{ n.label }}<span class="chev">›</span>
                        </button>
                        <div v-show="isOpen(n)" class="sub">
                            <router-link v-for="c in n.children" :key="c.to" :to="c.to" :class="{ active: active(c) }" @click="sidebar = false">
                                {{ c.label }}
                            </router-link>
                        </div>
                    </div>
                </template>
            </nav>
        </aside>
        <div class="scrim" @click="sidebar = false"></div>

        <div class="main">
            <header class="topbar">
                <button class="icon-btn burger" @click="sidebar = !sidebar">☰</button>
                <div class="grow"></div>
                <div class="clock"><strong>{{ time }}</strong><small>{{ date }}</small></div>
                <div class="grow"></div>
                <div class="user-menu" ref="menuRef">
                    <button class="user-btn" @click.stop="open = !open">
                        <span class="uname">{{ store.user.name }}<small>{{ store.user.roles[0] || 'User' }}</small></span>
                        <span class="avatar">
                            <img v-if="store.user.avatar_url" :src="store.user.avatar_url" alt="" />
                            <template v-else>{{ store.user.name[0] }}</template>
                        </span>
                        <span class="caret">▾</span>
                    </button>
                    <div v-if="open" class="dropdown">
                        <div class="dd-head"><strong>{{ store.user.name }}</strong><small>{{ store.user.email }}</small></div>
                        <a @click="go({ tab: 'profile' })">👤 My Profile</a>
                        <a @click="go({ tab: 'password' })">🔒 Change Password</a>
                        <a class="danger" @click="logout">⏻ Logout</a>
                    </div>
                </div>
            </header>

            <main class="content"><router-view /></main>

            <footer class="foot"><img :src="store.branding.footer_logo_url" alt="" /><span>{{ store.branding.copyright }}</span></footer>
        </div>
    </div>
</template>
<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { store } from '../store';
import { area, portal, portalHttp } from '../http';

const router = useRouter();
const route = useRoute();
const open = ref(false);
const sidebar = ref(false);
const menuRef = ref(null);
const isCustomer = area === 'customer';

// The customer portal reads in Bangla (most members are more comfortable there); the
// employee panel stays in English.
const title = area === 'employee' ? 'Employee Panel' : 'আমার অ্যাকাউন্ট';
const nav = computed(() => (area === 'employee'
    ? [
        { to: '/employee', label: 'Dashboard', icon: '▦', exact: true },
        { to: '/employee/customers', label: 'My Customers', icon: '👥' },
        { to: '/employee/wallet', label: 'My Wallet', icon: '👛' },
        { to: '/employee/profile', label: 'Profile', icon: '👤' },
    ]
    : [
        { to: '/customer', label: 'আইডি কার্ড', icon: '💳', exact: true },
        { to: '/customer/purchases', label: 'প্যাকেজ ও হেলথ পয়েন্ট', icon: '📦' },
        { to: '/customer/health-points', label: 'হেলথ পয়েন্ট', icon: '⭐' },
        { to: '/customer/profile', label: 'প্রোফাইল', icon: '👤' },
    ]));
const siteLinkLabel = isCustomer ? 'ওয়েবসাইট দেখুন' : 'Visit Website';
const profileLabel = isCustomer ? '👤 আমার প্রোফাইল' : '👤 My Profile';
const passwordLabel = isCustomer ? '🔒 পাসওয়ার্ড পরিবর্তন' : '🔒 Change Password';
const logoutLabel = isCustomer ? '⏻ লগআউট' : '⏻ Logout';

const active = (n) => (n.exact ? route.path === n.to : route.path.startsWith(n.to));

async function logout() {
    await portalHttp.post('logout').catch(() => {});
    portal.user = null;
    router.push({ path: `/${area}/login` });
}

function go(tab) {
    open.value = false;
    router.push({ path: `/${area}/profile`, query: { tab } });
}

const outside = (e) => { if (menuRef.value && !menuRef.value.contains(e.target)) open.value = false; };
onMounted(() => document.addEventListener('click', outside));
onBeforeUnmount(() => document.removeEventListener('click', outside));
</script>

<template>
    <div class="shell" :class="{ 'side-open': sidebar }">
        <aside class="sidebar">
            <div class="brand"><span class="avatar"><img :src="store.branding.header_logo_url" alt="" /></span><span>{{ title }}</span></div>
            <nav>
                <router-link v-for="n in nav" :key="n.to" :to="n.to" :class="{ active: active(n) }" @click="sidebar = false">
                    <span class="ico">{{ n.icon }}</span>{{ n.label }}
                </router-link>
                <a href="/" class="site-link"><span class="ico">🌐</span>{{ siteLinkLabel }}</a>
            </nav>
        </aside>
        <div class="scrim" @click="sidebar = false"></div>

        <div class="main">
            <header class="topbar">
                <button class="icon-btn burger" @click="sidebar = !sidebar">☰</button>
                <div class="grow"></div>
                <div class="user-menu" ref="menuRef">
                    <button class="user-btn" @click.stop="open = !open">
                        <span class="uname">{{ portal.user.name }}<small>{{ area === 'employee' ? portal.user.employee_code : portal.user.card_number }}</small></span>
                        <span class="avatar">{{ portal.user.name[0] }}</span>
                        <span class="caret">▾</span>
                    </button>
                    <div v-if="open" class="dropdown">
                        <div class="dd-head"><strong>{{ portal.user.name }}</strong><small>{{ portal.user.email }}</small></div>
                        <a @click="go('profile')">{{ profileLabel }}</a>
                        <a @click="go('password')">{{ passwordLabel }}</a>
                        <a class="danger" @click="logout">{{ logoutLabel }}</a>
                    </div>
                </div>
            </header>

            <main class="content"><router-view /></main>

            <footer class="foot"><img :src="store.branding.footer_logo_url" alt="" /><span>{{ store.branding.copyright }}</span></footer>
        </div>
    </div>
</template>

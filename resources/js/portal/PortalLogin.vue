<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { store, errMsg } from '../store';
import { area, portal, portalHttp } from '../http';

const router = useRouter();
const isEmployee = area === 'employee';
const form = ref({ email: '', password: '', remember: false });
const error = ref('');
const loading = ref(false);
const show = ref(false);

async function submit() {
    loading.value = true;
    error.value = '';
    try {
        const { data } = await portalHttp.post('login', form.value);
        portal.user = data.user;
        router.push({ path: `/${area}` });
    } catch (e) {
        error.value = errMsg(e);
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="login-wrap">
        <div class="login-side">
            <img :src="store.branding.header_logo_url" alt="logo" class="login-logo" />
            <p>{{ isEmployee ? 'Employee portal — manage your customers.' : 'আপনার মেম্বারশিপ ও আইডি কার্ড, সব এক জায়গায়।' }}</p>
        </div>
        <form class="login-card" @submit.prevent="submit">
            <img :src="store.branding.header_logo_url" alt="logo" class="login-logo-sm" />
            <h2>{{ isEmployee ? 'Employee Login' : 'মেম্বার লগইন' }}</h2>
            <p class="muted">{{ isEmployee ? `Sign in to your ${store.branding.company_name} account` : `আপনার ${store.branding.company_name} অ্যাকাউন্টে লগইন করুন` }}</p>

            <div v-if="error" class="alert">{{ error }}</div>

            <label>{{ isEmployee ? 'Email' : 'ইমেইল' }}</label>
            <input v-model="form.email" type="email" placeholder="you@example.com" autofocus required />

            <label>{{ isEmployee ? 'Password' : 'পাসওয়ার্ড' }}</label>
            <div class="pw">
                <input v-model="form.password" :type="show ? 'text' : 'password'" placeholder="••••••••" required />
                <button type="button" class="link" @click="show = !show">{{ isEmployee ? (show ? 'Hide' : 'Show') : (show ? 'লুকান' : 'দেখান') }}</button>
            </div>

            <label class="check"><input v-model="form.remember" type="checkbox" /> {{ isEmployee ? 'Remember me' : 'মনে রাখুন' }}</label>

            <button class="btn primary block" :disabled="loading">
                {{ isEmployee ? (loading ? 'Signing in…' : 'Sign In') : (loading ? 'লগইন হচ্ছে…' : 'লগইন করুন') }}
            </button>
            <p v-if="!isEmployee" class="copy">নতুন সদস্য? <a href="/register" class="link">অ্যাকাউন্ট তৈরি করুন</a></p>
            <p class="copy"><a href="/" class="link">{{ isEmployee ? '← Back to website' : '← ওয়েবসাইটে ফিরে যান' }}</a></p>
        </form>
    </div>
</template>

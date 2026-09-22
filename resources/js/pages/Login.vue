<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import { store, errMsg } from '../store';

const router = useRouter();
const form = ref({ email: '', password: '', remember: false });
const error = ref('');
const loading = ref(false);
const show = ref(false);

async function submit() {
    loading.value = true;
    error.value = '';
    try {
        const { data } = await axios.post('login', form.value);
        store.user = data.user;
        router.push({ name: 'dashboard' });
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
            <p>Healthcare with care, powered by technology.</p>
        </div>
        <form class="login-card" @submit.prevent="submit">
            <img :src="store.branding.header_logo_url" alt="logo" class="login-logo-sm" />
            <h2>Welcome back</h2>
            <p class="muted">Sign in to the {{ store.branding.company_name }} admin panel</p>

            <div v-if="error" class="alert">{{ error }}</div>

            <label>Email</label>
            <input v-model="form.email" type="email" placeholder="admin@example.com" autofocus required />

            <label>Password</label>
            <div class="pw">
                <input v-model="form.password" :type="show ? 'text' : 'password'" placeholder="••••••••" required />
                <button type="button" class="link" @click="show = !show">{{ show ? 'Hide' : 'Show' }}</button>
            </div>

            <label class="check"><input v-model="form.remember" type="checkbox" /> Remember me</label>

            <button class="btn primary block" :disabled="loading">{{ loading ? 'Signing in…' : 'Sign In' }}</button>
            <p class="copy">{{ store.branding.copyright }}</p>
        </form>
    </div>
</template>
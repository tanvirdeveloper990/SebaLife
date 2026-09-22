<script setup>
import { ref, watch } from 'vue';
import axios from 'axios';
import { useRoute } from 'vue-router';
import { store, toast, errMsg } from '../store';

const route = useRoute();
const tab = ref(route.query.tab === 'password' ? 'password' : 'profile');
watch(() => route.query.tab, (t) => { tab.value = t === 'password' ? 'password' : 'profile'; });

const form = ref({ name: store.user.name, email: store.user.email, phone: store.user.phone || '' });
const file = ref(null);
const preview = ref(store.user.avatar_url);
const pw = ref({ current_password: '', password: '', password_confirmation: '' });
const busy = ref(false);

function pick(e) {
    file.value = e.target.files[0] || null;
    if (file.value) preview.value = URL.createObjectURL(file.value);
}

async function saveProfile() {
    busy.value = true;
    const fd = new FormData();
    Object.entries(form.value).forEach(([k, v]) => fd.append(k, v ?? ''));
    if (file.value) fd.append('avatar', file.value);
    try {
        const { data } = await axios.post('profile', fd);
        store.user = data.user;
        toast('Profile updated.');
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function savePassword() {
    busy.value = true;
    try {
        const { data } = await axios.post('profile/password', pw.value);
        pw.value = { current_password: '', password: '', password_confirmation: '' };
        toast(data.message);
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}
</script>

<template>
    <div class="page-head"><h1>Account</h1></div>
    <div class="tabs">
        <button :class="{ on: tab === 'profile' }" @click="tab = 'profile'">My Profile</button>
        <button :class="{ on: tab === 'password' }" @click="tab = 'password'">Change Password</button>
    </div>

    <form v-if="tab === 'profile'" class="panel form" @submit.prevent="saveProfile">
        <div class="avatar-row">
            <span class="avatar lg"><img v-if="preview" :src="preview" alt="" /><template v-else>{{ store.user.name[0] }}</template></span>
            <input type="file" accept="image/*" @change="pick" />
        </div>
        <div class="grid2">
            <div><label>Name</label><input v-model="form.name" required /></div>
            <div><label>Email</label><input v-model="form.email" type="email" required /></div>
            <div><label>Phone</label><input v-model="form.phone" /></div>
        </div>
        <button class="btn primary" :disabled="busy">Save Changes</button>
    </form>

    <form v-else class="panel form narrow" @submit.prevent="savePassword">
        <label>Current Password</label><input v-model="pw.current_password" type="password" required />
        <label>New Password</label><input v-model="pw.password" type="password" minlength="8" required />
        <label>Confirm New Password</label><input v-model="pw.password_confirmation" type="password" required />
        <button class="btn primary" :disabled="busy">Update Password</button>
    </form>
</template>
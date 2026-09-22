<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { toast, errMsg } from '../store';
import { area, portal, portalHttp } from '../http';

const isCustomer = area === 'customer';
const route = useRoute();
const tab = ref(route.query.tab === 'password' ? 'password' : 'profile');
watch(() => route.query.tab, (t) => { tab.value = t === 'password' ? 'password' : 'profile'; });

const form = ref({ name: portal.user.name, email: portal.user.email, phone: portal.user.phone || '' });
const pw = ref({ current_password: '', password: '', password_confirmation: '' });
const busy = ref(false);

async function saveProfile() {
    busy.value = true;
    try {
        portal.user = { ...portal.user, ...(await portalHttp.post('profile', form.value)).data.user };
        toast(isCustomer ? 'প্রোফাইল আপডেট হয়েছে।' : 'Profile updated.');
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function savePassword() {
    busy.value = true;
    try {
        await portalHttp.post('profile/password', pw.value);
        pw.value = { current_password: '', password: '', password_confirmation: '' };
        toast(isCustomer ? 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।' : 'Password updated successfully.');
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}
</script>

<template>
    <div class="page-head"><h1>{{ isCustomer ? 'অ্যাকাউন্ট' : 'Account' }}</h1></div>
    <div class="tabs">
        <button :class="{ on: tab === 'profile' }" @click="tab = 'profile'">{{ isCustomer ? 'আমার প্রোফাইল' : 'My Profile' }}</button>
        <button :class="{ on: tab === 'password' }" @click="tab = 'password'">{{ isCustomer ? 'পাসওয়ার্ড পরিবর্তন' : 'Change Password' }}</button>
    </div>

    <form v-if="tab === 'profile'" class="panel form" @submit.prevent="saveProfile">
        <div class="grid2">
            <div><label>{{ isCustomer ? 'নাম' : 'Name' }}</label><input v-model="form.name" required /></div>
            <div><label>{{ isCustomer ? 'ইমেইল' : 'Email' }}</label><input v-model="form.email" type="email" required /></div>
            <div><label>{{ isCustomer ? 'ফোন নম্বর' : 'Phone' }}</label><input v-model="form.phone" :required="area === 'customer'" /></div>
        </div>
        <button class="btn primary" :disabled="busy">{{ isCustomer ? 'পরিবর্তন সংরক্ষণ করুন' : 'Save Changes' }}</button>
    </form>

    <form v-else class="panel form narrow" @submit.prevent="savePassword">
        <label>{{ isCustomer ? 'বর্তমান পাসওয়ার্ড' : 'Current Password' }}</label><input v-model="pw.current_password" type="password" required />
        <label>{{ isCustomer ? 'নতুন পাসওয়ার্ড' : 'New Password' }}</label><input v-model="pw.password" type="password" minlength="8" required />
        <label>{{ isCustomer ? 'নতুন পাসওয়ার্ড নিশ্চিত করুন' : 'Confirm New Password' }}</label><input v-model="pw.password_confirmation" type="password" required />
        <button class="btn primary" :disabled="busy">{{ isCustomer ? 'পাসওয়ার্ড আপডেট করুন' : 'Update Password' }}</button>
    </form>
</template>

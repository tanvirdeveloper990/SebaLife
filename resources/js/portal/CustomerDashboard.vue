<script setup>
import { onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import IdCard from '../components/IdCard.vue';
import { portal } from '../http';
import { toast } from '../store';

const route = useRoute();
const router = useRouter();

// Landed here fresh from the SSLCommerz payment redirect.
onMounted(() => {
    if (route.query.payment === 'success') {
        toast('পেমেন্ট সফল হয়েছে — আপনার প্যাকেজ ও হেলথ পয়েন্ট এখন সক্রিয়।');
        router.replace({ path: '/customer' });
    }
});
</script>

<template>
    <div class="page-head"><h1>আমার আইডি কার্ড</h1><p class="muted">স্বাগতম, {{ portal.user.name }}</p></div>
    <div class="panel card-wrap">
        <IdCard :card="portal.user" download-label="⬇ আইডি কার্ড ডাউনলোড করুন" />
        <dl class="facts">
            <div><dt>কার্ড নম্বর</dt><dd>{{ portal.user.card_number }}</dd></div>
            <div><dt>নাম</dt><dd>{{ portal.user.name }}</dd></div>
            <div><dt>মোবাইল নম্বর</dt><dd>{{ portal.user.phone }}</dd></div>
            <div><dt>মেম্বারশিপ</dt><dd>{{ portal.user.membership_name }}</dd></div>
        </dl>
    </div>
</template>

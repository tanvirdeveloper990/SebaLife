<script setup>
import { ref, onMounted } from 'vue';
import { customerHttp } from '../http';

const purchases = ref(null);

onMounted(async () => {
    purchases.value = (await customerHttp.get('purchases')).data.purchases;
});

const typeLabel = { single: 'একক (Single)', joint: 'যৌথ (Joint)', family: 'পারিবারিক (Family)' };
const fmtDate = (d) => (d ? new Date(d).toLocaleDateString('bn-BD', { day: '2-digit', month: 'long', year: 'numeric' }) : '—');
</script>

<template>
    <div class="page-head"><h1>আমার প্যাকেজ ও হেলথ পয়েন্ট</h1><p class="muted">আপনার কেনা সব প্যাকেজ এবং প্রতি মাসের হেলথ পয়েন্ট পাওয়ার তারিখ</p></div>

    <div v-if="purchases">
        <div v-if="!purchases.length" class="panel"><p class="muted center">এখনও কোনো প্যাকেজ কেনা হয়নি।</p></div>

        <div v-for="p in purchases" :key="p.id" class="panel purchase-card">
            <div class="purchase-head">
                <div>
                    <strong>{{ p.package?.name }}</strong>
                    <span class="badge blue">{{ typeLabel[p.membership_type] || p.membership_type }}</span>
                    <span class="badge green">{{ p.duration_label }}</span>
                </div>
                <div class="purchase-amount">৳ {{ p.amount }}</div>
            </div>
            <p class="muted purchase-date">কেনার তারিখ: {{ fmtDate(p.purchased_at) }}</p>

            <h3 class="nominee-head">হেলথ পয়েন্ট পাওয়ার সময়সূচী</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>মাস</th><th>তারিখ</th><th>পয়েন্ট</th><th>অবস্থা</th></tr></thead>
                    <tbody>
                        <tr v-for="s in p.credit_schedules" :key="s.id">
                            <td>{{ s.month_index }} / {{ p.duration_months }}</td>
                            <td>{{ fmtDate(s.scheduled_date) }}</td>
                            <td>{{ s.points }} HP</td>
                            <td><span class="badge" :class="s.credited ? 'green' : 'blue'">{{ s.credited ? 'পাওয়া গেছে' : 'অপেক্ষমাণ' }}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div v-else class="muted">লোড হচ্ছে…</div>
</template>

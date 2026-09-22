<script setup>
import { ref, onMounted } from 'vue';
import { employeeHttp, portal } from '../http';

const data = ref(null);
onMounted(async () => { data.value = (await employeeHttp.get('dashboard')).data; });

const cards = [
    { key: 'customers', label: 'My Customers', cls: 'blue' },
    { key: 'active', label: 'Active', cls: 'green' },
    { key: 'this_month', label: 'This Month', cls: 'navy' },
];
</script>

<template>
    <div class="page-head"><h1>Dashboard</h1><p class="muted">Welcome, {{ portal.user.name }}</p></div>
    <div v-if="data">
        <div class="panel ref-box">
            <div><span class="muted">Your reference ID</span><strong>{{ data.employee_code }}</strong></div>
            <small class="muted">Customers who enter this ID when they register on the website are added to your list automatically.</small>
        </div>
        <div class="cards">
            <div v-for="c in cards" :key="c.key" class="stat" :class="c.cls">
                <span>{{ c.label }}</span><strong>{{ data.stats[c.key] }}</strong>
            </div>
        </div>
        <div class="panel">
            <h3>Latest Customers</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Card No.</th><th>Name</th><th>Phone</th></tr></thead>
                    <tbody>
                        <tr v-for="c in data.latest" :key="c.id"><td>{{ c.card_number }}</td><td>{{ c.name }}</td><td>{{ c.phone }}</td></tr>
                        <tr v-if="!data.latest.length"><td colspan="3" class="muted center">No customers yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div v-else class="muted">Loading…</div>
</template>

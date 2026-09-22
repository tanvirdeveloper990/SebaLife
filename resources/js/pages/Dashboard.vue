<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { store } from '../store';

const data = ref(null);
onMounted(async () => { data.value = (await axios.get('dashboard')).data; });

const cards = [
    { key: 'customers', label: 'Total Customers', cls: 'blue' },
    { key: 'active_customers', label: 'Active Customers', cls: 'green' },
    { key: 'employees', label: 'Total Employees', cls: 'navy' },
    { key: 'new_messages', label: 'New Messages', cls: 'green' },
    { key: 'pending_health_point_requests', label: 'Pending Health Point Requests', cls: 'red' },
    { key: 'pending_commission_requests', label: 'Pending Commission Requests', cls: 'red' },
];

const money = (n) => '৳ ' + Number(n ?? 0).toLocaleString('en-US', { maximumFractionDigits: 2 });
const fmtDate = (d) => (d ? new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '—');
</script>

<template>
    <div class="page-head"><h1>Dashboard</h1><p class="muted">Welcome, {{ store.user.name }}</p></div>
    <div v-if="data">
        <div class="cards">
            <div class="stat green">
                <span>This Month's Revenue</span><strong>{{ money(data.stats.revenue_month) }}</strong>
            </div>
            <div class="stat blue">
                <span>Total Revenue</span><strong>{{ money(data.stats.revenue_total) }}</strong>
            </div>
            <div v-for="c in cards" :key="c.key" class="stat" :class="c.cls">
                <span>{{ c.label }}</span><strong>{{ data.stats[c.key] }}</strong>
            </div>
        </div>

        <div class="panel">
            <h3>Recent Purchases</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Customer</th><th>Package</th><th>Type</th><th>Duration</th><th>Amount</th><th>Referred By</th><th>Date</th></tr></thead>
                    <tbody>
                        <tr v-for="p in data.recent_purchases" :key="p.id">
                            <td>{{ p.customer?.name }}<br /><small class="muted">{{ p.customer?.card_number }}</small></td>
                            <td>{{ p.package?.name }}</td>
                            <td class="cap">{{ p.membership_type }}</td>
                            <td>{{ p.duration_label }}</td>
                            <td>{{ money(p.amount) }}</td>
                            <td>{{ p.employee ? `${p.employee.name} (${p.employee.employee_code})` : '—' }}</td>
                            <td>{{ fmtDate(p.purchased_at) }}</td>
                        </tr>
                        <tr v-if="!data.recent_purchases.length"><td colspan="7" class="muted center">No purchases yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div v-else class="muted">Loading…</div>
</template>

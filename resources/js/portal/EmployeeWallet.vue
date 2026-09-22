<script setup>
import { ref, onMounted } from 'vue';
import { employeeHttp } from '../http';
import { toast, errMsg } from '../store';

const data = ref(null);
const form = ref({ amount: '', wallet_number: '' });
const busy = ref(false);
const sub = ref('transactions');

async function load() { data.value = (await employeeHttp.get('wallet')).data; }
onMounted(load);

async function requestWithdrawal() {
    busy.value = true;
    try {
        const { data: res } = await employeeHttp.post('wallet/withdraw', form.value);
        toast(res.message);
        form.value = { amount: '', wallet_number: '' };
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

const statusBadge = { pending: 'blue', paid: 'green', rejected: 'red' };
const fmt = (d) => new Date(d).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
</script>

<template>
    <div class="page-head"><h1>My Commission Wallet</h1><p class="muted">Earned from customers you referred</p></div>

    <div v-if="data">
        <div class="cards">
            <div class="stat green"><span>Available Balance</span><strong>৳ {{ data.balance }}</strong></div>
        </div>

        <div class="panel">
            <h3>Request a Withdrawal</h3>
            <form class="form narrow" @submit.prevent="requestWithdrawal">
                <label>Amount (৳)</label>
                <input v-model="form.amount" type="number" min="1" :max="data.balance" step="0.01" required />
                <label>bKash / Wallet Number <small class="muted">(optional — defaults to your phone)</small></label>
                <input v-model="form.wallet_number" placeholder="01XXXXXXXXX" />
                <button class="btn primary" :disabled="busy || !data.balance">{{ busy ? 'Submitting…' : 'Submit Request' }}</button>
            </form>
        </div>

        <div class="tabs sub-tabs">
            <button :class="{ on: sub === 'transactions' }" @click="sub = 'transactions'">Commission History</button>
            <button :class="{ on: sub === 'withdrawals' }" @click="sub = 'withdrawals'">Withdrawal History</button>
        </div>

        <div v-if="sub === 'transactions'" class="panel">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Date</th><th>Note</th><th class="r">Amount</th></tr></thead>
                    <tbody>
                        <tr v-for="t in data.transactions.data" :key="t.id">
                            <td>{{ fmt(t.created_at) }}</td><td>{{ t.note }}</td><td class="r">+৳ {{ t.amount }}</td>
                        </tr>
                        <tr v-if="!data.transactions.data.length"><td colspan="3" class="muted center">No commission earned yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="panel">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Date</th><th>Amount</th><th>Status</th><th>Proof</th><th>Note</th></tr></thead>
                    <tbody>
                        <tr v-for="w in data.withdrawals" :key="w.id">
                            <td>{{ fmt(w.created_at) }}</td>
                            <td>৳ {{ w.amount }}</td>
                            <td><span class="badge" :class="statusBadge[w.status]">{{ w.status }}</span></td>
                            <td><a v-if="w.proof_file_url" :href="w.proof_file_url" target="_blank">View</a><span v-else class="muted">—</span></td>
                            <td>{{ w.admin_note || '—' }}</td>
                        </tr>
                        <tr v-if="!data.withdrawals.length"><td colspan="5" class="muted center">No withdrawal requests yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div v-else class="muted">Loading…</div>
</template>

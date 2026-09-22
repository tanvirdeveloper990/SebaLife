<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const tab = ref('purchases');
const tabs = [
    { key: 'purchases', label: 'Purchases', perm: 'purchases.view' },
    { key: 'commission', label: 'Employee Commission', perm: 'commissions.view' },
    { key: 'points', label: 'Health Points', perm: 'health-points.view' },
].filter((t) => can(t.perm));
if (!tabs.find((t) => t.key === tab.value)) tab.value = tabs[0]?.key;

// ---------------- Purchases ----------------
const purchases = ref({ data: [], current_page: 1, last_page: 1 });
const extending = ref(null);
const extendDate = ref('');
async function loadPurchases(page = 1) { purchases.value = (await axios.get('purchases', { params: { page } })).data; }
async function saveExpiry() {
    try {
        await axios.post(`purchases/${extending.value.id}/extend-expiry`, { points_expire_at: extendDate.value });
        toast('Expiry date updated.');
        extending.value = null;
        loadPurchases(purchases.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
}

// ---------------- Employee Commission ----------------
const empSub = ref('employees');
const employees = ref({ data: [], current_page: 1, last_page: 1 });
const empWithdrawals = ref({ data: [], current_page: 1, last_page: 1 });
const empStatus = ref('');
async function loadEmployees(page = 1) { employees.value = (await axios.get('commissions/employees', { params: { page } })).data; }
async function loadEmpWithdrawals(page = 1) { empWithdrawals.value = (await axios.get('commissions/withdrawals', { params: { page, status: empStatus.value || undefined } })).data; }

// ---------------- Health Points ----------------
const pointWithdrawals = ref({ data: [], current_page: 1, last_page: 1 });
const pointStatus = ref('');
async function loadPointWithdrawals(page = 1) { pointWithdrawals.value = (await axios.get('health-point-withdrawals', { params: { page, status: pointStatus.value || undefined } })).data; }

onMounted(() => {
    if (tab.value === 'purchases') loadPurchases();
    if (tab.value === 'commission') { loadEmployees(); loadEmpWithdrawals(); }
    if (tab.value === 'points') loadPointWithdrawals();
});
function switchTab(k) {
    tab.value = k;
    if (k === 'purchases' && !purchases.value.data.length) loadPurchases();
    if (k === 'commission' && !employees.value.data.length) { loadEmployees(); loadEmpWithdrawals(); }
    if (k === 'points' && !pointWithdrawals.value.data.length) loadPointWithdrawals();
}

// ---------------- Pay / Reject (shared modal for both withdrawal kinds) ----------------
const payModal = ref(null); // { kind: 'commission'|'points', row }
const payForm = ref({ proof: null, admin_note: '', approved_points: '' });
const payBusy = ref(false);

function openPay(kind, row) {
    payModal.value = { kind, row };
    payForm.value = { proof: null, admin_note: '', approved_points: row.requested_points ?? '' };
}
function pickProof(e) { payForm.value.proof = e.target.files[0] || null; }

async function confirmPay() {
    if (!payForm.value.proof) { toast('Please attach a payment proof image.', 'error'); return; }
    payBusy.value = true;
    const fd = new FormData();
    fd.append('proof', payForm.value.proof);
    fd.append('admin_note', payForm.value.admin_note ?? '');
    const { kind, row } = payModal.value;
    if (kind === 'points') fd.append('approved_points', payForm.value.approved_points);
    const base = kind === 'points' ? `health-point-withdrawals/${row.id}` : `commissions/withdrawals/${row.id}`;
    try {
        const { data } = await axios.post(`${base}/pay`, fd);
        toast(data.message);
        payModal.value = null;
        kind === 'points' ? loadPointWithdrawals(pointWithdrawals.value.current_page) : loadEmpWithdrawals(empWithdrawals.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
    payBusy.value = false;
}

async function rejectRow(kind, row) {
    if (!confirm('Reject this withdrawal request?')) return;
    const base = kind === 'points' ? `health-point-withdrawals/${row.id}` : `commissions/withdrawals/${row.id}`;
    try {
        await axios.post(`${base}/reject`);
        toast('Request rejected.');
        kind === 'points' ? loadPointWithdrawals(pointWithdrawals.value.current_page) : loadEmpWithdrawals(empWithdrawals.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
}

const statusBadge = { pending: 'blue', paid: 'green', rejected: 'red', approved: 'green' };
const viewingBills = ref(null);
const dateOnly = (d) => (d ? String(d).slice(0, 10) : '');
const fmtDate = (d) => (d ? new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '—');
</script>

<template>
    <div class="page-head"><h1>Wallets</h1><p class="muted">Purchases, employee commission and customer health points</p></div>

    <div class="tabs">
        <button v-for="t in tabs" :key="t.key" :class="{ on: tab === t.key }" @click="switchTab(t.key)">{{ t.label }}</button>
    </div>

    <!-- ================= PURCHASES ================= -->
    <div v-if="tab === 'purchases'" class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Customer</th><th>Package</th><th>Type</th><th>Duration</th><th>Amount</th><th>Commission</th><th>Points</th><th>Points Expire</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="p in purchases.data" :key="p.id">
                        <td>{{ p.customer?.name }}<br /><small class="muted">{{ p.customer?.card_number }}</small></td>
                        <td>{{ p.package?.name }}</td>
                        <td class="cap">{{ p.membership_type }}</td>
                        <td>{{ p.duration_label }}</td>
                        <td>৳ {{ p.amount }}</td>
                        <td>৳ {{ p.commission_amount }} <small v-if="p.employee" class="muted">({{ p.employee.employee_code }})</small></td>
                        <td>{{ p.available_points }} / {{ p.health_points_total }}</td>
                        <td>{{ fmtDate(p.points_expire_at) }}
                            <button v-if="can('health-points.manage')" class="link" @click="extending = p; extendDate = dateOnly(p.points_expire_at)">edit</button>
                        </td>
                        <td class="r"></td>
                    </tr>
                    <tr v-if="!purchases.data.length"><td colspan="9" class="muted center">No purchases recorded yet.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="purchases.last_page > 1" class="pager">
            <button class="btn sm" :disabled="purchases.current_page === 1" @click="loadPurchases(purchases.current_page - 1)">‹ Prev</button>
            <span>Page {{ purchases.current_page }} / {{ purchases.last_page }}</span>
            <button class="btn sm" :disabled="purchases.current_page === purchases.last_page" @click="loadPurchases(purchases.current_page + 1)">Next ›</button>
        </div>
    </div>

    <!-- ================= EMPLOYEE COMMISSION ================= -->
    <div v-if="tab === 'commission'">
        <div class="tabs sub-tabs">
            <button :class="{ on: empSub === 'employees' }" @click="empSub = 'employees'">Employees</button>
            <button :class="{ on: empSub === 'withdrawals' }" @click="empSub = 'withdrawals'">Withdrawal Requests</button>
        </div>

        <div v-if="empSub === 'employees'" class="panel">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Employee</th><th>Reference ID</th><th>Balance</th></tr></thead>
                    <tbody>
                        <tr v-for="e in employees.data" :key="e.id">
                            <td>{{ e.name }}</td><td><span class="badge blue">{{ e.employee_code }}</span></td>
                            <td><strong>৳ {{ e.balance }}</strong></td>
                        </tr>
                        <tr v-if="!employees.data.length"><td colspan="3" class="muted center">No employees yet.</td></tr>
                    </tbody>
                </table>
            </div>
            <div v-if="employees.last_page > 1" class="pager">
                <button class="btn sm" :disabled="employees.current_page === 1" @click="loadEmployees(employees.current_page - 1)">‹ Prev</button>
                <span>Page {{ employees.current_page }} / {{ employees.last_page }}</span>
                <button class="btn sm" :disabled="employees.current_page === employees.last_page" @click="loadEmployees(employees.current_page + 1)">Next ›</button>
            </div>
        </div>

        <div v-else class="panel">
            <select v-model="empStatus" @change="loadEmpWithdrawals(1)" class="status-filter">
                <option value="">All statuses</option>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="rejected">Rejected</option>
            </select>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Employee</th><th>Amount</th><th>Wallet No.</th><th>Status</th><th>Requested</th><th class="r">Actions</th></tr></thead>
                    <tbody>
                        <tr v-for="w in empWithdrawals.data" :key="w.id">
                            <td>{{ w.employee?.name }} <small class="muted">({{ w.employee?.employee_code }})</small></td>
                            <td>৳ {{ w.amount }}</td>
                            <td>{{ w.wallet_number || '—' }}</td>
                            <td><span class="badge" :class="statusBadge[w.status]">{{ w.status }}</span></td>
                            <td>{{ new Date(w.created_at).toLocaleDateString() }}</td>
                            <td class="r">
                                <a v-if="w.proof_file_url" :href="w.proof_file_url" target="_blank" class="btn sm">Proof</a>
                                <template v-if="w.status === 'pending' && can('commissions.manage')">
                                    <button class="btn sm primary" @click="openPay('commission', w)">Pay</button>
                                    <button class="btn sm danger" @click="rejectRow('commission', w)">Reject</button>
                                </template>
                            </td>
                        </tr>
                        <tr v-if="!empWithdrawals.data.length"><td colspan="6" class="muted center">No withdrawal requests.</td></tr>
                    </tbody>
                </table>
            </div>
            <div v-if="empWithdrawals.last_page > 1" class="pager">
                <button class="btn sm" :disabled="empWithdrawals.current_page === 1" @click="loadEmpWithdrawals(empWithdrawals.current_page - 1)">‹ Prev</button>
                <span>Page {{ empWithdrawals.current_page }} / {{ empWithdrawals.last_page }}</span>
                <button class="btn sm" :disabled="empWithdrawals.current_page === empWithdrawals.last_page" @click="loadEmpWithdrawals(empWithdrawals.current_page + 1)">Next ›</button>
            </div>
        </div>
    </div>

    <!-- ================= HEALTH POINTS ================= -->
    <div v-if="tab === 'points'" class="panel">
        <select v-model="pointStatus" @change="loadPointWithdrawals(1)" class="status-filter">
            <option value="">All statuses</option>
            <option value="pending">Pending</option>
            <option value="paid">Paid</option>
            <option value="rejected">Rejected</option>
        </select>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Customer</th><th>Requested</th><th>Approved</th><th>Wallet No.</th><th>Bills</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="w in pointWithdrawals.data" :key="w.id">
                        <td>{{ w.customer?.name }}<br /><small class="muted">{{ w.customer?.card_number }}</small></td>
                        <td>{{ w.requested_points }}</td>
                        <td>{{ w.approved_points ?? '—' }}</td>
                        <td>{{ w.wallet_number }}</td>
                        <td><button v-if="w.bill_file_urls?.length" class="link" @click="viewingBills = w.bill_file_urls">{{ w.bill_file_urls.length }} file(s)</button><span v-else class="muted">—</span></td>
                        <td><span class="badge" :class="statusBadge[w.status]">{{ w.status }}</span></td>
                        <td class="r">
                            <a v-if="w.proof_file_url" :href="w.proof_file_url" target="_blank" class="btn sm">Proof</a>
                            <template v-if="w.status === 'pending' && can('health-points.manage')">
                                <button class="btn sm primary" @click="openPay('points', w)">Pay</button>
                                <button class="btn sm danger" @click="rejectRow('points', w)">Reject</button>
                            </template>
                        </td>
                    </tr>
                    <tr v-if="!pointWithdrawals.data.length"><td colspan="7" class="muted center">No withdrawal requests.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="pointWithdrawals.last_page > 1" class="pager">
            <button class="btn sm" :disabled="pointWithdrawals.current_page === 1" @click="loadPointWithdrawals(pointWithdrawals.current_page - 1)">‹ Prev</button>
            <span>Page {{ pointWithdrawals.current_page }} / {{ pointWithdrawals.last_page }}</span>
            <button class="btn sm" :disabled="pointWithdrawals.current_page === pointWithdrawals.last_page" @click="loadPointWithdrawals(pointWithdrawals.current_page + 1)">Next ›</button>
        </div>
    </div>

    <!-- Pay modal, shared by both withdrawal kinds -->
    <Modal v-if="payModal" :title="`Pay ${payModal.kind === 'points' ? 'Health Point' : 'Commission'} Withdrawal`" @close="payModal = null">
        <form class="form" @submit.prevent="confirmPay">
            <p v-if="payModal.kind === 'commission'">Amount requested: <strong>৳ {{ payModal.row.amount }}</strong></p>
            <template v-else>
                <label>Points to Approve <small class="muted">(requested: {{ payModal.row.requested_points }} — you may pay less or more)</small></label>
                <input v-model="payForm.approved_points" type="number" min="0.01" step="0.01" required />
            </template>
            <label>Payment Proof (screenshot/receipt)</label>
            <input type="file" accept="image/*" required @change="pickProof" />
            <label>Note <small class="muted">(optional)</small></label>
            <textarea v-model="payForm.admin_note" rows="2"></textarea>
            <div class="modal-foot">
                <button type="button" class="btn" @click="payModal = null">Cancel</button>
                <button class="btn primary" :disabled="payBusy">Mark Paid</button>
            </div>
        </form>
    </Modal>

    <!-- Extend expiry modal -->
    <Modal v-if="extending" title="Extend Points Expiry" @close="extending = null">
        <form class="form" @submit.prevent="saveExpiry">
            <p>{{ extending.customer?.name }} — {{ extending.package?.name }} ({{ extending.duration_label }})</p>
            <label>New Expiry Date</label>
            <input v-model="extendDate" type="date" required />
            <div class="modal-foot">
                <button type="button" class="btn" @click="extending = null">Cancel</button>
                <button class="btn primary">Save</button>
            </div>
        </form>
    </Modal>

    <!-- Bill preview modal -->
    <Modal v-if="viewingBills" title="Bill Copies" @close="viewingBills = null">
        <div class="bill-preview">
            <a v-for="(url, i) in viewingBills" :key="i" :href="url" target="_blank"><img :src="url" alt="Bill copy" /></a>
        </div>
    </Modal>
</template>

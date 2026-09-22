<script setup>
import { ref, onMounted } from 'vue';
import Modal from './Modal.vue';
import IdCard from './IdCard.vue';
import StatusSwitch from './StatusSwitch.vue';
import { toast, errMsg } from '../store';

/**
 * Customer CRUD used by both the admin panel and the employee portal.
 * `http` is the axios instance for that area; `admin` adds the reference (employee) column/field.
 */
const props = defineProps({
    http: { type: Function, required: true },
    admin: Boolean,
    allow: { type: Object, required: true }, // { create, edit, delete, purchase }
    title: { type: String, default: 'Customers' },
});

const customers = ref({ data: [], current_page: 1, last_page: 1, total: 0 });
const employees = ref([]);
const districts = ref([]);
const packages = ref([]);
const search = ref('');
const modal = ref(false);
const viewing = ref(null);
const busy = ref(false);
const purchaseModal = ref(null); // holds the customer being sold a package
const purchaseForm = ref({ package_id: '', membership_type: 'single', duration_months: '', duration_label: '', amount: '' });
const purchaseBusy = ref(false);
const blank = () => ({
    id: null, first_name: '', last_name: '', email: '', phone: '', password: '', employee_id: '', is_active: true,
    id_choice: 'age', age: '', date_of_birth: '', id_type: '', id_number: '', gender: 'male',
    district: '', thana: '', customer_address: '', nominees: [],
});
const form = ref(blank());
let timer;

async function load(page = 1) {
    customers.value = (await props.http.get('customers', { params: { page, search: search.value } })).data;
}
onMounted(async () => {
    load();
    if (props.allow.create || props.allow.edit) {
        fetch('/data/bd-locations.json').then((r) => r.json()).then((d) => (districts.value = d));
    }
    if (props.admin && (props.allow.create || props.allow.edit)) {
        employees.value = (await props.http.get('employees', { params: { all: 1 } })).data.employees;
    }
    if (props.allow.purchase) {
        packages.value = (await props.http.get('packages')).data.packages;
    }
});
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };
const thanas = (d) => districts.value.find((x) => x.district === d)?.upazilas ?? [];

function edit(c) {
    form.value = c
        ? {
            id: c.id, first_name: c.first_name || c.name || '', last_name: c.last_name || '', email: c.email, phone: c.phone, password: '',
            employee_id: c.employee_id ?? '', is_active: !!c.is_active,
            id_choice: c.date_of_birth ? 'dob' : 'age', age: c.age ?? '', date_of_birth: c.date_of_birth ?? '',
            id_type: c.id_type ?? '', id_number: c.id_number ?? '', gender: c.gender ?? 'male',
            district: c.district ?? '', thana: c.thana ?? '', customer_address: c.customer_address ?? '',
            nominees: (c.nominees ?? []).map((n) => ({ name: n.name, relation: n.relation ?? '', phone: n.phone ?? '' })),
        }
        : blank();
    modal.value = true;
}

const addNominee = () => form.value.nominees.push({ name: '', relation: '', phone: '' });

async function save() {
    busy.value = true;
    const f = form.value;
    const payload = {
        ...f, employee_id: f.employee_id || null,
        age: f.id_choice === 'age' ? f.age : null,
        date_of_birth: f.id_choice === 'dob' ? f.date_of_birth : null,
        nominees: f.nominees.filter((n) => n.name.trim()),
    };
    try {
        const { data } = f.id ? await props.http.put(`customers/${f.id}`, payload) : await props.http.post('customers', payload);
        toast(data.message);
        modal.value = false;
        load(customers.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function remove(c) {
    if (!confirm(`Delete ${c.name}?`)) return;
    try { toast((await props.http.delete(`customers/${c.id}`)).data.message); load(customers.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}

const idTypeLabel = { nid: 'NID', passport: 'Passport', driving_license: 'Driving License' };
const activePackages = () => packages.value.filter((p) => p.status);
const selectedPackage = () => packages.value.find((p) => p.id === purchaseForm.value.package_id);
const priceRows = () => selectedPackage()?.prices ?? [];

function openPurchase(c) {
    purchaseModal.value = c;
    purchaseForm.value = { package_id: '', membership_type: 'single', duration_months: '', duration_label: '', amount: '' };
}

function pickDuration(row) {
    const months = parseInt(row.duration, 10) || 1;
    purchaseForm.value.duration_months = months;
    purchaseForm.value.duration_label = row.duration;
    fillAmount(row);
}

function fillAmount(row) {
    row ??= priceRows().find((r) => r.duration === purchaseForm.value.duration_label);
    const raw = row?.[purchaseForm.value.membership_type] ?? '';
    const digits = String(raw).replace(/[^\d.]/g, '');
    if (digits) purchaseForm.value.amount = digits;
}

async function submitPurchase() {
    purchaseBusy.value = true;
    try {
        const { data } = await props.http.post('purchases', { ...purchaseForm.value, customer_id: purchaseModal.value.id });
        toast(data.message);
        purchaseModal.value = null;
        load(customers.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
    purchaseBusy.value = false;
}
</script>

<template>
    <div class="page-head row">
        <div><h1>{{ title }}</h1><p class="muted">{{ customers.total }} customer{{ customers.total === 1 ? '' : 's' }}</p></div>
        <button v-if="allow.create" class="btn primary" @click="edit(null)">+ New Customer</button>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search name, phone, email or card no…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Card No.</th><th>Name</th><th>Phone</th><th>Email</th><th v-if="admin">Reference</th><th>Status</th><th class="r">Actions</th></tr>
                </thead>
                <tbody>
                    <tr v-for="c in customers.data" :key="c.id">
                        <td><strong>{{ c.card_number }}</strong></td>
                        <td>{{ c.name }}</td>
                        <td>{{ c.phone }}</td>
                        <td>{{ c.email }}</td>
                        <td v-if="admin">
                            <span v-if="c.employee" class="badge blue">{{ c.employee.name }} · {{ c.employee.employee_code }}</span>
                            <span v-else class="muted">—</span>
                        </td>
                        <td><span class="badge" :class="c.is_active ? 'green' : 'red'">{{ c.is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="r">
                            <button class="btn sm" @click="viewing = c">View</button>
                            <button v-if="allow.purchase" class="btn sm" @click="openPurchase(c)">Purchase</button>
                            <button v-if="allow.edit" class="btn sm" @click="edit(c)">Edit</button>
                            <button v-if="allow.delete" class="btn sm danger" @click="remove(c)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!customers.data.length"><td :colspan="admin ? 7 : 6" class="muted center">No customers found.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="customers.last_page > 1" class="pager">
            <button class="btn sm" :disabled="customers.current_page === 1" @click="load(customers.current_page - 1)">‹ Prev</button>
            <span>Page {{ customers.current_page }} / {{ customers.last_page }}</span>
            <button class="btn sm" :disabled="customers.current_page === customers.last_page" @click="load(customers.current_page + 1)">Next ›</button>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Customer' : 'New Customer'" wide @close="modal = false">
        <form class="form" @submit.prevent="save">
            <div class="grid2">
                <div><label>First Name</label><input v-model="form.first_name" required /></div>
                <div><label>Last Name</label><input v-model="form.last_name" /></div>
                <div><label>Email</label><input v-model="form.email" type="email" required /></div>
                <div><label>Phone</label><input v-model="form.phone" required /></div>
            </div>

            <label>Age or Date of Birth</label>
            <div class="chips">
                <label class="check"><input v-model="form.id_choice" type="radio" value="age" /> Age</label>
                <label class="check"><input v-model="form.id_choice" type="radio" value="dob" /> Date of Birth</label>
            </div>
            <div class="grid2">
                <div v-if="form.id_choice === 'age'"><label>Customer's Age</label><input v-model="form.age" type="number" min="0" max="120" required /></div>
                <div v-else><label>Date of Birth</label><input v-model="form.date_of_birth" type="date" required /></div>
                <div><label>Gender</label>
                    <div class="chips"><label class="check"><input v-model="form.gender" type="radio" value="male" /> Male</label>
                    <label class="check"><input v-model="form.gender" type="radio" value="female" /> Female</label></div>
                </div>
            </div>

            <label>Identification Number Type</label>
            <div class="chips">
                <label class="check"><input v-model="form.id_type" type="radio" value="nid" /> NID</label>
                <label class="check"><input v-model="form.id_type" type="radio" value="passport" /> Passport</label>
                <label class="check"><input v-model="form.id_type" type="radio" value="driving_license" /> Driving License</label>
            </div>
            <div class="grid2">
                <div><label>Identification Number</label><input v-model="form.id_number" /></div>
                <div v-if="admin">
                    <label>Reference (Employee)</label>
                    <select v-model="form.employee_id">
                        <option value="">— No reference —</option>
                        <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.name }} ({{ e.employee_code }})</option>
                    </select>
                </div>
            </div>

            <div class="grid2">
                <div>
                    <label>District</label>
                    <select v-model="form.district" required @change="form.thana = ''">
                        <option value="">Select District</option>
                        <option v-for="d in districts" :key="d.district" :value="d.district">{{ d.district }}</option>
                    </select>
                </div>
                <div>
                    <label>Thana/Upazila</label>
                    <select v-model="form.thana" required>
                        <option value="">Select Thana</option>
                        <option v-for="u in thanas(form.district)" :key="u" :value="u">{{ u }}</option>
                    </select>
                </div>
            </div>
            <label>Customer Address</label><input v-model="form.customer_address" />

            <label>Password <small v-if="form.id" class="muted">(leave blank to keep)</small></label>
            <input v-model="form.password" type="password" :required="!form.id" minlength="8" />

            <label>Nominees <small class="muted">(optional)</small></label>
            <div class="points">
                <div v-for="(n, i) in form.nominees" :key="i" class="nominee-row">
                    <input v-model="n.name" placeholder="Nominee name" />
                    <input v-model="n.relation" placeholder="Relation" />
                    <input v-model="n.phone" placeholder="Phone" />
                    <button type="button" class="icon-btn" @click="form.nominees.splice(i, 1)">✕</button>
                </div>
            </div>
            <button type="button" class="btn sm add-card" @click="addNominee">+ Add Nominee</button>

            <StatusSwitch v-model="form.is_active" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">Save</button>
            </div>
        </form>
    </Modal>

    <Modal v-if="viewing" :title="`Customer — ${viewing.name}`" wide @close="viewing = null">
        <IdCard :card="viewing" />
        <dl class="facts">
            <div><dt>Email</dt><dd>{{ viewing.email }}</dd></div>
            <div><dt>Phone</dt><dd>{{ viewing.phone }}</dd></div>
            <div><dt>Membership</dt><dd>{{ viewing.membership_name }}</dd></div>
            <div v-if="viewing.gender"><dt>Gender</dt><dd class="cap">{{ viewing.gender }}</dd></div>
            <div v-if="viewing.age"><dt>Age</dt><dd>{{ viewing.age }}</dd></div>
            <div v-if="viewing.date_of_birth"><dt>Date of Birth</dt><dd>{{ viewing.date_of_birth }}</dd></div>
            <div v-if="viewing.id_type"><dt>{{ idTypeLabel[viewing.id_type] }}</dt><dd>{{ viewing.id_number || '—' }}</dd></div>
            <div v-if="viewing.district"><dt>District</dt><dd>{{ viewing.district }}</dd></div>
            <div v-if="viewing.thana"><dt>Thana/Upazila</dt><dd>{{ viewing.thana }}</dd></div>
            <div v-if="viewing.customer_address" class="full"><dt>Address</dt><dd>{{ viewing.customer_address }}</dd></div>
            <div v-if="admin"><dt>Reference</dt><dd>{{ viewing.employee ? `${viewing.employee.name} (${viewing.employee.employee_code})` : '—' }}</dd></div>
        </dl>
        <template v-if="viewing.nominees?.length">
            <h3 class="nominee-head">Nominees</h3>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Name</th><th>Relation</th><th>Phone</th></tr></thead>
                    <tbody><tr v-for="n in viewing.nominees" :key="n.id"><td>{{ n.name }}</td><td>{{ n.relation || '—' }}</td><td>{{ n.phone || '—' }}</td></tr></tbody>
                </table>
            </div>
        </template>
    </Modal>

    <Modal v-if="purchaseModal" :title="`Purchase Package — ${purchaseModal.name}`" @close="purchaseModal = null">
        <form class="form" @submit.prevent="submitPurchase">
            <label>Package</label>
            <select v-model="purchaseForm.package_id" required @change="purchaseForm.duration_label = ''; purchaseForm.amount = ''">
                <option value="" disabled>Select package</option>
                <option v-for="p in activePackages()" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>

            <template v-if="selectedPackage()">
                <label>Membership Type</label>
                <div class="chips">
                    <label class="check"><input v-model="purchaseForm.membership_type" type="radio" value="single" @change="fillAmount()" /> Single</label>
                    <label class="check"><input v-model="purchaseForm.membership_type" type="radio" value="joint" @change="fillAmount()" /> Joint</label>
                    <label class="check"><input v-model="purchaseForm.membership_type" type="radio" value="family" @change="fillAmount()" /> Family</label>
                </div>

                <label>Duration</label>
                <div class="chips">
                    <label v-for="row in priceRows()" :key="row.duration" class="check">
                        <input type="radio" name="duration" :checked="purchaseForm.duration_label === row.duration" @change="pickDuration(row)" /> {{ row.duration }}
                    </label>
                </div>

                <label>Amount (৳)</label>
                <input v-model="purchaseForm.amount" type="number" min="0" step="0.01" required />
                <small class="muted">Auto-filled from the package's price table — adjust if you're offering a different rate.</small>
            </template>

            <div class="modal-foot">
                <button type="button" class="btn" @click="purchaseModal = null">Cancel</button>
                <button class="btn primary" :disabled="purchaseBusy || !purchaseForm.duration_months">Record Purchase</button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Modal from '../components/Modal.vue';
import StatusSwitch from '../components/StatusSwitch.vue';
import { can, toast, errMsg } from '../store';

const packages = ref([]);
const modal = ref(false);
const busy = ref(false);
const themes = [
    { value: 'silver', label: 'Silver' },
    { value: 'gold', label: 'Gold' },
    { value: 'blue', label: 'Blue' },
];
const blankPrices = () => ['1 Month', '3 Months', '6 Months', '12 Months'].map((duration) => ({ duration, single: '', joint: '', family: '' }));
const blank = () => ({ id: null, name: '', tagline: '', description: '', theme: 'silver', status: true, features: [''], prices: blankPrices() });
const form = ref(blank());

async function load() {
    packages.value = (await axios.get('packages')).data.packages;
}
onMounted(load);

function edit(p) {
    form.value = p
        ? { id: p.id, name: p.name, tagline: p.tagline || '', description: p.description || '', theme: p.theme, status: !!p.status,
            features: [...(p.features || [])], prices: (p.prices || []).map((x) => ({ ...x })) }
        : blank();
    modal.value = true;
}

async function save() {
    busy.value = true;
    const f = form.value;
    const body = { ...f, features: f.features.filter((x) => x.trim()) };
    try {
        const { data } = f.id ? await axios.put(`packages/${f.id}`, body) : await axios.post('packages', body);
        toast(data.message);
        modal.value = false;
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function toggle(p) {
    try { await axios.post(`packages/${p.id}/toggle`); load(); }
    catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(p) {
    if (!confirm(`Delete "${p.name}"?`)) return;
    try { toast((await axios.delete(`packages/${p.id}`)).data.message); load(); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Packages</h1><p class="muted">Membership plans shown on the website</p></div>
        <button v-if="can('packages.create')" class="btn primary" @click="edit(null)">+ New Package</button>
    </div>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Package</th><th>Theme</th><th>Features</th><th>Price Rows</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="p in packages" :key="p.id">
                        <td><strong>{{ p.name }}</strong><br /><small class="muted">{{ p.tagline }}</small></td>
                        <td><span class="badge blue" style="text-transform: capitalize">{{ p.theme }}</span></td>
                        <td>{{ (p.features || []).length }}</td>
                        <td>{{ (p.prices || []).length }}</td>
                        <td><StatusSwitch compact :model-value="p.status" :disabled="!can('packages.edit')" @update:model-value="toggle(p)" /></td>
                        <td class="r">
                            <button v-if="can('packages.edit')" class="btn sm" @click="edit(p)">Edit</button>
                            <button v-if="can('packages.delete')" class="btn sm danger" @click="remove(p)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!packages.length"><td colspan="6" class="muted center">No packages yet.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Package' : 'New Package'" wide @close="modal = false">
        <form class="form" @submit.prevent="save">
            <div class="grid2">
                <div><label>Package Name</label><input v-model="form.name" placeholder="Silver Package" required /></div>
                <div>
                    <label>Theme (card colour)</label>
                    <select v-model="form.theme"><option v-for="t in themes" :key="t.value" :value="t.value">{{ t.label }}</option></select>
                </div>
                <div class="full"><label>Tagline</label><input v-model="form.tagline" placeholder="Affordable Healthcare Support For Everyday Needs" /></div>
                <div class="full"><label>Description</label><textarea v-model="form.description" rows="3"></textarea></div>
            </div>

            <label>Features</label>
            <div class="points">
                <div v-for="(f, i) in form.features" :key="i" class="point">
                    <span class="tick">✓</span>
                    <input v-model="form.features[i]" placeholder="e.g. 24/7 Doctor Consultation" />
                    <button type="button" class="icon-btn" @click="form.features.splice(i, 1)">✕</button>
                </div>
            </div>
            <button type="button" class="btn sm add-card" @click="form.features.push('')">+ Add Feature</button>

            <label>Pricing</label>
            <div class="table-wrap">
                <table class="price-table">
                    <thead><tr><th>Duration</th><th>Single</th><th>Joint</th><th>Family</th><th></th></tr></thead>
                    <tbody>
                        <tr v-for="(r, i) in form.prices" :key="i">
                            <td><input v-model="r.duration" required /></td>
                            <td><input v-model="r.single" placeholder="৳ 0" /></td>
                            <td><input v-model="r.joint" placeholder="৳ 0" /></td>
                            <td><input v-model="r.family" placeholder="৳ 0" /></td>
                            <td><button type="button" class="icon-btn" @click="form.prices.splice(i, 1)">✕</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn sm add-card" @click="form.prices.push({ duration: '', single: '', joint: '', family: '' })">+ Add Price Row</button>

            <StatusSwitch v-model="form.status" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">Save</button>
            </div>
        </form>
    </Modal>
</template>

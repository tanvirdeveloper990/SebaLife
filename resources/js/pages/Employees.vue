<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Modal from '../components/Modal.vue';
import StatusSwitch from '../components/StatusSwitch.vue';
import { can, toast, errMsg } from '../store';

const employees = ref({ data: [], current_page: 1, last_page: 1 });
const search = ref('');
const modal = ref(false);
const busy = ref(false);
const blank = { id: null, name: '', email: '', phone: '', password: '', is_active: true };
const form = ref({ ...blank });
let timer;

async function load(page = 1) {
    employees.value = (await axios.get('employees', { params: { page, search: search.value } })).data;
}
onMounted(() => load());
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };

function edit(e) {
    form.value = e ? { id: e.id, name: e.name, email: e.email, phone: e.phone || '', password: '', is_active: !!e.is_active } : { ...blank };
    modal.value = true;
}

async function save() {
    busy.value = true;
    try {
        const f = form.value;
        const { data } = f.id ? await axios.put(`employees/${f.id}`, f) : await axios.post('employees', f);
        toast(data.message);
        modal.value = false;
        load(employees.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function remove(e) {
    if (!confirm(`Delete ${e.name}? Their customers will stay but lose the reference.`)) return;
    try { toast((await axios.delete(`employees/${e.id}`)).data.message); load(employees.value.current_page); }
    catch (err) { toast(errMsg(err), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Employees</h1><p class="muted">Staff who register and manage customers</p></div>
        <button v-if="can('employees.create')" class="btn primary" @click="edit(null)">+ New Employee</button>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search name, email, phone or ID…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead><tr><th>Reference ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Customers</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="e in employees.data" :key="e.id">
                        <td><span class="badge blue">{{ e.employee_code }}</span></td>
                        <td><strong>{{ e.name }}</strong></td>
                        <td>{{ e.email }}</td>
                        <td>{{ e.phone || '—' }}</td>
                        <td>{{ e.customers_count }}</td>
                        <td><span class="badge" :class="e.is_active ? 'green' : 'red'">{{ e.is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="r">
                            <button v-if="can('employees.edit')" class="btn sm" @click="edit(e)">Edit</button>
                            <button v-if="can('employees.delete')" class="btn sm danger" @click="remove(e)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!employees.data.length"><td colspan="7" class="muted center">No employees found.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="employees.last_page > 1" class="pager">
            <button class="btn sm" :disabled="employees.current_page === 1" @click="load(employees.current_page - 1)">‹ Prev</button>
            <span>Page {{ employees.current_page }} / {{ employees.last_page }}</span>
            <button class="btn sm" :disabled="employees.current_page === employees.last_page" @click="load(employees.current_page + 1)">Next ›</button>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Employee' : 'New Employee'" @close="modal = false">
        <form class="form" @submit.prevent="save">
            <label>Name</label><input v-model="form.name" required />
            <label>Email</label><input v-model="form.email" type="email" required />
            <label>Phone</label><input v-model="form.phone" />
            <label>Password <small v-if="form.id" class="muted">(leave blank to keep)</small></label>
            <input v-model="form.password" type="password" :required="!form.id" minlength="8" />
            <StatusSwitch v-model="form.is_active" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">Save</button>
            </div>
        </form>
    </Modal>
</template>

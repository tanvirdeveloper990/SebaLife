<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import Modal from '../components/Modal.vue';
import { store, can, toast, errMsg } from '../store';

const users = ref({ data: [], current_page: 1, last_page: 1 });
const roles = ref([]);
const search = ref('');
const modal = ref(false);
const blank = { id: null, name: '', email: '', phone: '', password: '', is_active: true, roles: [] };
const form = ref({ ...blank });
let timer;

async function load(page = 1) {
    users.value = (await axios.get('users', { params: { page, search: search.value } })).data;
}
onMounted(async () => {
    load();
    if (can('roles.view') || can('users.create') || can('users.edit')) {
        roles.value = (await axios.get('roles')).data.roles.map((r) => r.name);
    }
});
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };

function edit(u) {
    form.value = u
        ? { id: u.id, name: u.name, email: u.email, phone: u.phone || '', password: '', is_active: !!u.is_active, roles: u.roles.map((r) => r.name) }
        : { ...blank, roles: [] };
    modal.value = true;
}

async function save() {
    try {
        const f = form.value;
        const { data } = f.id ? await axios.put(`users/${f.id}`, f) : await axios.post('users', f);
        toast(data.message);
        modal.value = false;
        load(users.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(u) {
    if (!confirm(`Delete ${u.name}?`)) return;
    try { toast((await axios.delete(`users/${u.id}`)).data.message); load(users.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Users</h1><p class="muted">Manage admin users and their roles</p></div>
        <button v-if="can('users.create')" class="btn primary" @click="edit(null)">+ New User</button>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search name or email…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Roles</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="u in users.data" :key="u.id">
                        <td><strong>{{ u.name }}</strong></td><td>{{ u.email }}</td><td>{{ u.phone || '—' }}</td>
                        <td><span v-for="r in u.roles" :key="r.id" class="badge blue">{{ r.name }}</span></td>
                        <td><span class="badge" :class="u.is_active ? 'green' : 'red'">{{ u.is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="r">
                            <button v-if="can('users.edit')" class="btn sm" @click="edit(u)">Edit</button>
                            <button v-if="can('users.delete') && u.id !== store.user.id" class="btn sm danger" @click="remove(u)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!users.data.length"><td colspan="6" class="muted center">No users found.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="users.last_page > 1" class="pager">
            <button class="btn sm" :disabled="users.current_page === 1" @click="load(users.current_page - 1)">‹ Prev</button>
            <span>Page {{ users.current_page }} / {{ users.last_page }}</span>
            <button class="btn sm" :disabled="users.current_page === users.last_page" @click="load(users.current_page + 1)">Next ›</button>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit User' : 'New User'" @close="modal = false">
        <form class="form" @submit.prevent="save">
            <label>Name</label><input v-model="form.name" required />
            <label>Email</label><input v-model="form.email" type="email" required />
            <label>Phone</label><input v-model="form.phone" />
            <label>Password <small v-if="form.id" class="muted">(leave blank to keep)</small></label>
            <input v-model="form.password" type="password" :required="!form.id" minlength="8" />
            <label>Roles</label>
            <div class="chips">
                <label v-for="r in roles" :key="r" class="check"><input v-model="form.roles" type="checkbox" :value="r" /> {{ r }}</label>
            </div>
            <StatusSwitch v-model="form.is_active" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary">Save</button>
            </div>
        </form>
    </Modal>
</template>
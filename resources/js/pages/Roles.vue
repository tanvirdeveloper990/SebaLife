<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const roles = ref([]);
const permissions = ref([]);
const modal = ref(false);
const form = ref({ id: null, name: '', permissions: [] });

const groups = computed(() => {
    const g = {};
    permissions.value.forEach((p) => { const [m, a] = p.split('.'); (g[m] ||= []).push({ full: p, action: a }); });
    return g;
});

async function load() {
    const { data } = await axios.get('roles');
    roles.value = data.roles;
    permissions.value = data.permissions;
}
onMounted(load);

function edit(r) {
    form.value = r ? { id: r.id, name: r.name, permissions: [...r.permissions] } : { id: null, name: '', permissions: [] };
    modal.value = true;
}

function toggleGroup(items, on) {
    const names = items.map((i) => i.full);
    form.value.permissions = on
        ? [...new Set([...form.value.permissions, ...names])]
        : form.value.permissions.filter((p) => !names.includes(p));
}
const groupOn = (items) => items.every((i) => form.value.permissions.includes(i.full));

async function save() {
    try {
        const f = form.value;
        const { data } = f.id ? await axios.put(`roles/${f.id}`, f) : await axios.post('roles', f);
        toast(data.message);
        modal.value = false;
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(r) {
    if (!confirm(`Delete role "${r.name}"?`)) return;
    try { toast((await axios.delete(`roles/${r.id}`)).data.message); load(); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Roles & Permissions</h1><p class="muted">Control what each role can do</p></div>
        <button v-if="can('roles.create')" class="btn primary" @click="edit(null)">+ New Role</button>
    </div>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Role</th><th>Users</th><th>Permissions</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="r in roles" :key="r.id">
                        <td><strong>{{ r.name }}</strong></td>
                        <td>{{ r.users_count }}</td>
                        <td><span class="badge blue">{{ r.name === 'Super Admin' ? 'All' : r.permissions.length }} permissions</span></td>
                        <td class="r">
                            <template v-if="r.name !== 'Super Admin'">
                                <button v-if="can('roles.edit')" class="btn sm" @click="edit(r)">Edit</button>
                                <button v-if="can('roles.delete')" class="btn sm danger" @click="remove(r)">Delete</button>
                            </template>
                            <span v-else class="muted">Protected</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Role' : 'New Role'" wide @close="modal = false">
        <form class="form" @submit.prevent="save">
            <label>Role Name</label><input v-model="form.name" required />
            <label>Permissions</label>
            <div class="perm-grid">
                <div v-for="(items, mod) in groups" :key="mod" class="perm-card">
                    <label class="check head">
                        <input type="checkbox" :checked="groupOn(items)" @change="toggleGroup(items, $event.target.checked)" />
                        {{ mod }}
                    </label>
                    <label v-for="i in items" :key="i.full" class="check">
                        <input v-model="form.permissions" type="checkbox" :value="i.full" /> {{ i.action }}
                    </label>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary">Save Role</button>
            </div>
        </form>
    </Modal>
</template>
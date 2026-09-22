<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const list = ref([]);
const modal = ref(false);
const busy = ref(false);
const form = ref({});
const file = ref(null);
const preview = ref(null);
const colors = ['#1565c0', '#e53935', '#3a9d23', '#6f42c1', '#f28c1e', '#12a198'];

async function load() {
    list.value = (await axios.get('missions')).data.items;
}
onMounted(load);

const blankItem = (i = 0) => ({ id: null, title: '', text: '', color: colors[i % colors.length], icon: null, preview: null });

function edit(m) {
    form.value = m
        ? {
            id: m.id, title: m.title, description: m.description || '', focus_title: m.focus_title || '', status: !!m.status,
            items: m.items.map((i) => ({ id: i.id, title: i.title, text: i.text || '', color: i.color, icon: null, preview: i.icon_url })),
        }
        : { id: null, title: '', description: '', focus_title: '', status: true, items: [blankItem(0)] };
    preview.value = m?.image_url || null;
    file.value = null;
    modal.value = true;
}

function pickMain(e) {
    file.value = e.target.files[0] || null;
    if (file.value) preview.value = URL.createObjectURL(file.value);
}

function pickIcon(item, e) {
    const f = e.target.files[0];
    if (!f) return;
    item.icon = f;
    item.preview = URL.createObjectURL(f);
}

const addItem = () => form.value.items.push(blankItem(form.value.items.length));
const removeItem = (i) => form.value.items.splice(i, 1);

function payload(f, image) {
    const fd = new FormData();
    fd.append('title', f.title);
    fd.append('description', f.description ?? '');
    fd.append('focus_title', f.focus_title ?? '');
    fd.append('status', f.status ? 1 : 0);
    if (image) fd.append('image', image);
    f.items.forEach((it, i) => {
        if (it.id) fd.append(`items[${i}][id]`, it.id);
        fd.append(`items[${i}][title]`, it.title);
        fd.append(`items[${i}][text]`, it.text ?? '');
        fd.append(`items[${i}][color]`, it.color);
        if (it.icon) fd.append(`items[${i}][icon]`, it.icon);
    });
    return fd;
}

async function save() {
    busy.value = true;
    try {
        const f = form.value;
        const { data } = await axios.post(f.id ? `missions/${f.id}` : 'missions', payload(f, file.value));
        toast(data.message);
        modal.value = false;
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function toggle(m) {
    try {
        await axios.post(`missions/${m.id}`, payload({
            ...m, status: !m.status,
            items: m.items.map((i) => ({ id: i.id, title: i.title, text: i.text, color: i.color })),
        }));
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(m) {
    if (!confirm(`Delete "${m.title}"?`)) return;
    try { toast((await axios.delete(`missions/${m.id}`)).data.message); load(); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Mission & Vision</h1><p class="muted">Mission / Vision sections with focus cards</p></div>
        <button v-if="can('missions.create')" class="btn primary" @click="edit(null)">+ New</button>
    </div>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Image</th><th>Title</th><th>Focus Title</th><th>Cards</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="m in list" :key="m.id">
                        <td><img v-if="m.image_url" :src="m.image_url" class="thumb" alt="" /><span v-else class="muted">—</span></td>
                        <td><strong>{{ m.title }}</strong></td>
                        <td>{{ m.focus_title || '—' }}</td>
                        <td>
                            <span class="dots"><i v-for="i in m.items" :key="i.id" :style="{ background: i.color }"></i></span>
                            {{ m.items.length }}
                        </td>
                        <td>
                            <StatusSwitch compact :model-value="m.status" :disabled="!can('missions.edit')" @update:model-value="toggle(m)" />
                        </td>
                        <td class="r">
                            <button v-if="can('missions.edit')" class="btn sm" @click="edit(m)">Edit</button>
                            <button v-if="can('missions.delete')" class="btn sm danger" @click="remove(m)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!list.length"><td colspan="6" class="muted center">Nothing added yet.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Mission & Vision' : 'New Mission & Vision'" wide @close="modal = false">
        <form class="form" @submit.prevent="save">
            <div class="grid2">
                <div><label>Title</label><input v-model="form.title" placeholder="Our Mission" required /></div>
                <div><label>Focus Heading</label><input v-model="form.focus_title" placeholder="Our Mission Focuses On" /></div>
                <div class="full"><label>Description</label><textarea v-model="form.description" rows="3"></textarea></div>
            </div>
            <label>Image</label>
            <div class="avatar-row">
                <div class="logo-prev mv-prev"><img v-if="preview" :src="preview" alt="" /><span v-else class="muted">No image</span></div>
                <input type="file" accept="image/*" @change="pickMain" />
            </div>

            <label>Focus Cards</label>
            <div class="mv-items">
                <div v-for="(it, i) in form.items" :key="i" class="mv-item">
                    <div class="mv-icon" :style="{ background: it.color }">
                        <img v-if="it.preview" :src="it.preview" alt="" /><span v-else>+</span>
                    </div>
                    <div class="mv-fields">
                        <input v-model="it.title" placeholder="Card title" required />
                        <textarea v-model="it.text" rows="2" placeholder="Card text"></textarea>
                        <div class="mv-tools">
                            <input type="file" accept="image/*" @change="pickIcon(it, $event)" />
                            <input v-model="it.color" type="color" class="color" title="Icon circle color" />
                        </div>
                    </div>
                    <button type="button" class="icon-btn" title="Remove" @click="removeItem(i)">✕</button>
                </div>
                <button type="button" class="btn sm add-card" @click="addItem">+ Add Card</button>
            </div>

            <StatusSwitch v-model="form.status" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">{{ busy ? 'Saving…' : 'Save' }}</button>
            </div>
        </form>
    </Modal>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const banners = ref([]);
const modal = ref(false);
const form = ref({ id: null, status: true });
const file = ref(null);
const preview = ref(null);
const busy = ref(false);

async function load() {
    banners.value = (await axios.get('banners')).data.banners;
}
onMounted(load);

function edit(b) {
    form.value = b ? { id: b.id, status: !!b.status } : { id: null, status: true };
    preview.value = b ? b.banner_image_url : null;
    file.value = null;
    modal.value = true;
}

function pick(e) {
    file.value = e.target.files[0] || null;
    if (file.value) preview.value = URL.createObjectURL(file.value);
}

async function save() {
    busy.value = true;
    const fd = new FormData();
    fd.append('status', form.value.status ? 1 : 0);
    if (file.value) fd.append('banner_image', file.value);
    try {
        const url = form.value.id ? `banners/${form.value.id}` : 'banners';
        const { data } = await axios.post(url, fd);
        toast(data.message);
        modal.value = false;
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function toggle(b) {
    const fd = new FormData();
    fd.append('status', b.status ? 0 : 1);
    try { await axios.post(`banners/${b.id}`, fd); load(); }
    catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(b) {
    if (!confirm('Delete this banner?')) return;
    try { toast((await axios.delete(`banners/${b.id}`)).data.message); load(); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Banners</h1><p class="muted">Manage website banner images</p></div>
        <button v-if="can('banners.create')" class="btn primary" @click="edit(null)">+ New Banner</button>
    </div>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>#</th><th>Banner Image</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="(b, i) in banners" :key="b.id">
                        <td>{{ i + 1 }}</td>
                        <td><img :src="b.banner_image_url" class="thumb" alt="" /></td>
                        <td>
                            <StatusSwitch compact :model-value="b.status" :disabled="!can('banners.edit')" @update:model-value="toggle(b)" />
                        </td>
                        <td class="r">
                            <button v-if="can('banners.edit')" class="btn sm" @click="edit(b)">Edit</button>
                            <button v-if="can('banners.delete')" class="btn sm danger" @click="remove(b)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!banners.length"><td colspan="4" class="muted center">No banners yet.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Banner' : 'New Banner'" @close="modal = false">
        <form class="form" @submit.prevent="save">
            <label>Banner Image</label>
            <div class="logo-prev wide-prev"><img v-if="preview" :src="preview" alt="" /><span v-else class="muted">No image</span></div>
            <input type="file" accept="image/*" :required="!form.id" @change="pick" />
            <StatusSwitch v-model="form.status" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">Save</button>
            </div>
        </form>
    </Modal>
</template>

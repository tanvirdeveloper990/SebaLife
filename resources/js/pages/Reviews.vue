<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const reviews = ref({ data: [], current_page: 1, last_page: 1 });
const search = ref('');
const modal = ref(false);
const form = ref({ id: null, name: '', rating: 5, text: '', status: true });
const file = ref(null);
const preview = ref(null);
const busy = ref(false);
let timer;

async function load(page = 1) {
    reviews.value = (await axios.get('reviews', { params: { page, search: search.value } })).data;
}
onMounted(() => load());
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };

function edit(r) {
    form.value = r ? { id: r.id, name: r.name, rating: r.rating, text: r.text, status: !!r.status } : { id: null, name: '', rating: 5, text: '', status: true };
    preview.value = r?.image_url || null;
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
    Object.entries(form.value).forEach(([k, v]) => k !== 'id' && fd.append(k, k === 'status' ? (v ? 1 : 0) : v));
    if (file.value) fd.append('image', file.value);
    try {
        const { data } = await axios.post(form.value.id ? `reviews/${form.value.id}` : 'reviews', fd);
        toast(data.message);
        modal.value = false;
        load(reviews.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function toggle(r) {
    const fd = new FormData();
    fd.append('name', r.name);
    fd.append('rating', r.rating);
    fd.append('text', r.text);
    fd.append('status', r.status ? 0 : 1);
    try { await axios.post(`reviews/${r.id}`, fd); load(reviews.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(r) {
    if (!confirm(`Delete review by ${r.name}?`)) return;
    try { toast((await axios.delete(`reviews/${r.id}`)).data.message); load(reviews.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Reviews</h1><p class="muted">Customer reviews & ratings</p></div>
        <button v-if="can('reviews.create')" class="btn primary" @click="edit(null)">+ New Review</button>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search name…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Rating</th><th>Review</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="r in reviews.data" :key="r.id">
                        <td>
                            <div class="person">
                                <span class="avatar"><img v-if="r.image_url" :src="r.image_url" alt="" /><template v-else>{{ r.name[0] }}</template></span>
                                <strong>{{ r.name }}</strong>
                            </div>
                        </td>
                        <td><span class="stars">{{ '★'.repeat(r.rating) }}<i>{{ '★'.repeat(5 - r.rating) }}</i></span></td>
                        <td class="clip">{{ r.text }}</td>
                        <td>
                            <StatusSwitch compact :model-value="r.status" :disabled="!can('reviews.edit')" @update:model-value="toggle(r)" />
                        </td>
                        <td class="r">
                            <button v-if="can('reviews.edit')" class="btn sm" @click="edit(r)">Edit</button>
                            <button v-if="can('reviews.delete')" class="btn sm danger" @click="remove(r)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!reviews.data.length"><td colspan="5" class="muted center">No reviews found.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="reviews.last_page > 1" class="pager">
            <button class="btn sm" :disabled="reviews.current_page === 1" @click="load(reviews.current_page - 1)">‹ Prev</button>
            <span>Page {{ reviews.current_page }} / {{ reviews.last_page }}</span>
            <button class="btn sm" :disabled="reviews.current_page === reviews.last_page" @click="load(reviews.current_page + 1)">Next ›</button>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Review' : 'New Review'" @close="modal = false">
        <form class="form" @submit.prevent="save">
            <label>Name</label><input v-model="form.name" required />
            <label>Image</label>
            <div class="avatar-row">
                <span class="avatar lg"><img v-if="preview" :src="preview" alt="" /><template v-else>{{ form.name[0] || '?' }}</template></span>
                <input type="file" accept="image/*" @change="pick" />
            </div>
            <label>Rating</label>
            <div class="rate">
                <button v-for="n in 5" :key="n" type="button" :class="{ on: n <= form.rating }" @click="form.rating = n">★</button>
            </div>
            <label>Review Text</label><textarea v-model="form.text" rows="4" required></textarea>
            <StatusSwitch v-model="form.status" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">Save</button>
            </div>
        </form>
    </Modal>
</template>

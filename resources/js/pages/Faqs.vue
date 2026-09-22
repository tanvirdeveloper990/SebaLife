<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const faqs = ref({ data: [], current_page: 1, last_page: 1 });
const search = ref('');
const modal = ref(false);
const form = ref({ id: null, question: '', answer: '', status: true });
const busy = ref(false);
let timer;

async function load(page = 1) {
    faqs.value = (await axios.get('faqs', { params: { page, search: search.value } })).data;
}
onMounted(() => load());
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };

function edit(f) {
    form.value = f ? { id: f.id, question: f.question, answer: f.answer, status: !!f.status } : { id: null, question: '', answer: '', status: true };
    modal.value = true;
}

async function save() {
    busy.value = true;
    try {
        const f = form.value;
        const { data } = f.id ? await axios.put(`faqs/${f.id}`, f) : await axios.post('faqs', f);
        toast(data.message);
        modal.value = false;
        load(faqs.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function toggle(f) {
    try { await axios.put(`faqs/${f.id}`, { ...f, status: !f.status }); load(faqs.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(f) {
    if (!confirm('Delete this FAQ?')) return;
    try { toast((await axios.delete(`faqs/${f.id}`)).data.message); load(faqs.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>FAQs</h1><p class="muted">Frequently asked questions</p></div>
        <button v-if="can('faqs.create')" class="btn primary" @click="edit(null)">+ New FAQ</button>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search question…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead><tr><th>#</th><th>Question</th><th>Answer</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="(f, i) in faqs.data" :key="f.id">
                        <td>{{ (faqs.current_page - 1) * 10 + i + 1 }}</td>
                        <td><strong>{{ f.question }}</strong></td>
                        <td class="clip">{{ f.answer }}</td>
                        <td>
                            <StatusSwitch compact :model-value="f.status" :disabled="!can('faqs.edit')" @update:model-value="toggle(f)" />
                        </td>
                        <td class="r">
                            <button v-if="can('faqs.edit')" class="btn sm" @click="edit(f)">Edit</button>
                            <button v-if="can('faqs.delete')" class="btn sm danger" @click="remove(f)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!faqs.data.length"><td colspan="5" class="muted center">No FAQs found.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="faqs.last_page > 1" class="pager">
            <button class="btn sm" :disabled="faqs.current_page === 1" @click="load(faqs.current_page - 1)">‹ Prev</button>
            <span>Page {{ faqs.current_page }} / {{ faqs.last_page }}</span>
            <button class="btn sm" :disabled="faqs.current_page === faqs.last_page" @click="load(faqs.current_page + 1)">Next ›</button>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit FAQ' : 'New FAQ'" @close="modal = false">
        <form class="form" @submit.prevent="save">
            <label>Question</label><input v-model="form.question" required />
            <label>Answer</label><textarea v-model="form.answer" rows="5" required></textarea>
            <StatusSwitch v-model="form.status" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="busy">Save</button>
            </div>
        </form>
    </Modal>
</template>

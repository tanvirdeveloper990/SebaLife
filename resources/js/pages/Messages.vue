<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const messages = ref({ data: [], current_page: 1, last_page: 1, unread: 0 });
const search = ref('');
const onlyUnread = ref(false);
const viewing = ref(null);
let timer;

async function load(page = 1) {
    messages.value = (await axios.get('messages', { params: { page, search: search.value, status: onlyUnread.value ? 'unread' : undefined } })).data;
}
onMounted(() => load());
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };

async function open(m) {
    viewing.value = m;
    if (!m.is_read) {
        try { await axios.post(`messages/${m.id}/read`); m.is_read = true; messages.value.unread = Math.max(0, messages.value.unread - 1); }
        catch (e) { /* keep it unread */ }
    }
}

async function remove(m) {
    if (!confirm(`Delete the message from ${m.name}?`)) return;
    try {
        toast((await axios.delete(`messages/${m.id}`)).data.message);
        viewing.value = null;
        load(messages.value.current_page);
    } catch (e) { toast(errMsg(e), 'error'); }
}

const fmt = (d) => new Date(d).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
</script>

<template>
    <div class="page-head row">
        <div><h1>Messages</h1><p class="muted">Sent from the website contact form · {{ messages.unread }} unread</p></div>
        <label class="check"><input v-model="onlyUnread" type="checkbox" @change="load(1)" /> Unread only</label>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search name, phone, email or subject…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead><tr><th></th><th>Name</th><th>Phone</th><th>Subject</th><th>Received</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="m in messages.data" :key="m.id" :class="{ unread: !m.is_read }">
                        <td><span class="badge" :class="m.is_read ? 'blue' : 'green'">{{ m.is_read ? 'Read' : 'New' }}</span></td>
                        <td><strong>{{ m.name }}</strong><br /><small class="muted">{{ m.email }}</small></td>
                        <td>{{ m.phone }}</td>
                        <td>{{ m.subject }}</td>
                        <td>{{ fmt(m.created_at) }}</td>
                        <td class="r">
                            <button class="btn sm" @click="open(m)">View</button>
                            <button v-if="can('messages.delete')" class="btn sm danger" @click="remove(m)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!messages.data.length"><td colspan="6" class="muted center">No messages.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="messages.last_page > 1" class="pager">
            <button class="btn sm" :disabled="messages.current_page === 1" @click="load(messages.current_page - 1)">‹ Prev</button>
            <span>Page {{ messages.current_page }} / {{ messages.last_page }}</span>
            <button class="btn sm" :disabled="messages.current_page === messages.last_page" @click="load(messages.current_page + 1)">Next ›</button>
        </div>
    </div>

    <Modal v-if="viewing" :title="viewing.subject" wide @close="viewing = null">
        <dl class="facts">
            <div><dt>Name</dt><dd>{{ viewing.name }}</dd></div>
            <div><dt>Phone</dt><dd><a :href="`tel:${viewing.phone}`">{{ viewing.phone }}</a></dd></div>
            <div><dt>Email</dt><dd><a :href="`mailto:${viewing.email}`">{{ viewing.email }}</a></dd></div>
            <div><dt>Received</dt><dd>{{ fmt(viewing.created_at) }}</dd></div>
        </dl>
        <p class="msg-body">{{ viewing.message }}</p>
        <div class="modal-foot">
            <a class="btn" :href="`mailto:${viewing.email}?subject=Re: ${encodeURIComponent(viewing.subject)}`">Reply by Email</a>
            <button v-if="can('messages.delete')" class="btn danger" @click="remove(viewing)">Delete</button>
        </div>
    </Modal>
</template>

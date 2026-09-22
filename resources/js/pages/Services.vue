<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import { can, toast, errMsg } from '../store';

const services = ref({ data: [], current_page: 1, last_page: 1 });
const search = ref('');
let timer;

async function load(page = 1) {
    services.value = (await axios.get('services', { params: { page, search: search.value } })).data;
}
onMounted(() => load());
const onSearch = () => { clearTimeout(timer); timer = setTimeout(() => load(1), 300); };

async function toggle(s) {
    try { await axios.post(`services/${s.id}/toggle`); load(services.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}

async function remove(s) {
    if (!confirm(`Delete "${s.title}"?`)) return;
    try { toast((await axios.delete(`services/${s.id}`)).data.message); load(services.value.current_page); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head row">
        <div><h1>Services</h1><p class="muted">Service cards and their detail pages</p></div>
        <router-link v-if="can('services.create')" to="/admin/services/create" class="btn primary">+ New Service</router-link>
    </div>
    <div class="panel">
        <input v-model="search" class="search" placeholder="Search service…" @input="onSearch" />
        <div class="table-wrap">
            <table>
                <thead><tr><th>Card</th><th>Title</th><th>Key Features</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="s in services.data" :key="s.id">
                        <td><img v-if="s.card_image_url" :src="s.card_image_url" class="thumb" alt="" /><span v-else class="muted">—</span></td>
                        <td><strong>{{ s.title }}</strong><br /><small class="muted">/{{ s.slug }}</small></td>
                        <td>{{ s.features_count }}</td>
                        <td>
                            <StatusSwitch compact :model-value="s.status" :disabled="!can('services.edit')" @update:model-value="toggle(s)" />
                        </td>
                        <td class="r">
                            <router-link v-if="can('services.edit')" :to="`/admin/services/${s.id}/edit`" class="btn sm">Edit</router-link>
                            <button v-if="can('services.delete')" class="btn sm danger" @click="remove(s)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!services.data.length"><td colspan="5" class="muted center">No services found.</td></tr>
                </tbody>
            </table>
        </div>
        <div v-if="services.last_page > 1" class="pager">
            <button class="btn sm" :disabled="services.current_page === 1" @click="load(services.current_page - 1)">‹ Prev</button>
            <span>Page {{ services.current_page }} / {{ services.last_page }}</span>
            <button class="btn sm" :disabled="services.current_page === services.last_page" @click="load(services.current_page + 1)">Next ›</button>
        </div>
    </div>
</template>

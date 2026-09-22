<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import Modal from '../components/Modal.vue';
import { can, toast, errMsg } from '../store';

const editable = can('settings.update');
const content = ref({
    membership_hero_badge: '', membership_hero_title_prefix: '', membership_hero_title_highlight: '', membership_hero_title_suffix: '',
    membership_hero_description: '', membership_hero_sticker_line1: '', membership_hero_sticker_line2: '',
    membership_benefit1_label: '', membership_benefit2_label: '', membership_benefit3_label: '', membership_benefit4_label: '',
    payment_badge: '', payment_title: '', payment_subtitle: '',
    membership_cta_title: '', membership_cta_subtitle: '', membership_cta_button_text: '', membership_cta_button_link: '',
});
const heroFile = ref(null);
const heroPreview = ref(null);
const contentBusy = ref(false);

const methods_ = ref([]);
const modal = ref(false);
const form = ref({ id: null, name: '', color: '#0B62D6', status: true });
const file = ref(null);
const preview = ref(null);
const methodBusy = ref(false);

async function loadContent() {
    const s = (await axios.get('settings')).data.setting;
    Object.keys(content.value).forEach((k) => (content.value[k] = s[k] ?? ''));
    heroPreview.value = s.membership_hero_image_url;
}

function pickHero(e) {
    heroFile.value = e.target.files[0] || null;
    if (heroFile.value) heroPreview.value = URL.createObjectURL(heroFile.value);
}

async function loadMethods() {
    methods_.value = (await axios.get('payment-methods')).data.paymentMethods;
}

onMounted(() => { loadContent(); loadMethods(); });

async function saveContent() {
    contentBusy.value = true;
    const fd = new FormData();
    Object.entries(content.value).forEach(([k, v]) => fd.append(k, v ?? ''));
    if (heroFile.value) fd.append('membership_hero_image', heroFile.value);
    try {
        const { data } = await axios.post('membership-content', fd);
        toast(data.message);
        heroFile.value = null;
    } catch (e) { toast(errMsg(e), 'error'); }
    contentBusy.value = false;
}

function editMethod(m) {
    form.value = m ? { id: m.id, name: m.name, color: m.color, status: !!m.status } : { id: null, name: '', color: '#0B62D6', status: true };
    preview.value = m ? m.logo_url : null;
    file.value = null;
    modal.value = true;
}

function pick(e) {
    file.value = e.target.files[0] || null;
    if (file.value) preview.value = URL.createObjectURL(file.value);
}

async function saveMethod() {
    methodBusy.value = true;
    const fd = new FormData();
    fd.append('name', form.value.name);
    fd.append('color', form.value.color);
    fd.append('status', form.value.status ? 1 : 0);
    if (file.value) fd.append('logo', file.value);
    try {
        const url = form.value.id ? `payment-methods/${form.value.id}` : 'payment-methods';
        const { data } = await axios.post(url, fd);
        toast(data.message);
        modal.value = false;
        loadMethods();
    } catch (e) { toast(errMsg(e), 'error'); }
    methodBusy.value = false;
}

async function toggleMethod(m) {
    const fd = new FormData();
    fd.append('name', m.name);
    fd.append('color', m.color);
    fd.append('status', m.status ? 0 : 1);
    try { await axios.post(`payment-methods/${m.id}`, fd); loadMethods(); }
    catch (e) { toast(errMsg(e), 'error'); }
}

async function removeMethod(m) {
    if (!confirm(`Delete "${m.name}"?`)) return;
    try { toast((await axios.delete(`payment-methods/${m.id}`)).data.message); loadMethods(); }
    catch (e) { toast(errMsg(e), 'error'); }
}
</script>

<template>
    <div class="page-head"><h1>Membership</h1><p class="muted">Content shown on the public Membership page</p></div>

    <form class="panel form" @submit.prevent="saveContent">
        <fieldset :disabled="!editable">
            <h3 class="sub-head" style="margin-top:0">Top Banner — Hero</h3>
            <p class="muted">The badge, heading, description and family photo at the very top of the page.</p>
            <div class="grid2">
                <div><label>Badge Text</label><input v-model="content.membership_hero_badge" placeholder="Membership Plans" /></div>
                <div></div>
                <div><label>Title — Prefix</label><input v-model="content.membership_hero_title_prefix" placeholder="Choose Your" /></div>
                <div><label>Title — Highlight <small class="muted">(shown in green)</small></label><input v-model="content.membership_hero_title_highlight" placeholder="Seba Life" /></div>
                <div><label>Title — Suffix <small class="muted">(starts on its own line)</small></label><input v-model="content.membership_hero_title_suffix" placeholder="Membership Plan" /></div>
                <div></div>
                <div class="full"><label>Description</label><textarea v-model="content.membership_hero_description" rows="3" placeholder="Select a membership package that fits your healthcare needs..."></textarea></div>
            </div>

            <div class="grid2">
                <div>
                    <label>Family Photo</label>
                    <div class="logo-prev wide-prev"><img v-if="heroPreview" :src="heroPreview" alt="" /><span v-else class="muted">No image</span></div>
                    <input type="file" accept="image/*" @change="pickHero" />
                </div>
                <div>
                    <label>Photo Sticker — Line 1</label>
                    <input v-model="content.membership_hero_sticker_line1" placeholder="Healthy Families" />
                    <label style="margin-top:10px">Photo Sticker — Line 2</label>
                    <input v-model="content.membership_hero_sticker_line2" placeholder="Happier Tomorrows" />
                </div>
            </div>

            <h3 class="sub-head">Top Banner — 4 Benefit Icons</h3>
            <p class="muted">Only the labels are editable; the icons and colours stay fixed.</p>
            <div class="grid2">
                <div><label>Icon 1 Label</label><input v-model="content.membership_benefit1_label" placeholder="Doctor Consultation" /></div>
                <div><label>Icon 2 Label</label><input v-model="content.membership_benefit2_label" placeholder="Blood Assistance" /></div>
                <div><label>Icon 3 Label</label><input v-model="content.membership_benefit3_label" placeholder="Hospital Cashback" /></div>
                <div><label>Icon 4 Label</label><input v-model="content.membership_benefit4_label" placeholder="Health Point" /></div>
            </div>

            <h3 class="sub-head">Top Section — Easy Payment Options</h3>
            <p class="muted">The card shown right above the closing banner, introducing the payment methods below.</p>
            <div class="grid2">
                <div><label>Badge Text</label><input v-model="content.payment_badge" placeholder="Secure Payment" /></div>
                <div><label>Title <small class="muted">(last 2 words shown in green, on their own line)</small></label><input v-model="content.payment_title" placeholder="Easy Payment Options Pay Conveniently" /></div>
                <div class="full"><label>Subtitle</label><textarea v-model="content.payment_subtitle" rows="2" placeholder="You can complete your Seba Life membership payment through popular and secure payment methods."></textarea></div>
            </div>

            <h3 class="sub-head">Bottom Section — Closing Banner</h3>
            <p class="muted">The "Protect Your Health With Seba Life" banner at the very bottom of the page.</p>
            <div class="grid2">
                <div><label>Title <small class="muted">(last 2 words shown in green)</small></label><input v-model="content.membership_cta_title" placeholder="Protect Your Health With Seba Life" /></div>
                <div><label>Button Text</label><input v-model="content.membership_cta_button_text" placeholder="Become a Member" /></div>
                <div class="full"><label>Subtitle</label><textarea v-model="content.membership_cta_subtitle" rows="2" placeholder="Choose your preferred membership plan today..."></textarea></div>
                <div><label>Button Link</label><input v-model="content.membership_cta_button_link" placeholder="/register" /></div>
            </div>
        </fieldset>
        <button v-if="editable" class="btn primary" :disabled="contentBusy">{{ contentBusy ? 'Saving…' : 'Save Page Content' }}</button>
    </form>

    <div class="page-head" style="margin-top:28px">
        <h1 style="font-size:20px">Payment Methods</h1>
        <p class="muted">The logos listed under the Payment Options section — add, edit or remove as needed.</p>
    </div>
    <div class="panel">
        <div class="page-head row" style="margin-bottom:14px">
            <div></div>
            <button v-if="can('payment-methods.create')" class="btn primary" @click="editMethod(null)">+ New Payment Method</button>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>#</th><th>Logo</th><th>Name</th><th>Colour</th><th>Status</th><th class="r">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="(m, i) in methods_" :key="m.id">
                        <td>{{ i + 1 }}</td>
                        <td>
                            <img v-if="m.logo_url" :src="m.logo_url" class="thumb" style="width:60px;height:44px;object-fit:contain;background:#fff" alt="" />
                            <span v-else class="badge" :style="{ background: m.color, color: '#fff' }">{{ m.name }}</span>
                        </td>
                        <td>{{ m.name }}</td>
                        <td><span :style="{ background: m.color, width: '20px', height: '20px', borderRadius: '6px', display: 'inline-block' }"></span></td>
                        <td>
                            <StatusSwitch compact :model-value="m.status" :disabled="!can('payment-methods.edit')" @update:model-value="toggleMethod(m)" />
                        </td>
                        <td class="r">
                            <button v-if="can('payment-methods.edit')" class="btn sm" @click="editMethod(m)">Edit</button>
                            <button v-if="can('payment-methods.delete')" class="btn sm danger" @click="removeMethod(m)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!methods_.length"><td colspan="6" class="muted center">No payment methods yet.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-if="modal" :title="form.id ? 'Edit Payment Method' : 'New Payment Method'" @close="modal = false">
        <form class="form" @submit.prevent="saveMethod">
            <label>Name</label>
            <input v-model="form.name" required placeholder="e.g. bKash" />

            <label>Logo <small class="muted">(optional — shows a coloured name badge if left empty)</small></label>
            <div class="logo-prev small"><img v-if="preview" :src="preview" alt="" /><span v-else class="muted">No logo</span></div>
            <input type="file" accept="image/*" @change="pick" />

            <label>Badge Colour <small class="muted">(used behind the name when no logo is uploaded)</small></label>
            <input v-model="form.color" type="color" class="color" />

            <StatusSwitch v-model="form.status" />
            <div class="modal-foot">
                <button type="button" class="btn" @click="modal = false">Cancel</button>
                <button class="btn primary" :disabled="methodBusy">Save</button>
            </div>
        </form>
    </Modal>
</template>

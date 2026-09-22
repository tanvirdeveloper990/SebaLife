<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import StatusSwitch from '../components/StatusSwitch.vue';
import { useRoute, useRouter } from 'vue-router';
import { toast, errMsg } from '../store';

const route = useRoute();
const router = useRouter();
const id = route.params.id;
const busy = ref(false);
const ready = ref(!id);
const colors = ['#1565c0', '#3a9d23', '#e53935', '#6f42c1', '#f28c1e', '#12a198'];

const blankFeature = (i = 0) => ({ id: null, title: '', text: '', color: colors[i % colors.length], icon: null, preview: null });

const form = ref({
    title: '', hero_title: '', hero_text: '', button_text: 'Request Service Now',
    overview_title: 'Service Overview', overview_description: '',
    features_title: 'Key Features', why_title: '', status: true,
    features: [blankFeature(0)], points: [''],
});
const files = ref({});
const previews = ref({});

onMounted(async () => {
    if (!id) return;
    const s = (await axios.get(`services/${id}`)).data.service;
    const f = form.value;
    ['title', 'hero_title', 'hero_text', 'button_text', 'overview_title', 'overview_description', 'features_title', 'why_title']
        .forEach((k) => (f[k] = s[k] ?? ''));
    f.status = !!s.status;
    f.features = s.features.map((x) => ({ id: x.id, title: x.title, text: x.text || '', color: x.color, icon: null, preview: x.icon_url }));
    f.points = s.points.map((p) => p.text);
    previews.value = { card_image: s.card_image_url, overview_image: s.overview_image_url, why_image: s.why_image_url };
    ready.value = true;
});

function pick(key, e) {
    const f = e.target.files[0];
    if (!f) return;
    files.value[key] = f;
    previews.value[key] = URL.createObjectURL(f);
}

function pickIcon(item, e) {
    const f = e.target.files[0];
    if (!f) return;
    item.icon = f;
    item.preview = URL.createObjectURL(f);
}

async function save() {
    busy.value = true;
    const f = form.value;
    const fd = new FormData();
    ['title', 'hero_title', 'hero_text', 'button_text', 'overview_title', 'overview_description', 'features_title', 'why_title']
        .forEach((k) => fd.append(k, f[k] ?? ''));
    fd.append('status', f.status ? 1 : 0);
    Object.entries(files.value).forEach(([k, file]) => fd.append(k, file));
    f.features.forEach((it, i) => {
        if (it.id) fd.append(`features[${i}][id]`, it.id);
        fd.append(`features[${i}][title]`, it.title);
        fd.append(`features[${i}][text]`, it.text ?? '');
        fd.append(`features[${i}][color]`, it.color);
        if (it.icon) fd.append(`features[${i}][icon]`, it.icon);
    });
    f.points.filter((p) => p.trim()).forEach((p, i) => fd.append(`points[${i}]`, p));
    try {
        const { data } = await axios.post(id ? `services/${id}` : 'services', fd);
        toast(data.message);
        router.push('/admin/services');
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}
</script>

<template>
    <div class="page-head row">
        <div><h1>{{ id ? 'Edit Service' : 'New Service' }}</h1><p class="muted">Fill each section — it matches the service page layout</p></div>
        <router-link to="/admin/services" class="btn">← Back</router-link>
    </div>

    <form v-if="ready" class="form svc" @submit.prevent="save">
        <div class="panel sect">
            <h3><span class="step">1</span> Service Card</h3>
            <div class="grid2">
                <div>
                    <label>Card Title</label><input v-model="form.title" placeholder="Home Services" required />
                    <StatusSwitch v-model="form.status" />
                </div>
                <div class="logo-box">
                    <label>Card Image</label>
                    <div class="logo-prev"><img v-if="previews.card_image" :src="previews.card_image" alt="" /><span v-else class="muted">No image</span></div>
                    <input type="file" accept="image/*" @change="pick('card_image', $event)" />
                </div>
            </div>
        </div>

        <div class="panel sect">
            <h3><span class="step">2</span> Hero Banner</h3>
            <div class="grid2">
                <div><label>Hero Title</label><input v-model="form.hero_title" placeholder="Caregivers Home Services" /></div>
                <div><label>Button Text</label><input v-model="form.button_text" /></div>
                <div class="full"><label>Hero Text</label><textarea v-model="form.hero_text" rows="2"></textarea></div>
            </div>
        </div>

        <div class="panel sect">
            <h3><span class="step">3</span> Service Overview</h3>
            <div class="grid2">
                <div class="logo-box">
                    <label>Overview Image</label>
                    <div class="logo-prev"><img v-if="previews.overview_image" :src="previews.overview_image" alt="" /><span v-else class="muted">No image</span></div>
                    <input type="file" accept="image/*" @change="pick('overview_image', $event)" />
                </div>
                <div>
                    <label>Overview Title</label><input v-model="form.overview_title" />
                    <label>Overview Description</label>
                    <textarea v-model="form.overview_description" rows="6"></textarea>
                    <small class="muted">Leave a blank line between paragraphs.</small>
                </div>
            </div>
        </div>

        <div class="panel sect">
            <h3><span class="step">4</span> Key Features</h3>
            <label>Section Title</label><input v-model="form.features_title" />
            <div class="mv-items feat-grid">
                <div v-for="(it, i) in form.features" :key="i" class="mv-item">
                    <div class="mv-icon" :style="{ background: it.color }">
                        <img v-if="it.preview" :src="it.preview" alt="" /><span v-else>+</span>
                    </div>
                    <div class="mv-fields">
                        <input v-model="it.title" placeholder="Feature title" required />
                        <textarea v-model="it.text" rows="2" placeholder="Feature text"></textarea>
                        <div class="mv-tools">
                            <input type="file" accept="image/*" @change="pickIcon(it, $event)" />
                            <input v-model="it.color" type="color" class="color" title="Icon circle color" />
                        </div>
                    </div>
                    <button type="button" class="icon-btn" title="Remove" @click="form.features.splice(i, 1)">✕</button>
                </div>
            </div>
            <button type="button" class="btn sm add-card" @click="form.features.push(blankFeature(form.features.length))">+ Add Feature</button>
        </div>

        <div class="panel sect">
            <h3><span class="step">5</span> Why Choose</h3>
            <div class="grid2">
                <div>
                    <label>Title</label><input v-model="form.why_title" placeholder="Why Choose Seba Life Doctor Consultation?" />
                    <label>Points</label>
                    <div class="points">
                        <div v-for="(p, i) in form.points" :key="i" class="point">
                            <span class="tick">✓</span>
                            <input v-model="form.points[i]" placeholder="Point text" />
                            <button type="button" class="icon-btn" @click="form.points.splice(i, 1)">✕</button>
                        </div>
                    </div>
                    <button type="button" class="btn sm add-card" @click="form.points.push('')">+ Add Point</button>
                </div>
                <div class="logo-box">
                    <label>Image</label>
                    <div class="logo-prev"><img v-if="previews.why_image" :src="previews.why_image" alt="" /><span v-else class="muted">No image</span></div>
                    <input type="file" accept="image/*" @change="pick('why_image', $event)" />
                </div>
            </div>
        </div>

        <div class="savebar">
            <router-link to="/admin/services" class="btn">Cancel</router-link>
            <button class="btn primary" :disabled="busy">{{ busy ? 'Saving…' : (id ? 'Update Service' : 'Create Service') }}</button>
        </div>
    </form>
    <div v-else class="muted">Loading…</div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { can, toast, errMsg } from '../store';

const texts = ['title1', 'title2', 'description', 'badge_title', 'badge_subtitle'];
const cards = [1, 2, 3, 4];
const form = ref({});
const files = ref({});
const previews = ref({});
const busy = ref(false);
const editable = can('about.update');

function fill(a) {
    const f = {};
    texts.forEach((k) => (f[k] = a[k] ?? ''));
    cards.forEach((i) => { f[`card${i}_count`] = a[`card${i}_count`] ?? ''; f[`card${i}_text`] = a[`card${i}_text`] ?? ''; });
    form.value = f;
    previews.value = { ...a.image_urls };
}

onMounted(async () => fill((await axios.get('about')).data.about));

function pick(key, e) {
    const f = e.target.files[0];
    if (!f) return;
    files.value[key] = f;
    previews.value[key] = URL.createObjectURL(f);
}

async function save() {
    busy.value = true;
    const fd = new FormData();
    Object.entries(form.value).forEach(([k, v]) => fd.append(k, v ?? ''));
    Object.entries(files.value).forEach(([k, f]) => fd.append(k, f));
    try {
        const { data } = await axios.post('about', fd);
        files.value = {};
        fill(data.about);
        toast(data.message);
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}
</script>

<template>
    <div class="page-head"><h1>About Us</h1><p class="muted">"Who We Are" section content</p></div>
    <form v-if="form.title1 !== undefined" class="form" @submit.prevent="save">
        <fieldset :disabled="!editable">
            <div class="panel sect">
                <h3>Main Content</h3>
                <div class="grid2">
                    <div><label>Title 1</label><input v-model="form.title1" /></div>
                    <div><label>Title 2</label><input v-model="form.title2" /></div>
                    <div class="full">
                        <label>Description</label>
                        <textarea v-model="form.description" rows="9"></textarea>
                        <small class="muted">Leave a blank line between paragraphs.</small>
                    </div>
                </div>
            </div>

            <div class="panel sect">
                <h3>About Image & Badge</h3>
                <div class="grid2">
                    <div class="logo-box">
                        <label>About Image</label>
                        <div class="logo-prev"><img v-if="previews.about_image" :src="previews.about_image" alt="" /><span v-else class="muted">No image</span></div>
                        <input type="file" accept="image/*" @change="pick('about_image', $event)" />
                    </div>
                    <div>
                        <label>Badge Title</label><input v-model="form.badge_title" />
                        <label>Badge Subtitle</label><input v-model="form.badge_subtitle" />
                    </div>
                </div>
            </div>

            <div class="panel sect">
                <h3>Feature Cards</h3>
                <div class="cards4">
                    <div v-for="i in cards" :key="i" class="logo-box">
                        <strong class="card-no">Card {{ i }}</strong>
                        <label>Image / Icon</label>
                        <div class="logo-prev small"><img v-if="previews[`card${i}_image`]" :src="previews[`card${i}_image`]" alt="" /><span v-else class="muted">No image</span></div>
                        <input type="file" accept="image/*" @change="pick(`card${i}_image`, $event)" />
                        <label>Count</label><input v-model="form[`card${i}_count`]" />
                        <label>Text</label><input v-model="form[`card${i}_text`]" />
                    </div>
                </div>
            </div>
        </fieldset>
        <button v-if="editable" class="btn primary" :disabled="busy">{{ busy ? 'Saving…' : 'Update About Us' }}</button>
    </form>
    <div v-else class="muted">Loading…</div>
</template>

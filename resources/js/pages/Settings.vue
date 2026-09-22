<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { store, can, toast, errMsg, loadBranding } from '../store';

const form = ref({
    company_name: '', email: '', phone: '', address: '', office_days: '', office_hours: '', google_maps: '',
    facebook: '', youtube: '', instagram: '', linkedin: '', whatsapp: '', copyright: '', footer_description: '',
    commission_monthly_percent: 10, commission_other_percent: 20,
    health_point_percent: 25, health_point_value: 1, health_point_expiry_days: 7, health_point_terms: '',
    sslcommerz_store_id: '', sslcommerz_store_password: '', sslcommerz_sandbox: true,
});
const files = ref({});
const previews = ref({});
const busy = ref(false);
const editable = can('settings.update');

// Pasting the whole <iframe> snippet works too: keep just its src.
function cleanMap() {
    const m = form.value.google_maps.match(/src=["']([^"']+)["']/i);
    if (m) form.value.google_maps = m[1].replace(/&amp;/g, '&');
}
const mapOk = computed(() => /^https:\/\/(www\.google\.com|maps\.google\.com)\/maps/i.test(form.value.google_maps.trim()));

const logos = [
    { key: 'header_logo', label: 'Header Logo', url: 'header_logo_url' },
    { key: 'footer_logo', label: 'Footer Logo', url: 'footer_logo_url' },
    { key: 'favicon', label: 'Favicon', url: 'favicon_url' },
    { key: 'mission_banner', label: 'Mission & Vision Page Banner', url: 'mission_banner_url' },
];

onMounted(async () => {
    const s = (await axios.get('settings')).data.setting;
    Object.keys(form.value).forEach((k) => (form.value[k] = s[k] ?? ''));
    logos.forEach((l) => (previews.value[l.key] = s[l.url]));
});

function pick(key, e) {
    const f = e.target.files[0];
    if (!f) return;
    files.value[key] = f;
    previews.value[key] = URL.createObjectURL(f);
}

async function save() {
    busy.value = true;
    const fd = new FormData();
    Object.entries(form.value).forEach(([k, v]) => {
        fd.append(k, typeof v === 'boolean' ? (v ? '1' : '0') : (v ?? ''));
    });
    Object.entries(files.value).forEach(([k, f]) => fd.append(k, f));
    try {
        const { data } = await axios.post('settings', fd);
        files.value = {};
        toast(data.message);
        await loadBranding();
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}
</script>

<template>
    <div class="page-head"><h1>Settings</h1><p class="muted">Company information & branding</p></div>
    <form class="panel form" @submit.prevent="save">
        <fieldset :disabled="!editable">
            <div class="grid2">
                <div><label>Company Name</label><input v-model="form.company_name" required /></div>
                <div><label>Email</label><input v-model="form.email" type="email" /></div>
                <div><label>Phone</label><input v-model="form.phone" /></div>
                <div><label>Copyright</label><input v-model="form.copyright" /></div>
                <div><label>Office Days</label><input v-model="form.office_days" placeholder="Saturday – Thursday" /></div>
                <div><label>Office Hours</label><input v-model="form.office_hours" placeholder="9AM – 6PM" /></div>
                <div class="full"><label>Address</label><textarea v-model="form.address" rows="3"></textarea></div>
                <div class="full">
                    <label>Footer Description <small class="muted">(short blurb shown under the logo in the website footer, on every page)</small></label>
                    <textarea v-model="form.footer_description" rows="2" placeholder="A healthcare support platform making essential services more accessible..."></textarea>
                </div>
                <div class="full">
                    <label>Google Maps</label>
                    <input v-model="form.google_maps" placeholder="Paste Google Maps embed link (https://www.google.com/maps/embed?...)" @input="cleanMap" />
                    <small class="muted">Google Maps → Share → Embed a map → copy the link (or the whole iframe code).</small>
                    <div v-if="form.google_maps.trim()" class="map-prev">
                        <iframe v-if="mapOk" :src="form.google_maps.trim()" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        <p v-else class="map-bad">This doesn't look like a Google Maps embed link.</p>
                    </div>
                </div>
            </div>
            <h3 class="sub-head">Social Links</h3>
            <div class="grid2">
                <div><label>Facebook</label><input v-model="form.facebook" type="url" placeholder="https://facebook.com/yourpage" /></div>
                <div><label>YouTube</label><input v-model="form.youtube" type="url" placeholder="https://youtube.com/@yourchannel" /></div>
                <div><label>Instagram</label><input v-model="form.instagram" type="url" placeholder="https://instagram.com/yourprofile" /></div>
                <div><label>LinkedIn</label><input v-model="form.linkedin" type="url" placeholder="https://linkedin.com/company/yourcompany" /></div>
                <div><label>WhatsApp</label><input v-model="form.whatsapp" placeholder="https://wa.me/8801XXXXXXXXX or number" /></div>
            </div>
            <h3 class="sub-head">Employee Commission</h3>
            <p class="muted">Paid to a customer's referring employee, as a % of the package price, the moment a purchase is recorded.</p>
            <div class="grid2">
                <div><label>1-Month Package (%)</label><input v-model="form.commission_monthly_percent" type="number" min="0" max="100" step="0.01" required /></div>
                <div><label>3 / 6 / 12-Month Packages (%)</label><input v-model="form.commission_other_percent" type="number" min="0" max="100" step="0.01" required /></div>
            </div>

            <h3 class="sub-head">Health Points</h3>
            <p class="muted">A slice of the price is converted to points and credited to the customer's account once a month for the length of the package.</p>
            <div class="grid2">
                <div><label>% of Price Converted to Points</label><input v-model="form.health_point_percent" type="number" min="0" max="100" step="0.01" required /></div>
                <div><label>Taka per 1 Point</label><input v-model="form.health_point_value" type="number" min="0.01" step="0.01" required /></div>
                <div><label>Points Expire (days after package ends)</label><input v-model="form.health_point_expiry_days" type="number" min="1" max="365" required /></div>
                <div class="full">
                    <label>Health Point Terms & Notice <small class="muted">(shown to customers in Bangla, before they use their points)</small></label>
                    <textarea v-model="form.health_point_terms" rows="4" placeholder="মাসিক হেলথ প্লানের ক্ষেত্রে..."></textarea>
                </div>
            </div>

            <h3 class="sub-head">Payment Gateway (SSLCommerz)</h3>
            <p class="muted">Needed for customers to pay for a package online. Get these from your SSLCommerz merchant panel.</p>
            <div class="grid2">
                <div><label>Store ID</label><input v-model="form.sslcommerz_store_id" placeholder="your_store_id" autocomplete="off" /></div>
                <div><label>Store Password</label><input v-model="form.sslcommerz_store_password" type="password" placeholder="your_store_password" autocomplete="new-password" /></div>
                <div class="full"><label class="check"><input v-model="form.sslcommerz_sandbox" type="checkbox" /> Sandbox / Test Mode (turn off once you switch to your live SSLCommerz credentials)</label></div>
            </div>

            <div class="logos">
                <div v-for="l in logos" :key="l.key" class="logo-box">
                    <label>{{ l.label }}</label>
                    <div class="logo-prev" :class="{ small: l.key === 'favicon' }"><img :src="previews[l.key]" alt="" /></div>
                    <input type="file" accept="image/*" @change="pick(l.key, $event)" />
                </div>
            </div>
        </fieldset>
        <button v-if="editable" class="btn primary" :disabled="busy">{{ busy ? 'Saving…' : 'Update Settings' }}</button>
    </form>
</template>
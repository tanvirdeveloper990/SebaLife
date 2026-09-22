import { reactive } from 'vue';
import axios from 'axios';

export const store = reactive({
    user: null,
    ready: false,
    branding: { company_name: 'SebaLife', header_logo_url: '/images/logo.jpg', footer_logo_url: '/images/logo.jpg', favicon_url: '', copyright: '' },
    toasts: [],
});

// perm may be "a" or, like Spatie's own middleware syntax, "a|b|c" meaning "has any of these".
export const can = (perm) => !!store.user && (store.user.is_super
    || perm.split('|').some((p) => store.user.permissions.includes(p)));

export async function loadBranding() {
    try {
        const { data } = await axios.get('branding');
        store.branding = data.setting;
        document.title = `${data.setting.company_name} Admin`;
        const link = document.querySelector("link[rel='icon']");
        if (link) link.href = data.setting.favicon_url;
    } catch (e) { /* keep defaults */ }
}

export async function loadUser() {
    try {
        const { data } = await axios.get('me');
        store.user = data.user;
    } catch (e) {
        store.user = null;
    }
    store.ready = true;
}

let audio;
function chime(type) {
    try {
        audio ||= new (window.AudioContext || window.webkitAudioContext)();
        const notes = type === 'error' ? [330, 247] : [660, 880];
        notes.forEach((f, i) => {
            const o = audio.createOscillator();
            const g = audio.createGain();
            const t = audio.currentTime + i * 0.11;
            o.type = 'sine';
            o.frequency.value = f;
            g.gain.setValueAtTime(0.0001, t);
            g.gain.exponentialRampToValueAtTime(0.12, t + 0.02);
            g.gain.exponentialRampToValueAtTime(0.0001, t + 0.18);
            o.connect(g).connect(audio.destination);
            o.start(t);
            o.stop(t + 0.2);
        });
    } catch (e) { /* audio unavailable */ }
}

export function toast(message, type = 'success') {
    chime(type);
    const t = { id: Date.now() + Math.random(), message, type };
    store.toasts.push(t);
    setTimeout(() => (store.toasts = store.toasts.filter((x) => x.id !== t.id)), 3500);
}

export function errMsg(e) {
    const d = e.response?.data;
    return (d?.errors && Object.values(d.errors)[0][0]) || d?.message || 'Something went wrong.';
}
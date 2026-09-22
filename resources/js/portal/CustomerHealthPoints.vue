<script setup>
import { ref, computed, onMounted } from 'vue';
import { customerHttp, portal } from '../http';
import { toast, errMsg } from '../store';

const data = ref(null);
const sub = ref('earned');
const step = ref('closed'); // closed | terms | form
const useForm = ref({ points: '', wallet_number: '', bills: [] });
const bg_previews = ref([]); // object URLs for the selected bill images
const dragOver = ref(false);
const fileInput = ref(null);
const busy = ref(false);
const historyLoaded = ref(false);
const withdrawals = ref([]);

async function load() { data.value = (await customerHttp.get('health-points')).data; }
onMounted(load);

function openUse() {
    useForm.value = { points: '', wallet_number: portal.user.phone || '', bills: [] };
    bg_previews.value = [];
    step.value = 'terms';
}
function acceptTerms() { step.value = 'form'; }

// --- Points: never let the field hold more than the balance ---
const pointsInvalid = computed(() => {
    const n = Number(useForm.value.points);
    return useForm.value.points !== '' && (!Number.isFinite(n) || n > data.value.balance);
});
function clampPoints() {
    const n = Number(useForm.value.points);
    if (Number.isFinite(n) && n > data.value.balance) useForm.value.points = data.value.balance;
}

// --- Bill photos: a small drag-and-drop uploader with thumbnails ---
function addFiles(fileList) {
    const room = 2 - useForm.value.bills.length;
    if (room <= 0) return;
    Array.from(fileList).filter((f) => f.type.startsWith('image/')).slice(0, room).forEach((f) => {
        useForm.value.bills.push(f);
        bg_previews.value.push(URL.createObjectURL(f));
    });
}
function pickBills(e) { addFiles(e.target.files); e.target.value = ''; }
function onDrop(e) { dragOver.value = false; addFiles(e.dataTransfer.files); }
function removeBill(i) {
    URL.revokeObjectURL(bg_previews.value[i]);
    useForm.value.bills.splice(i, 1);
    bg_previews.value.splice(i, 1);
}

async function submitUse() {
    if (!useForm.value.bills.length) { toast('বিলের অন্তত একটি ছবি সংযুক্ত করুন।', 'error'); return; }
    if (pointsInvalid.value || !useForm.value.points) { toast('সঠিক পরিমাণ পয়েন্ট লিখুন।', 'error'); return; }
    busy.value = true;
    const fd = new FormData();
    fd.append('points', useForm.value.points);
    fd.append('wallet_number', useForm.value.wallet_number);
    useForm.value.bills.forEach((f) => fd.append('bills[]', f));
    try {
        await customerHttp.post('health-points/withdraw', fd);
        toast('আপনার হেলথ পয়েন্ট উত্তোলনের অনুরোধ জমা হয়েছে।');
        step.value = 'closed';
        load();
    } catch (e) { toast(errMsg(e), 'error'); }
    busy.value = false;
}

async function openHistory() {
    sub.value = 'history';
    if (!historyLoaded.value) {
        withdrawals.value = (await customerHttp.get('health-points/withdrawals')).data.withdrawals;
        historyLoaded.value = true;
    }
}

const statusLabel = { pending: 'অপেক্ষমাণ', paid: 'প্রদান করা হয়েছে', rejected: 'বাতিল' };
const statusBadge = { pending: 'blue', paid: 'green', rejected: 'red' };
const fmt = (d) => new Date(d).toLocaleString('bn-BD', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
const fmtDate = (d) => new Date(d).toLocaleDateString('bn-BD', { day: '2-digit', month: 'long', year: 'numeric' });
</script>

<template>
    <div class="page-head"><h1>হেলথ পয়েন্ট</h1><p class="muted">সর্বশেষ আপডেট — {{ fmt(new Date()) }}</p></div>

    <div v-if="data">
        <div class="panel hp-balance">
            <span class="hp-star">⭐</span>
            <div>
                <strong>{{ data.balance }} হেলথ পয়েন্ট</strong>
                <p class="muted">১ হেলথ পয়েন্ট = ৳ {{ data.point_value }}</p>
            </div>
        </div>
        <button class="btn primary block" @click="openUse">হেলথ পয়েন্ট ব্যবহার করুন</button>

        <div class="tabs sub-tabs">
            <button :class="{ on: sub === 'earned' }" @click="sub = 'earned'">অর্জিত পয়েন্ট</button>
            <button :class="{ on: sub === 'used' }" @click="sub = 'used'">ব্যবহৃত পয়েন্ট</button>
            <button :class="{ on: sub === 'history' }" @click="openHistory">উত্তোলনের ইতিহাস</button>
        </div>

        <div v-if="sub === 'earned'" class="panel">
            <div v-for="t in data.earned.data" :key="t.id" class="hp-row">
                <div><strong>{{ fmtDate(t.created_at) }}</strong><p class="muted">{{ t.note }}</p></div>
                <span class="hp-amt plus">+{{ t.points }} HP</span>
            </div>
            <p v-if="!data.earned.data.length" class="muted center">এখনও কিছু অর্জিত হয়নি।</p>
        </div>

        <div v-else-if="sub === 'used'" class="panel">
            <div v-for="t in data.used.data" :key="t.id" class="hp-row">
                <div><strong>{{ fmtDate(t.created_at) }}</strong><p class="muted">{{ t.note }}</p></div>
                <span class="hp-amt minus">-{{ t.points }} HP</span>
            </div>
            <p v-if="!data.used.data.length" class="muted center">এখনও কোনো পয়েন্ট ব্যবহার হয়নি।</p>
        </div>

        <div v-else class="panel">
            <div class="table-wrap mobile-cards">
                <table>
                    <thead><tr><th>তারিখ</th><th>অনুরোধকৃত</th><th>অনুমোদিত</th><th>অবস্থা</th><th>প্রমাণ</th></tr></thead>
                    <tbody>
                        <tr v-for="w in withdrawals" :key="w.id">
                            <td data-label="তারিখ">{{ fmt(w.created_at) }}</td>
                            <td data-label="অনুরোধকৃত">{{ w.requested_points }} HP</td>
                            <td data-label="অনুমোদিত">{{ w.approved_points ?? '—' }}</td>
                            <td data-label="অবস্থা"><span class="badge" :class="statusBadge[w.status]">{{ statusLabel[w.status] || w.status }}</span></td>
                            <td data-label="প্রমাণ"><a v-if="w.proof_file_url" :href="w.proof_file_url" target="_blank">দেখুন</a><span v-else class="muted">—</span></td>
                        </tr>
                        <tr v-if="!withdrawals.length"><td colspan="5" class="muted center">এখনও কোনো উত্তোলনের অনুরোধ নেই।</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div v-else class="muted">লোড হচ্ছে…</div>

    <!-- শর্তাবলী (Admin → Settings থেকে লেখা যায়) -->
    <div v-if="step === 'terms'" class="hp-overlay" @click.self="step = 'closed'">
        <div class="hp-sheet">
            <div class="hp-bell">🔔</div>
            <h2>গুরুত্বপূর্ণ বিজ্ঞপ্তি</h2>
            <p>{{ data.terms }}</p>
            <button class="btn primary block" @click="acceptTerms">বুঝতে পেরেছি</button>
            <button class="btn-text" @click="step = 'closed'">আবার দেখাবেন না</button>
        </div>
    </div>

    <!-- হেলথ পয়েন্ট ব্যবহারের ফর্ম -->
    <div v-if="step === 'form'" class="hp-overlay" @click.self="step = 'closed'">
        <div class="hp-sheet wide">
            <h2>হেলথ পয়েন্ট ব্যবহার করুন</h2>
            <p class="hp-star-line">⭐ {{ data.balance }} হেলথ পয়েন্ট উপলব্ধ</p>

            <form class="form" @submit.prevent="submitUse">
                <p class="muted">আপনার বিলের কপির একটি পরিষ্কার ছবি সংযুক্ত করুন। বিলের কপিতে নিচের তথ্যগুলো স্পষ্টভাবে থাকতে হবে:</p>
                <ul class="hp-list">
                    <li>গ্রাহকের নাম (মূল গ্রাহক বা অংশীদার)</li>
                    <li>দোকানের নাম</li>
                    <li>ক্রয়ের তারিখ</li>
                    <li>পণ্যের বিবরণ</li>
                    <li>পণ্যের মূল্য</li>
                    <li>মোট বিল</li>
                </ul>

                <label>বিলের কপি সংযুক্ত করুন <small class="muted">(সর্বোচ্চ ২টি ছবি)</small></label>
                <div
                    class="uploader"
                    :class="{ over: dragOver, full: useForm.bills.length >= 2 }"
                    @click="useForm.bills.length < 2 && fileInput.click()"
                    @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="onDrop"
                >
                    <input ref="fileInput" type="file" accept="image/*" multiple hidden @change="pickBills" />
                    <template v-if="!useForm.bills.length">
                        <span class="uploader-icon">🧾</span>
                        <p class="uploader-title">ক্লিক করুন অথবা ছবি টেনে এনে ছাড়ুন</p>
                        <p class="uploader-sub">JPG বা PNG — সর্বোচ্চ ২টি ছবি</p>
                    </template>
                    <div v-else class="uploader-grid">
                        <div v-for="(src, i) in bg_previews" :key="i" class="uploader-thumb">
                            <img :src="src" alt="বিলের ছবি" />
                            <button type="button" class="uploader-remove" title="বাদ দিন" @click.stop="removeBill(i)">✕</button>
                        </div>
                        <div v-if="useForm.bills.length < 2" class="uploader-add">
                            <span>+</span><small>আরও যোগ করুন</small>
                        </div>
                    </div>
                </div>

                <h3 class="nominee-head">অর্থ পরিশোধের বিবরণ</h3>
                <p class="muted">আপনার হেলথ প্ল্যানের পেমেন্টের জন্য ব্যবহৃত মোবাইল ওয়ালেটে হেলথপয়েন্টের সমপরিমাণ অর্থ প্রেরণ করা হবে।</p>
                <label>বিকাশ ওয়ালেট নম্বর</label>
                <input v-model="useForm.wallet_number" required placeholder="01XXXXXXXXX" />

                <label>কত পয়েন্ট উত্তোলন করতে চান <small class="muted">(সর্বোচ্চ {{ data.balance }} পয়েন্ট)</small></label>
                <input
                    v-model="useForm.points" type="number" min="0.01" :max="data.balance" step="0.01" required
                    :class="{ 'field-invalid': pointsInvalid }" @input="clampPoints"
                />
                <small v-if="pointsInvalid" class="field-error">আপনার বর্তমান হেলথ পয়েন্টের ({{ data.balance }}) চেয়ে বেশি লেখা যাবে না।</small>

                <div class="modal-foot">
                    <button type="button" class="btn" @click="step = 'closed'">বাতিল</button>
                    <button class="btn primary" :disabled="busy || pointsInvalid">{{ busy ? 'জমা হচ্ছে…' : 'জমা দিন' }}</button>
                </div>
            </form>
        </div>
    </div>
</template>

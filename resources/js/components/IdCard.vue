<script setup>
import { ref, watch, onMounted } from 'vue';

const props = defineProps({
    card: { type: Object, required: true }, // { name, phone, card_number, membership_name }
    downloadable: { type: Boolean, default: true },
    downloadLabel: { type: String, default: '⬇ Download ID Card' },
});

const canvas = ref(null);
const FONT = "'Hind Siliguri','Noto Sans Bengali','Nirmala UI','Segoe UI',sans-serif";
let bg;

// Positions are measured on the 1280×807 card artwork (white boxes and the blue card-number box).
const FIELDS = [
    { key: 'name', x: 488, y: 379, max: 700, size: 42, color: '#0b2545' },
    { key: 'phone', x: 488, y: 470, max: 700, size: 42, color: '#0b2545' },
    { key: 'membership_name', x: 488, y: 568, max: 700, size: 42, color: '#0b2545' },
];

function fit(ctx, text, max, size, weight) {
    let s = size;
    ctx.font = `${weight} ${s}px ${FONT}`;
    while (ctx.measureText(text).width > max && s > 16) {
        s -= 2;
        ctx.font = `${weight} ${s}px ${FONT}`;
    }
}

function draw() {
    const c = canvas.value;
    if (!c || !bg) return;
    const ctx = c.getContext('2d');
    c.width = bg.naturalWidth;
    c.height = bg.naturalHeight;
    ctx.drawImage(bg, 0, 0);
    ctx.textBaseline = 'middle';

    FIELDS.forEach((f) => {
        const text = String(props.card[f.key] ?? '');
        ctx.fillStyle = f.color;
        ctx.textAlign = 'left';
        fit(ctx, text, f.max, f.size, 600);
        ctx.fillText(text, f.x, f.y);
    });

    // Card number sits under the "কার্ড নাম্বার" label in the blue box.
    ctx.fillStyle = '#ffffff';
    ctx.textAlign = 'center';
    fit(ctx, props.card.card_number || '', 300, 50, 700);
    ctx.fillText(props.card.card_number || '', 1070, 170);
}

function load() {
    bg = new Image();
    bg.onload = draw;
    bg.src = '/images/id-card.jpg';
}

function download() {
    canvas.value.toBlob((blob) => {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${props.card.card_number || 'id-card'}.png`;
        a.click();
        URL.revokeObjectURL(a.href);
    }, 'image/png');
}

onMounted(() => {
    load();
    // Redraw once the Bengali web/system fonts are ready so text isn't measured with a fallback.
    document.fonts?.ready.then(draw);
});
watch(() => props.card, draw, { deep: true });
</script>

<template>
    <div class="idcard">
        <canvas ref="canvas" aria-label="Customer ID card"></canvas>
        <button v-if="downloadable" type="button" class="btn primary sm dl" @click="download">{{ downloadLabel }}</button>
    </div>
</template>

<script setup>
defineProps({ title: String, wide: Boolean });
defineEmits(['close']);
</script>

<template>
    <div class="modal-back" @mousedown.self="$emit('close')">
        <div class="modal" :class="{ wide }">
            <div class="modal-head">
                <h3>{{ title }}</h3>
                <button class="icon-btn" @click="$emit('close')">✕</button>
            </div>
            <div class="modal-body"><slot /></div>
        </div>
    </div>
</template>
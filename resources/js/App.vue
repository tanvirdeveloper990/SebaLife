<script setup>
import { store } from './store';
</script>

<template>
    <router-view />
    <div class="toasts">
        <div v-for="t in store.toasts" :key="t.id" class="toast" :class="t.type">{{ t.message }}</div>
    </div>
</template>
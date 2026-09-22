<script setup>
defineProps({ modelValue: Boolean, compact: Boolean, disabled: Boolean });
defineEmits(['update:modelValue']);
</script>

<template>
    <div :class="compact ? 'status-inline' : 'status-field'">
        <label v-if="!compact">Status</label>
        <button type="button" class="switch" :class="{ on: modelValue }" :disabled="disabled" role="switch" :aria-checked="modelValue" @click="$emit('update:modelValue', !modelValue)">
            <span class="knob"></span>
            <span class="switch-text">{{ modelValue ? 'Active' : 'Inactive' }}</span>
        </button>
    </div>
</template>

<script setup lang="ts">
import type { InputLabelProps } from '@/types';

defineProps<InputLabelProps>();
</script>

<template>
    <label class="block text-sm font-medium text-gray-700">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>

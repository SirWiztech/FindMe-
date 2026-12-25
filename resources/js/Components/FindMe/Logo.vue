<script setup lang="ts">
import { computed } from 'vue';
import type { LogoProps } from '@/types';

const props = withDefaults(defineProps<LogoProps>(), { size: 44, bg: '#25D366', fg: '#000', dot: '#fff', word: false });

// bg is kept for older call sites: a black mark is used on coloured headers.
const dark = computed(() => props.bg === '#000');
const iconSrc = computed(() => (dark.value ? '/findme-icon-black.svg' : '/findme-icon-green.svg'));
</script>
<template>
  <span class="fm-logo" :class="{ word }">
    <img v-if="word" src="/findme-logo-pack/findme-logo-3.svg" :style="{ height: size + 'px' }" alt="FindMe" />
    <img v-else :src="iconSrc" :style="{ height: size + 'px' }" alt="FindMe" />
  </span>
</template>
<style scoped>
.fm-logo{display:inline-flex;align-items:center;flex:0 0 auto}
.fm-logo img{display:block;width:auto;max-width:none}
</style>

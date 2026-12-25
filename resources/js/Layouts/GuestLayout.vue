<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Logo from '@/Components/FindMe/Logo.vue';
const page = usePage();
const copy = computed(() => page.url.startsWith('/register') ? ['List your business', 'Create a free account first.']
  : page.url.startsWith('/login') ? ['Welcome back', 'Manage your listing.']
  : page.url.startsWith('/verify-email') ? ['Verify your email', 'Open the link we sent to your inbox.']
  : page.url.startsWith('/forgot-password') || page.url.startsWith('/reset-password') ? ['Reset your password', 'We will email you a secure reset link.']
  : ['Your account', 'Keep your listing safe.']);
</script>
<template>
  <div class="fm">
    <header><Link href="/"><Logo :size="72" bg="#000" fg="#fff" dot="#FFC629" /></Link><h1>{{ copy[0] }}</h1><p>{{ copy[1] }}</p></header>
    <div class="box"><slot /></div>
  </div>
</template>
<style scoped>
header{background:var(--g);padding:40px max(24px,calc(50% - 220px)) 90px}h1{font-size:2.6rem;margin:18px 0 8px}
.box{max-width:440px;margin:-55px auto 40px;width:calc(100% - 24px);background:#fff;border:2px solid #000;border-radius:36px;box-shadow:0 14px 0 #000;padding:28px;animation:rise .7s cubic-bezier(.2,.8,.2,1) both}
@keyframes rise{from{opacity:0;transform:perspective(800px) rotateX(18deg) translateY(50px)}}
.box :deep(input:not([type=checkbox])){border:2px solid #000;border-radius:6px;padding:14px;box-shadow:none}
.box :deep(.fm-btn){width:100%}
</style>

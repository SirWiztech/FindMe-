<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { BriefcaseBusiness, ContactRound, Store } from 'lucide-vue-next';
import Logo from '@/Components/FindMe/Logo.vue';
import BackButton from '@/Components/FindMe/BackButton.vue';

const tabs = [
    { label: 'Contacts', href: '/cities', icon: ContactRound },
    { label: 'Directory', href: '/directory', icon: Store },
    { label: 'My business', href: '/dashboard', icon: BriefcaseBusiness },
];
const page = usePage();
</script>
<template>
  <div class="fm shell">
    <slot />
    <nav>
      <div class="side-brand"><Logo word /></div>
      <Link v-for="t in tabs" :key="t.href" :href="t.href" :class="{ on: page.url.startsWith(t.href) }">
        <component :is="t.icon" class="tab-icon" aria-hidden="true" />
        <span>{{ t.label }}</span>
      </Link>
      <div class="side-back"><BackButton /></div>
    </nav>
  </div>
</template>
<style scoped>
.shell{max-width:480px;margin:auto;padding-bottom:90px}
.side-brand{display:none}
.side-back{display:none}
nav{position:fixed;bottom:0;left:0;right:0;max-width:480px;margin:auto;display:grid;grid-template-columns:repeat(3,1fr);background:#fff;border-top:2px solid #000;z-index:5}
a{display:flex;flex-direction:column;align-items:center;gap:4px;padding:12px 4px 14px;font-weight:700;transition:background .2s}
a.on{background:var(--g)}
.tab-icon{width:24px;height:24px;transition:transform .25s cubic-bezier(.2,1.4,.4,1)}
a:hover .tab-icon{transform:translateY(-3px) scale(1.18) rotate(-4deg)}
a.on .tab-icon{transform:scale(1.12)}
@media(min-width:1024px){
  .shell{max-width:none;margin:0;padding:0 0 0 248px}
  .side-brand{display:block;padding:6px 10px 18px}
  .side-back{display:block;margin-top:auto;padding:14px 4px 0;border-top:1px solid #ddd}
  nav{top:0;bottom:auto;right:auto;width:248px;height:100dvh;max-width:none;display:flex;flex-direction:column;gap:8px;border-top:0;border-right:2px solid #000;padding:26px 18px}
  a{flex-direction:row;justify-content:flex-start;gap:12px;padding:13px 16px;border-radius:16px}
  a:hover{background:#f0f4f1}
  a.on{background:var(--g)}
}
</style>

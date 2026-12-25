<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import { ArrowRight, LogOut, Plus, Settings, Sparkles, Store, Users } from 'lucide-vue-next';
</script>
<template>

    <Head title="My business" />
    <AppShell>
        <div class="dash">
            <header class="dash-head">
                <Logo word />
                <div>
                    <p class="eyebrow"><Sparkles aria-hidden="true" /> Dashboard</p>
                    <h1>My business</h1>
                    <p class="sub">Add your business so people in your city can find you, and keep your account details up to date.</p>
                </div>
            </header>

            <div class="actions">
                <Link href="/add-business" class="fm-btn g action-card">
                    <Plus class="action-icon" aria-hidden="true" />
                    <span><strong>Add business</strong><small>Publish a directory listing</small></span>
                    <ArrowRight class="action-arrow" aria-hidden="true" />
                </Link>
                <Link href="/cities" class="fm-btn action-card">
                    <Users class="action-icon" aria-hidden="true" />
                    <span><strong>Join a city file</strong><small>Grow your status views</small></span>
                    <ArrowRight class="action-arrow" aria-hidden="true" />
                </Link>
                <Link href="/directory" class="fm-btn action-card">
                    <Store class="action-icon" aria-hidden="true" />
                    <span><strong>Browse directory</strong><small>See businesses near you</small></span>
                    <ArrowRight class="action-arrow" aria-hidden="true" />
                </Link>
                <Link href="/profile" class="fm-btn action-card">
                    <Settings class="action-icon" aria-hidden="true" />
                    <span><strong>Account settings</strong><small>Name, email and password</small></span>
                    <ArrowRight class="action-arrow" aria-hidden="true" />
                </Link>
            </div>

            <div class="dash-footer">
                <Link href="/logout" method="post" as="button" class="fm-btn signout">
                    <LogOut aria-hidden="true" />Sign out
                </Link>
            </div>
        </div>
    </AppShell>
</template>

<style scoped>
.dash{display:grid;gap:22px;padding:24px}
.dash-head{display:grid;gap:16px}
.eyebrow{display:inline-flex;align-items:center;gap:7px;text-transform:uppercase;letter-spacing:.12em;font-size:.72rem;font-weight:900;color:var(--d);margin:0}
.eyebrow svg,.signout svg{width:16px;height:16px}
.dash h1{font-size:2.4rem;margin:4px 0 6px}
.sub{margin:0;color:#444;max-width:56ch;line-height:1.55}
.actions{display:grid;gap:16px}
.action-card{display:flex;align-items:center;gap:14px;text-align:left;padding:20px;min-height:88px}
.action-card span{display:grid;gap:2px;flex:1}
.action-card small{font-weight:500;opacity:.75}
.action-icon{width:26px;height:26px;flex:0 0 auto;transition:transform .25s cubic-bezier(.2,1.4,.4,1)}
.action-arrow{width:18px;height:18px;flex:0 0 auto;transition:transform .25s cubic-bezier(.2,1.4,.4,1)}
.action-card:hover .action-icon{transform:translateY(-3px) scale(1.18) rotate(-5deg)}
.action-card:hover .action-arrow{transform:translateX(4px)}
.dash-footer{display:flex}
.signout{display:inline-flex;align-items:center;gap:8px}
@media(min-width:640px){.actions{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){
  .dash{max-width:1200px;width:100%;margin:0 auto;padding:44px 40px}
  .dash h1{font-size:3rem}
}
@media(min-width:1280px){.actions{grid-template-columns:repeat(4,1fr)}}
</style>

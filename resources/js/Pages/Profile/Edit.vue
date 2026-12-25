<script setup lang="ts">
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import MyListings from './Partials/MyListings.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';
import { Settings } from 'lucide-vue-next';
import type { ProfileEditPageProps } from '@/types';

defineProps<ProfileEditPageProps>();
</script>

<template>
    <Head title="Account settings" />
    <AppShell>
        <div class="account">
            <header class="acc-head">
                <Logo word />
                <div>
                    <p class="eyebrow"><Settings aria-hidden="true" /> Account</p>
                    <h1>Account settings</h1>
                    <p class="sub">Update your name and email, edit or delete your business listings, change your password, or close your account.</p>
                </div>
            </header>

            <div class="cards">
                <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
                <MyListings :listings="listings" />
                <UpdatePasswordForm />
                <DeleteUserForm />
            </div>
        </div>
    </AppShell>
</template>

<style scoped>
.account{display:grid;gap:22px;padding:24px}
.acc-head{display:grid;gap:16px}
.eyebrow{display:inline-flex;align-items:center;gap:7px;text-transform:uppercase;letter-spacing:.12em;font-size:.72rem;font-weight:900;color:var(--d);margin:0}
.eyebrow svg{width:16px;height:16px}
.account h1{font-size:2.4rem;margin:4px 0 6px}
.sub{margin:0;color:#444;max-width:56ch;line-height:1.55}
.cards{display:grid;gap:22px;align-items:start}

.account :deep(.card){background:#fff;border:2px solid var(--k);border-radius:28px 28px 28px 8px;box-shadow:8px 8px 0 var(--k);padding:22px;display:grid;gap:18px}
.account :deep(.card.danger){background:#fff7f7}
.account :deep(.card-head){display:flex;align-items:flex-start;gap:14px}
.account :deep(.badge){width:44px;height:44px;flex:0 0 auto;display:grid;place-items:center;border:2px solid var(--k);border-radius:16px;background:var(--g)}
.account :deep(.badge svg){width:22px;height:22px}
.account :deep(.card.danger .badge){background:#ffd6d6}
.account :deep(.card-head h2){font-size:1.45rem;margin:0 0 4px}
.account :deep(.card-head p){margin:0;color:#444;line-height:1.5;font-size:.95rem}
.account :deep(.form){display:grid;gap:16px}
.account :deep(.field){display:grid;gap:7px;font-weight:700;font-size:.95rem}
.account :deep(.field input){width:100%;border:2px solid var(--k);border-radius:10px;padding:13px 14px;font:inherit;font-weight:400;background:#fff}
.account :deep(.field input::placeholder){color:#888}
.account :deep(.field-hint){color:#444;font-size:.9rem;font-weight:400;line-height:1.5;margin:0}
.account :deep(.field-error){color:#b00020;font-weight:700;font-size:.88rem;margin:0}
.account :deep(.actions){display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.account :deep(.actions .fm-btn){border-width:2px}
.account :deep(.saved){margin:0;font-weight:700;color:#128C4B}
.account :deep(.notice){border:2px dashed var(--k);border-radius:14px;padding:14px;background:#f0f4f1;display:grid;gap:6px;font-size:.92rem;line-height:1.5}
.account :deep(.notice p){margin:0}
.account :deep(.link-btn){background:none;border:0;padding:0;font:inherit;font-weight:800;color:var(--d);text-decoration:underline;cursor:pointer}
.account :deep(.link-btn:hover){color:var(--k)}
.account :deep(.danger-btn){background:#b00020;color:#fff;box-shadow:0 5px 0 #6b0013}
.account :deep(.danger-btn:hover){box-shadow:0 7px 0 #6b0013}
.account :deep(.danger-btn:active){box-shadow:0 0 0 #6b0013}

/* Delete confirmation dialog */
.account :deep(dialog [class*="rounded-lg"]){border:2px solid var(--k);border-radius:28px 28px 28px 8px;box-shadow:10px 12px 0 var(--k)}
.account :deep(.confirm){padding:24px;display:grid;gap:14px}
.account :deep(.confirm h2){font-size:1.5rem;margin:0}
.account :deep(.confirm p){margin:0;color:#444;line-height:1.5}
.account :deep(.confirm .actions){justify-content:flex-end}

@media(min-width:1024px){
  .account{max-width:1000px;width:100%;margin:0 auto;padding:44px 40px}
  .account h1{font-size:3rem}
  .cards{grid-template-columns:repeat(2,minmax(0,1fr))}
  .cards :deep(.card:first-child), .cards :deep(.listings-card){grid-column:1 / -1}
}
</style>

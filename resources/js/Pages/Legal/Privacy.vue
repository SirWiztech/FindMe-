<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import type { PrivacyPolicyPageProps } from '@/types';

withDefaults(defineProps<PrivacyPolicyPageProps>(), {
    version: '2026-12-23',
    contactEmail: '',
});
</script>

<template>
    <Head title="Privacy Policy" />
    <AppShell>
        <article class="legal">
            <header>
                <Logo word />
                <h1>Privacy Policy</h1>
                <p>Version {{ version }} &middot; Last updated for this version: {{ version }}</p>
            </header>

            <section>
                <h2>What we collect</h2>
                <p>When you join a city contact file, FindMe collects your business name, WhatsApp number and email address. We do not ask you to create an account to join a city file.</p>
            </section>

            <section>
                <h2>Why we use it</h2>
                <p>We use your details to add you to the city contact file (VCF) you chose, to send your confirmation email, and to show your business name and WhatsApp number to other participants in that same city file when an admin releases the completed file for download.</p>
            </section>

            <section>
                <h2>Lawful basis</h2>
                <p>We process your details because you consent to this sharing when you tick the consent, Privacy Policy and Terms of Use boxes before joining. You can withdraw that consent by asking us to remove you (see below).</p>
            </section>

            <section>
                <h2>Who sees your details</h2>
                <p>Only participants in your city file are meant to receive the released VCF for that file. Your email address is not included in the VCF and is only used for your confirmation email and service messages about your place in the file. Admins can view exports for moderation and support.</p>
            </section>

            <section>
                <h2>Retention and removal</h2>
                <p>Your entry stays in the city file until the file is released and downloaded by participants or until you ask for removal. Once a VCF has been downloaded, copies on participants&rsquo; phones are outside our control, so early removal matters. To request removal, contact us using the details below and we will remove your entry from future downloads.</p>
            </section>

            <section>
                <h2>Security</h2>
                <p>We use server-side validation, rate limiting, protected admin access and secure configuration to reduce unauthorised access and abuse. No internet service can be guaranteed completely secure, so only join with a number you are comfortable sharing with other participants in your city.</p>
            </section>

            <section>
                <h2>Your rights</h2>
                <p>Under the Nigeria Data Protection Act you may ask us to access, correct or delete your personal data, and to explain how we use it. Contact us at <span v-if="contactEmail"><b>{{ contactEmail }}</b></span><span v-else>our privacy contact shown in the app footer</span> with the business name and WhatsApp number you joined with.</p>
            </section>
        </article>
    </AppShell>
</template>

<style scoped>
.legal { padding: 24px; display: grid; gap: 20px; }
.legal header { display: grid; gap: 8px; }
.legal h1 { font-size: 2.2rem; margin: 4px 0 0; }
.legal h2 { font-size: 1.1rem; margin: 0 0 6px; }
.legal p { margin: 0; color: #333; line-height: 1.55; }
</style>

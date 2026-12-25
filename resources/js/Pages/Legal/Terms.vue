<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import type { TermsPageProps } from '@/types';

withDefaults(defineProps<TermsPageProps>(), {
    version: '2026-12-23',
    contactEmail: '',
});
</script>

<template>
    <Head title="Terms of Use" />
    <AppShell>
        <article class="legal">
            <header>
                <Logo word />
                <h1>Terms of Use</h1>
                <p>Version {{ version }} &middot; Last updated for this version: {{ version }}</p>
            </header>

            <section>
                <h2>Joining a city file</h2>
                <p>By joining, you confirm that the business name, WhatsApp number and email you submit are accurate and that you have the right to share them for this purpose. Each city file has an admin-set target; joining does not guarantee a specific number of views, customers or downloads.</p>
            </section>

            <section>
                <h2>How files are released</h2>
                <p>Participants are collected until the file&rsquo;s target is reached. An admin then reviews the completed file and decides when to release it for download. Completed files may be downloaded by participants in that city file.</p>
            </section>

            <section>
                <h2>Acceptable use</h2>
                <p>Do not submit another person&rsquo;s number without permission, impersonate a business, spam participants, harass anyone who contacts you, or try to bypass rate limits and admin controls. We may remove entries or suspend listings that break these rules.</p>
            </section>

            <section>
                <h2>WhatsApp and third parties</h2>
                <p>FindMe is not WhatsApp. WhatsApp groups, the WhatsApp app and mobile networks are third-party services with their own terms. Availability of group invites and downloads can change without notice.</p>
            </section>

            <section>
                <h2>Business directory</h2>
                <p>If you add a business listing, you are responsible for the accuracy of the listing and for having permission to publish its phone, WhatsApp number, address and photos. Admins may suspend or remove listings that are inaccurate or harmful.</p>
            </section>

            <section>
                <h2>Changes and contact</h2>
                <p>We may update these terms and will use the version you accepted at join time as your acceptance record. Questions about these terms can be sent to <span v-if="contactEmail"><b>{{ contactEmail }}</b></span><span v-else>our contact address shown in the app</span>.</p>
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

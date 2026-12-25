<script setup lang="ts">
import { reactive, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import type { CitySummary } from '@/types';
import { Download, MapPin, MessageCircle, Plus, Rocket, Save, Sparkles } from 'lucide-vue-next';

const props = withDefaults(
    defineProps<{ cities?: CitySummary[]; fallbackWhatsappUrl?: string | null }>(),
    {
        cities: () => [],
        fallbackWhatsappUrl: null,
    },
);

const DEFAULT_TARGET = 1000;
const targetOf = (c: CitySummary) => c.target ?? DEFAULT_TARGET;
const isFull = (c: CitySummary) => c.count >= targetOf(c);
const canStart = (c: CitySummary) => !c.fileId || !!c.releasedAt;
const statusOf = (c: CitySummary) => (c.releasedAt ? 'Released' : isFull(c) ? 'Full — awaiting release' : 'Collecting');

const targets = reactive<Record<string, number>>({});
const waLinks = reactive<Record<string, string>>({});

watch(
    () => props.cities,
    (cities) => {
        for (const c of cities) {
            targets[c.name] = targetOf(c);
            waLinks[c.name] = c.whatsappGroupUrl ?? '';
        }
    },
    { immediate: true },
);

const cityForm = useForm({ name: '' });
const waForm = useForm({ city: '', whatsapp_group_url: '' });

const setTarget = (city: string) => router.post('/admin/files/target', { city, target: targets[city] }, { preserveScroll: true });
const release = (city: string) => router.post('/admin/files/release', { city }, { preserveScroll: true });
const startNew = (city: string) => router.post('/admin/files/new', { city, target: targets[city] }, { preserveScroll: true });
const exportVcf = (city: string) => router.post('/admin/files/export', { city });
const saveWhatsapp = (city: string) => {
    waForm.city = city;
    waForm.whatsapp_group_url = waLinks[city] ?? '';
    waForm.post('/admin/cities/whatsapp-group-link', { preserveScroll: true, preserveState: true });
};
const addCity = () => cityForm.post('/admin/cities', { preserveScroll: true, onSuccess: () => cityForm.reset('name') });
</script>

<template>
    <Head title="Admin contact files" />
    <AdminLayout title="Contact files">
        <div class="adm-stack">
            <section class="adm-panel soft add-city">
                <h2><MapPin class="h-icon" aria-hidden="true" /> Add a city</h2>
                <p class="adm-muted">New cities appear on the public Contact files page straight away.</p>
                <form class="adm-row" @submit.prevent="addCity">
                    <label class="adm-field grow">City name
                        <input v-model="cityForm.name" required placeholder="e.g. Owerri" />
                    </label>
                    <button class="fm-btn g add-btn" :disabled="cityForm.processing"><Plus class="btn-icon" aria-hidden="true" />Add city</button>
                </form>
                <p v-if="cityForm.errors.name" class="adm-error" role="alert">{{ cityForm.errors.name }}</p>
            </section>

            <p class="fallback-note">
                <MessageCircle class="h-icon" aria-hidden="true" />
                Each city has its own WhatsApp group link. A city without a link uses the fallback
                <span v-if="fallbackWhatsappUrl" class="adm-mono">{{ fallbackWhatsappUrl }}</span>
                <span v-else>set in your environment file</span>.
            </p>

            <div class="files">
                <section v-for="c in cities" :key="c.name" class="adm-panel file-card">
                    <div class="file-head">
                        <div>
                            <h2>{{ c.name }}</h2>
                            <p class="adm-muted">{{ c.fileId ? `File #${c.fileNumber ?? ''}` : 'No file yet' }} &middot; {{ c.count }} / {{ targetOf(c) }}</p>
                        </div>
                        <span class="adm-badge" :class="{ y: isFull(c) && !c.releasedAt, g: !!c.releasedAt }">{{ statusOf(c) }}</span>
                    </div>

                    <label class="adm-field">WhatsApp group link for {{ c.name }}
                        <input v-model="waLinks[c.name]" type="url" placeholder="https://chat.whatsapp.com/..." />
                    </label>
                    <p v-if="waForm.city === c.name && waForm.errors.whatsapp_group_url" class="adm-error" role="alert">{{ waForm.errors.whatsapp_group_url }}</p>
                    <div class="adm-row">
                        <button class="fm-btn g" :disabled="waForm.processing" @click="saveWhatsapp(c.name)">
                            <Save class="btn-icon" aria-hidden="true" />Save WhatsApp link
                        </button>
                        <span class="adm-muted">{{ c.whatsappGroupUrl ? 'This link is live for ' + c.name : 'No link set for this city yet' }}</span>
                    </div>

                    <hr />

                    <label class="adm-field">Target amount for batch {{ c.fileNumber ?? 1 }}
                        <input v-model.number="targets[c.name]" type="number" min="1" max="100000" />
                    </label>

                    <div class="adm-row">
                        <button class="fm-btn" :disabled="!!c.releasedAt || !targets[c.name]" @click="setTarget(c.name)">Save target</button>
                        <button class="fm-btn g" :disabled="!!c.releasedAt || !isFull(c)" @click="release(c.name)"><Rocket class="btn-icon" aria-hidden="true" />Release VCF</button>
                        <button class="fm-btn" :disabled="!canStart(c)" @click="startNew(c.name)"><Sparkles class="btn-icon" aria-hidden="true" />{{ c.fileId ? 'Start next batch' : 'Create file' }}</button>
                        <button class="fm-btn" :disabled="!c.fileId" @click="exportVcf(c.name)"><Download class="btn-icon" aria-hidden="true" />Export VCF</button>
                    </div>

                    <a v-if="c.downloadUrl" class="download-link" :href="c.downloadUrl" download>Public download is live for this file</a>
                </section>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.add-city {
    max-width: 720px;
    display: grid;
    gap: 8px
}

.h-icon {
    width: 18px;
    height: 18px;
    vertical-align: -3px;
    margin-right: 4px
}

.grow {
    flex: 1;
    min-width: 200px
}

.add-btn {
    align-self: end;
    margin-bottom: 2px
}

.btn-icon {
    width: 16px;
    height: 16px;
    vertical-align: -3px;
    margin-right: 5px
}

.fallback-note {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin: 0;
    color: #333;
    font-size: .92rem
}

.files {
    display: grid;
    gap: 18px
}

.file-card {
    display: grid;
    gap: 12px
}

.file-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    flex-wrap: wrap
}

.file-head h2 {
    margin: 0;
    font-size: 1.35rem
}

.file-head p {
    margin: 4px 0 0
}

hr {
    border: 0;
    border-top: 1px dashed #bbb;
    margin: 4px 0
}

.download-link {
    font-weight: 900;
    color: #128C4B
}

@media(min-width:1180px) {
    .files {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start
    }
}
</style>

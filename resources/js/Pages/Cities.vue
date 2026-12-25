<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import type { CitiesPageProps, CitySummary } from '@/types';

const DEFAULT_TARGET = 1000;
const targetOf = (c: CitySummary) => c.target ?? DEFAULT_TARGET;
const isFull = (c: CitySummary) => c.count >= targetOf(c);
const spotsLeft = (c: CitySummary) => Math.max(0, targetOf(c) - c.count);
const progress = (c: CitySummary) => Math.min(100, (c.count / targetOf(c)) * 100);

withDefaults(defineProps<CitiesPageProps>(), {
    cities: () => [
        { name: 'Onitsha', count: 864 }, { name: 'Awka', count: 612 }, { name: 'Nnewi', count: 437 },
        { name: 'Asaba', count: 1000 }, { name: 'Enugu', count: 291 }, { name: 'Port Harcourt', count: 548 }]
});
const city = ref<CitySummary | null>(null);
const form = useForm({ city: '', business_name: '', whatsapp: '', email: '', consent: false, privacy_policy: false, terms: false });
const open = (c: CitySummary) => { form.reset(); form.clearErrors(); form.city = c.name; city.value = c; };

// Keep counts fresh without reloading the page.
let poll: ReturnType<typeof setInterval> | null = null;
const refresh = () => {
    if (document.visibilityState !== 'visible' || form.processing) return;
    router.reload({ only: ['cities'] });
};
onMounted(() => { poll = setInterval(refresh, 5000); });
onBeforeUnmount(() => { if (poll) clearInterval(poll); });
</script>

<template>

    <Head title="Contact files" />
    <AppShell>
        <header>
            <Logo word />
            <h1>Which city should see your status?</h1>
            <p>Free city contact files. Each admin sets the target for their file.</p>
        </header>
        <ul>
            <li v-for="(c, i) in cities" :key="c.name" :style="{ '--i': i }">
                <div>
                    <p>
                    <h3>{{ c.name }}</h3><span>{{ c.count }} / {{ targetOf(c) }}</span></p>
                    <div class="bar"><i :class="{ full: isFull(c) }" :style="{ width: progress(c) + '%' }"></i>
                    </div>
                </div>
                <button class="fm-btn" :class="{ k: isFull(c) }" :disabled="isFull(c)" @click="open(c)">{{
                    isFull(c) ? 'Full' : 'Join' }}</button>
                <a v-if="c.downloadUrl" class="fm-btn g download-btn" :href="c.downloadUrl" download>Download released VCF</a>
            </li>
        </ul>
        <Transition name="up">
            <div v-if="city" class="sheet" role="dialog" aria-modal="true" @keydown.esc="city = null">
                <div class="top">
                    <div class="row">
                        <Logo bg="#000" fg="#fff" dot="#FFC629" /><button @click="city = null">Close</button>
                    </div>
                    <h1>Join {{ city.name }}</h1>
                    <p><b class="num">{{ spotsLeft(city) }}</b> spots left in this file</p>
                </div>
                <form @submit.prevent="form.post('/join', { onSuccess: () => (city = null) })">
                    <label>Business name<input v-model="form.business_name" required
                            placeholder="Ada Fabrics" /></label>
                    <label>WhatsApp number<input v-model="form.whatsapp" type="tel" required
                            placeholder="0803 000 0000" /></label>
                    <label>Email for confirmation<input v-model="form.email" type="email" required
                            placeholder="you@example.com" /></label>
                    <b>How others will save you</b>
                    <div class="preview">{{ form.business_name || 'Ada Fabrics' }} (FindMe)<br />{{ form.whatsapp ||
                        '0803 000 0000' }}</div>
                    <label class="check"><input v-model="form.consent" type="checkbox" required />Share my name and
                        number with people in this {{ city.name }} file, and email me my waitlist confirmation.</label>
                    <label class="check"><input v-model="form.privacy_policy" type="checkbox" required />I have read and agree to the <a href="/privacy" target="_blank" rel="noopener">Privacy Policy</a>.</label>
                    <label class="check"><input v-model="form.terms" type="checkbox" required />I agree to the <a href="/terms" target="_blank" rel="noopener">Terms of Use</a>.</label>
                    <p v-for="e in form.errors" :key="e" role="alert">{{ e }}</p>
                    <button class="fm-btn k" :disabled="form.processing">Join the {{ city.name }} file</button>
                </form>
            </div>
        </Transition>
    </AppShell>
</template>

<style scoped>
header {
    padding: 22px 24px 0
}

header h1 {
    font-size: 2.3rem;
    margin: 22px 0 10px
}

ul {
    padding: 0 24px
}

li {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    align-items: center;
    padding: 18px 0;
    border-bottom: 1px solid #ddd;
    animation: in .6s calc(var(--i)*70ms) both
}

li>div {
    flex: 1
}

.download-btn {
    flex-basis: 100%;
    text-align: center
}

li p {
    display: flex;
    justify-content: space-between;
    margin: 0 0 8px
}

h3 {
    font-size: 1.35rem
}

.bar {
    height: 10px;
    background: #e8eeea
}

i {
    display: block;
    height: 100%;
    background: var(--g);
    animation: grow 1s cubic-bezier(.2, .8, .2, 1) both;
    transform-origin: left
}

i.full {
    background: #000
}

@keyframes grow {
    from {
        transform: scaleX(0)
    }
}

@keyframes in {
    from {
        opacity: 0;
        transform: perspective(600px) rotateX(-35deg) translateY(16px)
    }
}

.sheet {
    position: fixed;
    inset: 0;
    max-width: 480px;
    margin: auto;
    background: #fff;
    overflow: auto;
    z-index: 20
}

.top {
    background: var(--g);
    padding: 28px 24px
}

.top h1 {
    font-size: 2.7rem;
    margin-top: 20px
}

.row {
    display: flex;
    justify-content: space-between;
    font-weight: 700
}

.num {
    font-size: 4rem;
    margin-right: 12px
}

form {
    display: grid;
    gap: 16px;
    padding: 24px
}

label {
    display: grid;
    gap: 8px;
    font-weight: 700
}

input:not([type=checkbox]) {
    border: 2px solid #000;
    border-radius: 6px;
    padding: 16px;
    font-weight: 400
}

.check {
    display: flex;
    gap: 12px;
    font-weight: 400;
    align-items: center
}

.preview {
    background: #f0f4f1;
    border-radius: 32px 32px 32px 6px;
    padding: 18px 24px;
    font-weight: 700
}

.up-enter-active,
.up-leave-active {
    transition: transform .45s cubic-bezier(.2, .8, .2, 1)
}

.up-enter-from,
.up-leave-to {
    transform: translateY(100%)
}
</style>

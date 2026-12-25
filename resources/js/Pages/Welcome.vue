<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Logo from '@/Components/FindMe/Logo.vue';
import CookieConsent from '@/Components/FindMe/CookieConsent.vue';
import Backdrop3D from '@/Components/FindMe/Backdrop3D.vue';
import TypewriterText from '@/Components/FindMe/TypewriterText.vue';
import {
    ArrowRight, ChevronDown, Download, Eye, FileText, Info, LogIn, MapPin,
    Plus, Search, ShieldCheck, Sparkles, Store, UserPlus, Users,
} from 'lucide-vue-next';

const stage = ref<HTMLElement | null>(null);
const onStageMove = (e: PointerEvent) => {
    const el = stage.value;
    if (!el) return;
    const r = el.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - 0.5;
    const y = (e.clientY - r.top) / r.height - 0.5;
    el.style.setProperty('--ry', `${x * 18}deg`);
    el.style.setProperty('--rx', `${-y * 12}deg`);
};
const resetTilt = () => {
    stage.value?.style.setProperty('--rx', '0deg');
    stage.value?.style.setProperty('--ry', '0deg');
};

const cards = [['Ada Fabrics', 'Onitsha, saved you back', '#25D366'], ['Mama Nkechi Kitchen', 'Catering in Fegge', '#FFC629'], ['Stitch by Chidi', 'Tailoring in Odoakpu', '#fff']];

// Cities on the landing page
const props = withDefaults(defineProps<{ cities?: { name: string; count?: number; target?: number }[] }>(), {
    cities: () => [],
});

const fallbackCities = [
    { name: 'Onitsha', count: 864 }, { name: 'Awka', count: 612 }, { name: 'Nnewi', count: 437 },
    { name: 'Asaba', count: 1000 }, { name: 'Enugu', count: 291 }, { name: 'Port Harcourt', count: 548 },
];

const cityList = computed(() => (props.cities.length ? props.cities : fallbackCities));
const palettes = ['#25D366', '#FFC629', '#ffffff', '#bff0d4', '#ffe7a3', '#dbe8ff'];
const accentFor = (i: number) => palettes[i % palettes.length];

const tiltOf = (e: PointerEvent) => {
    const el = e.currentTarget as HTMLElement;
    const r = el.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width;
    const y = (e.clientY - r.top) / r.height;
    el.style.setProperty('--ry', `${(x - 0.5) * 22}deg`);
    el.style.setProperty('--rx', `${(0.5 - y) * 16}deg`);
    el.style.setProperty('--mx', `${x * 100}%`);
    el.style.setProperty('--my', `${y * 100}%`);
};

const resetTiltOf = (e: PointerEvent) => {
    const el = e.currentTarget as HTMLElement;
    el.style.setProperty('--rx', '0deg');
    el.style.setProperty('--ry', '0deg');
};

// Typewriter headline cycling through the available cities
const typedCity = ref('');
let typeTimer: ReturnType<typeof setTimeout> | null = null;

const startCityTypewriter = () => {
    const names = cityList.value.map((c) => c.name);
    if (!names.length) return;

    if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
        typedCity.value = names[0];
        return;
    }

    let index = 0;
    let chars = 0;
    let deleting = false;

    const tick = () => {
        const word = names[index % names.length];
        if (!deleting) {
            chars++;
            typedCity.value = word.slice(0, chars);
            if (chars >= word.length) {
                deleting = true;
                typeTimer = setTimeout(tick, 1500);
                return;
            }
            typeTimer = setTimeout(tick, 85);
            return;
        }

        chars--;
        typedCity.value = word.slice(0, chars);
        if (chars <= 0) {
            deleting = false;
            index = (index + 1) % names.length;
            typeTimer = setTimeout(tick, 360);
            return;
        }
        typeTimer = setTimeout(tick, 45);
    };

    tick();
};

const steps = [
    {
        icon: UserPlus,
        title: '1. Join your city file',
        text: 'Add your business name, WhatsApp number and email, then accept the Privacy Policy and Terms of Use.',
        background: '#ffffff',
    },
    {
        icon: Download,
        title: '2. Wait for the target',
        text: 'Each file has an admin-set target. When it is reached, an admin reviews and releases the completed VCF for download.',
        background: '#25D366',
    },
    {
        icon: Eye,
        title: '3. Get seen',
        text: 'Participants save the released contacts and see your WhatsApp statuses — more views, more customers in your city.',
        background: '#FFC629',
    },
];

const faqs = [
    {
        q: 'Is FindMe free?',
        a: 'Yes. Joining a city contact file and browsing the business directory are free. Businesses can also list themselves in the directory.',
    },
    {
        q: 'Do I need an account to join a city file?',
        a: 'No account is needed. You only provide your business name, WhatsApp number and email, tick the sharing consent, Privacy Policy and Terms of Use boxes, and keep your private confirmation link.',
    },
    {
        q: 'When can I download the contacts?',
        a: 'Downloads stay locked until the file reaches the admin-set target and an admin releases it. After release, a download button appears on the city card and your private page unlocks.',
    },
    {
        q: 'Who can see my number?',
        a: 'Only participants in the same city file, through the released VCF. Your email address is never included in the VCF — it is only used for your confirmation email.',
    },
    {
        q: 'Can the admin change the target or WhatsApp link?',
        a: 'Yes. Admins can set each file’s target amount and update the WhatsApp group invite link from the admin panel before releasing a completed file.',
    },
    {
        q: 'How do I remove my details?',
        a: 'Contact us with the business name and WhatsApp number you joined with and we will remove you from future downloads. Copies already downloaded to people’s phones cannot be recalled.',
    },
];

const openFaq = ref<number | null>(0);
const toggleFaq = (i: number) => { openFaq.value = openFaq.value === i ? null : i; };

let observer: IntersectionObserver | null = null;
let cityPoll: ReturnType<typeof setInterval> | null = null;
onMounted(() => {
    document.documentElement.classList.add('js-reveal');
    cityPoll = setInterval(() => {
        if (document.visibilityState === 'visible') {
            router.reload({ only: ['cities'] });
        }
    }, 5000);
    observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('in');
                observer?.unobserve(entry.target);
            }
        }
    }, { threshold: 0.12 });
    document.querySelectorAll('[data-reveal]').forEach((el) => observer?.observe(el));
});
onMounted(() => {
    startCityTypewriter();
});
onBeforeUnmount(() => {
    observer?.disconnect();
    if (typeTimer) clearTimeout(typeTimer);
    if (cityPoll) clearInterval(cityPoll);
});
</script>
<template>

    <Head title="Your next customer is in your city" />
    <div class="fm page">
        <Backdrop3D />
        <nav>
            <Logo word />
            <div>
                <Link href="/cities"><Users class="nav-icon" aria-hidden="true" />Contact files</Link>
                <Link href="/directory"><Store class="nav-icon" aria-hidden="true" />Directory</Link>
                <a href="#faq"><Info class="nav-icon" aria-hidden="true" />FAQ</a>
                <Link href="/login"><LogIn class="nav-icon" aria-hidden="true" />Sign in</Link>
                <Link href="/register" class="fm-btn g"><Plus class="nav-icon" aria-hidden="true" />Add business</Link>
            </div>
        </nav>
        <main>
            <section>
                <h1>Your next customer is already in your city.</h1>
                <p>Join a free city contact file, grow your WhatsApp status views and get found in the directory.</p>
                <Link href="/cities" class="fm-btn g"><MapPin class="nav-icon" aria-hidden="true" />Join my city</Link>
                <Link href="/directory" class="fm-btn"><Search class="nav-icon" aria-hidden="true" />Find a business</Link>
            </section>
            <div ref="stage" class="stage" @pointermove="onStageMove" @pointerleave="resetTilt">
                <div v-for="(c, i) in cards" :key="c[0]" class="card" :style="{ background: c[2], '--i': i }">
                    <h3>{{ c[0] }}</h3><small>{{ c[1] }}</small>
                </div>
            </div>
        </main>

        <section id="cities" class="section cities-section" data-reveal>
            <p class="eyebrow"><MapPin aria-hidden="true" /> Available cities</p>
            <h2 class="cities-title">
                <span>Find customers in</span>
                <span class="typed-wrap"><span class="typed">{{ typedCity }}</span><i class="typed-caret" aria-hidden="true"></i></span>
            </h2>
            <p class="cities-sub">Each city has its own free contact file. Pick yours, join, and get seen by customers on WhatsApp.</p>
            <div class="city-grid">
                <div v-for="(c, i) in cityList" :key="c.name" class="city-slot" :style="{ '--i': i, '--accent': accentFor(i) }">
                    <Link
                        href="/cities"
                        class="city-card"
                        :aria-label="`Open the ${c.name} contact file`"
                        @pointermove="tiltOf"
                        @pointerleave="resetTiltOf"
                    >
                        <span class="city-sheen" aria-hidden="true"></span>
                        <span class="city-top">
                            <span class="city-pin"><MapPin aria-hidden="true" /></span>
                            <span class="city-count">{{ (c.count ?? 0).toLocaleString() }} joined</span>
                        </span>
                        <h3 class="city-name"><TypewriterText :text="c.name" :delay="i * 220" /></h3>
                        <span class="city-foot">Open contact file <ArrowRight aria-hidden="true" /></span>
                    </Link>
                </div>
            </div>
        </section>

        <section id="how" class="section" data-reveal>
            <p class="eyebrow"><Sparkles aria-hidden="true" /> How it works</p>
            <h2>From joining to being seen, in three steps</h2>
            <div class="steps">
                <article v-for="s in steps" :key="s.title" class="step-card" :style="{ background: s.background }">
                    <component :is="s.icon" class="step-icon" aria-hidden="true" />
                    <h3>{{ s.title }}</h3>
                    <p>{{ s.text }}</p>
                </article>
            </div>
        </section>

        <section id="faq" class="section faq-section" data-reveal>
            <p class="eyebrow"><Info aria-hidden="true" /> FAQ</p>
            <h2>Frequently asked questions</h2>
            <div class="faq-list">
                <div v-for="(f, i) in faqs" :key="f.q" class="faq-item" :class="{ open: openFaq === i }">
                    <button type="button" class="faq-q" :aria-expanded="openFaq === i" @click="toggleFaq(i)">
                        <span>{{ f.q }}</span>
                        <ChevronDown class="faq-chevron" aria-hidden="true" />
                    </button>
                    <p v-if="openFaq === i" class="faq-a">{{ f.a }}</p>
                </div>
            </div>
        </section>

        <section id="legal" class="section" data-reveal>
            <p class="eyebrow"><ShieldCheck aria-hidden="true" /> Your protection</p>
            <h2>Clear rules before you share</h2>
            <div class="legal-cards">
                <article class="legal-card">
                    <ShieldCheck class="legal-icon" aria-hidden="true" />
                    <h3>Privacy Policy</h3>
                    <p>What we collect, why your name and number are shared with your city file, and how to request removal under the Nigeria Data Protection Act.</p>
                    <Link href="/privacy" class="legal-link">Read the Privacy Policy<ArrowRight class="link-icon" aria-hidden="true" /></Link>
                </article>
                <article class="legal-card">
                    <FileText class="legal-icon" aria-hidden="true" />
                    <h3>Terms of Use</h3>
                    <p>The rules for joining a file, listings, downloads and acceptable use — including how admin-set targets and releases work.</p>
                    <Link href="/terms" class="legal-link">Read the Terms of Use<ArrowRight class="link-icon" aria-hidden="true" /></Link>
                </article>
            </div>
        </section>

        <footer>
            <div class="footer-grid">
                <div class="footer-brand">
                    <Logo word />
                    <p>Free city contact files and a local business directory helping Nigerian businesses grow WhatsApp status views.</p>
                </div>
                <nav class="footer-col" aria-label="Explore">
                    <h3>Explore</h3>
                    <Link href="/cities"><Users aria-hidden="true" />Contact files</Link>
                    <Link href="/directory"><Store aria-hidden="true" />Directory</Link>
                    <Link href="/register"><Plus aria-hidden="true" />Add business</Link>
                </nav>
                <nav class="footer-col" aria-label="Support">
                    <h3>Support</h3>
                    <a href="#how"><Sparkles aria-hidden="true" />How it works</a>
                    <a href="#faq"><Info aria-hidden="true" />FAQ</a>
                    <a href="#legal"><ShieldCheck aria-hidden="true" />Privacy &amp; terms</a>
                </nav>
                <nav class="footer-col" aria-label="Legal">
                    <h3>Legal</h3>
                    <Link href="/privacy"><ShieldCheck aria-hidden="true" />Privacy Policy</Link>
                    <Link href="/terms"><FileText aria-hidden="true" />Terms of Use</Link>
                </nav>
            </div>
            <div class="footer-bar">
                <span>&copy; {{ new Date().getFullYear() }} FindMe. Made for Nigerian businesses.</span>
                <span>Join your city &middot; Save contacts &middot; Get seen</span>
            </div>
        </footer>
        <CookieConsent />
    </div>
</template>

<style scoped>
.page {
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
    position: relative
}

nav,
main,
.section,
footer {
    position: relative;
    z-index: 1
}

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 5vw;
    gap: 12px
}

nav div {
    display: flex;
    gap: 26px;
    align-items: center;
    font-weight: 700
}

nav a,
main a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap
}

.nav-icon {
    width: 18px;
    height: 18px;
    transition: transform .25s cubic-bezier(.2, 1.4, .4, 1)
}

nav a:hover .nav-icon,
main a:hover .nav-icon {
    transform: translateY(-2px) scale(1.2) rotate(-4deg)
}

main {
    flex: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    padding: 0 5vw;
    gap: 24px
}

h1 {
    font-size: clamp(2.6rem, 5.6vw, 5.4rem)
}

p {
    font-size: 1.3rem;
    max-width: 34ch
}

.stage {
    position: relative;
    height: 540px;
    perspective: 900px
}

.card {
    position: absolute;
    width: min(320px, 80%);
    padding: 18px 24px;
    border: 2px solid #000;
    border-radius: 36px 36px 36px 6px;
    box-shadow: 12px 16px 0 #222;
    left: calc(30% - var(--i)*18% + var(--i)*var(--i)*14%);
    top: calc(6% + var(--i)*32%);
    animation: float 5s ease-in-out calc(var(--i)*-1.6s) infinite;
    transition: scale .25s cubic-bezier(.2, 1.4, .4, 1), box-shadow .25s
}

.card:hover {
    animation-play-state: paused;
    scale: 1.06;
    box-shadow: 16px 22px 0 #222
}

@keyframes float {

    0%,
    100% {
        transform: perspective(900px) rotateY(calc(-12deg + var(--ry, 0deg))) rotateX(var(--rx, 0deg)) rotate(-1deg)
    }

    50% {
        transform: perspective(900px) translateY(-14px) rotateY(calc(8deg + var(--ry, 0deg))) rotateX(calc(6deg + var(--rx, 0deg))) rotate(1deg)
    }
}

.section {
    max-width: 1100px;
    width: 100%;
    margin: 0 auto;
    padding: 72px 5vw 8px
}

.section h2 {
    font-size: clamp(1.9rem, 4vw, 3rem);
    margin: 8px 0 26px;
    max-width: 22ch
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-transform: uppercase;
    letter-spacing: .12em;
    font-size: .78rem;
    font-weight: 900;
    color: var(--d);
    margin: 0
}

.eyebrow svg {
    width: 16px;
    height: 16px
}

.cities-section {
    padding-top: 72px
}

.cities-title {
    display: flex;
    flex-wrap: wrap;
    gap: .15em .3em;
    align-items: baseline;
    max-width: none
}

.typed-wrap {
    display: inline-flex;
    align-items: baseline;
    min-width: 5ch
}

.typed {
    color: var(--d);
    text-shadow: 0 1px 0 #fff, 0 8px 18px rgba(7, 94, 84, .28)
}

.typed-caret {
    display: inline-block;
    width: 4px;
    height: .82em;
    margin-left: 4px;
    border-radius: 2px;
    background: var(--d);
    transform: translateY(.08em);
    animation: typed-blink 1s steps(1) infinite
}

@keyframes typed-blink {

    0%,
    49% {
        opacity: 1
    }

    50%,
    100% {
        opacity: 0
    }
}

.cities-sub {
    font-size: 1.05rem;
    max-width: 52ch;
    margin: 0 0 8px;
    color: #333
}

.city-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 26px 22px;
    perspective: 1400px;
    padding: 18px 0 26px
}

.city-slot {
    position: relative;
    perspective: 900px;
    animation: city-rise .8s cubic-bezier(.2, .9, .3, 1) both;
    animation-delay: calc(var(--i) * 90ms)
}

.city-slot::after {
    content: '';
    position: absolute;
    left: 10%;
    right: 10%;
    bottom: -15px;
    height: 18px;
    background: radial-gradient(ellipse at center, rgba(0, 0, 0, .38), transparent 70%);
    filter: blur(6px);
    transition: opacity .35s, transform .35s;
    z-index: 0;
    pointer-events: none
}

.city-slot:has(.city-card:hover)::after {
    opacity: .65;
    transform: scale(1.06)
}

.city-card {
    --rx: 0deg;
    --ry: 0deg;
    --mx: 50%;
    --my: 50%;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 16px;
    min-height: 176px;
    padding: 18px 20px 16px;
    border: 2px solid #000;
    border-radius: 28px 28px 28px 8px;
    background: linear-gradient(145deg, #ffffff 0%, #ffffff 42%, var(--accent) 100%);
    box-shadow:
        0 2px 0 rgba(255, 255, 255, .9) inset,
        0 -3px 0 rgba(0, 0, 0, .12) inset,
        0 9px 0 #12352a,
        0 20px 24px -12px rgba(0, 0, 0, .5),
        0 46px 46px -28px rgba(7, 94, 84, .6);
    transform: rotateX(var(--rx)) rotateY(var(--ry));
    transform-style: preserve-3d;
    transition: transform .4s cubic-bezier(.2, .9, .3, 1), box-shadow .4s;
    will-change: transform;
    overflow: hidden;
    isolation: isolate
}

.city-card:hover {
    box-shadow:
        0 2px 0 rgba(255, 255, 255, .95) inset,
        0 -3px 0 rgba(0, 0, 0, .12) inset,
        0 14px 0 #12352a,
        0 30px 34px -14px rgba(0, 0, 0, .5),
        0 60px 56px -28px rgba(7, 94, 84, .6)
}

.city-sheen {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at var(--mx) var(--my), rgba(255, 255, 255, .95), rgba(255, 255, 255, 0) 58%);
    opacity: 0;
    transition: opacity .35s;
    pointer-events: none;
    z-index: 1
}

.city-card:hover .city-sheen {
    opacity: .75
}

.city-top,
.city-name,
.city-foot {
    position: relative;
    z-index: 2;
    transform-style: preserve-3d
}

.city-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    transform: translateZ(34px)
}

.city-pin {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border: 2px solid #000;
    border-radius: 14px 14px 14px 4px;
    background: #fff;
    box-shadow: 3px 4px 0 #000
}

.city-pin svg {
    width: 20px;
    height: 20px;
    color: var(--d)
}

.city-count {
    border: 2px solid #000;
    border-radius: 999px;
    padding: 4px 10px;
    background: rgba(255, 255, 255, .92);
    font-size: .74rem;
    font-weight: 900;
    white-space: nowrap
}

.city-name {
    font-size: clamp(1.45rem, 2.4vw, 1.9rem);
    line-height: 1.1;
    color: #000;
    transform: translateZ(52px);
    text-shadow: 0 2px 0 rgba(255, 255, 255, .7)
}

.city-foot {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .84rem;
    font-weight: 900;
    color: #0b3d2e;
    transform: translateZ(26px)
}

.city-foot svg {
    width: 15px;
    height: 15px;
    transition: transform .25s cubic-bezier(.2, 1.4, .4, 1)
}

.city-card:hover .city-foot svg {
    transform: translateX(4px) scale(1.15)
}

@keyframes city-rise {
    from {
        opacity: 0;
        transform: translateY(30px) scale(.96)
    }

    to {
        opacity: 1;
        transform: none
    }
}

.steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px
}

.step-card {
    border: 2px solid #000;
    border-radius: 28px 28px 28px 8px;
    padding: 24px;
    box-shadow: 8px 10px 0 #000;
    transition: transform .3s cubic-bezier(.2, 1.4, .4, 1), box-shadow .3s, filter .3s
}

.step-card:hover {
    transform: translateY(-8px) rotate(-1deg);
    box-shadow: 12px 16px 0 #000;
    filter: saturate(1.12)
}

.step-icon {
    width: 34px;
    height: 34px;
    margin-bottom: 12px;
    transition: transform .3s cubic-bezier(.2, 1.4, .4, 1)
}

.step-card:hover .step-icon {
    transform: translateY(-4px) scale(1.18) rotate(-5deg)
}

.step-card h3 {
    font-size: 1.25rem;
    margin-bottom: 8px
}

.step-card p {
    font-size: 1rem;
    max-width: none;
    margin: 0;
    line-height: 1.5
}

.faq-list {
    display: grid;
    gap: 12px;
    max-width: 820px
}

.faq-item {
    border: 2px solid #000;
    border-radius: 20px;
    background: rgba(255, 255, 255, .88);
    overflow: hidden;
    transition: transform .25s cubic-bezier(.2, 1.4, .4, 1), box-shadow .25s
}

.faq-item:hover {
    transform: translateY(-3px);
    box-shadow: 6px 8px 0 #000
}

.faq-q {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: none;
    border: 0;
    font: inherit;
    font-weight: 800;
    text-align: left;
    cursor: pointer
}

.faq-chevron {
    width: 20px;
    height: 20px;
    flex: 0 0 auto;
    transition: transform .3s cubic-bezier(.2, 1.4, .4, 1)
}

.faq-item.open .faq-chevron {
    transform: rotate(180deg)
}

.faq-a {
    margin: 0;
    padding: 0 20px 18px;
    font-size: 1rem;
    line-height: 1.55;
    max-width: none;
    color: #333
}

.legal-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px
}

.legal-card {
    border: 2px solid #000;
    border-radius: 28px 28px 28px 8px;
    background: rgba(255, 255, 255, .9);
    padding: 24px;
    box-shadow: 8px 10px 0 #000;
    transition: transform .3s cubic-bezier(.2, 1.4, .4, 1), box-shadow .3s
}

.legal-card:hover {
    transform: translateY(-6px) rotate(.5deg);
    box-shadow: 12px 16px 0 #000
}

.legal-icon {
    width: 34px;
    height: 34px;
    color: var(--d);
    margin-bottom: 10px;
    transition: transform .3s cubic-bezier(.2, 1.4, .4, 1)
}

.legal-card:hover .legal-icon {
    transform: translateY(-3px) scale(1.15) rotate(-4deg)
}

.legal-card h3 {
    font-size: 1.3rem;
    margin-bottom: 8px
}

.legal-card p {
    font-size: 1rem;
    line-height: 1.55;
    max-width: none;
    margin: 0 0 14px
}

.legal-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-weight: 900;
    color: var(--d)
}

.link-icon {
    width: 17px;
    height: 17px;
    transition: transform .25s cubic-bezier(.2, 1.4, .4, 1)
}

.legal-link:hover .link-icon {
    transform: translateX(4px) scale(1.15)
}

footer {
    margin-top: 72px;
    border-top: 2px solid #000;
    background: rgba(255, 255, 255, .86);
    backdrop-filter: blur(8px)
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr 1fr;
    gap: 28px;
    max-width: 1100px;
    margin: 0 auto;
    padding: 44px 5vw 28px
}

.footer-brand p {
    font-size: 1rem;
    line-height: 1.55;
    max-width: 34ch;
    margin: 12px 0 0
}

.footer-col {
    display: grid;
    gap: 10px;
    align-content: start
}

.footer-col h3 {
    font-size: 1rem;
    margin-bottom: 4px;
    white-space: nowrap
}

.footer-col a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    white-space: nowrap;
    transition: transform .2s cubic-bezier(.2, 1.4, .4, 1)
}

.footer-col a svg {
    width: 17px;
    height: 17px;
    transition: transform .25s cubic-bezier(.2, 1.4, .4, 1)
}

.footer-col a:hover {
    transform: translateX(4px)
}

.footer-col a:hover svg {
    transform: scale(1.2) rotate(-4deg)
}

.footer-bar span {
    white-space: nowrap
}

.footer-bar {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    max-width: 1100px;
    margin: 0 auto;
    padding: 18px 5vw 26px;
    border-top: 1px solid #ddd;
    font-size: .9rem;
    font-weight: 700
}

.js-reveal [data-reveal] {
    opacity: 0;
    transform: translateY(26px);
    transition: opacity .7s ease, transform .7s cubic-bezier(.2, 1.2, .3, 1)
}

.js-reveal [data-reveal].in {
    opacity: 1;
    transform: none
}

@media(max-width:860px) {

    main,
    .steps,
    .legal-cards,
    .footer-grid {
        grid-template-columns: 1fr
    }

    nav div a:not(.fm-btn) {
        display: none
    }

    .stage {
        height: 420px
    }
}
</style>

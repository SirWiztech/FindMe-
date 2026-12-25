<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import Logo from '@/Components/FindMe/Logo.vue';
import Backdrop3D from '@/Components/FindMe/Backdrop3D.vue';
import { Ban, Compass, Home, Search, ShieldAlert, TimerOff } from 'lucide-vue-next';

const props = withDefaults(defineProps<{ status?: number }>(), { status: 404 });

const copy = computed(() => {
    if (props.status === 404) {
        return {
            eyebrow: 'Page not found',
            icon: Compass,
            title: 'This page is not found',
            text: 'The link may be broken, or the page may have moved. Check the address, or start again from the home page.',
        };
    }

    if (props.status === 403) {
        return {
            eyebrow: 'Access blocked',
            icon: Ban,
            title: 'Your access has been blocked',
            text: 'This IP address has been blocked because of suspicious activity. Contact the FindMe admin if you think this is a mistake.',
        };
    }

    if (props.status === 419) {
        return {
            eyebrow: 'Session expired',
            icon: TimerOff,
            title: 'Your session has expired',
            text: 'Refresh the page and try again.',
        };
    }

    if (props.status === 429) {
        return {
            eyebrow: 'Too many requests',
            icon: ShieldAlert,
            title: 'Slow down for a moment',
            text: 'You sent too many requests. Wait a minute, then try again.',
        };
    }

    return {
        eyebrow: 'Error',
        icon: ShieldAlert,
        title: 'Something went wrong',
        text: 'We could not load this page. Please try again in a moment.',
    };
});
</script>

<template>
    <Head :title="copy.title" />
    <div class="fm page">
        <Backdrop3D />
        <nav>
            <Link href="/" aria-label="FindMe home"><Logo word /></Link>
            <div>
                <Link href="/cities">Contact files</Link>
                <Link href="/directory">Directory</Link>
                <Link href="/login">Sign in</Link>
            </div>
        </nav>

        <main>
            <section class="card">
                <p class="eyebrow"><component :is="copy.icon" aria-hidden="true" /> {{ copy.eyebrow }}</p>
                <b class="num code" aria-hidden="true">{{ status }}</b>
                <h1>{{ copy.title }}</h1>
                <p class="copy">{{ copy.text }}</p>
                <div class="actions">
                    <Link href="/" class="fm-btn g"><Home class="btn-icon" aria-hidden="true" />Go home</Link>
                    <Link href="/directory" class="fm-btn"><Search class="btn-icon" aria-hidden="true" />Find a business</Link>
                </div>
            </section>
        </main>

        <footer>
            <span>&copy; {{ new Date().getFullYear() }} FindMe. Made for Nigerian businesses.</span>
            <span>Join your city &middot; Save contacts &middot; Get seen</span>
        </footer>
    </div>
</template>

<style scoped>
.page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    overflow-x: hidden;
    position: relative
}

nav,
main,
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

nav a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap
}

main {
    flex: 1;
    display: grid;
    place-items: center;
    padding: 40px 5vw 64px
}

.card {
    width: min(100%, 620px);
    background: rgba(255, 255, 255, .94);
    border: 2px solid #000;
    border-radius: 36px 36px 36px 8px;
    box-shadow: 12px 16px 0 #000;
    padding: clamp(28px, 5vw, 48px);
    text-align: center;
    display: grid;
    justify-items: center;
    gap: 12px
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

.code {
    display: inline-block;
    font-size: clamp(4rem, 12vw, 7rem);
    line-height: .9;
    color: var(--k);
    background: var(--y);
    border: 2px solid #000;
    border-radius: 28px 28px 28px 6px;
    box-shadow: 6px 8px 0 #000;
    padding: 8px 26px 12px;
    margin: 6px 0;
    transform: rotate(-2deg)
}

h1 {
    font-size: clamp(1.7rem, 4.2vw, 2.6rem);
    margin: 8px 0 0
}

.copy {
    font-size: 1.05rem;
    line-height: 1.55;
    color: #333;
    max-width: 42ch;
    margin: 0
}

.actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px;
    margin-top: 12px
}

.actions a {
    display: inline-flex;
    align-items: center;
    gap: 8px
}

.btn-icon {
    width: 18px;
    height: 18px
}

footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 18px 5vw 26px;
    border-top: 2px solid #000;
    background: rgba(255, 255, 255, .86);
    font-size: .9rem;
    font-weight: 700
}

@media(max-width:640px) {
    nav div a {
        display: none
    }
}
</style>

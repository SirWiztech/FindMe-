<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';

const visible = ref(false);
let showTimer: ReturnType<typeof setTimeout> | null = null;

const isBackgroundVisit = (visit?: { only?: string[] | null; prefetch?: boolean }) => {
    return !!visit && ((visit.only && visit.only.length > 0) || !!visit.prefetch);
};

const onStart = (event: CustomEvent<{ visit?: { only?: string[] | null; prefetch?: boolean } }>) => {
    if (isBackgroundVisit(event.detail?.visit)) return;

    if (showTimer) clearTimeout(showTimer);
    showTimer = setTimeout(() => {
        visible.value = true;
    }, 120);
};

const hide = () => {
    if (showTimer) {
        clearTimeout(showTimer);
        showTimer = null;
    }
    visible.value = false;
};

let removeStart: (() => void) | null = null;
let removeFinish: (() => void) | null = null;
let removeException: (() => void) | null = null;

onMounted(() => {
    removeStart = router.on('start', onStart as never);
    removeFinish = router.on('finish', hide);
    removeException = router.on('exception', hide);
});

onBeforeUnmount(() => {
    removeStart?.();
    removeFinish?.();
    removeException?.();
    if (showTimer) clearTimeout(showTimer);
});
</script>

<template>
    <Transition name="fm-action-loader">
        <div v-if="visible" class="fm-action-preloader" role="status" aria-live="polite" aria-label="Loading">
            <img class="fm-action-logo" src="/findme-icon-green.svg" width="84" height="84" alt="" />
            <span class="fm-action-word">FindMe</span>
            <span class="fm-action-bar" aria-hidden="true"><i></i></span>
        </div>
    </Transition>
</template>

<style scoped>
.fm-action-preloader {
    position: fixed;
    inset: 0;
    z-index: 10000;
    display: grid;
    place-content: center;
    justify-items: center;
    gap: 16px;
    background: #fff
}

.fm-action-logo {
    animation: fm-action-spin 1.8s cubic-bezier(.65, 0, .35, 1) infinite
}

@keyframes fm-action-spin {
    0% {
        transform: rotate(0deg) scale(1)
    }

    50% {
        transform: rotate(180deg) scale(1.07)
    }

    100% {
        transform: rotate(360deg) scale(1)
    }
}

.fm-action-word {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 1.4rem;
    color: #000
}

.fm-action-bar {
    width: 120px;
    height: 8px;
    border: 2px solid #000;
    border-radius: 999px;
    overflow: hidden
}

.fm-action-bar i {
    display: block;
    height: 100%;
    width: 40%;
    background: #25D366;
    animation: fm-action-slide 1.1s ease-in-out infinite
}

@keyframes fm-action-slide {
    0% {
        transform: translateX(-120%)
    }

    100% {
        transform: translateX(320%)
    }
}

.fm-action-loader-enter-active,
.fm-action-loader-leave-active {
    transition: opacity .2s ease
}

.fm-action-loader-enter-from,
.fm-action-loader-leave-to {
    opacity: 0
}

@media(prefers-reduced-motion:reduce) {
    .fm-action-logo,
    .fm-action-bar i {
        animation: none
    }
}
</style>

<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = withDefaults(defineProps<{ text: string; delay?: number; speed?: number }>(), {
    delay: 0,
    speed: 70,
});

const el = ref<HTMLElement | null>(null);
const shown = ref('');
const done = ref(false);

let startTimer: ReturnType<typeof setTimeout> | null = null;
let tickTimer: ReturnType<typeof setTimeout> | null = null;
let observer: IntersectionObserver | null = null;
let started = false;

const start = () => {
    if (started) return;
    started = true;

    if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
        shown.value = props.text;
        done.value = true;
        return;
    }

    let i = 0;
    startTimer = setTimeout(() => {
        const tick = () => {
            i++;
            shown.value = props.text.slice(0, i);
            if (i >= props.text.length) {
                done.value = true;
                return;
            }
            tickTimer = setTimeout(tick, props.speed);
        };
        tick();
    }, props.delay);
};

onMounted(() => {
    if (typeof IntersectionObserver === 'undefined' || !el.value) {
        start();
        return;
    }
    observer = new IntersectionObserver(
        (entries) => {
            if (entries.some((e) => e.isIntersecting)) {
                start();
                observer?.disconnect();
            }
        },
        { threshold: 0.4 },
    );
    observer.observe(el.value);
});

onBeforeUnmount(() => {
    observer?.disconnect();
    if (startTimer) clearTimeout(startTimer);
    if (tickTimer) clearTimeout(tickTimer);
});
</script>

<template>
    <span ref="el" class="typewriter" :aria-label="text">
        <span class="tw-text" aria-hidden="true">{{ shown }}</span>
        <i class="tw-caret" :class="{ done }" aria-hidden="true"></i>
    </span>
</template>

<style scoped>
.typewriter {
    display: inline-flex;
    align-items: baseline;
    white-space: nowrap;
}

.tw-text {
    white-space: pre;
}

.tw-caret {
    display: inline-block;
    width: 0.09em;
    min-width: 2px;
    height: 0.86em;
    margin-left: 0.06em;
    background: currentColor;
    border-radius: 2px;
    transform: translateY(0.06em);
    animation: tw-blink 1s steps(1) infinite;
}

@keyframes tw-blink {
    0%,
    49% {
        opacity: 1;
    }

    50%,
    100% {
        opacity: 0;
    }
}

@media (prefers-reduced-motion: reduce) {
    .tw-caret {
        animation: none;
    }
}
</style>

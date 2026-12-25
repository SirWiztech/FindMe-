<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { CircleCheckBig, Info, TriangleAlert, X } from 'lucide-vue-next';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import type { PageProps, ToastNotification } from '@/types';

const page = usePage<PageProps>();
const toast = ref<ToastNotification | null>(null);
let timer: number | undefined;
let lastShownId: string | null = null;

const close = () => {
    toast.value = null;
    window.clearTimeout(timer);
};

const show = (next?: ToastNotification | null) => {
    if (!next?.title) return;

    const id = next.id ?? `${next.title}:${next.message ?? ''}`;
    if (id === lastShownId) return;
    lastShownId = id;

    toast.value = next;
    window.clearTimeout(timer);
    timer = window.setTimeout(close, 4500);
};

watch(() => page.props.toast ?? null, show, { immediate: true });
onBeforeUnmount(() => window.clearTimeout(timer));

const tone = computed(() => toast.value?.type ?? 'success');
const icon = computed(() => (tone.value === 'error' ? TriangleAlert : tone.value === 'info' ? Info : CircleCheckBig));
</script>

<template>
    <Transition name="toast">
        <aside v-if="toast" class="toast" :class="tone" role="status" aria-live="polite">
            <span class="toast-icon" aria-hidden="true">
                <component :is="icon" />
            </span>
            <div class="toast-copy">
                <strong>{{ toast.title }}</strong>
                <p v-if="toast.message">{{ toast.message }}</p>
            </div>
            <button type="button" class="toast-close" aria-label="Dismiss notification" @click="close">
                <X aria-hidden="true" />
            </button>
            <span class="toast-bar" aria-hidden="true" :key="toast.id ?? toast.title" />
        </aside>
    </Transition>
</template>

<style scoped>
.toast {
    position: fixed;
    top: 18px;
    right: 18px;
    z-index: 10000;
    width: min(370px, calc(100vw - 36px));
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px 44px 17px 16px;
    border: 2px solid #000;
    border-radius: 22px 22px 22px 6px;
    background: #fff;
    box-shadow: 7px 8px 0 #000;
    overflow: hidden
}

.toast-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 auto;
    display: grid;
    place-items: center;
    border: 2px solid #000;
    border-radius: 14px 14px 14px 4px;
    background: var(--g, #25D366)
}

.toast.error .toast-icon {
    background: #ffd6d6
}

.toast.info .toast-icon {
    background: var(--y, #FFC629)
}

.toast-icon svg {
    width: 22px;
    height: 22px
}

.toast-copy {
    flex: 1 1 auto;
    min-width: 0
}

.toast-copy strong {
    display: block;
    font-size: 1rem;
    font-weight: 900;
    line-height: 1.25
}

.toast-copy p {
    margin: 3px 0 0;
    font-size: .88rem;
    line-height: 1.45;
    color: #333
}

.toast-close {
    position: absolute;
    top: 9px;
    right: 9px;
    width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    border: 2px solid #000;
    border-radius: 999px;
    background: #fff;
    cursor: pointer;
    transition: background .2s, transform .2s cubic-bezier(.2, 1.4, .4, 1)
}

.toast-close:hover {
    background: var(--y, #FFC629);
    transform: rotate(90deg)
}

.toast-close svg {
    width: 15px;
    height: 15px
}

.toast-bar {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 5px;
    background: #25D366;
    transform-origin: left;
    animation: toast-shrink 4.5s linear forwards
}

.toast.error .toast-bar {
    background: #b00020
}

.toast.info .toast-bar {
    background: var(--y, #FFC629)
}

@keyframes toast-shrink {
    from { transform: scaleX(1) }
    to { transform: scaleX(0) }
}

.toast-enter-active,
.toast-leave-active {
    transition: transform .4s cubic-bezier(.2, .9, .3, 1.2), opacity .3s ease
}

.toast-enter-from,
.toast-leave-to {
    transform: translateX(115%) rotate(2deg);
    opacity: 0
}

@media (prefers-reduced-motion: reduce) {
    .toast-bar { animation: none }
    .toast-enter-active,
    .toast-leave-active { transition: opacity .2s ease }
}
</style>

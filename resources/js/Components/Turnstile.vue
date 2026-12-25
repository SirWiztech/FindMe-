<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

type TurnstileApi = {
    render: (el: HTMLElement, opts: Record<string, unknown>) => string;
    reset: (id?: string) => void;
    remove: (id?: string) => void;
};

const props = withDefaults(defineProps<{ sitekey: string; action?: string }>(), {
    action: '',
});

const emit = defineEmits<{
    success: [token: string];
    error: [];
    expire: [];
}>();

const container = ref<HTMLElement | null>(null);
let widgetId: string | null = null;
const api = () => (window as unknown as { turnstile?: TurnstileApi }).turnstile;

const renderWidget = () => {
    const t = api();
    if (!t || !container.value || widgetId) return;

    widgetId = t.render(container.value, {
        sitekey: props.sitekey,
        action: props.action || undefined,
        theme: 'light',
        callback: (token: string) => emit('success', token),
        'error-callback': () => emit('error'),
        'expired-callback': () => emit('expire'),
    });
};

onMounted(() => {
    if (api()) {
        renderWidget();
        return;
    }

    const existing = document.querySelector<HTMLScriptElement>('script[data-turnstile]');
    if (existing) {
        existing.addEventListener('load', renderWidget, { once: true });
        return;
    }

    const script = document.createElement('script');
    script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    script.async = true;
    script.defer = true;
    script.dataset.turnstile = 'true';
    script.onload = renderWidget;
    document.head.appendChild(script);
});

onBeforeUnmount(() => {
    if (widgetId) api()?.remove(widgetId);
    widgetId = null;
});

defineExpose({
    reset() {
        if (widgetId) api()?.reset(widgetId);
    },
});
</script>

<template>
    <div ref="container" class="cf-turnstile" />
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

const props = withDefaults(defineProps<{ fallback?: string; label?: string }>(), {
    fallback: '/',
    label: 'Back',
});

const goBack = () => {
    if (window.history.length > 1) {
        window.history.back();
        return;
    }
    router.visit(props.fallback);
};
</script>

<template>
    <button type="button" class="fm-back" @click="goBack">
        <ArrowLeft aria-hidden="true" />{{ label }}
    </button>
</template>

<style scoped>
.fm-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    width: fit-content;
    padding: 8px 14px;
    border: 2px solid #000;
    border-radius: 999px;
    background: #fff;
    color: #000;
    font: inherit;
    font-weight: 800;
    font-size: .88rem;
    line-height: 1;
    cursor: pointer;
    box-shadow: 3px 4px 0 #000;
    transition: transform .2s cubic-bezier(.2, 1.4, .4, 1), box-shadow .2s
}

.fm-back:hover {
    transform: translateY(-2px);
    box-shadow: 4px 6px 0 #000
}

.fm-back:active {
    transform: translateY(1px);
    box-shadow: 2px 2px 0 #000
}

.fm-back svg {
    width: 16px;
    height: 16px
}
</style>

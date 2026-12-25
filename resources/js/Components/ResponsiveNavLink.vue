<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { ResponsiveNavLinkProps } from '@/types';

const props = defineProps<ResponsiveNavLinkProps>();

const classes = computed(() =>
    props.active
        ? 'flex w-full items-center gap-2 ps-3 pe-4 py-2 border-l-4 border-indigo-400 text-start text-base font-medium text-indigo-700 bg-indigo-50 focus:outline-none focus:text-indigo-800 focus:bg-indigo-100 focus:border-indigo-700 transition duration-150 ease-in-out'
        : 'flex w-full items-center gap-2 ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out',
);
</script>

<template>
    <Link :href="href" :class="classes">
        <component :is="icon" v-if="icon" class="h-5 w-5 shrink-0" aria-hidden="true" />
        <slot />
    </Link>
</template>

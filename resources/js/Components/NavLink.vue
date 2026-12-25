<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { NavLinkProps } from '@/types';

const props = defineProps<NavLinkProps>();

const classes = computed(() =>
    props.active
        ? 'inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
        : 'inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out',
);
</script>

<template>
    <Link :href="href" :class="classes">
        <component :is="icon" v-if="icon" class="h-4 w-4 shrink-0" aria-hidden="true" />
        <slot />
    </Link>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { DropdownLinkProps } from '@/types';

defineProps<DropdownLinkProps>();
</script>

<template>
    <Link
        :href="href"
        class="flex w-full items-center gap-2 px-4 py-2 text-start text-sm leading-5 text-gray-700 transition duration-150 ease-in-out hover:bg-gray-100 focus:bg-gray-100 focus:outline-none"
    >
        <component :is="icon" v-if="icon" class="h-4 w-4 shrink-0" aria-hidden="true" />
        <slot />
    </Link>
</template>

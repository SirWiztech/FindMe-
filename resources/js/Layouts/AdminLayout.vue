<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ExternalLink, LayoutDashboard, LogOut, MapPin, ShieldAlert, Store, Tags,
} from 'lucide-vue-next';
import Logo from '@/Components/FindMe/Logo.vue';
import BackButton from '@/Components/FindMe/BackButton.vue';

defineProps<{ title: string }>();

const links = [
    { label: 'Overview', href: '/admin', icon: LayoutDashboard },
    { label: 'Contact files', href: '/admin/files', icon: MapPin },
    { label: 'Categories', href: '/admin/categories', icon: Tags },
    { label: 'Directory', href: '/admin/directory', icon: Store },
    { label: 'Security', href: '/admin/security', icon: ShieldAlert },
];

const page = usePage();
const isActive = (href: string) => {
    const url = page.url.split('?')[0];
    return href === '/admin' ? url === '/admin' || url === '/admin/' : url.startsWith(href);
};
</script>

<template>
    <div class="fm admin">
        <aside>
            <Link href="/admin" class="brand" aria-label="FindMe admin"><Logo word /></Link>
            <nav aria-label="Admin sections">
                <Link v-for="l in links" :key="l.href" :href="l.href" :class="{ on: isActive(l.href) }" :aria-current="isActive(l.href) ? 'page' : undefined">
                    <component :is="l.icon" class="nav-icon" aria-hidden="true" />
                    <span>{{ l.label }}</span>
                </Link>
            </nav>
            <div class="side-foot">
                <a href="/" target="_blank" rel="noopener"><ExternalLink class="nav-icon" aria-hidden="true" /><span>View site</span></a>
                <Link href="/logout" method="post" as="button" class="signout"><LogOut class="nav-icon" aria-hidden="true" /><span>Sign out</span></Link>
                <div class="side-back"><BackButton fallback="/admin" /></div>
            </div>
        </aside>
        <main>
            <header class="page-head">
                <h1>{{ title }}</h1>
                <div class="head-actions"><slot name="actions" /></div>
            </header>
            <slot />
        </main>
    </div>
</template>

<style scoped>
.admin {
    display: grid;
    grid-template-columns: 240px minmax(0, 1fr);
    min-height: 100dvh
}

aside {
    background: #000;
    color: #fff;
    padding: 24px 18px;
    display: flex;
    flex-direction: column;
    gap: 26px
}

.brand {
    align-self: flex-start
}

.brand :deep(.fm-logo) {
    background: #fff;
    padding: 8px 10px;
    border-radius: 14px
}

aside nav {
    display: grid;
    gap: 6px
}

aside a,
aside button {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 14px;
    color: #e6f2ea;
    font-weight: 700;
    font-size: .95rem;
    background: none;
    border: 0;
    text-align: left;
    cursor: pointer;
    transition: background .2s, color .2s, transform .2s
}

aside a:hover,
aside button:hover {
    background: #1a1a1a;
    color: #fff;
    transform: translateX(3px)
}

aside a.on {
    background: var(--g);
    color: #000
}

.nav-icon {
    width: 18px;
    height: 18px;
    flex: 0 0 auto
}

.side-foot {
    margin-top: auto;
    display: grid;
    gap: 4px;
    border-top: 1px solid #333;
    padding-top: 14px
}

.signout {
    width: 100%;
    color: #ffb4b4
}

.side-back {
    padding-top: 10px
}

.head-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap
}

main {
    padding: 30px 36px 60px
}

.page-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px
}

.page-head h1 {
    font-size: clamp(1.8rem, 3vw, 2.4rem)
}

@media(min-width:1024px) {
    aside {
        position: sticky;
        top: 0;
        height: 100dvh
    }

    main {
        max-width: 1440px;
        width: 100%;
        margin: 0 auto
    }
}

@media(max-width:820px) {
    .admin {
        grid-template-columns: 1fr
    }

    aside {
        padding: 14px 16px;
        gap: 12px
    }

    aside nav {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding-bottom: 4px
    }

    aside nav a {
        white-space: nowrap;
        padding: 9px 12px
    }

    .side-foot {
        display: flex;
        gap: 8px;
        margin-top: 0;
        padding-top: 0;
        border-top: 0;
        justify-content: flex-end
    }

    .side-foot a,
    .side-foot button {
        padding: 8px 10px
    }

    .side-back {
        display: none
    }

    main {
        padding: 20px 16px 50px
    }
}
</style>

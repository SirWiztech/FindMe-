<script setup lang="ts">
import { computed, ref, type Component } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import type { DirectoryPageProps } from '@/types';
import {
    ArrowRight, Car, Cpu, GraduationCap, HeartPulse, House, LayoutGrid, MapPin, MessageCircle, Phone, Plus,
    SearchX, Shirt, ShoppingBag, Sparkles, Tag, UtensilsCrossed, Wrench,
} from 'lucide-vue-next';

const props = withDefaults(defineProps<DirectoryPageProps>(), {
    city: "Onitsha", businesses: () => [
        { name: 'Mama Nkechi Kitchen', type: 'Catering', group: 'Food', about: 'Small chops, party food', area: 'Fegge' },
        { name: 'Brightline Electricals', type: 'Electrical', group: 'Repairs', about: 'Wiring, solar, repairs', area: 'Woliwo' },
        { name: 'Stitch by Chidi', type: 'Tailoring', group: 'Fashion', about: 'Native wear, alterations', area: 'Odoakpu' }],
    categories: () => [
        { name: 'Food', icon: 'utensils' },
        { name: 'Fashion', icon: 'shirt' },
        { name: 'Repairs', icon: 'wrench' }],
});

const categoryIcons: Record<string, Component> = {
    'layout-grid': LayoutGrid,
    utensils: UtensilsCrossed,
    shirt: Shirt,
    wrench: Wrench,
    'heart-pulse': HeartPulse,
    car: Car,
    'graduation-cap': GraduationCap,
    'shopping-bag': ShoppingBag,
    sparkles: Sparkles,
    home: House,
    cpu: Cpu,
    tag: Tag,
};
const iconFor = (icon?: string | null): Component => categoryIcons[icon ?? 'tag'] ?? Tag;
const filters = computed(() => [{ name: 'All', icon: 'layout-grid' }, ...props.categories]);

const q = ref(''), group = ref('All');
const list = computed(() => props.businesses.filter((b) => (group.value === 'All' || b.group === group.value)
    && `${b.name} ${b.type} ${b.about}`.toLowerCase().includes(q.value.toLowerCase())));
const mapsUrl = (b: { name: string; area: string }) =>
    'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(b.name + ' ' + b.area + ' ' + props.city);
const waUrl = (phone?: string) => (phone ? `https://wa.me/${phone}` : undefined);
</script>
<template>

    <Head title="Directory" />
    <AppShell>
        <header>
            <div>
                <Logo bg="#000" fg="#FFC629" />
                <Link href="/register" class="fm-btn k"><Plus class="chip-icon" aria-hidden="true" />Add business</Link>
            </div>
            <h1>Who do you need in {{ city }}?</h1>
            <input v-model="q" type="search" aria-label="Search businesses" placeholder="Tailor, plumber, caterer" />
        </header>
        <p class="chips"><button v-for="f in filters" :key="f.name" class="fm-btn"
                :class="{ k: group === f.name }" @click="group = f.name">
                <component :is="iconFor(f.icon)" class="chip-icon" aria-hidden="true" />{{ f.name }}
            </button></p>
        <TransitionGroup name="flip" tag="div" class="list">
            <section v-for="b in list" :key="b.name">
                <h3>{{ b.type }}</h3>
                <article>
                    <Link :href="`/business/${b.id ?? 1}`" class="thumb" :aria-label="`View ${b.name}`">
                        <img v-if="b.photo" :src="b.photo" :alt="`${b.name} profile picture`" loading="lazy" />
                        <span v-else aria-hidden="true">{{ b.name.charAt(0).toUpperCase() }}</span>
                    </Link>
                    <div class="info">
                        <Link :href="`/business/${b.id ?? 1}`" class="biz-name">{{ b.name }}</Link>
                        <p class="about">{{ b.about }}</p>
                        <span class="area"><MapPin aria-hidden="true" />{{ b.area }}</span>
                    </div>
                    <div v-if="b.gallery && b.gallery.length" class="gallery" aria-label="Product images">
                        <Link v-for="(item, gi) in b.gallery.slice(0, 3)" :key="item.url" :href="`/business/${b.id ?? 1}`" class="gallery-item">
                            <img :src="item.url" :alt="`${b.name} product image ${gi + 1}`" loading="lazy" />
                            <span v-if="item.amount" class="price">{{ item.amount }}</span>
                        </Link>
                        <Link :href="`/business/${b.id ?? 1}`" class="view-more">
                            View more<ArrowRight aria-hidden="true" />
                        </Link>
                    </div>
                    <div class="cta-row">
                        <a v-if="b.phone" class="cta-icon call" :href="`tel:${b.phone}`" :aria-label="`Call ${b.name}`" :title="`Call ${b.name}`"><Phone aria-hidden="true" /></a>
                        <a class="cta-icon loc" :href="mapsUrl(b)" target="_blank" rel="noopener" :aria-label="`Location of ${b.name}`" :title="`Location of ${b.name}`"><MapPin aria-hidden="true" /></a>
                        <a v-if="b.phone" class="cta-icon chat" :href="waUrl(b.phone)" target="_blank" rel="noopener" :aria-label="`Chat with ${b.name}`" :title="`Chat with ${b.name}`"><MessageCircle aria-hidden="true" /></a>
                    </div>
                </article>
            </section>
        </TransitionGroup>
        <div v-if="!list.length" class="list empty">
            <SearchX aria-hidden="true" />
            <p>No business matches. Try another word or choose All.</p>
        </div>
    </AppShell>
</template>

<style scoped>
header {
    background: var(--y);
    padding: 24px
}

header div {
    display: flex;
    justify-content: space-between;
    align-items: center
}

h1 {
    font-size: 2.3rem;
    margin: 18px 0
}

input {
    width: 100%;
    border: 2px solid #000;
    border-radius: 6px;
    padding: 16px
}

.chips {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding: 18px 24px 10px
}

.chips button {
    padding: 10px 18px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex: 0 0 auto
}

.chip-icon {
    width: 17px;
    height: 17px
}

.chips button:hover {
    transform: translateY(-2px)
}

.empty {
    display: grid;
    justify-items: center;
    gap: 10px;
    text-align: center;
    padding-top: 28px;
    color: #555
}

.empty svg {
    width: 34px;
    height: 34px
}

.list {
    padding: 0 24px
}

h3 {
    border-bottom: 4px solid #000;
    padding: 14px 0 8px
}

article {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #e3e3e3
}

.thumb {
    width: 96px;
    height: 96px;
    flex: 0 0 auto;
    border: 3px solid #000;
    border-radius: 20px 20px 20px 6px;
    overflow: hidden;
    background: var(--y);
    display: grid;
    place-items: center;
    font-weight: 900;
    font-size: 2rem;
    color: #000;
    box-shadow: 4px 5px 0 #000
}

.thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block
}

.info {
    flex: 1 1 160px;
    min-width: 0
}

.biz-name {
    font-weight: 900;
    font-size: 1.05rem;
    display: inline-block
}

.about {
    margin: 2px 0 3px;
    font-size: .9rem;
    line-height: 1.4
}

.area {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: var(--d);
    font-size: .82rem;
    font-weight: 700
}

.area svg {
    width: 14px;
    height: 14px
}

.gallery {
    display: flex;
    align-items: stretch;
    gap: 8px;
    flex: 0 1 auto
}

.gallery-item {
    position: relative;
    width: 118px;
    height: 96px;
    flex: 0 0 auto;
    border: 2px solid #000;
    border-radius: 14px;
    overflow: hidden;
    background: #f0f4f1
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block
}

.price {
    position: absolute;
    left: 5px;
    right: 5px;
    bottom: 5px;
    padding: 3px 7px;
    border-radius: 999px;
    background: rgba(0, 0, 0, .82);
    color: #fff;
    font-size: .68rem;
    font-weight: 800;
    text-align: center;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap
}

.view-more {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 0 12px;
    min-height: 96px;
    border: 2px solid #000;
    border-radius: 14px;
    background: #000;
    color: #fff;
    font-size: .78rem;
    font-weight: 800;
    white-space: nowrap;
    flex: 0 0 auto
}

.view-more svg {
    width: 15px;
    height: 15px
}

.cta-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 0 0 auto;
    margin-left: auto
}

.cta-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border: 2px solid #000;
    border-radius: 999px;
    background: #fff;
    color: #000;
    transition: transform .2s cubic-bezier(.2, 1.4, .4, 1)
}

.cta-icon svg {
    width: 18px;
    height: 18px
}

.cta-icon:hover {
    transform: translateY(-2px)
}

.cta-icon.chat {
    background: var(--g)
}

.cta-icon.loc {
    background: var(--y)
}

@media(max-width:900px) {
    article {
        flex-wrap: wrap
    }

    .info {
        flex: 1 1 calc(100% - 110px)
    }

    .gallery {
        order: 3;
        flex: 1 1 100%;
        overflow-x: auto;
        padding-bottom: 4px
    }

    .cta-row {
        order: 2
    }
}

@media(max-width:480px) {
    .thumb {
        width: 76px;
        height: 76px;
        font-size: 1.6rem
    }

    .info {
        flex: 1 1 calc(100% - 90px)
    }

    .gallery-item {
        width: 96px;
        height: 80px
    }

    .view-more {
        min-height: 80px
    }
}

.area {
    color: var(--d)
}

.flip-enter-active,
.flip-move {
    transition: .4s
}

.flip-enter-from {
    opacity: 0;
    transform: perspective(600px) rotateX(-60deg)
}
</style>

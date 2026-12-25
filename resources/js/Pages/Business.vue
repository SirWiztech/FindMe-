<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import Logo from '@/Components/FindMe/Logo.vue';
import BackButton from '@/Components/FindMe/BackButton.vue';
import { Flag, MessageCircle, Phone } from 'lucide-vue-next';
import type { BusinessPageProps } from '@/types';

const props = withDefaults(defineProps<BusinessPageProps>(), { business: () => ({ id: 1, name: 'Mama Nkechi Kitchen', type: 'Catering', area: 'Fegge', city: 'Onitsha', about: 'Small chops, party jollof and native soups for events. Delivery within Onitsha.' }) });
const report = () => router.post(`/business/${props.business.id}/report`, {}, { preserveScroll: true, onSuccess: () => alert('Thanks. We will review this listing.') });
</script>

<template>

    <Head :title="business.name" />
    <div class="fm page">
        <header>
            <div class="top-nav">
                <BackButton fallback="/directory" label="Back to directory" />
            </div>
            <Link href="/directory" aria-label="Back to directory">
                <Logo :size="76" bg="#000" fg="#FFC629" />
            </Link>
            <h1>{{ business.name }}</h1><b>{{ business.type }}, {{ business.area }}, {{ business.city }}</b>
        </header>
        <main>
            <div v-if="business.photo" class="profile-block">
                <img class="profile-pic" :src="business.photo" :alt="`${business.name} profile picture`" />
                <span>Business profile picture</span>
            </div>
            <div v-if="business.gallery && business.gallery.length" class="products-block">
                <h2>Products &amp; services</h2>
                <div class="gallery">
                    <figure v-for="(item, i) in business.gallery" :key="item.url" class="product">
                        <img :src="item.url" :alt="`${business.name} product image ${i + 1}`" />
                        <figcaption v-if="item.amount">{{ item.amount }}</figcaption>
                    </figure>
                </div>
            </div>
            <p>{{ business.about }}</p>
            <p><b>Address</b><br />{{ business.address || 'Not added yet' }}</p>
            <p><b>Phone</b><br />{{ business.phone || 'Not added yet' }}</p>
            <template v-if="business.phone">
                <a class="fm-btn g cta" :href="`https://wa.me/${business.phone.replace(/\D/g, '')}`"><MessageCircle class="cta-icon" aria-hidden="true" />Chat on WhatsApp</a>
                <a class="fm-btn cta" :href="`tel:${business.phone}`"><Phone class="cta-icon" aria-hidden="true" />Call business</a>
            </template>
            <button class="fm-btn cta" @click="report"><Flag class="cta-icon" aria-hidden="true" />Report listing</button>
        </main>
    </div>
</template>

<style scoped>
.page {
    max-width: 620px;
    margin: auto
}

header {
    background: var(--y);
    padding: 24px 24px 30px;
    perspective: 700px
}

.top-nav {
    margin-bottom: 20px
}

header :deep(svg) {
    animation: flip 1.1s cubic-bezier(.2, .8, .2, 1) both
}

@keyframes flip {
    from {
        transform: rotateY(-180deg) scale(.5)
    }
}

h1 {
    font-size: 2.8rem;
    margin: 18px 0 12px
}

main {
    display: grid;
    gap: 14px;
    padding: 12px 24px 32px
}

.profile-block {
    display: grid;
    justify-items: center;
    gap: 8px;
    margin-bottom: 6px
}

.profile-block span {
    font-size: .78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: #555
}

.profile-pic {
    width: 156px;
    height: 156px;
    object-fit: cover;
    border: 3px solid #000;
    border-radius: 30px 30px 30px 10px;
    background: #f0f4f1;
    box-shadow: 6px 8px 0 #000;
    display: block
}

.products-block {
    display: grid;
    gap: 10px
}

.products-block h2 {
    font-size: 1.3rem;
    margin: 4px 0 0
}

.gallery {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px
}

.product {
    position: relative;
    margin: 0;
    border: 2px solid #000;
    border-radius: 16px;
    overflow: hidden;
    background: #f0f4f1
}

.product img {
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    display: block
}

.product figcaption {
    position: absolute;
    left: 8px;
    right: 8px;
    bottom: 8px;
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(0, 0, 0, .85);
    color: #fff;
    font-size: .8rem;
    font-weight: 800;
    text-align: center;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap
}

.cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px
}

.cta-icon {
    width: 17px;
    height: 17px;
    flex: 0 0 auto
}

p {
    margin: 6px 0;
    font-size: 1.1rem
}
</style>

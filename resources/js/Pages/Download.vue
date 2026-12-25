<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import Scene3D from '@/Components/FindMe/Scene3D.vue';
import BackButton from '@/Components/FindMe/BackButton.vue';
import type { DownloadPageProps } from '@/types';

const props = withDefaults(defineProps<DownloadPageProps>(), {
    city: 'Asaba',
    count: 1000,
    url: '',
    justJoined: false,
    businessName: '',
    email: '',
    whatsappUrl: '',
    target: 1000,
    isReleased: false,
    releasedAt: null,
});

const showSuccess = ref(props.justJoined);
const isFull = computed(() => props.count >= props.target);

const whatsappPreview = computed(() => {
    if (!props.whatsappUrl) return 'The WhatsApp invite link will appear here.';
    return props.whatsappUrl.replace(/^https?:\/\//, '').replace(/^www\./, '');
});

const closeOnEscape = (event: KeyboardEvent) => {
    if (event.key === 'Escape') showSuccess.value = false;
};

// Live count, release and download link updates without a page reload.
let poll: ReturnType<typeof setInterval> | null = null;
const refresh = () => {
    if (document.visibilityState !== 'visible') return;
    router.reload({
        only: ['count', 'target', 'isReleased', 'releasedAt', 'url', 'whatsappUrl'],
    });
};

onMounted(() => {
    window.addEventListener('keydown', closeOnEscape);
    poll = setInterval(refresh, 5000);
});
onBeforeUnmount(() => {
    window.removeEventListener('keydown', closeOnEscape);
    if (poll) clearInterval(poll);
});
</script>
<template>

    <Head :title="`${city} contact file`" />
    <div class="fm page">
        <BackButton fallback="/cities" class="back-btn" />
        <div class="hero">
            <Scene3D /><b class="num">{{ count }}</b>
        </div>
        <h1 v-if="isReleased">The {{ city }} file is ready to download</h1>
        <h1 v-else-if="isFull">The {{ city }} file is complete</h1>
        <h1 v-else>Joining the {{ city }} file</h1>
        <p v-if="isReleased">Save the file to your phone, then post your status.</p>
        <p v-else-if="isFull">Target reached ({{ count }} / {{ target }}). An admin will release this file for download.</p>
        <p v-else>We are collecting contacts — {{ count }} of {{ target }} so far.</p>
        <a v-if="isReleased && url" class="fm-btn g" :href="url" download>Download contacts (.vcf)</a>
        <p v-else class="locked">This download unlocks when an admin releases the completed {{ city }} file.</p>
        <p v-if="!isReleased">This private link is only for members of this file.</p>

        <Transition name="modal">
            <div v-if="showSuccess" class="overlay" role="dialog" aria-modal="true" aria-labelledby="joined-title"
                @click.self="showSuccess = false">
                <div class="modal">
                    <button class="close" type="button" aria-label="Close confirmation"
                        @click="showSuccess = false">&times;</button>
                    <div class="check" aria-hidden="true">&#10003;</div>
                    <p class="eyebrow">You're on the list</p>
                    <h2 id="joined-title">You joined the {{ city }} VCF successfully</h2>
                    <p class="copy">
                        {{ businessName ? `${businessName} is` : 'Your business is' }} now on the {{ city }} waitlist.
                        <template v-if="email">We also sent a confirmation to <b>{{ email }}</b>.</template>
                    </p>

                    <div class="wa-card">
                        <div class="wa-head">
                            <span class="wa-icon" aria-hidden="true">WA</span>
                            <div>
                                <strong>FindMe {{ city }} waitlist</strong>
                                <small>WhatsApp group &middot; invite preview</small>
                            </div>
                        </div>
                        <p class="wa-link" :title="whatsappUrl || undefined">{{ whatsappPreview }}</p>
                        <a v-if="whatsappUrl" class="wa-join" :href="whatsappUrl" target="_blank"
                            rel="noopener noreferrer">Join WhatsApp
                            waitlist</a>
                        <button v-else class="wa-join" type="button" disabled>WhatsApp invite coming soon</button>
                    </div>

                    <button class="done" type="button" @click="showSuccess = false">Done</button>
                </div>
            </div>
        </Transition>
    </div>
</template>
<style scoped>
.page {
    background: #000;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 24px;
    overflow: hidden
}

.hero {
    position: relative;
    width: min(420px, 100%);
    height: 360px
}

.num {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    font-size: 4.5rem;
    color: #fff;
    text-shadow: 0 4px 0 #000, 0 0 18px #000;
    pointer-events: none;
    animation: pop .9s cubic-bezier(.2, 1.5, .4, 1) both
}

@keyframes pop {
    from {
        transform: scale(0)
    }
}

h1 {
    font-size: 2.8rem;
    max-width: 12ch
}

.back-btn {
    align-self: flex-start;
    margin-bottom: 8px
}

p {
    max-width: 34ch
}

.overlay {
    position: fixed;
    inset: 0;
    z-index: 50;
    display: grid;
    place-items: center;
    padding: 18px;
    background: rgba(0, 0, 0, .72);
    backdrop-filter: blur(6px)
}

.modal {
    position: relative;
    width: min(430px, 100%);
    max-height: calc(100vh - 36px);
    overflow: auto;
    background: #fff;
    color: #111;
    border-radius: 30px;
    padding: 30px 24px 24px;
    text-align: left;
    box-shadow: 0 24px 70px rgba(0, 0, 0, .45);
    animation: rise .45s cubic-bezier(.2, 1.2, .3, 1) both
}

@keyframes rise {
    from {
        opacity: 0;
        transform: translateY(24px) scale(.97)
    }
}

.close {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 38px;
    height: 38px;
    border: 2px solid #111;
    border-radius: 999px;
    background: #fff;
    font-size: 1.3rem;
    line-height: 1;
    cursor: pointer
}

.check {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    margin: 0 auto 14px;
    border-radius: 999px;
    background: #25D366;
    color: #fff;
    font-size: 2rem;
    font-weight: 900;
    box-shadow: 0 8px 0 #0b3d22
}

.eyebrow {
    text-align: center;
    text-transform: uppercase;
    letter-spacing: .12em;
    font-size: .72rem;
    font-weight: 900;
    color: #128C4B;
    margin: 0 auto
}

.modal h2 {
    text-align: center;
    font-size: 1.8rem;
    line-height: 1.08;
    margin: 8px auto 12px;
    max-width: 16ch
}

.copy {
    text-align: center;
    margin: 0 auto 18px;
    color: #444
}

.wa-card {
    border: 2px solid #111;
    border-radius: 24px;
    padding: 16px;
    background: #f0f4f1;
    box-shadow: 8px 10px 0 #111
}

.wa-head {
    display: flex;
    gap: 12px;
    align-items: center
}

.wa-icon {
    width: 46px;
    height: 46px;
    flex: 0 0 auto;
    display: grid;
    place-items: center;
    border-radius: 16px;
    background: #25D366;
    color: #fff;
    font-weight: 900
}

.wa-head strong {
    display: block
}

.wa-head small {
    color: #555
}

.wa-link {
    margin: 14px 0;
    padding: 12px;
    border-radius: 14px;
    background: #fff;
    color: #128C4B;
    font-weight: 700;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap
}

.wa-join {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 14px 18px;
    border-radius: 999px;
    background: #25D366;
    color: #052e16 !important;
    font-weight: 900;
    text-decoration: none;
    border: 2px solid #052e16
}

.wa-join:disabled {
    opacity: .55;
    cursor: not-allowed
}

.done {
    width: 100%;
    margin-top: 16px;
    padding: 14px 18px;
    border-radius: 999px;
    background: #111;
    color: #fff;
    font-weight: 900;
    cursor: pointer
}

.modal-enter-active,
.modal-leave-active {
    transition: opacity .25s ease
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0
}
</style>

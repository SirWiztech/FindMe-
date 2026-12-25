<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { Cookie } from 'lucide-vue-next';

const STORAGE_KEY = 'findme_cookie_consent';
const visible = ref(false);

onMounted(() => {
    try {
        if (!localStorage.getItem(STORAGE_KEY)) visible.value = true;
    } catch {
        visible.value = true;
    }
});

const choose = (choice: 'accepted' | 'declined') => {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({ choice, at: new Date().toISOString() }));
    } catch {
        // The banner still closes for this visit when storage is blocked.
    }
    visible.value = false;
};
</script>

<template>
    <Transition name="cookie">
        <aside v-if="visible" class="cookie" role="dialog" aria-live="polite" aria-label="Cookie consent">
            <span class="cookie-icon" aria-hidden="true"><Cookie /></span>
            <div class="cookie-copy">
                <strong>We use cookies</strong>
                <p>
                    FindMe uses cookies to keep you signed in and your account secure, remember your
                    choices on this device, and to understand which pages, cities and businesses people
                    visit so we can improve the directory and fix problems faster. We don't sell your
                    data or use cookies to show you ads. Read our
                    <a href="/privacy" target="_blank" rel="noopener">Privacy Policy</a> and
                    <a href="/terms" target="_blank" rel="noopener">Terms of Use</a> for details.
                </p>
            </div>
            <div class="cookie-actions">
                <button type="button" class="fm-btn" @click="choose('declined')">Decline</button>
                <button type="button" class="fm-btn g" @click="choose('accepted')">Accept</button>
            </div>
        </aside>
    </Transition>
</template>

<style scoped>
.cookie {
    position: fixed;
    left: 18px;
    right: 18px;
    bottom: 18px;
    z-index: 70;
    max-width: 720px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    border: 2px solid #000;
    border-radius: 22px 22px 22px 6px;
    background: #fff;
    box-shadow: 7px 8px 0 #000
}

.cookie-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 auto;
    display: grid;
    place-items: center;
    border: 2px solid #000;
    border-radius: 14px 14px 14px 4px;
    background: var(--y, #FFC629)
}

.cookie-icon svg {
    width: 22px;
    height: 22px
}

.cookie-copy {
    flex: 1 1 auto;
    min-width: 0
}

.cookie-copy strong {
    display: block;
    font-weight: 900
}

.cookie-copy p {
    margin: 3px 0 0;
    font-size: .88rem;
    line-height: 1.45;
    color: #333;
    max-width: none
}

.cookie-copy a {
    color: var(--d);
    font-weight: 800;
    text-decoration: underline
}

.cookie-actions {
    display: flex;
    gap: 8px;
    flex: 0 0 auto
}

.cookie-actions .fm-btn {
    padding: 10px 16px
}

.cookie-enter-active,
.cookie-leave-active {
    transition: transform .35s cubic-bezier(.2, .8, .2, 1), opacity .3s
}

.cookie-enter-from,
.cookie-leave-to {
    transform: translateY(30px);
    opacity: 0
}

@media(max-width:640px) {
    .cookie {
        flex-wrap: wrap
    }

    .cookie-actions {
        width: 100%
    }

    .cookie-actions .fm-btn {
        flex: 1
    }
}
</style>

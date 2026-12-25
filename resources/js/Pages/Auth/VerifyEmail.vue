<script setup lang="ts">
import { computed, nextTick, ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { LogOut, MailCheck, RefreshCw, ShieldCheck } from 'lucide-vue-next';

const props = withDefaults(defineProps<{ status?: string | null }>(), {
    status: null,
});

const form = useForm({ code: '' });
const codeInput = ref<HTMLInputElement | null>(null);
const resendForm = useForm({});

const codeSent = computed(() => props.status === 'verification-code-sent');

const onCodeInput = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const digits = target.value.replace(/\D/g, '').slice(0, 6);
    form.code = digits;
    target.value = digits;

    if (digits.length === 6) {
        submit();
    }
};

const submit = () => {
    if (form.processing) return;

    form.post(route('verification.verify'), {
        preserveScroll: true,
        onError: () => {
            form.reset('code');
            nextTick(() => codeInput.value?.focus());
        },
    });
};

const resend = () => {
    resendForm.post(route('verification.send'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Verify your email" />
        <div class="verify">
            <div class="icon-wrap" aria-hidden="true"><MailCheck /></div>
            <h2>Enter your code</h2>
            <p>
                We sent a 6-digit code to your email address. Type the code below to verify your account
                and finish setting up your business.
            </p>

            <div v-if="codeSent" class="ok" role="status">
                <ShieldCheck aria-hidden="true" />A new 6-digit code has been sent to your email address.
            </div>

            <form class="code-form" @submit.prevent="submit">
                <label for="verification-code" class="sr-only">6-digit verification code</label>
                <input
                    id="verification-code"
                    ref="codeInput"
                    :value="form.code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="6"
                    autocomplete="one-time-code"
                    placeholder="000000"
                    class="code-input"
                    :class="{ bad: form.errors.code }"
                    aria-label="6-digit verification code"
                    @input="onCodeInput"
                />
                <p v-if="form.errors.code" class="error" role="alert">{{ form.errors.code }}</p>

                <button class="fm-btn g wide" type="submit" :disabled="form.processing || form.code.length !== 6">
                    <ShieldCheck class="btn-icon" aria-hidden="true" />
                    {{ form.processing ? 'Checking…' : 'Verify email' }}
                </button>
            </form>

            <form class="resend" @submit.prevent="resend">
                <button class="fm-btn wide" type="submit" :disabled="resendForm.processing">
                    <RefreshCw class="btn-icon" aria-hidden="true" />
                    {{ resendForm.processing ? 'Sending…' : codeSent ? 'Send another code' : 'Resend code' }}
                </button>
            </form>

            <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="fm-btn wide"
            >
                <LogOut class="btn-icon" aria-hidden="true" />Log out
            </Link>

            <p class="tip">
                The code expires after 10 minutes. Check your spam folder if you cannot find the email.
            </p>
        </div>
    </GuestLayout>
</template>

<style scoped>
.verify {
    display: grid;
    gap: 12px;
    text-align: center;
    justify-items: center
}

.icon-wrap {
    width: 64px;
    height: 64px;
    border: 2px solid #000;
    border-radius: 20px 20px 20px 6px;
    background: var(--g);
    display: grid;
    place-items: center;
    box-shadow: 5px 6px 0 #000
}

.icon-wrap svg {
    width: 30px;
    height: 30px
}

h2 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 1.5rem;
    margin: 4px 0 0
}

p {
    margin: 0;
    color: #333;
    line-height: 1.55
}

.ok {
    display: flex;
    align-items: center;
    gap: 7px;
    background: #e7f8ee;
    border: 2px solid #000;
    border-radius: 12px;
    padding: 10px 12px;
    font-weight: 700;
    font-size: .9rem;
    text-align: left
}

.ok svg {
    width: 17px;
    height: 17px;
    flex: 0 0 auto;
    color: var(--d)
}

.code-form,
.resend,
form {
    width: 100%;
    display: grid;
    gap: 10px
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0
}

.code-input {
    width: 100%;
    border: 2px solid #000;
    border-radius: 12px;
    padding: 14px;
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: .5em;
    text-align: center;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    background: #fff
}

.code-input::placeholder {
    color: #c7c7c7
}

.code-input:focus {
    outline: 3px solid var(--g);
    outline-offset: 2px
}

.code-input.bad {
    border-color: #b00020
}

.error {
    color: #b00020;
    font-weight: 700;
    margin: 0;
    font-size: .88rem
}

.wide {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%
}

.btn-icon {
    width: 17px;
    height: 17px
}

.tip {
    font-size: .85rem;
    color: #555
}
</style>

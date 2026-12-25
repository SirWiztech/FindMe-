<script setup lang="ts">
import AppShell from '@/Layouts/AppShell.vue';
import Logo from '@/Components/FindMe/Logo.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, KeyRound, MailCheck, RefreshCw, ShieldCheck } from 'lucide-vue-next';
import { nextTick, ref } from 'vue';
import type { PageProps, VerifyPasswordOtpPageProps } from '@/types';

const props = withDefaults(defineProps<VerifyPasswordOtpPageProps>(), {
    verified: false,
});
const page = usePage<PageProps>();

const codeForm = useForm({ code: '' });
const codeInput = ref<HTMLInputElement | null>(null);
const resendForm = useForm({});
const passwordForm = useForm({
    password: '',
    password_confirmation: '',
});

const onCodeInput = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const digits = target.value.replace(/\D/g, '').slice(0, 6);
    codeForm.code = digits;
    target.value = digits;

    if (digits.length === 6) {
        verifyCode();
    }
};

const verifyCode = () => {
    if (codeForm.processing) return;

    codeForm.post(route('profile.password.verify-otp'), {
        preserveScroll: true,
        onError: () => {
            codeForm.reset('code');
            nextTick(() => codeInput.value?.focus());
        },
    });
};

const resend = () => {
    resendForm.post(route('profile.password.send-otp'), { preserveScroll: true });
};

const resetPassword = () => {
    passwordForm.post(route('profile.password.reset-otp'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
        onError: () => passwordForm.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Reset password" />
    <AppShell>
        <div class="otp-page">
            <header class="otp-head">
                <Logo word />
                <div>
                    <p class="eyebrow"><KeyRound aria-hidden="true" /> Account security</p>
                    <h1>Reset your password</h1>
                    <p class="sub">
                        <template v-if="!verified">
                            We sent a 6-digit code to <strong>{{ page.props.auth.user.email }}</strong>.
                            Enter it below, then choose your new password.
                        </template>
                        <template v-else>
                            Code verified. Choose a new password below — use a long, random one to keep
                            your account safe.
                        </template>
                    </p>
                </div>
            </header>

            <section v-if="!verified" class="card">
                <span class="badge" aria-hidden="true"><MailCheck /></span>
                <h2>Enter your code</h2>

                <form class="code-form" @submit.prevent="verifyCode">
                    <label for="password-otp-code" class="sr-only">6-digit reset code</label>
                    <input
                        id="password-otp-code"
                        ref="codeInput"
                        :value="codeForm.code"
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="6"
                        autocomplete="one-time-code"
                        placeholder="000000"
                        class="code-input"
                        :class="{ bad: codeForm.errors.code }"
                        aria-label="6-digit reset code"
                        @input="onCodeInput"
                    />
                    <p v-if="codeForm.errors.code" class="field-error" role="alert">{{ codeForm.errors.code }}</p>

                    <button class="fm-btn g wide" type="submit" :disabled="codeForm.processing || codeForm.code.length !== 6">
                        <ShieldCheck class="btn-icon" aria-hidden="true" />
                        {{ codeForm.processing ? 'Checking…' : 'Verify code' }}
                    </button>
                </form>

                <form class="resend" @submit.prevent="resend">
                    <button class="fm-btn wide" type="submit" :disabled="resendForm.processing">
                        <RefreshCw class="btn-icon" aria-hidden="true" />
                        {{ resendForm.processing ? 'Sending…' : 'Resend code' }}
                    </button>
                </form>

                <p class="tip">The code expires after 10 minutes. Check your spam folder if you cannot find the email.</p>
            </section>

            <section v-else class="card">
                <span class="badge" aria-hidden="true"><ShieldCheck /></span>
                <h2>Choose a new password</h2>

                <form class="form" @submit.prevent="resetPassword">
                    <label class="field" for="password">
                        New password
                        <input
                            id="password"
                            v-model="passwordForm.password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="At least 8 characters"
                        />
                    </label>
                    <p v-if="passwordForm.errors.password" class="field-error" role="alert">{{ passwordForm.errors.password }}</p>

                    <label class="field" for="password_confirmation">
                        Confirm new password
                        <input
                            id="password_confirmation"
                            v-model="passwordForm.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Type it again"
                        />
                    </label>
                    <p v-if="passwordForm.errors.password_confirmation" class="field-error" role="alert">{{ passwordForm.errors.password_confirmation }}</p>

                    <button class="fm-btn g wide" type="submit" :disabled="passwordForm.processing">
                        <KeyRound class="btn-icon" aria-hidden="true" />
                        {{ passwordForm.processing ? 'Updating…' : 'Update password' }}
                    </button>
                </form>
            </section>

            <Link href="/profile" class="back-link">
                <ArrowLeft aria-hidden="true" />Back to account settings
            </Link>
        </div>
    </AppShell>
</template>

<style scoped>
.otp-page {
    display: grid;
    gap: 22px;
    padding: 24px
}

.otp-head {
    display: grid;
    gap: 16px
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-transform: uppercase;
    letter-spacing: .12em;
    font-size: .72rem;
    font-weight: 900;
    color: var(--d);
    margin: 0
}

.eyebrow svg {
    width: 16px;
    height: 16px
}

.otp-page h1 {
    font-size: 2.4rem;
    margin: 4px 0 6px
}

.sub {
    margin: 0;
    color: #444;
    max-width: 56ch;
    line-height: 1.55
}

.card {
    background: #fff;
    border: 2px solid var(--k);
    border-radius: 28px 28px 28px 8px;
    box-shadow: 8px 8px 0 var(--k);
    padding: 22px;
    display: grid;
    gap: 14px;
    justify-items: start
}

.card h2 {
    font-size: 1.45rem;
    margin: 0
}

.badge {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border: 2px solid var(--k);
    border-radius: 16px;
    background: var(--g)
}

.badge svg {
    width: 22px;
    height: 22px
}

.code-form,
.resend,
.card .form {
    width: 100%;
    display: grid;
    gap: 12px
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0 0 0 0)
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

.field {
    display: grid;
    gap: 7px;
    font-weight: 700;
    font-size: .95rem
}

.field input {
    width: 100%;
    border: 2px solid var(--k);
    border-radius: 10px;
    padding: 13px 14px;
    font: inherit;
    font-weight: 400;
    background: #fff
}

.field-error {
    color: #b00020;
    font-weight: 700;
    font-size: .88rem;
    margin: 0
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
    color: #555;
    margin: 0
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-weight: 800;
    color: var(--d)
}

.back-link svg {
    width: 17px;
    height: 17px
}

@media(min-width:1024px) {
    .otp-page {
        max-width: 640px;
        width: 100%;
        margin: 0 auto;
        padding: 44px 40px
    }

    .otp-page h1 {
        font-size: 3rem
    }
}

@media(max-width:1023px) {
    .back-link {
        display: none
    }
}
</style>

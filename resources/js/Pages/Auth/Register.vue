<script setup lang="ts">
import { computed, ref } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Turnstile from '@/Components/Turnstile.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Check, Eye, EyeOff, ShieldCheck, UserPlus } from 'lucide-vue-next';
const props = withDefaults(
    defineProps<{ turnstileSiteKey?: string | null; turnstileEnabled?: boolean }>(),
    {
        turnstileSiteKey: null,
        turnstileEnabled: false,
    },
);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    privacy_policy: false,
    terms: false,
    turnstile: '',
});

const showPassword = ref(false);
const showConfirm = ref(false);

const strength = computed(() => {
    const p = form.password;
    if (!p) return { level: 0, label: '', color: '#ddd' };

    let score = 0;
    if (p.length >= 8) score++;
    if (p.length >= 12) score++;
    if (/[a-z]/.test(p) && /[A-Z]/.test(p)) score++;
    if (/\d/.test(p)) score++;
    if (/[^A-Za-z0-9]/.test(p)) score++;

    const level = Math.min(4, Math.max(1, score));
    const meta = [
        { label: 'Very weak', color: '#d92d20' },
        { label: 'Weak', color: '#f04438' },
        { label: 'Fair', color: '#f59e0b' },
        { label: 'Good', color: '#25D366' },
        { label: 'Strong', color: '#128C4B' },
    ][level];

    return { level, ...meta };
});

const strengthHint = computed(() => {
    if (!form.password) return 'Use 8+ characters with upper and lower case letters, a number and a symbol.';
    if (strength.value.level < 2) return 'Add more characters, a number and a symbol.';
    if (strength.value.level < 3) return 'Good start. Add a symbol or more length for a stronger password.';
    return 'Strong password.';
});

// Cloudflare Turnstile
const turnstileRef = ref<InstanceType<typeof Turnstile> | null>(null);
const humanVerified = ref(false);

const onToken = (token: string) => {
    form.turnstile = token;
    form.clearErrors('turnstile');
};

const clearToken = () => {
    form.turnstile = '';
};

const submit = () => {
    if (!props.turnstileEnabled || !props.turnstileSiteKey) {
        form.turnstile = humanVerified.value ? 'checkbox' : '';
    }

    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
            turnstileRef.value?.reset();
            form.turnstile = '';
            humanVerified.value = false;
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />
        <form class="fm-form" @submit.prevent="submit" novalidate>
            <div class="field">
                <label for="name">Your name</label>
                <input id="name" v-model="form.name" type="text" required autofocus autocomplete="name" placeholder="Ada Okafor" />
                <p v-if="form.errors.name" class="error" role="alert">{{ form.errors.name }}</p>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" v-model="form.email" type="email" required autocomplete="email" placeholder="you@example.com" />
                <p v-if="form.errors.email" class="error" role="alert">{{ form.errors.email }}</p>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <span class="pw">
                    <input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters" />
                    <button type="button" class="eye" :aria-label="showPassword ? 'Hide password' : 'Show password'" @click="showPassword = !showPassword">
                        <component :is="showPassword ? EyeOff : Eye" aria-hidden="true" />
                    </button>
                </span>

                <div class="meter" role="meter" aria-label="Password strength" :aria-valuenow="strength.level" aria-valuemin="0" aria-valuemax="4">
                    <span v-for="n in 4" :key="n" class="seg" :style="{ background: n <= strength.level ? strength.color : '#e3e3e3' }"></span>
                </div>
                <div class="meter-row">
                    <small class="hint">{{ strengthHint }}</small>
                    <b v-if="strength.label" class="label" :style="{ color: strength.color }">{{ strength.label }}</b>
                </div>
                <p v-if="form.errors.password" class="error" role="alert">{{ form.errors.password }}</p>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <span class="pw">
                    <input id="password_confirmation" v-model="form.password_confirmation" :type="showConfirm ? 'text' : 'password'" required autocomplete="new-password" placeholder="Type your password again" />
                    <button type="button" class="eye" :aria-label="showConfirm ? 'Hide password' : 'Show password'" @click="showConfirm = !showConfirm">
                        <component :is="showConfirm ? EyeOff : Eye" aria-hidden="true" />
                    </button>
                </span>
                <small v-if="form.password_confirmation && form.password === form.password_confirmation" class="match"><Check aria-hidden="true" />Passwords match</small>
                <p v-if="form.errors.password_confirmation" class="error" role="alert">{{ form.errors.password_confirmation }}</p>
            </div>

            <div class="checks">
                <label class="check">
                    <input v-model="form.privacy_policy" type="checkbox" required />
                    <span>I have read and accept the <a href="/privacy" target="_blank" rel="noopener">Privacy Policy</a>.</span>
                </label>
                <p v-if="form.errors.privacy_policy" class="error" role="alert">{{ form.errors.privacy_policy }}</p>

                <label class="check">
                    <input v-model="form.terms" type="checkbox" required />
                    <span>I agree to the <a href="/terms" target="_blank" rel="noopener">Terms of Use</a>.</span>
                </label>
                <p v-if="form.errors.terms" class="error" role="alert">{{ form.errors.terms }}</p>
            </div>

            <div class="verify">
                <template v-if="turnstileEnabled && turnstileSiteKey">
                    <Turnstile
                        ref="turnstileRef"
                        :sitekey="turnstileSiteKey"
                        action="register"
                        @success="onToken"
                        @error="clearToken"
                        @expire="clearToken"
                    />
                    <small class="cf-note"><ShieldCheck aria-hidden="true" />Protected by Cloudflare Turnstile</small>
                </template>
                <template v-else>
                    <label class="check cf-check">
                        <input v-model="humanVerified" type="checkbox" autocomplete="off" required />
                        <span class="cf-box"><ShieldCheck aria-hidden="true" />I am human — verify me</span>
                    </label>
                    <small class="cf-note"><ShieldCheck aria-hidden="true" />Cloudflare verification checkbox</small>
                </template>
                <p v-if="form.errors.turnstile" class="error" role="alert">{{ form.errors.turnstile }}</p>
            </div>

            <button class="fm-btn g submit" :disabled="form.processing">
                <UserPlus class="btn-icon" aria-hidden="true" />{{ form.processing ? 'Creating account…' : 'Create account' }}
            </button>

            <p class="switch">Already have an account? <Link href="/login">Sign in</Link></p>
        </form>
    </GuestLayout>
</template>

<style scoped>
.fm-form {
    display: grid;
    gap: 14px
}

.field {
    display: grid;
    gap: 6px
}

label {
    font-weight: 700
}

input[type=text],
input[type=email],
input[type=password] {
    border: 2px solid #000;
    border-radius: 8px;
    padding: 12px 14px;
    font-weight: 400;
    width: 100%;
    background: #fff
}

.pw {
    position: relative;
    display: block
}

.pw input {
    padding-right: 46px
}

.eye {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: 0;
    padding: 8px;
    cursor: pointer;
    display: grid;
    place-items: center;
    color: #128C4B;
    transition: color .2s
}

.eye:hover {
    color: var(--g)
}

.eye svg {
    width: 19px;
    height: 19px
}

.meter {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 5px;
    margin-top: 2px
}

.seg {
    height: 8px;
    border-radius: 999px;
    border: 1px solid #000;
    transition: background .25s
}

.meter-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    align-items: baseline
}

.hint {
    color: #555;
    font-size: .8rem;
    font-weight: 500
}

.label {
    font-size: .8rem;
    font-weight: 900;
    white-space: nowrap
}

.match {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #128C4B;
    font-weight: 700;
    font-size: .82rem
}

.match svg {
    width: 14px;
    height: 14px
}

.checks {
    display: grid;
    gap: 6px;
    margin-top: 2px
}

.check {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-weight: 500;
    font-size: .92rem;
    line-height: 1.45
}

.check input[type=checkbox] {
    width: 18px;
    height: 18px;
    margin-top: 2px;
    flex: 0 0 auto;
    accent-color: var(--d)
}

.check a {
    color: var(--d);
    font-weight: 800;
    text-decoration: underline
}

.verify {
    display: grid;
    gap: 6px;
    border: 2px solid #000;
    border-radius: 16px;
    padding: 12px;
    background: #f0f4f1
}

.cf-check {
    margin: 0
}

.cf-box {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-weight: 800
}

.cf-box svg {
    width: 18px;
    height: 18px;
    color: var(--d)
}

.cf-note {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #555;
    font-size: .78rem;
    font-weight: 600
}

.cf-note svg {
    width: 14px;
    height: 14px
}

.turnstile {
    min-height: 65px
}

.submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: 4px
}

.btn-icon {
    width: 17px;
    height: 17px
}

.error {
    color: #b00020;
    font-weight: 700;
    margin: 0;
    font-size: .88rem
}

.switch {
    margin: 2px 0 0;
    text-align: center;
    font-weight: 600;
    font-size: .92rem
}

.switch a {
    color: var(--d);
    font-weight: 800;
    text-decoration: underline
}
</style>

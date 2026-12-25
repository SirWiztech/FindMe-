<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Logo from '@/Components/FindMe/Logo.vue';
import Backdrop3D from '@/Components/FindMe/Backdrop3D.vue';
import Turnstile from '@/Components/Turnstile.vue';
import { ArrowLeft, Eye, EyeOff, Lock, LogIn, ShieldCheck } from 'lucide-vue-next';
import { ref } from 'vue';

const props = withDefaults(
    defineProps<{ status?: string; turnstileSiteKey?: string | null; turnstileEnabled?: boolean }>(),
    {
        status: '',
        turnstileSiteKey: null,
        turnstileEnabled: false,
    },
);

const form = useForm({ email: '', password: '', remember: false, turnstile: '' });
const showPassword = ref(false);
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

    form.post('/admin/login', {
        onFinish: () => {
            form.reset('password');
            turnstileRef.value?.reset();
            form.turnstile = '';
            humanVerified.value = false;
        },
    });
};
</script>

<template>
    <Head title="Admin sign in" />
    <div class="fm page">
        <Backdrop3D />
        <nav>
            <Link href="/" aria-label="FindMe home"><Logo word /></Link>
            <Link href="/login" class="back"><ArrowLeft class="icon" aria-hidden="true" />Business sign in</Link>
        </nav>

        <main>
            <section class="card">
                <p class="eyebrow"><ShieldCheck aria-hidden="true" /> Admin access</p>
                <h1>Admin sign in</h1>
                <p class="sub">Use your FindMe admin account to open the dashboard.</p>

                <div v-if="status" class="status" role="status">{{ status }}</div>

                <form @submit.prevent="submit">
                    <label for="admin-email">Email
                        <input id="admin-email" v-model="form.email" type="email" required autofocus autocomplete="username" placeholder="example@email.com" />
                    </label>
                    <p v-if="form.errors.email" class="error" role="alert">{{ form.errors.email }}</p>

                    <label for="admin-password">Password
                        <span class="pw">
                            <input id="admin-password" v-model="form.password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="Your password" />
                            <button type="button" class="eye" :aria-label="showPassword ? 'Hide password' : 'Show password'" @click="showPassword = !showPassword">
                                <component :is="showPassword ? EyeOff : Eye" aria-hidden="true" />
                            </button>
                        </span>
                    </label>
                    <p v-if="form.errors.password" class="error" role="alert">{{ form.errors.password }}</p>

                    <label class="remember"><input v-model="form.remember" type="checkbox" />Keep me signed in</label>

                    <div class="verify">
                        <template v-if="turnstileEnabled && turnstileSiteKey">
                            <Turnstile
                                ref="turnstileRef"
                                :sitekey="turnstileSiteKey"
                                action="admin-login"
                                @success="onToken"
                                @error="clearToken"
                                @expire="clearToken"
                            />
                            <small class="cf-note"><ShieldCheck aria-hidden="true" />Protected by Cloudflare Turnstile</small>
                        </template>
                        <template v-else>
                            <label class="cf-check">
                                <input v-model="humanVerified" type="checkbox" autocomplete="off" required />
                                <span class="cf-box"><ShieldCheck aria-hidden="true" />I am human — verify me</span>
                            </label>
                            <small class="cf-note"><ShieldCheck aria-hidden="true" />Cloudflare verification checkbox</small>
                        </template>
                        <p v-if="form.errors.turnstile" class="error" role="alert">{{ form.errors.turnstile }}</p>
                    </div>

                    <button class="fm-btn k" :disabled="form.processing">
                        <LogIn class="icon" aria-hidden="true" />{{ form.processing ? 'Signing in…' : 'Sign in to admin' }}
                    </button>
                </form>

                <p class="note"><Lock aria-hidden="true" /> Only admin accounts can sign in here. Failed attempts are rate limited.</p>
            </section>
        </main>
    </div>
</template>

<style scoped>
.page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    overflow-x: hidden;
    position: relative
}

nav,
main {
    position: relative;
    z-index: 1
}

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 5vw;
    gap: 12px
}

.back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-weight: 700
}

main {
    flex: 1;
    display: grid;
    place-items: center;
    padding: 24px 5vw 60px
}

.card {
    width: min(100%, 440px);
    background: #fff;
    border: 2px solid #000;
    border-radius: 36px 36px 36px 8px;
    box-shadow: 0 14px 0 #000;
    padding: 28px;
    display: grid;
    gap: 10px;
    animation: rise .6s cubic-bezier(.2, .8, .2, 1) both
}

@keyframes rise {
    from {
        opacity: 0;
        transform: translateY(30px)
    }
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-transform: uppercase;
    letter-spacing: .12em;
    font-size: .74rem;
    font-weight: 900;
    color: var(--d);
    margin: 0
}

.eyebrow svg {
    width: 16px;
    height: 16px
}

h1 {
    font-size: 2.1rem;
    margin: 2px 0 0
}

.sub {
    margin: 0 0 8px;
    color: #444;
    line-height: 1.5
}

form {
    display: grid;
    gap: 8px
}

label {
    display: grid;
    gap: 6px;
    font-weight: 700
}

input[type=email],
input[type=password],
input[type=text] {
    border: 2px solid #000;
    border-radius: 8px;
    padding: 12px 14px;
    font-weight: 400;
    width: 100%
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

.remember {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    margin: 4px 0 8px
}

.remember input {
    width: 18px;
    height: 18px;
    accent-color: var(--d)
}

.fm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%
}

.icon {
    width: 17px;
    height: 17px
}

.error {
    color: #b00020;
    font-weight: 700;
    margin: 0;
    font-size: .9rem
}

.status {
    background: #e7f8ee;
    border: 2px solid #000;
    border-radius: 12px;
    padding: 10px 12px;
    font-weight: 700;
    font-size: .9rem
}

.verify {
    display: grid;
    gap: 6px;
    border: 2px solid #000;
    border-radius: 16px;
    padding: 12px;
    background: #f0f4f1;
    margin-bottom: 6px
}

.cf-check {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    gap: 9px;
    margin: 0;
    font-weight: 500;
    font-size: .92rem;
    line-height: 1.45
}

.cf-check input[type=checkbox] {
    width: 18px;
    height: 18px;
    margin-top: 2px;
    flex: 0 0 auto;
    accent-color: var(--d)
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

.note {
    display: flex;
    align-items: center;
    gap: 7px;
    margin: 6px 0 0;
    color: #555;
    font-size: .85rem;
    font-weight: 600
}

.note svg {
    width: 15px;
    height: 15px;
    flex: 0 0 auto
}

@media(max-width:1023px) {
    .back {
        display: none
    }
}
</style>

<script setup lang="ts">
import { ref } from 'vue';
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Turnstile from '@/Components/Turnstile.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ShieldCheck } from 'lucide-vue-next';

const props = withDefaults(
    defineProps<{
        canResetPassword?: boolean;
        status?: string;
        turnstileSiteKey?: string | null;
        turnstileEnabled?: boolean;
    }>(),
    {
        canResetPassword: false,
        status: '',
        turnstileSiteKey: null,
        turnstileEnabled: false,
    },
);

const form = useForm({
    email: '',
    password: '',
    remember: false,
    turnstile: '',
});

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

    if (props.turnstileEnabled && props.turnstileSiteKey && !form.turnstile) {
        form.setError('turnstile', 'Please wait for Cloudflare verification to finish, then try again.');
        return;
    }

    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
            // Clear before reset so a new token from the widget is not wiped.
            form.turnstile = '';
            humanVerified.value = false;
            turnstileRef.value?.reset();
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4 block">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm text-gray-600"
                        >Remember me</span
                    >
                </label>
            </div>

            <div class="verify mt-4">
                <template v-if="turnstileEnabled && turnstileSiteKey">
                    <Turnstile
                        ref="turnstileRef"
                        :sitekey="turnstileSiteKey"
                        action="login"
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

            <div class="mt-4 flex items-center justify-end">
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Forgot your password?
                </Link>

                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Log in
                </PrimaryButton>
            </div>

            <p class="switch">Don't have an account? <Link href="/register">Create one</Link></p>
        </form>
    </GuestLayout>
</template>

<style scoped>
.verify {
    display: grid;
    gap: 6px;
    border: 2px solid #000;
    border-radius: 16px;
    padding: 12px;
    background: #f0f4f1
}

.cf-check {
    display: flex;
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

.error {
    color: #b00020;
    font-weight: 700;
    margin: 0;
    font-size: .88rem
}

.switch {
    margin: 14px 0 0;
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

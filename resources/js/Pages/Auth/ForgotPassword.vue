<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, KeyRound, Send } from 'lucide-vue-next';
import type { ForgotPasswordPageProps } from '@/types';

defineProps<ForgotPasswordPageProps>();

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Forgot Password" />
        <form class="fm-form" @submit.prevent="submit">
            <div class="intro">
                <div class="icon-wrap" aria-hidden="true"><KeyRound /></div>
                <div>
                    <h2>Forgot your password?</h2>
                    <p>Enter your email address and we will send you a secure link to choose a new password.</p>
                </div>
            </div>

            <div v-if="status" class="ok" role="status">{{ status }}</div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" required autofocus autocomplete="username" placeholder="you@example.com" />
                <p v-if="form.errors.email" class="error" role="alert">{{ form.errors.email }}</p>
            </div>

            <button class="fm-btn g submit" :disabled="form.processing">
                <Send class="btn-icon" aria-hidden="true" />{{ form.processing ? 'Sending link…' : 'Email password reset link' }}
            </button>

            <Link href="/login" class="back"><ArrowLeft class="btn-icon" aria-hidden="true" />Back to sign in</Link>
        </form>
    </GuestLayout>
</template>

<style scoped>
.fm-form {
    display: grid;
    gap: 14px
}

.intro {
    display: flex;
    gap: 12px;
    align-items: flex-start
}

.icon-wrap {
    width: 46px;
    height: 46px;
    flex: 0 0 auto;
    border: 2px solid #000;
    border-radius: 14px 14px 14px 5px;
    background: var(--y);
    display: grid;
    place-items: center;
    box-shadow: 4px 5px 0 #000
}

.icon-wrap svg {
    width: 22px;
    height: 22px
}

h2 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-weight: 800;
    font-size: 1.35rem;
    margin: 0 0 4px
}

p {
    margin: 0;
    color: #333;
    line-height: 1.5;
    font-size: .95rem
}

.field {
    display: grid;
    gap: 6px
}

label {
    font-weight: 700
}

input[type=email] {
    border: 2px solid #000;
    border-radius: 8px;
    padding: 12px 14px;
    font-weight: 400;
    width: 100%
}

.ok {
    background: #e7f8ee;
    border: 2px solid #000;
    border-radius: 12px;
    padding: 10px 12px;
    font-weight: 700;
    font-size: .9rem
}

.error {
    color: #b00020;
    font-weight: 700;
    margin: 0;
    font-size: .88rem
}

.submit {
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

.back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-weight: 700;
    color: var(--d)
}

@media(max-width:1023px) {
    .back {
        display: none
    }
}
</style>

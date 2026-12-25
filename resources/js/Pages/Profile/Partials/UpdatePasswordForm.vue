<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { KeyRound, MailCheck } from 'lucide-vue-next';
import type { PageProps } from '@/types';

const page = usePage<PageProps>();
const form = useForm({});

const sendOtp = () => {
    form.post(route('profile.password.send-otp'), { preserveScroll: true });
};
</script>

<template>
    <section class="card">
        <header class="card-head">
            <span class="badge"><KeyRound aria-hidden="true" /></span>
            <div>
                <h2>Reset password</h2>
                <p>
                    We'll email a 6-digit code to {{ page.props.auth.user.email }}. Enter the code on the
                    next page, then choose your new password.
                </p>
            </div>
        </header>

        <form @submit.prevent="sendOtp" class="form">
            <div class="actions">
                <button class="fm-btn g" :disabled="form.processing">
                    <MailCheck aria-hidden="true" />Send OTP to my email
                </button>
            </div>
        </form>
    </section>
</template>

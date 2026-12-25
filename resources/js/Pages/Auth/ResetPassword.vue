<script setup lang="ts">
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Eye, EyeOff, KeyRound, Save } from 'lucide-vue-next';
import { ref } from 'vue';
import type { ResetPasswordPageProps } from '@/types';

const props = defineProps<ResetPasswordPageProps>();

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Reset Password" />
        <form class="fm-form" @submit.prevent="submit">
            <div class="intro">
                <div class="icon-wrap" aria-hidden="true"><KeyRound /></div>
                <div>
                    <h2>Choose a new password</h2>
                    <p>Set a strong password for your FindMe account.</p>
                </div>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" required autofocus autocomplete="username" />
                <p v-if="form.errors.email" class="error" role="alert">{{ form.errors.email }}</p>
            </div>

            <div class="field">
                <label for="password">New password</label>
                <span class="pw">
                    <input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters" />
                    <button type="button" class="eye" :aria-label="showPassword ? 'Hide password' : 'Show password'" @click="showPassword = !showPassword">
                        <component :is="showPassword ? EyeOff : Eye" aria-hidden="true" />
                    </button>
                </span>
                <p v-if="form.errors.password" class="error" role="alert">{{ form.errors.password }}</p>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" v-model="form.password_confirmation" :type="showPassword ? 'text' : 'password'" required autocomplete="new-password" placeholder="Type your password again" />
                <p v-if="form.errors.password_confirmation" class="error" role="alert">{{ form.errors.password_confirmation }}</p>
            </div>

            <button class="fm-btn g submit" :disabled="form.processing">
                <Save class="btn-icon" aria-hidden="true" />{{ form.processing ? 'Saving…' : 'Reset password' }}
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

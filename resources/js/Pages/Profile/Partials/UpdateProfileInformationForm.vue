<script setup lang="ts">
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { UserRound } from 'lucide-vue-next';
import type { UpdateProfileInformationFormProps } from '@/types';

defineProps<UpdateProfileInformationFormProps>();

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section class="card">
        <header class="card-head">
            <span class="badge"><UserRound aria-hidden="true" /></span>
            <div>
                <h2>Profile information</h2>
                <p>Update your account's name and email address.</p>
            </div>
        </header>

        <form @submit.prevent="form.patch(route('profile.update'))" class="form">
            <label class="field" for="name">
                Name
                <input
                    id="name"
                    type="text"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Ada Obi"
                />
            </label>
            <p v-if="form.errors.name" class="field-error" role="alert">{{ form.errors.name }}</p>

            <label class="field" for="email">
                Email
                <input
                    id="email"
                    type="email"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="you@example.com"
                />
            </label>
            <p v-if="form.errors.email" class="field-error" role="alert">{{ form.errors.email }}</p>

            <div v-if="mustVerifyEmail && user.email_verified_at === null" class="notice">
                <p>Your email address is unverified.</p>
                <Link
                    :href="route('verification.send')"
                    method="post"
                    as="button"
                    class="link-btn"
                >
                    Click here to re-send the verification code.
                </Link>
                <p v-show="status === 'verification-code-sent'" class="saved">
                    A new verification code has been sent to your email address.
                </p>
            </div>

            <div class="actions">
                <button class="fm-btn g" :disabled="form.processing">
                    Save changes
                </button>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-if="form.recentlySuccessful" class="saved">
                        Saved.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>

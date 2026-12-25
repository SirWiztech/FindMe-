<script setup lang="ts">
import Modal from '@/Components/Modal.vue';
import { useForm } from '@inertiajs/vue3';
import { TriangleAlert } from 'lucide-vue-next';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => {
            form.reset();
        },
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="card danger">
        <header class="card-head">
            <span class="badge"><TriangleAlert aria-hidden="true" /></span>
            <div>
                <h2>Delete account</h2>
                <p>
                    This removes your account and all its data for good. Download
                    anything you want to keep before you continue.
                </p>
            </div>
        </header>

        <div class="actions">
            <button class="fm-btn danger-btn" @click="confirmUserDeletion">Delete account</button>
        </div>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="confirm">
                <h2>Delete your account?</h2>

                <p>
                    Once your account is deleted, all of its resources and data will
                    be permanently deleted. Enter your password to confirm.
                </p>

                <label class="field" for="delete_password">
                    Password
                    <input
                        id="delete_password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        @keyup.enter="deleteUser"
                    />
                </label>
                <p v-if="form.errors.password" class="field-error" role="alert">{{ form.errors.password }}</p>

                <div class="actions">
                    <button class="fm-btn" type="button" @click="closeModal">
                        Cancel
                    </button>

                    <button
                        class="fm-btn danger-btn"
                        type="button"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Delete account
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>

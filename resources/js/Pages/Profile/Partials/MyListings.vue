<script setup lang="ts">
import Modal from '@/Components/Modal.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { MapPin, Pencil, Plus, Store, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import type { ProfileEditPageProps, UserListing } from '@/types';

withDefaults(defineProps<{ listings?: ProfileEditPageProps['listings'] }>(), {
    listings: () => [],
});

const pendingDelete = ref<UserListing | null>(null);
const form = useForm({});

const askDelete = (item: UserListing) => {
    pendingDelete.value = item;
};

const closeModal = () => {
    pendingDelete.value = null;
    form.clearErrors();
};

const deleteListing = () => {
    if (!pendingDelete.value) return;

    form.delete(`/profile/listings/${pendingDelete.value.id}`, {
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
};
</script>

<template>
    <section class="card listings-card">
        <header class="card-head">
            <span class="badge"><Store aria-hidden="true" /></span>
            <div>
                <h2>My listings</h2>
                <p>Edit or delete your business details, photos and products in the directory.</p>
            </div>
        </header>

        <ul v-if="listings && listings.length" class="listing-list">
            <li v-for="item in listings" :key="item.id" class="listing-row">
                <img v-if="item.photo" class="listing-thumb" :src="item.photo" :alt="`${item.name} photo`" />
                <span v-else class="listing-thumb fallback" aria-hidden="true">{{ item.name.charAt(0).toUpperCase() }}</span>
                <div class="listing-info">
                    <strong>{{ item.name }}</strong>
                    <small>{{ item.category }}</small>
                    <small class="listing-area"><MapPin aria-hidden="true" />{{ item.city ? `${item.city}, ` : '' }}{{ item.area }}</small>
                </div>
                <div class="listing-actions">
                    <Link :href="`/profile/listings/${item.id}/edit`" class="fm-btn g listing-btn">
                        <Pencil aria-hidden="true" />Edit
                    </Link>
                    <Link :href="`/business/${item.id}`" class="fm-btn listing-btn">View</Link>
                    <button type="button" class="fm-btn danger-btn listing-btn" @click="askDelete(item)">
                        <Trash2 aria-hidden="true" />Delete
                    </button>
                </div>
            </li>
        </ul>

        <div v-else class="notice">
            <p>You have not added a business listing yet.</p>
            <div class="actions">
                <Link href="/add-business" class="fm-btn g">
                    <Plus aria-hidden="true" />Add business
                </Link>
            </div>
        </div>

        <Modal :show="pendingDelete !== null" @close="closeModal">
            <div class="confirm">
                <h2>Delete this listing?</h2>
                <p>
                    <strong>{{ pendingDelete?.name }}</strong> and its photos and products will be
                    permanently removed from the directory. This cannot be undone.
                </p>
                <p v-if="form.errors" class="field-error" role="alert">{{ Object.values(form.errors)[0] }}</p>
                <div class="actions">
                    <button class="fm-btn" type="button" @click="closeModal">Cancel</button>
                    <button class="fm-btn danger-btn" type="button" :disabled="form.processing" @click="deleteListing">
                        Delete listing
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>

<style scoped>
.listing-list{display:grid;gap:12px;list-style:none;padding:0;margin:0}
.listing-row{display:flex;flex-wrap:wrap;align-items:center;gap:12px;border:2px solid var(--k);border-radius:16px;padding:12px;background:#fff}
.listing-thumb{width:56px;height:56px;flex:0 0 auto;border:2px solid var(--k);border-radius:12px;object-fit:cover;display:grid;place-items:center;background:var(--g);font-weight:900}
.listing-info{display:grid;gap:2px;flex:1;min-width:140px}
.listing-info strong{font-size:1.05rem}
.listing-info small{color:#444;font-size:.88rem;font-weight:600}
.listing-area{display:inline-flex;align-items:center;gap:4px}
.listing-area svg{width:14px;height:14px}
.listing-actions{display:flex;gap:8px;flex-wrap:wrap}
.listing-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 14px;font-size:.9rem}
.listing-btn svg{width:15px;height:15px}
.notice .fm-btn{display:inline-flex;align-items:center;gap:7px}
.notice .fm-btn svg{width:16px;height:16px}
</style>

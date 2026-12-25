<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Logo from '@/Components/FindMe/Logo.vue';
import type { AddBusinessPageProps } from '@/types';
import { ImagePlus, Trash2 } from 'lucide-vue-next';

const props = withDefaults(defineProps<AddBusinessPageProps>(), {
    categories: () => [
        { name: 'Food', icon: 'utensils' },
        { name: 'Fashion', icon: 'shirt' },
        { name: 'Repairs', icon: 'wrench' }],
    listing: null,
});
const editing = !!props.listing;

// amounts are stored/displayed with the Naira sign, e.g. "₦5,000"
const withNaira = (value: string) => {
    const amount = value.trim();
    if (!amount) return '';
    return amount.startsWith('₦') ? amount : `₦${amount}`;
};

type ProductRow = { image: File | null; preview: string; amount: string; path: string | null };

const form = useForm({
    name: props.listing?.name ?? '',
    category: props.listing?.category ?? '',
    services: props.listing?.services ?? '',
    address: props.listing?.address ?? '',
    whatsapp: props.listing?.whatsapp ?? '',
    photo: null as File | null,
    products: [] as { image?: File; path?: string; amount: string }[],
    timezone: Intl.DateTimeFormat().resolvedOptions().timeZone ?? '',
});
const fields = [['services', 'Services you offer', 'Ankara, lace, aso ebi'], ['address', 'City and address', 'Onitsha, Main Market'], ['whatsapp', 'WhatsApp number', '0803 000 0000']] as const;
const preview = ref(props.listing?.photo ?? '');
const pick = (e: Event) => {
    const f = (e.target as HTMLInputElement).files?.[0];
    if (!f) return;
    URL.revokeObjectURL(preview.value); form.photo = f; preview.value = URL.createObjectURL(f);
};

const MAX_PRODUCTS = 6;
const products = ref<ProductRow[]>(
    props.listing?.gallery?.length
        ? props.listing.gallery.map((item) => ({ image: null, preview: item.url, amount: (item.amount ?? '').replace(/^₦\s*/, ''), path: item.path }))
        : [{ image: null, preview: '', amount: '', path: null }],
);
const addProduct = () => {
    if (products.value.length < MAX_PRODUCTS) products.value.push({ image: null, preview: '', amount: '', path: null });
};
const pickProduct = (i: number, e: Event) => {
    const f = (e.target as HTMLInputElement).files?.[0];
    if (!f) return;
    const row = products.value[i];
    if (row.preview && !row.path) URL.revokeObjectURL(row.preview);
    row.image = f;
    row.path = null;
    row.preview = URL.createObjectURL(f);
};
const removeProduct = (i: number) => {
    const row = products.value[i];
    if (row.preview && !row.path) URL.revokeObjectURL(row.preview);
    products.value.splice(i, 1);
    if (!products.value.length) addProduct();
};
const submit = () => {
    const submitForm = form.transform((data) => ({
        ...data,
        products: products.value
            .filter((p) => p.image || p.path)
            .map((p) => {
                const row: { image?: File; path?: string; amount: string } = { amount: withNaira(p.amount) };
                if (p.image) row.image = p.image;
                else if (p.path) row.path = p.path;
                return row;
            }),
    }));

    if (editing && props.listing) submitForm.patch(`/profile/listings/${props.listing.id}`);
    else submitForm.post('/add-business');
};
</script>

<template>

    <Head :title="editing ? 'Edit your listing' : 'Add your business'" />
    <div class="fm page">
        <header>
            <Link :href="editing ? '/profile' : '/dashboard'">
                <Logo />
            </Link>
            <h1>{{ editing ? 'Edit your listing' : 'Add your business' }}</h1>
        </header>
        <form @submit.prevent="submit">
            <label>Business name
                <input v-model="form.name" placeholder="Ada Fabrics" required />
                <small v-if="form.errors.name" role="alert">{{ form.errors.name }}</small>
            </label>
            <label>Category
                <select v-model="form.category" required>
                    <option value="" disabled>Choose a category</option>
                    <option v-for="c in categories" :key="c.id ?? c.name" :value="c.name">{{ c.name }}</option>
                </select>
                <small v-if="form.errors.category" role="alert">{{ form.errors.category }}</small>
            </label>
            <label v-for="f in fields" :key="f[0]">{{ f[1] }}
                <input v-model="form[f[0]]" :placeholder="f[2]" required />
                <small v-if="form.errors[f[0]]" role="alert">{{ form.errors[f[0]] }}</small>
            </label>

            <label class="photo" :style="preview ? { backgroundImage: `url(${preview})` } : {}">
                <span>{{ preview ? 'Change profile picture' : 'Upload business profile picture' }}</span>
                <input type="file" accept="image/*" @change="pick" />
            </label>
            <small v-if="form.errors.photo" role="alert">{{ form.errors.photo }}</small>

            <section class="products">
                <div class="products-head">
                    <strong>Products you sell or market</strong>
                    <small>Add a photo and the amount of each product.</small>
                </div>
                <div v-for="(p, i) in products" :key="i" class="product-row">
                    <label class="product-pic" :style="p.preview ? { backgroundImage: `url(${p.preview})` } : {}">
                        <span v-if="!p.preview"><ImagePlus aria-hidden="true" />Photo</span>
                        <span v-else class="sr">Change product photo</span>
                        <input type="file" accept="image/*" aria-label="Product photo" @change="pickProduct(i, $event)" />
                    </label>
                    <label class="amount">Amount
                        <span class="amount-wrap">
                            <span class="naira-sign" aria-hidden="true">₦</span><input v-model="p.amount" placeholder="e.g. 5,000 or 12 pieces" maxlength="60" />
                        </span>
                    </label>
                    <button type="button" class="remove" aria-label="Remove product" @click="removeProduct(i)">
                        <Trash2 aria-hidden="true" />
                    </button>
                </div>
                <button v-if="products.length < MAX_PRODUCTS" type="button" class="add-more" @click="addProduct">
                    <ImagePlus aria-hidden="true" />Add another product
                </button>
                <template v-for="(e, k) in form.errors" :key="k">
                    <small v-if="k === 'products' || k.startsWith('products.')" role="alert">{{ e }}</small>
                </template>
            </section>

            <button class="fm-btn g" :disabled="form.processing">{{ editing ? 'Save changes' : 'Publish listing' }}</button>
        </form>
    </div>
</template>

<style scoped>
.page {
    max-width: 560px;
    margin: auto;
    padding: 24px
}

header {
    display: flex;
    gap: 14px;
    align-items: center;
    margin-bottom: 24px
}

form,
label {
    display: grid;
    gap: 8px
}

form {
    gap: 18px
}

label {
    font-weight: 700
}

input:not([type=file]),
select {
    border: 2px solid #000;
    border-radius: 6px;
    padding: 16px;
    font-weight: 400
}

.photo {
    height: 190px;
    place-items: center;
    align-content: center;
    background: #e8eeea center/contain no-repeat;
    border: 2px dashed #000;
    border-radius: 16px;
    cursor: pointer;
    transition: transform .25s;
    overflow: hidden
}

.photo:hover,
.photo:focus-within {
    transform: perspective(600px) rotateX(5deg) scale(1.02)
}

.photo span {
    background: #fff;
    padding: 6px 14px;
    border-radius: 20px
}

.photo input {
    position: absolute;
    opacity: 0;
    width: 1px
}

.products {
    display: grid;
    gap: 12px;
    border: 2px solid #000;
    border-radius: 18px;
    padding: 16px;
    background: #f0f4f1
}

.products-head {
    display: grid;
    gap: 2px
}

.products-head small {
    font-weight: 500;
    color: #444
}

.product-row {
    display: grid;
    grid-template-columns: 84px 1fr 40px;
    gap: 10px;
    align-items: end
}

.product-pic {
    height: 84px;
    border: 2px solid #000;
    border-radius: 12px;
    background: #fff center/cover no-repeat;
    display: grid;
    place-items: center;
    cursor: pointer;
    overflow: hidden;
    position: relative
}

.product-pic span {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    font-size: .68rem;
    font-weight: 800
}

.product-pic svg {
    width: 20px;
    height: 20px
}

.product-pic input {
    position: absolute;
    opacity: 0;
    width: 1px
}

.sr {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0 0 0 0)
}

.amount input {
    padding: 10px 12px;
    width: 100%;
    min-width: 0
}
.amount-wrap {
    position: relative;
    display: block
}
.amount-wrap input {
    padding-left: 38px
}
.naira-sign {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-weight: 800;
    pointer-events: none
}

.remove {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    border: 2px solid #000;
    border-radius: 10px;
    background: #fff;
    cursor: pointer
}

.remove svg {
    width: 18px;
    height: 18px
}

.add-more {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 14px;
    border: 2px dashed #000;
    border-radius: 12px;
    background: #fff;
    font: inherit;
    font-weight: 800;
    cursor: pointer
}

.add-more svg {
    width: 18px;
    height: 18px
}

small[role=alert] {
    color: #b00020;
    font-weight: 600
}

@media(max-width:480px) {
    .product-row {
        grid-template-columns: 72px 1fr 40px;
        gap: 8px
    }

    .product-pic {
        height: 72px
    }
}
</style>

<script setup lang="ts">
import { reactive } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import type { Category } from '@/types';
import {
    Car, Cpu, GraduationCap, HeartPulse, House, LayoutGrid, Plus, Shirt,
    ShoppingBag, Sparkles, Tag, Trash2, UtensilsCrossed, Wrench, type LucideIcon,
} from 'lucide-vue-next';

const props = withDefaults(defineProps<{ categories?: Category[] }>(), {
    categories: () => [],
});

const categoryIcons: Record<string, LucideIcon> = {
    'layout-grid': LayoutGrid,
    utensils: UtensilsCrossed,
    shirt: Shirt,
    wrench: Wrench,
    'heart-pulse': HeartPulse,
    car: Car,
    'graduation-cap': GraduationCap,
    'shopping-bag': ShoppingBag,
    sparkles: Sparkles,
    home: House,
    cpu: Cpu,
    tag: Tag,
};
const iconFor = (c: Category): LucideIcon => categoryIcons[c.icon ?? 'tag'] ?? Tag;
const iconOptions = [
    { value: 'utensils', label: 'Food / utensils' },
    { value: 'shirt', label: 'Fashion / shirt' },
    { value: 'wrench', label: 'Repairs / wrench' },
    { value: 'heart-pulse', label: 'Health' },
    { value: 'car', label: 'Transport' },
    { value: 'graduation-cap', label: 'Education' },
    { value: 'shopping-bag', label: 'Shopping' },
    { value: 'sparkles', label: 'Sparkles' },
    { value: 'home', label: 'Home' },
    { value: 'cpu', label: 'Tech' },
    { value: 'layout-grid', label: 'Grid' },
    { value: 'tag', label: 'Tag (default)' },
];

const categoryForm = useForm({ name: '', icon: 'tag', sort_order: 0 as number | string });
const deleteErrors = reactive<Record<string, string>>({});

const addCategory = () => {
    categoryForm.post('/admin/categories', {
        preserveScroll: true,
        onSuccess: () => categoryForm.reset('name', 'sort_order'),
    });
};

const deleteCategory = (c: Category) => {
    if (!c.id) return;
    deleteErrors[c.name] = '';
    router.delete(`/admin/categories/${c.id}`, {
        preserveScroll: true,
        onError: (errors) => {
            deleteErrors[c.name] = Object.values(errors)[0] ?? 'This category could not be deleted.';
        },
    });
};

const totalListings = () => props.categories.reduce((n, c) => n + (c.businesses_count ?? 0), 0);
const count = () => props.categories.length;
</script>

<template>
    <Head title="Admin categories" />
    <AdminLayout title="Business categories">
        <template #actions>
            <span class="adm-badge">{{ count() }} categories</span>
            <span class="adm-badge g">{{ totalListings() }} listings</span>
        </template>

        <div class="adm-stack">
            <section class="adm-panel soft">
                <h2>Add category</h2>
                <form class="cat-form" @submit.prevent="addCategory">
                    <label class="adm-field">Category name
                        <input v-model="categoryForm.name" required placeholder="e.g. Automotive" />
                    </label>
                    <p v-if="categoryForm.errors.name" class="adm-error" role="alert">{{ categoryForm.errors.name }}</p>
                    <label class="adm-field">Icon
                        <select v-model="categoryForm.icon">
                            <option v-for="o in iconOptions" :key="o.value" :value="o.value">{{ o.label }}</option>
                        </select>
                    </label>
                    <label class="adm-field">Sort order
                        <input v-model.number="categoryForm.sort_order" type="number" min="0" max="9999" />
                    </label>
                    <p v-if="categoryForm.errors.icon || categoryForm.errors.sort_order" class="adm-error" role="alert">
                        {{ categoryForm.errors.icon || categoryForm.errors.sort_order }}
                    </p>
                    <button class="fm-btn g" :disabled="categoryForm.processing"><Plus class="btn-icon" aria-hidden="true" />Add category</button>
                </form>
            </section>

            <section class="adm-panel">
                <h2>All categories</h2>
                <p class="adm-muted">A category that still has listings cannot be deleted.</p>
                <ul class="category-list">
                    <li v-for="c in categories" :key="c.id ?? c.name">
                        <component :is="iconFor(c)" class="cat-icon" aria-hidden="true" />
                        <span class="cat-name">{{ c.name }}</span>
                        <small>{{ c.businesses_count ?? 0 }} listings</small>
                        <button type="button" class="adm-danger" :disabled="(c.businesses_count ?? 0) > 0" @click="deleteCategory(c)" :aria-label="`Delete ${c.name}`">
                            <Trash2 class="trash-icon" aria-hidden="true" />
                        </button>
                        <p v-if="deleteErrors[c.name]" class="adm-error cat-err" role="alert">{{ deleteErrors[c.name] }}</p>
                    </li>
                </ul>
            </section>
        </div>
    </AdminLayout>
</template>

<style scoped>
.cat-form {
    display: grid;
    gap: 12px;
    max-width: 560px;
    margin-top: 10px
}

.btn-icon {
    width: 16px;
    height: 16px;
    vertical-align: -3px;
    margin-right: 6px
}

.cat-form .fm-btn {
    justify-self: start
}

.category-list {
    list-style: none;
    margin: 14px 0 0;
    padding: 0;
    display: grid;
    gap: 8px;
    max-width: 640px
}

.category-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    border: 2px solid #000;
    border-radius: 14px;
    padding: 10px 12px;
    background: #fff;
    flex-wrap: wrap
}

.cat-icon {
    width: 20px;
    height: 20px;
    color: var(--d)
}

.cat-name {
    font-weight: 800
}

.category-list small {
    color: #666;
    margin-left: auto
}

.trash-icon {
    width: 16px;
    height: 16px
}

.cat-err {
    flex-basis: 100%
}
</style>

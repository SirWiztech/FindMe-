<script setup lang="ts">
import { computed, type Component } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Layers, ListChecks, Store, Users } from 'lucide-vue-next';

type OverviewCity = {
    name: string;
    batch1: number;
    batch2: number;
    batch3: number;
    total: number;
    files: number;
};

type OverviewTotals = {
    all: number;
    batch1: number;
    batch2: number;
    batch3: number;
    listings: number;
    reports: number;
};

const props = withDefaults(defineProps<{ cities?: OverviewCity[]; totals?: OverviewTotals }>(), {
    cities: () => [],
    totals: () => ({ all: 0, batch1: 0, batch2: 0, batch3: 0, listings: 0, reports: 0 }),
});

const cards = computed<{ label: string; value: number; bg: string; icon: Component }[]>(() => [
    { label: 'Total joined (all batches)', value: props.totals.all, bg: '#25D366', icon: Users },
    { label: 'Batch 1 joined', value: props.totals.batch1, bg: '#ffffff', icon: Layers },
    { label: 'Batch 2 joined', value: props.totals.batch2, bg: '#FFC629', icon: Layers },
    { label: 'Batch 3 joined', value: props.totals.batch3, bg: '#ffffff', icon: Layers },
    { label: 'Directory listings', value: props.totals.listings, bg: '#FFC629', icon: Store },
    { label: 'Reports to review', value: props.totals.reports, bg: '#ffffff', icon: ListChecks },
]);

const maxTotal = computed(() => Math.max(1, ...props.cities.map((c) => c.total)));
const fmt = (n: number) => n.toLocaleString();
</script>

<template>
    <Head title="Admin overview" />
    <AdminLayout title="Overview">
        <div class="adm-stats">
            <div v-for="c in cards" :key="c.label" class="adm-stat" :style="{ background: c.bg }">
                <component :is="c.icon" class="stat-icon" aria-hidden="true" />
                <b>{{ fmt(c.value) }}</b>
                <small>{{ c.label }}</small>
            </div>
        </div>

        <section class="adm-panel">
            <h2>City contact file analytics</h2>
            <p class="adm-muted">Joined users per city for batch 1, batch 2 and batch 3. Totals cover the first three files of each city.</p>

            <div class="adm-table-wrap" style="margin-top: 14px">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th scope="col">City</th>
                            <th scope="col">Batch 1</th>
                            <th scope="col">Batch 2</th>
                            <th scope="col">Batch 3</th>
                            <th scope="col">Total joined</th>
                            <th scope="col">Joined share</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in cities" :key="c.name">
                            <th scope="row" style="background: none; color: #000; padding: 11px 14px">{{ c.name }}</th>
                            <td class="num">{{ fmt(c.batch1) }}</td>
                            <td class="num">{{ fmt(c.batch2) }}</td>
                            <td class="num">{{ fmt(c.batch3) }}</td>
                            <td class="num">{{ fmt(c.total) }}</td>
                            <td>
                                <span class="bar" aria-hidden="true"><i :style="{ width: Math.round((c.total / maxTotal) * 100) + '%' }"></i></span>
                            </td>
                        </tr>
                        <tr v-if="cities.length === 0">
                            <td colspan="6" class="adm-muted">No cities yet. Add cities from the Contact files section.</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>All cities</td>
                            <td class="num">{{ fmt(totals.batch1) }}</td>
                            <td class="num">{{ fmt(totals.batch2) }}</td>
                            <td class="num">{{ fmt(totals.batch3) }}</td>
                            <td class="num">{{ fmt(totals.batch1 + totals.batch2 + totals.batch3) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </AdminLayout>
</template>

<style scoped>
.stat-icon {
    width: 22px;
    height: 22px;
    margin-bottom: 6px
}

.bar {
    display: block;
    height: 12px;
    min-width: 120px;
    border: 2px solid #000;
    border-radius: 999px;
    background: #f0f4f1;
    overflow: hidden
}

.bar i {
    display: block;
    height: 100%;
    background: var(--g);
    border-radius: 999px
}
</style>

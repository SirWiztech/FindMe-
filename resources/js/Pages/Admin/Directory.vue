<script setup lang="ts">
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import type { AdminDirectoryBusiness } from '@/types';
import { Globe2, MapPin, Store, Users } from 'lucide-vue-next';

const props = withDefaults(
    defineProps<{ businesses?: AdminDirectoryBusiness[]; total?: number; cities?: number }>(),
    {
        businesses: () => [],
        total: 0,
        cities: 0,
    },
);

const withIp = computed(() => props.businesses.filter((b) => !!b.ipAddress).length);
const countries = computed(() => new Set(props.businesses.map((b) => b.timezone).filter(Boolean)).size);

const dateOf = (iso?: string | null) => {
    if (!iso) return '—';
    const d = new Date(iso);
    return Number.isNaN(d.getTime()) ? '—' : d.toLocaleString();
};
</script>

<template>
    <Head title="Admin directory" />
    <AdminLayout title="Business directory">
        <template #actions>
            <span class="adm-badge g">{{ total }} businesses</span>
        </template>

        <div class="adm-stats">
            <div class="adm-stat" style="background: #25D366">
                <Store class="stat-icon" aria-hidden="true" />
                <b>{{ total }}</b>
                <small>Total users in the directory</small>
            </div>
            <div class="adm-stat">
                <MapPin class="stat-icon" aria-hidden="true" />
                <b>{{ cities }}</b>
                <small>Cities with listings</small>
            </div>
            <div class="adm-stat" style="background: #FFC629">
                <Globe2 class="stat-icon" aria-hidden="true" />
                <b>{{ withIp }}</b>
                <small>Listings with a recorded IP</small>
            </div>
            <div class="adm-stat">
                <Users class="stat-icon" aria-hidden="true" />
                <b>{{ countries }}</b>
                <small>Timezones seen</small>
            </div>
        </div>

        <section class="adm-panel">
            <h2>Directory users</h2>
            <p class="adm-muted">Name, address, IP address, host device (browser user agent) and timezone recorded when each business was added.</p>

            <div class="adm-table-wrap" style="margin-top: 14px">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th scope="col">Business</th>
                            <th scope="col">Address</th>
                            <th scope="col">Owner</th>
                            <th scope="col">IP address</th>
                            <th scope="col">Host device</th>
                            <th scope="col">Timezone</th>
                            <th scope="col">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="b in businesses" :key="b.id">
                            <td>
                                <div class="who">
                                    <img v-if="b.photo" class="adm-thumb" :src="b.photo" :alt="`${b.name} photo`" loading="lazy" />
                                    <span v-else class="adm-thumb fallback" aria-hidden="true">{{ b.name.charAt(0).toUpperCase() }}</span>
                                    <div>
                                        <strong>{{ b.name }}</strong>
                                        <div class="adm-muted">{{ b.category }} &middot; {{ b.phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ b.address }}
                                <div class="adm-muted" v-if="b.city">{{ b.city }}</div>
                            </td>
                            <td>
                                {{ b.owner || '—' }}
                                <div class="adm-muted" v-if="b.email">{{ b.email }}</div>
                            </td>
                            <td class="adm-mono">{{ b.ipAddress || '—' }}</td>
                            <td>
                                <span v-if="b.device">{{ b.device }}</span>
                                <div v-if="b.hostDevice" class="adm-muted adm-mono ua" :title="b.hostDevice">{{ b.hostDevice }}</div>
                                <span v-else-if="!b.device">—</span>
                            </td>
                            <td>{{ b.timezone || '—' }}</td>
                            <td>{{ dateOf(b.createdAt) }}</td>
                        </tr>
                        <tr v-if="businesses.length === 0">
                            <td colspan="7" class="adm-muted">No businesses have been added yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </AdminLayout>
</template>

<style scoped>
.who {
    display: flex;
    align-items: center;
    gap: 10px
}

.adm-thumb {
    width: 40px;
    height: 40px;
    flex: 0 0 auto;
    border: 2px solid #000;
    border-radius: 10px;
    object-fit: cover;
    display: grid;
    place-items: center;
    font-weight: 800;
    background: var(--y, #FFC629)
}

.stat-icon {
    width: 22px;
    height: 22px;
    margin-bottom: 6px
}

.ua {
    max-width: 320px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical
}
</style>

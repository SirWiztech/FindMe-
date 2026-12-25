<script setup lang="ts">
import { computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import type { AdminBlockedIp, AdminSecurityEvent } from '@/types';
import { Ban, Globe2, ShieldAlert, ShieldCheck, Trash2, Unlock } from 'lucide-vue-next';

const props = withDefaults(
    defineProps<{
        events?: AdminSecurityEvent[];
        blocked?: AdminBlockedIp[];
        stats?: { events: number; blocked: number; today: number; topCountry?: string | null };
    }>(),
    {
        events: () => [],
        blocked: () => [],
        stats: () => ({ events: 0, blocked: 0, today: 0, topCountry: null }),
    },
);

const fmt = (n: number) => n.toLocaleString();
const dateOf = (iso?: string | null) => {
    if (!iso) return '—';
    const d = new Date(iso);
    return Number.isNaN(d.getTime()) ? '—' : d.toLocaleString();
};
const locationOf = (e: { country?: string | null; region?: string | null; city?: string | null }) =>
    [e.country, e.region, e.city].filter(Boolean).join(', ') || 'Unknown';

const cards = computed(() => [
    { label: 'Attacks logged', value: fmt(props.stats.events), bg: '#ffd6d6', icon: ShieldAlert },
    { label: 'Blacklisted IPs', value: fmt(props.stats.blocked), bg: '#FFC629', icon: Ban },
    { label: 'Attacks today', value: fmt(props.stats.today), bg: '#ffffff', icon: ShieldCheck },
    { label: 'Top attacker country', value: props.stats.topCountry || '—', bg: '#25D366', icon: Globe2 },
]);

const attackTarget = (e: { method: string; path: string; query?: string | null }) =>
    `${e.method} ${e.path}${e.query ? '?' + e.query : ''}`;

const unblock = (id: number) => router.delete(`/admin/security/blocked/${id}`, { preserveScroll: true });

const clearEvents = () => {
    if (!window.confirm('Delete all logged security events? Blacklisted IPs stay blocked.')) return;
    router.delete('/admin/security/events', { preserveScroll: true });
};
</script>

<template>
    <Head title="Admin security" />
    <AdminLayout title="Security">
        <template #actions>
            <button class="fm-btn" :disabled="events.length === 0" @click="clearEvents"><Trash2 class="btn-icon" aria-hidden="true" />Clear log</button>
        </template>

        <div class="adm-stats">
            <div v-for="c in cards" :key="c.label" class="adm-stat" :style="{ background: c.bg }">
                <component :is="c.icon" class="stat-icon" aria-hidden="true" />
                <b :class="{ small: typeof c.value === 'string' && c.value.length > 6 }">{{ c.value }}</b>
                <small>{{ c.label }}</small>
            </div>
        </div>

        <div class="adm-stack">
            <section class="adm-panel">
                <h2>Blacklisted IP addresses</h2>
                <p class="adm-muted">These addresses are blocked from every page and route on the site. They can no longer load the site until you unblock them.</p>

                <div class="adm-table-wrap" style="margin-top: 14px">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th scope="col">IP address</th>
                                <th scope="col">Location</th>
                                <th scope="col">ISP</th>
                                <th scope="col">Reason</th>
                                <th scope="col">Attempts</th>
                                <th scope="col">Blocked</th>
                                <th scope="col">Last attempt</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="b in blocked" :key="b.id ?? b.ip">
                                <td class="adm-mono"><strong>{{ b.ip }}</strong></td>
                                <td>{{ locationOf(b) }}</td>
                                <td>{{ b.isp || '—' }}</td>
                                <td>{{ b.reason || '—' }}</td>
                                <td class="num">{{ fmt(b.attempts) }}</td>
                                <td>{{ dateOf(b.blockedAt) }}</td>
                                <td>{{ dateOf(b.lastAttemptAt) }}</td>
                                <td>
                                    <button class="adm-danger unblock" @click="unblock(b.id)"><Unlock class="trash" aria-hidden="true" />Unblock</button>
                                </td>
                            </tr>
                            <tr v-if="blocked.length === 0">
                                <td colspan="8" class="adm-muted">No IP addresses are blocked right now.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-panel">
                <h2>Attack log</h2>
                <p class="adm-muted">Latest 200 events. Each row shows the attacker IP, location, device and host info, what they tried to access, and the result.</p>

                <div class="adm-table-wrap" style="margin-top: 14px">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th scope="col">Time</th>
                                <th scope="col">IP address</th>
                                <th scope="col">Location</th>
                                <th scope="col">Device</th>
                                <th scope="col">Host</th>
                                <th scope="col">What they tried to access</th>
                                <th scope="col">Type</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="e in events" :key="e.id">
                                <td class="nowrap">{{ dateOf(e.createdAt) }}</td>
                                <td class="adm-mono"><strong>{{ e.ip }}</strong></td>
                                <td>
                                    {{ locationOf(e) }}
                                    <div v-if="e.isp" class="adm-muted">{{ e.isp }}</div>
                                </td>
                                <td>
                                    <span v-if="e.device">{{ e.device }}</span>
                                    <div v-if="e.userAgent" class="adm-muted adm-mono ua" :title="e.userAgent">{{ e.userAgent }}</div>
                                </td>
                                <td class="adm-mono">{{ e.host || '—' }}</td>
                                <td class="adm-mono">
                                    <span class="target">{{ attackTarget(e) }}</span>
                                </td>
                                <td><span class="adm-badge" :class="{ r: e.statusCode >= 400 }">{{ e.attackType }}</span></td>
                                <td><span class="adm-badge" :class="{ r: e.statusCode >= 400, g: e.statusCode < 400 }">{{ e.statusCode }}</span></td>
                            </tr>
                            <tr v-if="events.length === 0">
                                <td colspan="8" class="adm-muted">No attacks have been logged yet. The platform looks safe.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </AdminLayout>
</template>

<style scoped>
.stat-icon {
    width: 22px;
    height: 22px;
    margin-bottom: 6px
}

.adm-stat b.small {
    font-size: 1.5rem;
    line-height: 1.2
}

.btn-icon,
.trash {
    width: 16px;
    height: 16px;
    vertical-align: -3px;
    margin-right: 5px
}

.unblock {
    display: inline-flex;
    align-items: center
}

.nowrap {
    white-space: nowrap
}

.target {
    display: inline-block;
    max-width: 360px;
    word-break: break-all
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

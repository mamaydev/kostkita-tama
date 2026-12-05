<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Statistik', href: '/platform/statistics' }],
    };
</script>

<script lang="ts">
    import Building2 from '@lucide/svelte/icons/building-2';
    import CalendarCheck2 from '@lucide/svelte/icons/calendar-check-2';
    import ChartColumn from '@lucide/svelte/icons/chart-column';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Percent from '@lucide/svelte/icons/percent';
    import UsersRound from '@lucide/svelte/icons/users-round';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatCard from '@/components/StatCard.svelte';
    import { formatMonth, formatPercent } from '@/lib/format';

    type Trend = { month: string; label: string; count: number };
    type Property = {
        id: number;
        name: string;
        owner: string | null;
        room_count: number;
        occupied_rooms: number;
        occupancy_percent: number;
    };

    let {
        summary,
        ownerTrend,
        properties,
    }: {
        summary: {
            owner_active: number;
            owner_suspended: number;
            property_active: number;
            property_archived: number;
            room_total: number;
            room_occupied: number;
            occupancy_percent: number;
            tenancy_active: number;
            tenancy_scheduled: number;
        };
        ownerTrend: Trend[];
        properties: Property[];
    } = $props();

    const maxTrend = $derived(
        Math.max(1, ...ownerTrend.map((item) => item.count)),
    );
    const trend = $derived(ownerTrend[ownerTrend.length - 1]);
</script>

<AppHead title="Statistik Platform" />

<main class="page-container">
    <PageHeader
        eyebrow="Manajemen platform"
        title="Statistik platform"
        description="Gambaran agregat pertumbuhan pemilik dan tingkat hunian kamar di seluruh jaringan."
    />

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
            label="Pemilik aktif"
            value={summary.owner_active}
            hint={`${summary.owner_suspended} akun ditangguhkan`}
            icon={UsersRound}
            tone="emerald"
        />
        <StatCard
            label="Properti aktif"
            value={summary.property_active}
            hint={`${summary.property_archived} properti diarsipkan`}
            icon={Building2}
            tone="sky"
        />
        <StatCard
            label="Okupansi kamar"
            value={formatPercent(summary.occupancy_percent)}
            hint={`${summary.room_occupied} dari ${summary.room_total} kamar siap sewa`}
            icon={Percent}
            tone="violet"
        />
        <StatCard
            label="Masa sewa aktif"
            value={summary.tenancy_active}
            hint={`${summary.tenancy_scheduled} masa sewa terjadwal`}
            icon={CalendarCheck2}
            tone="amber"
        />
    </section>

    <section class="grid gap-5 xl:grid-cols-3">
        <Panel
            class="xl:col-span-2"
            title="Pertumbuhan pemilik"
            description="Jumlah akun pemilik baru per bulan selama enam bulan terakhir."
        >
            <div class="flex h-52 items-end gap-2 sm:gap-4">
                {#each ownerTrend as item (item.month)}
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-bold tabular-nums"
                            >{item.count}</span
                        >
                        <div
                            class="w-full max-w-14 rounded-t-lg bg-linear-to-t from-primary/70 to-primary transition-all"
                            style={`height: ${Math.max(6, (item.count / maxTrend) * 100)}%`}
                            role="img"
                            aria-label={`${item.label}: ${item.count} pemilik baru`}
                        ></div>
                        <span class="text-[0.6875rem] font-medium text-muted-foreground"
                            >{item.label}</span
                        >
                    </div>
                {/each}
            </div>
            {#if trend}
                <p
                    class="mt-5 border-t border-border/60 pt-3 text-xs text-muted-foreground"
                >
                    Bulan berjalan ({formatMonth(trend.month)}):
                    <span class="font-semibold text-foreground"
                        >{trend.count} pemilik baru</span
                    >.
                </p>
            {/if}
        </Panel>

        <Panel title="Ringkasan inventaris">
            <dl class="space-y-4 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted-foreground">
                        <DoorOpen class="size-4" /> Total kamar
                    </dt>
                    <dd class="font-bold">{summary.room_total}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted-foreground">
                        <UsersRound class="size-4" /> Kamar terisi
                    </dt>
                    <dd class="font-bold">{summary.room_occupied}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-muted-foreground">
                        <ChartColumn class="size-4" /> Okupansi
                    </dt>
                    <dd class="font-bold"
                        >{formatPercent(summary.occupancy_percent)}</dd
                    >
                </div>
            </dl>
            <div class="mt-4 h-2 overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-primary"
                    style={`width: ${Math.min(100, summary.occupancy_percent)}%`}
                ></div>
            </div>
            <p class="mt-2 text-xs text-muted-foreground">
                Dihitung dari kamar berstatus dapat disewakan dan masa sewa
                aktif saat ini.
            </p>
        </Panel>
    </section>

    <Panel
        title="Okupansi per properti"
        description="Perbandingan kamar terisi terhadap total kamar pada setiap properti aktif."
        flush
    >
        {#if properties.length === 0}
            <EmptyState
                icon={Building2}
                title="Belum ada properti aktif"
                description="Statistik properti akan muncul setelah pemilik menambahkan data."
            />
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Properti</th>
                            <th class="px-5 py-3 font-semibold">Pemilik</th>
                            <th class="px-5 py-3 font-semibold">Kamar</th>
                            <th class="px-5 py-3 font-semibold">Terisi</th>
                            <th class="w-56 px-5 py-3 font-semibold"
                                >Okupansi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each properties as property (property.id)}
                            <tr class="hover:bg-muted/30">
                                <td class="px-5 py-3.5 font-semibold"
                                    >{property.name}</td
                                >
                                <td class="px-5 py-3.5 text-muted-foreground"
                                    >{property.owner ?? '—'}</td
                                >
                                <td class="px-5 py-3.5 tabular-nums"
                                    >{property.room_count}</td
                                >
                                <td class="px-5 py-3.5 tabular-nums"
                                    >{property.occupied_rooms}</td
                                >
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <div
                                            class="h-1.5 w-full max-w-32 overflow-hidden rounded-full bg-muted"
                                        >
                                            <div
                                                class="h-full rounded-full bg-primary"
                                                style={`width: ${Math.min(100, property.occupancy_percent)}%`}
                                            ></div>
                                        </div>
                                        <span
                                            class="w-11 text-right text-xs font-semibold tabular-nums"
                                            >{formatPercent(
                                                property.occupancy_percent,
                                            )}</span
                                        >
                                    </div>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        {/if}
    </Panel>
</main>

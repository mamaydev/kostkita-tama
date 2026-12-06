<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Dasbor platform', href: '/platform' }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Activity from '@lucide/svelte/icons/activity';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Building2 from '@lucide/svelte/icons/building-2';
    import CalendarCheck2 from '@lucide/svelte/icons/calendar-check-2';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import UsersRound from '@lucide/svelte/icons/users-round';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatCard from '@/components/StatCard.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { formatDate, formatDateTime, statusLabel } from '@/lib/format';

    type Owner = {
        id: number;
        name: string;
        email: string;
        account_status: string;
        created_at: string | null;
        tenant_name: string | null;
        property_count: number;
    };

    type Audit = {
        id: number;
        action: string;
        actor: string | null;
        occurred_at: string;
    };

    let {
        ownerCounts,
        propertyCount,
        roomCount,
        tenantCount,
        activeTenancyCount,
        newOwnerCount,
        recentOwners,
        recentAudit,
    }: {
        ownerCounts: { active: number; suspended: number };
        propertyCount: number;
        roomCount: number;
        tenantCount: number;
        activeTenancyCount: number;
        newOwnerCount: number;
        recentOwners: Owner[];
        recentAudit: Audit[];
    } = $props();

    const actionLabels: Record<string, string> = {
        'platform.owner_activated': 'Akun pemilik diaktifkan',
        'platform.owner_suspended': 'Akun pemilik ditangguhkan',
        'platform.owner_created': 'Akun pemilik dibuat',
        'owner.registered': 'Pemilik baru mendaftar',
    };

    const initials = (name: string) =>
        name
            .split(' ')
            .slice(0, 2)
            .map((part) => part[0]?.toUpperCase() ?? '')
            .join('');
</script>

<AppHead title="Dasbor Platform" />

<main class="page-container">
    <PageHeader
        eyebrow="Super Admin"
        title="Dasbor platform"
        description="Pantau kesehatan jaringan KostKita. Ringkasan agregat ini tidak membuka rincian transaksi atau data operasional tenant."
    >
        <LinkButton href="/platform/owners">
            Kelola pemilik
            <ArrowRight class="size-4" />
        </LinkButton>
    </PageHeader>

    <section
        aria-label="Statistik platform"
        class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
    >
        <StatCard
            label="Pemilik aktif"
            value={ownerCounts.active}
            hint={`${newOwnerCount} pemilik baru dalam 30 hari`}
            icon={UsersRound}
            tone="emerald"
        />
        <StatCard
            label="Properti aktif"
            value={propertyCount}
            hint="Properti yang beroperasi saat ini"
            icon={Building2}
            tone="sky"
        />
        <StatCard
            label="Kamar terdaftar"
            value={roomCount}
            hint="Tidak termasuk kamar diarsipkan"
            icon={DoorOpen}
            tone="violet"
        />
        <StatCard
            label="Masa sewa aktif"
            value={activeTenancyCount}
            hint={`${tenantCount} penyewa tercatat di jaringan`}
            icon={CalendarCheck2}
            tone="amber"
        />
    </section>

    <section class="grid gap-5 xl:grid-cols-3">
        <Panel
            class="xl:col-span-2"
            title="Pemilik terbaru"
            description="Akun pemilik yang paling baru bergabung."
            href="/platform/owners"
            flush
        >
            {#if recentOwners.length === 0}
                <EmptyState
                    icon={UsersRound}
                    title="Belum ada pemilik"
                    description="Pemilik yang mendaftar akan muncul di sini."
                />
            {:else}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[38rem] text-left text-sm">
                        <thead
                            class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                        >
                            <tr>
                                <th class="px-5 py-3 font-semibold">Pemilik</th>
                                <th class="px-5 py-3 font-semibold">Usaha</th>
                                <th class="px-5 py-3 font-semibold">Properti</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                                <th class="px-5 py-3 text-right font-semibold"
                                    >Bergabung</th
                                >
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60">
                            {#each recentOwners as owner (owner.id)}
                                <tr class="transition-colors hover:bg-muted/30">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary"
                                                >{initials(owner.name)}</span
                                            >
                                            <div class="min-w-0">
                                                <Link
                                                    href={`/platform/owners/${owner.id}`}
                                                    class="block truncate font-semibold hover:text-primary"
                                                    >{owner.name}</Link
                                                >
                                                <p
                                                    class="truncate text-xs text-muted-foreground"
                                                >
                                                    {owner.email}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td
                                        class="px-5 py-3.5 text-muted-foreground"
                                        >{owner.tenant_name ?? '—'}</td
                                    >
                                    <td class="px-5 py-3.5 font-medium"
                                        >{owner.property_count}</td
                                    >
                                    <td class="px-5 py-3.5">
                                        <StatusBadge
                                            status={owner.account_status}
                                        />
                                    </td>
                                    <td
                                        class="px-5 py-3.5 text-right text-xs whitespace-nowrap text-muted-foreground"
                                        >{formatDate(owner.created_at)}</td
                                    >
                                </tr>
                            {/each}
                        </tbody>
                    </table>
                </div>
            {/if}
        </Panel>

        <div class="space-y-5">
            <Panel title="Kesehatan jaringan">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted-foreground">Pemilik ditangguhkan</dt>
                        <dd class="font-bold">{ownerCounts.suspended}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted-foreground">Penyewa terdaftar</dt>
                        <dd class="font-bold">{tenantCount}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-muted-foreground">Masa sewa aktif</dt>
                        <dd class="font-bold">{activeTenancyCount}</dd>
                    </div>
                </dl>
                <div
                    class="mt-4 flex items-start gap-2.5 rounded-xl border border-emerald-600/15 bg-emerald-500/8 p-3 text-xs leading-5 text-emerald-800 dark:text-emerald-300"
                >
                    <ShieldCheck class="mt-0.5 size-4 shrink-0" />
                    <p>
                        Data operasional tenant tetap terisolasi. Super Admin
                        hanya melihat agregat dan audit akses.
                    </p>
                </div>
            </Panel>

            <Panel
                title="Aktivitas platform"
                description="Enam peristiwa terakhir."
                flush
            >
                {#if recentAudit.length === 0}
                    <EmptyState
                        icon={Activity}
                        title="Belum ada aktivitas"
                        description="Perubahan status dan pendaftaran pemilik akan tercatat."
                    />
                {:else}
                    <ol class="divide-y divide-border/60">
                        {#each recentAudit as log (log.id)}
                            <li class="flex gap-3 px-5 py-3.5">
                                <span
                                    class="mt-1 flex size-7 shrink-0 items-center justify-center rounded-full bg-muted text-muted-foreground"
                                >
                                    <Activity class="size-3.5" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium">
                                        {actionLabels[log.action] ??
                                            statusLabel(log.action)}
                                    </p>
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {log.actor ?? 'Sistem'} ·
                                        {formatDateTime(log.occurred_at)}
                                    </p>
                                </div>
                            </li>
                        {/each}
                    </ol>
                {/if}
            </Panel>
        </div>
    </section>
</main>

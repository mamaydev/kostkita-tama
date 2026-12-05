<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Pemilik kost', href: '/platform/owners' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Search from '@lucide/svelte/icons/search';
    import UsersRound from '@lucide/svelte/icons/users-round';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate } from '@/lib/format';
    import { getInitials } from '@/lib/initials';

    type Owner = {
        id: number;
        name: string;
        email: string;
        account_status: string;
        email_verified_at: string | null;
        created_at: string | null;
        tenant_name: string | null;
        property_count: number;
        room_count: number;
    };

    type Paginator = {
        data: Owner[];
        links: { url: string | null; label: string; active: boolean }[];
        from: number | null;
        to: number | null;
        total: number;
    };

    let {
        owners,
        filters,
    }: {
        owners: Paginator;
        filters: { q: string; status: string };
    } = $props();

    const hasFilters = $derived(Boolean(filters.q || filters.status));
</script>

<AppHead title="Pemilik Kost" />

<main class="page-container">
    <PageHeader
        eyebrow="Manajemen platform"
        title="Pemilik kost"
        description="Kelola akses pemilik ke jaringan KostKita. Penangguhan menghentikan akses tanpa menghapus data operasional."
    >
        <LinkButton href="/platform/statistics" variant="outline">
            Lihat statistik
        </LinkButton>
    </PageHeader>

    <Form
        action="/platform/owners"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_13rem_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="q" class="field-label">Cari pemilik</label>
                <div class="relative">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        id="q"
                        name="q"
                        value={filters.q}
                        placeholder="Nama atau email"
                        class="pl-9"
                    />
                </div>
            </div>
            <div class="space-y-1.5">
                <label for="status" class="field-label">Status akun</label>
                <select id="status" name="status" value={filters.status}>
                    <option value="">Semua status</option>
                    <option value="active">Aktif</option>
                    <option value="suspended">Ditangguhkan</option>
                </select>
            </div>
            <Button type="submit" disabled={processing}>
                {processing ? 'Memfilter…' : 'Terapkan'}
            </Button>
            {#if hasFilters}
                <Link
                    href="/platform/owners"
                    class="inline-flex h-10 items-center justify-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                >
                    Reset
                </Link>
            {/if}
        {/snippet}
    </Form>

    <Panel flush>
        <div
            class="flex flex-wrap items-center justify-between gap-2 border-b border-border/60 px-5 py-4"
        >
            <div>
                <h2 class="text-[0.9375rem] font-bold">Daftar pemilik</h2>
                <p class="text-xs text-muted-foreground">
                    {owners.total} akun pemilik terdaftar
                </p>
            </div>
            {#if hasFilters}
                <span
                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary"
                    >Filter aktif</span
                >
            {/if}
        </div>

        {#if owners.data.length === 0}
            <EmptyState
                icon={UsersRound}
                title={hasFilters
                    ? 'Tidak ada pemilik yang cocok'
                    : 'Belum ada pemilik'}
                description={hasFilters
                    ? 'Coba ubah kata kunci atau status akun.'
                    : 'Akun pemilik yang mendaftar akan muncul di sini.'}
            >
                {#if hasFilters}
                    <LinkButton href="/platform/owners" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {/if}
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[48rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Pemilik</th>
                            <th class="px-5 py-3 font-semibold">Usaha</th>
                            <th class="px-5 py-3 font-semibold">Jejaring</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Bergabung</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each owners.data as owner (owner.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary"
                                            >{getInitials(owner.name)}</span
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
                                <td class="px-5 py-3.5">
                                    <p class="font-medium"
                                        >{owner.tenant_name ?? '—'}</p
                                    >
                                    <p class="text-xs text-muted-foreground">
                                        {owner.email_verified_at
                                            ? 'Email terverifikasi'
                                            : 'Email belum terverifikasi'}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium"
                                        >{owner.property_count} properti</p
                                    >
                                    <p class="text-xs text-muted-foreground">
                                        {owner.room_count} kamar
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <StatusBadge status={owner.account_status} />
                                </td>
                                <td
                                    class="px-5 py-3.5 text-xs whitespace-nowrap text-muted-foreground"
                                >
                                    {formatDate(owner.created_at)}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/platform/owners/${owner.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Kelola</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={owners} noun="pemilik" />
        {/if}
    </Panel>
</main>

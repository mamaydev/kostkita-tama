<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Audit & monitoring', href: '/platform/audit' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ScrollText from '@lucide/svelte/icons/scroll-text';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDateTime } from '@/lib/format';

    type Log = {
        id: number;
        action: string;
        subject_type: string | null;
        subject_id: number | null;
        actor: { name: string; email: string } | null;
        reason: string | null;
        occurred_at: string;
    };

    type Paginator = {
        data: Log[];
        links: { url: string | null; label: string; active: boolean }[];
        from: number | null;
        to: number | null;
        total: number;
    };

    let {
        logs,
        filters,
        actions,
    }: {
        logs: Paginator;
        filters: { action: string; from: string; to: string };
        actions: string[];
    } = $props();

    const actionLabels: Record<string, string> = {
        'platform.owner_activated': 'Akun pemilik diaktifkan',
        'platform.owner_suspended': 'Akun pemilik ditangguhkan',
        'owner.registered': 'Pemilik baru mendaftar',
    };

    const hasFilters = $derived(
        Boolean(filters.action || filters.from || filters.to),
    );
</script>

<AppHead title="Audit & Monitoring" />

<main class="page-container">
    <PageHeader
        eyebrow="Pengawasan platform"
        title="Audit & monitoring"
        description="Jejak aktivitas platform dan pendaftaran pemilik. Catatan audit tidak dapat diubah dari antarmuka."
    >
        <span
            class="inline-flex items-center gap-1.5 rounded-full border border-emerald-600/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-700 dark:text-emerald-300"
        >
            <ShieldCheck class="size-3.5" />
            Audit aktif
        </span>
    </PageHeader>

    <Form
        action="/platform/audit"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_10rem_10rem_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="action" class="field-label">Jenis aktivitas</label>
                <select id="action" name="action" value={filters.action}>
                    <option value="">Semua aktivitas</option>
                    {#each actions as action (action)}
                        <option value={action}
                            >{actionLabels[action] ?? action}</option
                        >
                    {/each}
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="from" class="field-label">Dari tanggal</label>
                <Input id="from" name="from" type="date" value={filters.from} />
            </div>
            <div class="space-y-1.5">
                <label for="to" class="field-label">Sampai tanggal</label>
                <Input id="to" name="to" type="date" value={filters.to} />
            </div>
            <Button type="submit" disabled={processing}>Terapkan</Button>
            {#if hasFilters}
                <Link
                    href="/platform/audit"
                    class="inline-flex h-10 items-center justify-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                    >Reset</Link
                >
            {/if}
        {/snippet}
    </Form>

    <Panel flush>
        <div
            class="flex flex-wrap items-center justify-between gap-2 border-b border-border/60 px-5 py-4"
        >
            <div>
                <h2 class="text-[0.9375rem] font-bold">Jejak audit</h2>
                <p class="text-xs text-muted-foreground">
                    {logs.total} catatan aktivitas
                </p>
            </div>
            {#if hasFilters}
                <span
                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary"
                    >Filter aktif</span
                >
            {/if}
        </div>

        {#if logs.data.length === 0}
            <EmptyState
                icon={ScrollText}
                title="Belum ada catatan audit"
                description={hasFilters
                    ? 'Tidak ada aktivitas yang cocok dengan filter ini.'
                    : 'Aktivitas platform akan tercatat otomatis di sini.'}
            >
                {#if hasFilters}
                    <Link
                        href="/platform/audit"
                        class="text-sm font-semibold text-primary hover:underline"
                        >Hapus filter</Link
                    >
                {/if}
            </EmptyState>
        {:else}
            <ol class="divide-y divide-border/60">
                {#each logs.data as log (log.id)}
                    <li class="flex gap-4 px-5 py-4">
                        <span
                            class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/8 text-primary ring-1 ring-primary/10"
                        >
                            <ScrollText class="size-4" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <p class="text-sm font-semibold">
                                    {actionLabels[log.action] ?? log.action}
                                </p>
                                <time
                                    class="text-xs whitespace-nowrap text-muted-foreground"
                                    >{formatDateTime(log.occurred_at)}</time
                                >
                            </div>
                            <p class="mt-1 text-xs text-muted-foreground">
                                {log.actor
                                    ? `${log.actor.name} · ${log.actor.email}`
                                    : 'Sistem'}
                                {#if log.subject_type}
                                    · subjek {log.subject_type}
                                    {#if log.subject_id}#{log.subject_id}{/if}
                                {/if}
                            </p>
                            {#if log.reason}
                                <p
                                    class="mt-2 rounded-lg border bg-muted/30 px-3 py-2 text-xs leading-5 text-muted-foreground"
                                >
                                    {log.reason}
                                </p>
                            {/if}
                        </div>
                    </li>
                {/each}
            </ol>
            <Pagination paginator={logs} noun="catatan" />
        {/if}
    </Panel>
</main>

<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Penyewa', href: '/owner/residents' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import Plus from '@lucide/svelte/icons/plus';
    import Search from '@lucide/svelte/icons/search';
    import UsersRound from '@lucide/svelte/icons/users-round';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { getInitials } from '@/lib/initials';
    import { whatsappUrl } from '@/lib/format';

    type Resident = {
        id: number;
        full_name: string;
        whatsapp_number: string;
        contact_info: string | null;
        archived_at: string | null;
        tenancies_count: number;
    };

    let {
        residents,
        filters,
    }: {
        residents: {
            data: Resident[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        filters: { search: string; include_archived: boolean };
    } = $props();

    const hasFilters = $derived(
        Boolean(filters.search || filters.include_archived),
    );
</script>

<AppHead title="Penyewa" />

<main class="page-container">
    <PageHeader
        eyebrow="Data kost"
        title="Penyewa"
        description="Simpan kontak penyewa untuk mengelola booking dan masa sewa. Penyewa tidak memerlukan akun aplikasi."
    >
        <LinkButton href="/owner/residents/create">
            <Plus class="size-4" />
            Tambah penyewa
        </LinkButton>
    </PageHeader>

    <Form
        action="/owner/residents"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="search" class="field-label">Cari penyewa</label>
                <div class="relative">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        id="search"
                        name="search"
                        value={filters.search}
                        placeholder="Nama atau nomor WhatsApp"
                        class="pl-9"
                    />
                </div>
            </div>
            <label
                class="flex h-10 items-center gap-2.5 text-sm font-medium text-muted-foreground"
            >
                <input
                    type="checkbox"
                    name="include_archived"
                    value="1"
                    checked={filters.include_archived}
                    class="size-4 rounded border-input"
                />
                Tampilkan arsip
            </label>
            <div class="flex gap-2">
                <Button type="submit" disabled={processing}>Terapkan</Button>
                {#if hasFilters}
                    <Link
                        href="/owner/residents"
                        class="inline-flex h-10 items-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                        >Reset</Link
                    >
                {/if}
            </div>
        {/snippet}
    </Form>

    <Panel
        title="Daftar penyewa"
        description={`${residents.total} kontak penyewa`}
        flush
    >
        {#if residents.data.length === 0}
            <EmptyState
                icon={UsersRound}
                title={hasFilters
                    ? 'Tidak ada penyewa yang cocok'
                    : 'Belum ada penyewa'}
                description={hasFilters
                    ? 'Coba ubah kata kunci atau tampilkan arsip.'
                    : 'Tambahkan kontak penyewa untuk mulai mencatat booking atau check-in.'}
            >
                {#if hasFilters}
                    <LinkButton href="/owner/residents" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {:else}
                    <LinkButton href="/owner/residents/create"
                        >Tambah penyewa</LinkButton
                    >
                {/if}
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Penyewa</th>
                            <th class="px-5 py-3 font-semibold">WhatsApp</th>
                            <th class="px-5 py-3 font-semibold">Masa sewa</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each residents.data as resident (resident.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary"
                                            >{getInitials(
                                                resident.full_name,
                                            )}</span
                                        >
                                        <div class="min-w-0">
                                            <Link
                                                href={`/owner/residents/${resident.id}`}
                                                class="block truncate font-semibold hover:text-primary"
                                                >{resident.full_name}</Link
                                            >
                                            <p
                                                class="truncate text-xs text-muted-foreground"
                                            >
                                                {resident.contact_info ??
                                                    'Tidak ada kontak tambahan'}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <a
                                        href={whatsappUrl(
                                            resident.whatsapp_number,
                                        )}
                                        target="_blank"
                                        rel="noreferrer"
                                        class="inline-flex items-center gap-1.5 text-xs font-medium text-primary hover:underline"
                                    >
                                        <MessageCircle class="size-3.5" />
                                        {resident.whatsapp_number}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold"
                                        >{resident.tenancies_count}</span
                                    >
                                    <span class="text-xs text-muted-foreground"
                                        > masa sewa</span
                                    >
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[0.6875rem] font-semibold {resident.archived_at
                                            ? 'bg-muted/60 text-muted-foreground'
                                            : 'border-emerald-600/20 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'}"
                                    >
                                        <span
                                            class="size-1.5 rounded-full {resident.archived_at
                                                ? 'bg-muted-foreground/50'
                                                : 'bg-emerald-500'}"
                                        ></span>
                                        {resident.archived_at
                                            ? 'Diarsipkan'
                                            : 'Aktif'}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/owner/residents/${resident.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Detail</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={residents} noun="penyewa" />
        {/if}
    </Panel>
</main>

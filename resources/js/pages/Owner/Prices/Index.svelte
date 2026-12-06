<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Katalog', href: '/owner/properties' },
            { title: 'Riwayat tarif', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Plus from '@lucide/svelte/icons/plus';
    import Tag from '@lucide/svelte/icons/tag';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { formatDate, formatRupiah } from '@/lib/format';

    type Price = {
        id: number;
        monthly_rent_rupiah: number;
        effective_from: string;
        effective_until_exclusive: string | null;
        effective_until_date: string | null;
        can_edit: boolean;
        can_end: boolean;
        source: 'room' | 'room_type';
    };

    let {
        target,
        listUrl,
        createUrl,
        price,
        prices,
        effectiveOn,
    }: {
        target: { type: 'room' | 'room_type'; id: number; label: string };
        listUrl: string;
        createUrl: string;
        price: {
            monthly_rent_rupiah: number;
            source: 'room' | 'room_type';
            effective_from: string;
            effective_until_exclusive: string | null;
        } | null;
        prices: Price[];
        effectiveOn: string;
    } = $props();
</script>

<AppHead title="Riwayat tarif" />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow={target.label}
        title="Riwayat tarif bulanan"
        description="Periode tarif memakai tanggal akhir inklusif dan disimpan sebagai riwayat."
    >
        <LinkButton href={listUrl} variant="outline">Kembali</LinkButton>
        <LinkButton href={createUrl}>
            <Plus class="size-4" />
            Tambah tarif
        </LinkButton>
    </PageHeader>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[21rem_minmax(0,1fr)] lg:items-start">
        <Panel
            title="Tarif aktif"
            description={`Berlaku untuk ${formatDate(effectiveOn)}`}
        >
            {#if price}
                <div class="flex items-start gap-3">
                    <span
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary ring-1 ring-primary/15"
                    >
                        <Tag class="size-5" />
                    </span>
                    <div>
                        <p class="tabular text-2xl font-extrabold tracking-tight">
                            {formatRupiah(price.monthly_rent_rupiah)}
                        </p>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {price.source === 'room'
                                ? 'Override khusus kamar'
                                : 'Tarif tipe kamar'}
                            · mulai {formatDate(price.effective_from)}
                        </p>
                    </div>
                </div>
            {:else}
                <p class="text-sm leading-6 text-muted-foreground">
                    Belum ada tarif yang berlaku. Tarif kesepakatan dapat
                    dimasukkan manual pada proses booking atau check-in.
                </p>
            {/if}
        </Panel>

        <Panel
            title="Periode tarif"
            description={`${prices.length} periode tercatat`}
            flush
        >
            {#if prices.length === 0}
                <EmptyState
                    icon={Tag}
                    title="Belum ada tarif"
                    description="Tambahkan tarif dengan tanggal mulai berlakunya."
                >
                    <LinkButton href={createUrl}>Tambah tarif</LinkButton>
                </EmptyState>
            {:else}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left text-sm">
                        <thead
                            class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                        >
                            <tr>
                                <th class="px-5 py-3 font-semibold"
                                    >Tarif bulanan</th
                                >
                                <th class="px-5 py-3 font-semibold"
                                    >Mulai berlaku</th
                                >
                                <th class="px-5 py-3 font-semibold"
                                    >Akhir berlaku</th
                                >
                                <th class="px-5 py-3 font-semibold">Sumber</th>
                                <th class="px-5 py-3 text-right font-semibold"
                                    >Aksi</th
                                >
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60">
                            {#each prices as item (item.id)}
                                <tr
                                    class="transition-colors hover:bg-muted/30"
                                >
                                    <td
                                        class="tabular px-5 py-3.5 font-semibold"
                                    >
                                        {formatRupiah(
                                            item.monthly_rent_rupiah,
                                        )}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        {formatDate(item.effective_from)}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        {item.effective_until_date
                                            ? formatDate(item.effective_until_date)
                                            : 'Tanpa tanggal akhir'}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        {item.source === 'room'
                                            ? 'Kamar'
                                            : 'Tipe kamar'}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <Link
                                            href={`/owner/prices/${item.id}/edit`}
                                            class="text-xs font-semibold text-primary hover:underline"
                                            >Kelola</Link
                                        >
                                    </td>
                                </tr>
                            {/each}
                        </tbody>
                    </table>
                </div>
            {/if}
        </Panel>
    </div>
</main>

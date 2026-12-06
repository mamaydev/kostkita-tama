<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Tagihan', href: '/owner/invoices' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDate, formatRupiah } from '@/lib/format';

    type Invoice = {
        id: number;
        invoice_number: string;
        due_date: string;
        cycle_start_date: string | null;
        cycle_end_exclusive: string | null;
        property: { id: number; name: string } | null;
        room: { id: number; code: string } | null;
        resident: { id: number; full_name: string } | null;
        tenancy_id: number | null;
        total_due_rupiah: number;
        paid_rupiah: number;
        balance_rupiah: number;
        status: string;
    };

    let {
        invoices,
        properties,
        filters,
    }: {
        invoices: {
            data: Invoice[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        properties: { id: number; name: string }[];
        filters: { status: string; property_id: string; tenancy_id: string };
    } = $props();

    const hasFilters = $derived(
        Boolean(filters.status || filters.property_id || filters.tenancy_id),
    );
</script>

<AppHead title="Tagihan" />

<main class="page-container">
    <PageHeader
        eyebrow="Keuangan"
        title="Tagihan"
        description="Saldo dihitung dari kewajiban, penyesuaian, pembayaran, dan settlement deposit. Backend tetap menjadi sumber kebenaran."
    >
        <LinkButton href="/owner/payments/create">
            <Wallet class="size-4" />
            Catat penerimaan
        </LinkButton>
    </PageHeader>

    <Form
        action="/owner/invoices"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-3 lg:grid-cols-[1fr_1fr_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" value={filters.status}>
                    <option value="">Semua status</option>
                    <option value="unpaid">Belum dibayar</option>
                    <option value="partial">Dibayar sebagian</option>
                    <option value="overdue">Terlambat</option>
                    <option value="paid">Lunas</option>
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="property_id" class="field-label">Properti</label>
                <select
                    id="property_id"
                    name="property_id"
                    value={filters.property_id}
                >
                    <option value="">Semua properti</option>
                    {#each properties as property (property.id)}
                        <option value={property.id}>{property.name}</option>
                    {/each}
                </select>
            </div>
            <Button type="submit" disabled={processing}>Terapkan</Button>
            {#if hasFilters}
                <Link
                    href="/owner/invoices"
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
                <h2 class="text-[0.9375rem] font-bold">Daftar tagihan</h2>
                <p class="text-xs text-muted-foreground">
                    {invoices.total} tagihan · saldo dihitung otomatis
                </p>
            </div>
            {#if hasFilters}
                <span
                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary"
                    >Filter aktif</span
                >
            {/if}
        </div>

        {#if invoices.data.length === 0}
            <EmptyState
                icon={ReceiptText}
                title={hasFilters
                    ? 'Tidak ada tagihan yang cocok'
                    : 'Belum ada tagihan'}
                description={hasFilters
                    ? 'Coba ubah filter status atau properti.'
                    : 'Tagihan sewa dibuat saat check-in dan dilanjutkan otomatis setiap siklus bulanan.'}
            >
                {#if hasFilters}
                    <LinkButton href="/owner/invoices" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {/if}
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[62rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tagihan</th>
                            <th class="px-5 py-3 font-semibold">Penyewa</th>
                            <th class="px-5 py-3 font-semibold">
                                Properti / kamar
                            </th>
                            <th class="px-5 py-3 font-semibold">Jatuh tempo</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Total</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Sisa</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each invoices.data as invoice (invoice.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <Link
                                        href={`/owner/invoices/${invoice.id}`}
                                        class="font-semibold hover:text-primary hover:underline"
                                        >{invoice.invoice_number}</Link
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {invoice.cycle_start_date &&
                                        invoice.cycle_end_exclusive
                                            ? `${formatDate(invoice.cycle_start_date)} – ${formatDate(invoice.cycle_end_exclusive)}`
                                            : 'Tanpa siklus'}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    {#if invoice.resident}
                                        <Link
                                            href={`/owner/residents/${invoice.resident.id}`}
                                            class="font-medium hover:text-primary hover:underline"
                                            >{invoice.resident.full_name}</Link
                                        >
                                    {:else}
                                        <span class="text-muted-foreground"
                                            >—</span
                                        >
                                    {/if}
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium"
                                        >{invoice.property?.name ?? '—'}</p
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {invoice.room
                                            ? `Kamar ${invoice.room.code}`
                                            : '—'}
                                    </p>
                                </td>
                                <td
                                    class="px-5 py-3.5 text-xs whitespace-nowrap"
                                >
                                    {formatDate(invoice.due_date)}
                                </td>
                                <td class="px-5 py-3.5">
                                    <StatusBadge status={invoice.status} />
                                </td>
                                <td
                                    class="px-5 py-3.5 text-right whitespace-nowrap tabular-nums"
                                >
                                    {formatRupiah(invoice.total_due_rupiah)}
                                </td>
                                <td
                                    class="px-5 py-3.5 text-right font-bold whitespace-nowrap tabular-nums {invoice.balance_rupiah >
                                    0
                                        ? 'text-foreground'
                                        : 'text-muted-foreground'}"
                                >
                                    {formatRupiah(invoice.balance_rupiah)}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div
                                        class="flex items-center justify-end gap-3"
                                    >
                                        {#if invoice.balance_rupiah > 0}
                                            <Link
                                                href={`/owner/payments/create?invoice_id=${invoice.id}`}
                                                class="text-xs font-semibold text-primary hover:underline"
                                                >Bayar</Link
                                            >
                                        {/if}
                                        <Link
                                            href={`/owner/invoices/${invoice.id}`}
                                            class="text-xs font-semibold text-muted-foreground hover:text-foreground"
                                            >Detail</Link
                                        >
                                    </div>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={invoices} noun="tagihan" />
        {/if}
    </Panel>
</main>

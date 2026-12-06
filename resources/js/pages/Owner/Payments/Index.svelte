<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Penerimaan', href: '/owner/payments' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Banknote from '@lucide/svelte/icons/banknote';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah, methodLabels } from '@/lib/format';

    type Payment = {
        id: number;
        amount_rupiah: number;
        occurred_on: string;
        method: string;
        category: string;
        description: string | null;
        external_reference: string | null;
        allocations: {
            target: string;
            amount_rupiah: number;
            resident: string | null;
        }[];
    };

    let {
        payments,
        filters,
    }: {
        payments: {
            data: Payment[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        filters: { from: string; to: string; method: string };
    } = $props();

    const categoryLabel: Record<string, string> = {
        rent_receipt: 'Penerimaan sewa',
        mixed_receipt: 'Sewa + deposit',
        deposit_receipt: 'Penerimaan deposit',
    };

    const hasFilters = $derived(
        Boolean(filters.from || filters.to || filters.method),
    );
</script>

<AppHead title="Penerimaan" />

<main class="page-container">
    <PageHeader
        eyebrow="Keuangan"
        title="Penerimaan"
        description="Setiap transfer dicatat satu kali, dengan alokasi sewa dan deposit yang terpisah. Catat hanya dana yang benar-benar diterima."
    >
        <LinkButton href="/owner/payments/create">
            <Banknote class="size-4" />
            Catat transfer
        </LinkButton>
    </PageHeader>

    <Form
        action="/owner/payments"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="from" class="field-label">Dari tanggal</label>
                <Input id="from" name="from" type="date" value={filters.from} />
            </div>
            <div class="space-y-1.5">
                <label for="to" class="field-label">Sampai tanggal</label>
                <Input id="to" name="to" type="date" value={filters.to} />
            </div>
            <div class="space-y-1.5">
                <label for="method" class="field-label">Metode</label>
                <select id="method" name="method" value={filters.method}>
                    <option value="">Semua metode</option>
                    <option value="bank_transfer">Transfer bank</option>
                    <option value="cash">Tunai</option>
                    <option value="e_wallet">Dompet digital</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>
            <Button type="submit" disabled={processing}>Terapkan</Button>
            {#if hasFilters}
                <Link
                    href="/owner/payments"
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
                <h2 class="text-[0.9375rem] font-bold">Riwayat penerimaan</h2>
                <p class="text-xs text-muted-foreground">
                    {payments.total} transaksi kas masuk
                </p>
            </div>
            {#if hasFilters}
                <span
                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary"
                    >Filter aktif</span
                >
            {/if}
        </div>

        {#if payments.data.length === 0}
            <EmptyState
                icon={Wallet}
                title={hasFilters
                    ? 'Tidak ada penerimaan yang cocok'
                    : 'Belum ada penerimaan'}
                description={hasFilters
                    ? 'Coba ubah rentang tanggal atau metode pembayaran.'
                    : 'Catat transfer yang sudah benar-benar diterima agar saldo tagihan akurat.'}
            >
                {#if hasFilters}
                    <LinkButton href="/owner/payments" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {:else}
                    <LinkButton href="/owner/payments/create"
                        >Catat transfer</LinkButton
                    >
                {/if}
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[58rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">
                                Tanggal / referensi
                            </th>
                            <th class="px-5 py-3 font-semibold">Kategori</th>
                            <th class="px-5 py-3 font-semibold">Alokasi</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Transfer aktual</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each payments.data as payment (payment.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold"
                                        >{formatDate(payment.occurred_on)}</p
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {payment.external_reference ??
                                            methodLabels[payment.method] ??
                                            payment.method}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium"
                                        >{categoryLabel[payment.category] ??
                                            payment.category}</p
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {methodLabels[payment.method] ??
                                            payment.method}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    {#each payment.allocations as allocation, index (index)}
                                        <p class="text-xs">
                                            <span class="font-medium"
                                                >{allocation.target}</span
                                            >
                                            {allocation.resident
                                                ? ` · ${allocation.resident}`
                                                : ''}
                                            <span
                                                class="ml-1 font-semibold tabular-nums"
                                                >{formatRupiah(
                                                    allocation.amount_rupiah,
                                                )}</span
                                            >
                                        </p>
                                    {:else}
                                        <p class="text-xs text-muted-foreground">
                                            Tanpa alokasi
                                        </p>
                                    {/each}
                                </td>
                                <td
                                    class="px-5 py-3.5 text-right font-bold whitespace-nowrap tabular-nums"
                                >
                                    {formatRupiah(payment.amount_rupiah)}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/owner/payments/${payment.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Detail</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={payments} noun="penerimaan" />
        {/if}
    </Panel>
</main>

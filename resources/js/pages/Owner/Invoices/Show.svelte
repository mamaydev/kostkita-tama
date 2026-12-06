<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Tagihan', href: '/owner/invoices' },
            { title: 'Detail tagihan', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Banknote from '@lucide/svelte/icons/banknote';
    import CircleDollarSign from '@lucide/svelte/icons/circle-dollar-sign';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import {
        formatDate,
        formatDateTime,
        formatRupiah,
        methodLabels,
    } from '@/lib/format';

    type Invoice = {
        id: number;
        invoice_number: string;
        issued_at: string;
        due_date: string;
        cycle_start_date: string | null;
        cycle_end_exclusive: string | null;
        property: { name: string } | null;
        room: { code: string } | null;
        resident: {
            full_name: string;
            whatsapp_number: string;
        } | null;
        total_due_rupiah: number;
        paid_rupiah: number;
        balance_rupiah: number;
        status: string;
        lines: {
            id: number;
            kind: string;
            description: string;
            amount_rupiah: number;
        }[];
        adjustments: {
            id: number;
            kind: string;
            amount_rupiah: number;
            reason: string;
            created_at: string;
        }[];
        cash_allocations: {
            id: number;
            amount_rupiah: number;
            occurred_on: string | null;
            method: string | null;
            cash_transaction_id: number;
        }[];
        deposit_settlements_rupiah: number;
    };

    let {
        invoice,
        idempotency_key,
    }: {
        invoice: Invoice;
        idempotency_key: string;
    } = $props();

    const paidPercent = $derived(
        invoice.total_due_rupiah > 0
            ? Math.min(
                  100,
                  (invoice.paid_rupiah / invoice.total_due_rupiah) * 100,
              )
            : 0,
    );
</script>

<AppHead title={invoice.invoice_number} />

<main class="page-container max-w-6xl">
    <div>
        <Link
            href="/owner/invoices"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke daftar tagihan
        </Link>
    </div>

    <PageHeader
        eyebrow={`${invoice.property?.name ?? 'Tagihan'}${invoice.room ? ` · Kamar ${invoice.room.code}` : ''}`}
        title={invoice.invoice_number}
        description={`${invoice.resident?.full_name ?? 'Tanpa penyewa'} · jatuh tempo ${formatDate(invoice.due_date)}`}
    >
        <StatusBadge status={invoice.status} />
        {#if invoice.balance_rupiah > 0}
            <LinkButton href={`/owner/payments/create?invoice_id=${invoice.id}`}>
                <Banknote class="size-4" />
                Catat pembayaran
            </LinkButton>
        {/if}
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="surface p-5">
            <p class="text-xs font-medium text-muted-foreground">
                Total kewajiban
            </p>
            <p class="mt-1.5 text-2xl font-extrabold tabular-nums">
                {formatRupiah(invoice.total_due_rupiah)}
            </p>
        </div>
        <div class="surface p-5">
            <p class="text-xs font-medium text-muted-foreground">
                Sudah dibayar / diselesaikan
            </p>
            <p
                class="mt-1.5 text-2xl font-extrabold tabular-nums text-emerald-700 dark:text-emerald-300"
            >
                {formatRupiah(invoice.paid_rupiah)}
            </p>
            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-primary"
                    style={`width: ${paidPercent}%`}
                ></div>
            </div>
        </div>
        <div class="surface p-5">
            <p class="text-xs font-medium text-muted-foreground">Sisa tagihan</p>
            <p class="mt-1.5 text-2xl font-extrabold tabular-nums">
                {formatRupiah(invoice.balance_rupiah)}
            </p>
            <p class="mt-0.5 text-xs text-muted-foreground">
                {invoice.balance_rupiah > 0
                    ? 'Belum diselesaikan'
                    : 'Tagihan lunas'}
            </p>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <Panel title="Rincian tagihan" flush>
            <ul class="divide-y divide-border/60">
                {#each invoice.lines as line (line.id)}
                    <li class="flex items-start justify-between gap-4 px-5 py-3.5">
                        <div>
                            <p class="text-sm font-medium">{line.description}</p>
                            <p
                                class="mt-0.5 text-[0.625rem] font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                {line.kind}
                            </p>
                        </div>
                        <span class="shrink-0 text-sm font-semibold tabular-nums"
                            >{formatRupiah(line.amount_rupiah)}</span
                        >
                    </li>
                {/each}
                {#each invoice.adjustments as adjustment (adjustment.id)}
                    <li class="flex items-start justify-between gap-4 px-5 py-3.5">
                        <div>
                            <p class="text-sm font-medium">
                                Penyesuaian
                                {adjustment.kind === 'credit'
                                    ? 'kredit'
                                    : 'debit'}
                            </p>
                            <p class="mt-0.5 text-xs text-muted-foreground">
                                {adjustment.reason} · {formatDateTime(
                                    adjustment.created_at,
                                )}
                            </p>
                        </div>
                        <span
                            class="shrink-0 text-sm font-semibold tabular-nums {adjustment.kind ===
                            'credit'
                                ? 'text-emerald-700 dark:text-emerald-300'
                                : ''}"
                        >
                            {adjustment.kind === 'credit' ? '−' : '+'}
                            {formatRupiah(adjustment.amount_rupiah)}
                        </span>
                    </li>
                {/each}
            </ul>
        </Panel>

        <Panel title="Pembayaran dan settlement" flush>
            {#if invoice.cash_allocations.length === 0 && invoice.deposit_settlements_rupiah === 0}
                <div class="px-5 py-8 text-center">
                    <CircleDollarSign
                        class="mx-auto size-8 text-muted-foreground/40"
                    />
                    <p class="mt-2 text-sm font-semibold">
                        Belum ada pembayaran
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        Catat penerimaan setelah dana benar-benar diterima.
                    </p>
                    {#if invoice.balance_rupiah > 0}
                        <LinkButton
                            href={`/owner/payments/create?invoice_id=${invoice.id}`}
                            size="sm"
                            class="mt-4"
                        >
                            Catat pembayaran
                        </LinkButton>
                    {/if}
                </div>
            {:else}
                <ul class="divide-y divide-border/60">
                    {#each invoice.cash_allocations as allocation (allocation.id)}
                        <li>
                            <Link
                                href={`/owner/payments/${allocation.cash_transaction_id}`}
                                class="flex items-start justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                            >
                                <div>
                                    <p class="text-sm font-medium">
                                        {methodLabels[allocation.method ?? ''] ??
                                            'Penerimaan kas'}
                                    </p>
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {formatDate(allocation.occurred_on)} ·
                                        alokasi penerimaan
                                    </p>
                                </div>
                                <span
                                    class="shrink-0 text-sm font-semibold tabular-nums"
                                    >{formatRupiah(
                                        allocation.amount_rupiah,
                                    )}</span
                                >
                            </Link>
                        </li>
                    {/each}
                    {#if invoice.deposit_settlements_rupiah > 0}
                        <li
                            class="flex items-start justify-between gap-4 px-5 py-3.5"
                        >
                            <div>
                                <p class="text-sm font-medium">
                                    Settlement nonkas dari deposit
                                </p>
                                <p class="mt-0.5 text-xs text-muted-foreground">
                                    Diselesaikan tanpa arus kas baru
                                </p>
                            </div>
                            <span
                                class="shrink-0 text-sm font-semibold tabular-nums"
                                >{formatRupiah(
                                    invoice.deposit_settlements_rupiah,
                                )}</span
                            >
                        </li>
                    {/if}
                </ul>
            {/if}
        </Panel>
    </section>

    <Panel
        title="Penyesuaian invoice"
        description="Catat koreksi sebagai entri baru; invoice dan pembayaran historis tetap tersimpan."
    >
        <Form
            action={`/owner/invoices/${invoice.id}/adjustments`}
            method="post"
            class="space-y-4"
        >
            {#snippet children({ errors, processing })}
                <input
                    type="hidden"
                    name="idempotency_key"
                    value={idempotency_key}
                />
                <div class="grid gap-4 sm:grid-cols-2">
                    <Field
                        label="Jenis penyesuaian"
                        htmlFor="kind"
                        required
                        error={errors.kind}
                    >
                        <select id="kind" name="kind" required>
                            <option value="credit">Kredit / pengurang</option>
                            <option value="debit">Debit / penambah</option>
                        </select>
                    </Field>
                    <Field
                        label="Nominal (Rupiah)"
                        htmlFor="amount_rupiah"
                        required
                        error={errors.amount_rupiah}
                    >
                        <Input
                            id="amount_rupiah"
                            name="amount_rupiah"
                            type="number"
                            min="1"
                            step="1"
                            required
                        />
                    </Field>
                    <Field
                        label="Alasan"
                        htmlFor="reason"
                        required
                        error={errors.reason}
                        class="sm:col-span-2"
                    >
                        <textarea
                            id="reason"
                            name="reason"
                            required
                            minlength="3"
                            maxlength="1000"
                            rows={2}
                            class="w-full"
                            placeholder="Contoh: koreksi prorata atau kompensasi layanan"
                        ></textarea>
                    </Field>
                </div>
                {#if errors.adjustment}
                    <p class="text-xs font-medium text-destructive">
                        {errors.adjustment}
                    </p>
                {/if}
                <label
                    class="flex items-start gap-2.5 rounded-xl border bg-muted/30 p-3 text-sm"
                >
                    <input
                        type="checkbox"
                        name="confirmation"
                        value="1"
                        required
                        class="mt-0.5 size-4 rounded border-input"
                    />
                    <span
                        >Saya memahami penyesuaian ini mengubah saldo tagihan dan
                        dicatat permanen.</span
                    >
                </label>
                <div class="flex justify-end">
                    <Button type="submit" disabled={processing}>
                        {processing ? 'Menyimpan…' : 'Simpan penyesuaian'}
                    </Button>
                </div>
            {/snippet}
        </Form>
    </Panel>
</main>

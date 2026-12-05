<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Penerimaan', href: '/owner/payments' },
            { title: 'Rincian transfer', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Banknote from '@lucide/svelte/icons/banknote';
    import FileText from '@lucide/svelte/icons/file-text';
    import PiggyBank from '@lucide/svelte/icons/piggy-bank';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import {
        formatDate,
        formatRupiah,
        methodLabels,
    } from '@/lib/format';

    type Allocation = {
        id: number;
        invoice_id: number;
        invoice_number: string | null;
        kind: string;
        amount_rupiah: number;
        refundable_rupiah: number;
        available_credit_rupiah: number;
        credit_adjustments: {
            id: number;
            amount_rupiah: number;
            reason: string;
        }[];
    };
    type Movement = {
        id: number;
        deposit_account_id: number;
        resident: string | null;
        kind: string;
        amount_rupiah: number;
    };
    type Evidence = { id: number; filename: string; mime_type: string };
    type Payment = {
        id: number;
        direction: string;
        category: string;
        amount_rupiah: number;
        occurred_on: string;
        method: string;
        external_reference: string | null;
        description: string | null;
        recorded_by: string | null;
        reversal_of_id: number | null;
        invoice_allocations: Allocation[];
        deposit_movements: Movement[];
        evidence: Evidence[];
    };

    let {
        payment,
        idempotency_key,
    }: {
        payment: Payment;
        idempotency_key: string;
    } = $props();

    const categoryLabel: Record<string, string> = {
        rent_receipt: 'Penerimaan sewa',
        mixed_receipt: 'Penerimaan sewa + deposit',
        deposit_receipt: 'Penerimaan deposit',
        rent_refund: 'Refund sewa',
        deposit_refund: 'Refund deposit',
    };

    const refundableAllocations = $derived(
        payment.invoice_allocations.filter(
            (allocation) =>
                allocation.kind === 'allocation' &&
                allocation.refundable_rupiah > 0 &&
                allocation.available_credit_rupiah > 0 &&
                allocation.credit_adjustments.length > 0,
        ),
    );
</script>

<AppHead title={`Transfer #${payment.id}`} />

<main class="page-container max-w-5xl">
    <div>
        <Link
            href="/owner/payments"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke riwayat penerimaan
        </Link>
    </div>

    <PageHeader
        eyebrow={`Keuangan · ${categoryLabel[payment.category] ?? payment.category}`}
        title={formatRupiah(payment.amount_rupiah)}
        description={`Transfer ${payment.direction === 'in' ? 'masuk' : 'keluar'} pada ${formatDate(payment.occurred_on)} melalui ${methodLabels[payment.method] ?? payment.method}`}
    >
        <span
            class="rounded-full border bg-card px-3 py-1 text-xs font-semibold text-muted-foreground"
            >#{payment.id}</span
        >
        <LinkButton href="/owner/payments" variant="outline"
            >Riwayat penerimaan</LinkButton
        >
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Nominal transfer
            </p>
            <p class="mt-1.5 text-xl font-extrabold tabular-nums">
                {formatRupiah(payment.amount_rupiah)}
            </p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">Metode</p>
            <p class="mt-1.5 text-sm font-bold">
                {methodLabels[payment.method] ?? payment.method}
            </p>
            <p class="mt-0.5 text-xs text-muted-foreground">
                {payment.external_reference ?? 'Tanpa referensi'}
            </p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Dicatat oleh
            </p>
            <p class="mt-1.5 text-sm font-bold"
                >{payment.recorded_by ?? '—'}</p
            >
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Transaksi asal
            </p>
            {#if payment.reversal_of_id}
                <Link
                    href={`/owner/payments/${payment.reversal_of_id}`}
                    class="mt-1.5 inline-block text-sm font-bold text-primary hover:underline"
                    >#{payment.reversal_of_id}</Link
                >
            {:else}
                <p class="mt-1.5 text-sm font-bold">Transaksi utama</p>
            {/if}
        </div>
    </section>

    {#if payment.description}
        <div class="surface p-4 text-sm text-muted-foreground">
            {payment.description}
        </div>
    {/if}

    <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <Panel title="Alokasi sewa" flush>
            {#if payment.invoice_allocations.length === 0}
                <div class="px-5 py-8 text-center text-sm text-muted-foreground">
                    Tidak ada alokasi ke tagihan sewa.
                </div>
            {:else}
                <ul class="divide-y divide-border/60">
                    {#each payment.invoice_allocations as allocation (allocation.id)}
                        <li>
                            <Link
                                href={`/owner/invoices/${allocation.invoice_id}`}
                                class="flex items-center justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                            >
                                <div>
                                    <p class="text-sm font-semibold">
                                        {allocation.invoice_number ??
                                            `Invoice ${allocation.invoice_id}`}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {allocation.kind}
                                    </p>
                                </div>
                                <span
                                    class="text-sm font-bold tabular-nums"
                                    >{formatRupiah(
                                        allocation.amount_rupiah,
                                    )}</span
                                >
                            </Link>
                        </li>
                    {/each}
                </ul>
            {/if}
        </Panel>

        <Panel title="Pergerakan deposit" flush>
            {#if payment.deposit_movements.length === 0}
                <div class="px-5 py-8 text-center text-sm text-muted-foreground">
                    Tidak ada pergerakan deposit pada transfer ini.
                </div>
            {:else}
                <ul class="divide-y divide-border/60">
                    {#each payment.deposit_movements as movement (movement.id)}
                        <li>
                            <Link
                                href={`/owner/deposits/${movement.deposit_account_id}`}
                                class="flex items-center justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                            >
                                <div>
                                    <p class="text-sm font-semibold">
                                        {movement.resident ?? 'Penyewa'}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {movement.kind}
                                    </p>
                                </div>
                                <span
                                    class="text-sm font-bold tabular-nums"
                                    >{formatRupiah(
                                        movement.amount_rupiah,
                                    )}</span
                                >
                            </Link>
                        </li>
                    {/each}
                </ul>
            {/if}
        </Panel>
    </section>

    {#if payment.evidence.length > 0}
        <Panel title="Bukti transaksi">
            <div class="flex flex-wrap gap-2">
                {#each payment.evidence as evidence (evidence.id)}
                    <a
                        href={`/owner/deposit-evidence/${evidence.id}`}
                        class="inline-flex items-center gap-2 rounded-lg border bg-card px-3 py-2 text-xs font-semibold text-primary transition-colors hover:bg-accent"
                    >
                        <FileText class="size-3.5" />
                        {evidence.filename}
                    </a>
                {/each}
            </div>
        </Panel>
    {/if}

    {#if payment.direction === 'in' && refundableAllocations.length > 0}
        <section class="space-y-4">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight">
                    Catat refund sewa aktual
                </h2>
                <p class="text-sm text-muted-foreground">
                    Catat setelah transfer benar-benar dilakukan. Setiap refund
                    memerlukan credit adjustment dan bukti transfer privat.
                </p>
            </div>

            {#each refundableAllocations as allocation (allocation.id)}
                <Form
                    action={`/owner/payments/${payment.id}/refunds`}
                    method="post"
                    enctype="multipart/form-data"
                    class="surface space-y-4 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <input
                            type="hidden"
                            name="idempotency_key"
                            value={idempotency_key}
                        />
                        <input
                            type="hidden"
                            name="allocation_id"
                            value={allocation.id}
                        />
                        <div
                            class="flex flex-wrap items-center justify-between gap-3 border-b border-border/60 pb-3"
                        >
                            <h3 class="font-bold">
                                {allocation.invoice_number ??
                                    `Invoice ${allocation.invoice_id}`}
                            </h3>
                            <p class="text-xs text-muted-foreground">
                                Sisa alokasi
                                {formatRupiah(allocation.refundable_rupiah)} ·
                                credit tersedia
                                {formatRupiah(
                                    allocation.available_credit_rupiah,
                                )}
                            </p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <Field
                                label="Nominal refund"
                                htmlFor={`refund_amount_${allocation.id}`}
                                required
                                error={errors.amount_rupiah}
                            >
                                <Input
                                    id={`refund_amount_${allocation.id}`}
                                    name="amount_rupiah"
                                    type="number"
                                    min="1"
                                    max={Math.min(
                                        allocation.refundable_rupiah,
                                        allocation.available_credit_rupiah,
                                    )}
                                    step="1"
                                    required
                                />
                            </Field>
                            <Field
                                label="Credit adjustment"
                                htmlFor={`refund_credit_${allocation.id}`}
                                required
                                error={errors.credit_adjustment_id}
                            >
                                <select
                                    id={`refund_credit_${allocation.id}`}
                                    name="credit_adjustment_id"
                                    required
                                >
                                    {#each allocation.credit_adjustments as adjustment (adjustment.id)}
                                        <option value={adjustment.id}>
                                            #{adjustment.id} ·
                                            {formatRupiah(
                                                adjustment.amount_rupiah,
                                            )} · {adjustment.reason}
                                        </option>
                                    {/each}
                                </select>
                            </Field>
                            <Field
                                label="Tanggal transfer"
                                htmlFor={`refund_date_${allocation.id}`}
                                required
                                error={errors.occurred_on}
                            >
                                <Input
                                    id={`refund_date_${allocation.id}`}
                                    name="occurred_on"
                                    type="date"
                                    required
                                />
                            </Field>
                            <Field
                                label="Metode"
                                htmlFor={`refund_method_${allocation.id}`}
                                required
                            >
                                <select
                                    id={`refund_method_${allocation.id}`}
                                    name="method"
                                    required
                                >
                                    <option value="bank_transfer"
                                        >Transfer bank</option
                                    >
                                    <option value="cash">Tunai</option>
                                    <option value="e_wallet"
                                        >Dompet digital</option
                                    >
                                    <option value="other">Lainnya</option>
                                </select>
                            </Field>
                            <Field
                                label="Referensi transfer"
                                htmlFor={`refund_ref_${allocation.id}`}
                                required
                                error={errors.external_reference}
                            >
                                <Input
                                    id={`refund_ref_${allocation.id}`}
                                    name="external_reference"
                                    maxlength={160}
                                    required
                                />
                            </Field>
                            <Field
                                label="Alasan"
                                htmlFor={`refund_reason_${allocation.id}`}
                                required
                                error={errors.reason}
                            >
                                <Input
                                    id={`refund_reason_${allocation.id}`}
                                    name="reason"
                                    minlength={3}
                                    maxlength={1000}
                                    required
                                />
                            </Field>
                            <Field
                                label="Bukti transfer privat"
                                htmlFor={`refund_evidence_${allocation.id}`}
                                required
                                error={errors.evidence}
                                class="sm:col-span-2"
                            >
                                <input
                                    id={`refund_evidence_${allocation.id}`}
                                    name="evidence[]"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,application/pdf"
                                    multiple
                                    required
                                    class="block w-full rounded-lg border bg-card p-2 text-sm"
                                />
                            </Field>
                        </div>
                        {#if errors.allocations}
                            <p class="text-xs font-medium text-destructive">
                                {errors.allocations}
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
                                >Saya memastikan transfer refund sudah dilakukan
                                dan bukti yang dilampirkan benar.</span
                            >
                        </label>
                        <div class="flex justify-end">
                            <Button
                                type="submit"
                                variant="outline"
                                disabled={processing}
                            >
                                <PiggyBank class="size-4" />
                                {processing
                                    ? 'Mencatat…'
                                    : 'Catat refund aktual'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/each}
        </section>
    {/if}
</main>

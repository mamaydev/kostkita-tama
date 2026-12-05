<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Penerimaan', href: '/owner/payments' },
            { title: 'Catat transfer', href: '/owner/payments/create' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import Banknote from '@lucide/svelte/icons/banknote';
    import Info from '@lucide/svelte/icons/info';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatRupiah } from '@/lib/format';

    type InvoiceTarget = {
        id: number;
        invoice_number: string;
        resident: string | null;
        room: string | null;
        balance_rupiah: number;
        due_date: string;
    };
    type DepositTarget = {
        id: number;
        resident: string | null;
        required_amount_rupiah: number;
        balance_rupiah: number;
    };

    let {
        invoices,
        deposits,
        selected_invoice_id,
        selected_deposit_id,
        initial,
        idempotency_key,
    }: {
        invoices: InvoiceTarget[];
        deposits: DepositTarget[];
        selected_invoice_id: number | null;
        selected_deposit_id: number | null;
        initial: { occurred_on: string; method: string };
        idempotency_key: string;
    } = $props();

    let selectedInvoice = $state(
        untrack(() => selected_invoice_id?.toString() ?? ''),
    );
    let selectedDeposit = $state(
        untrack(() => selected_deposit_id?.toString() ?? ''),
    );
    let invoiceAmount = $state('');
    let depositAmount = $state('');
    let lastInvoice = $state('');
    let lastDeposit = $state('');

    $effect(() => {
        if (selectedInvoice !== lastInvoice) {
            lastInvoice = selectedInvoice;
            const target = invoices.find(
                (invoice) => String(invoice.id) === String(selectedInvoice),
            );
            invoiceAmount = target ? String(target.balance_rupiah) : '';
        }
    });

    $effect(() => {
        if (selectedDeposit !== lastDeposit) {
            lastDeposit = selectedDeposit;
            const target = deposits.find(
                (deposit) => String(deposit.id) === String(selectedDeposit),
            );
            depositAmount = target
                ? String(
                      Math.max(
                          0,
                          target.required_amount_rupiah -
                              target.balance_rupiah,
                      ),
                  )
                : '';
        }
    });

    const totalAllocation = $derived(
        Number(invoiceAmount || 0) + Number(depositAmount || 0),
    );
    const selectedInvoiceTarget = $derived(
        invoices.find(
            (invoice) => String(invoice.id) === String(selectedInvoice),
        ),
    );
    const selectedDepositTarget = $derived(
        deposits.find(
            (deposit) => String(deposit.id) === String(selectedDeposit),
        ),
    );
</script>

<AppHead title="Catat Penerimaan" />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow="Keuangan"
        title="Catat transfer yang diterima"
        description="Jumlah alokasi harus sama dengan transfer aktual. Pembayaran sewa dan deposit dapat dicatat sebagai satu transfer gabungan."
    >
        <LinkButton href="/owner/payments" variant="outline">
            Kembali
        </LinkButton>
    </PageHeader>

    <Form action="/owner/payments" method="post" class="space-y-5">
        {#snippet children({ errors, processing })}
            <input type="hidden" name="idempotency_key" value={idempotency_key} />
            <input
                type="hidden"
                name="amount_rupiah"
                value={totalAllocation || ''}
            />

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_19rem]">
                <div class="space-y-5">
                    <Panel title="Detail transfer">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <Field
                                label="Tanggal diterima"
                                htmlFor="occurred_on"
                                required
                                error={errors.occurred_on}
                            >
                                <Input
                                    id="occurred_on"
                                    name="occurred_on"
                                    type="date"
                                    value={initial.occurred_on}
                                    required
                                />
                            </Field>
                            <Field
                                label="Metode"
                                htmlFor="method"
                                required
                                error={errors.method}
                            >
                                <select
                                    id="method"
                                    name="method"
                                    value={initial.method}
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
                                htmlFor="external_reference"
                                hint="Nomor referensi bank atau catatan transfer."
                                error={errors.external_reference}
                                class="sm:col-span-2"
                            >
                                <Input
                                    id="external_reference"
                                    name="external_reference"
                                    maxlength={160}
                                    placeholder="Contoh: TRF-2026-00123"
                                />
                            </Field>
                            <Field
                                label="Keterangan"
                                htmlFor="description"
                                error={errors.description}
                                class="sm:col-span-2"
                            >
                                <textarea
                                    id="description"
                                    name="description"
                                    rows={2}
                                    maxlength="1000"
                                    class="w-full"
                                    placeholder="Catatan tambahan (opsional)"
                                ></textarea>
                            </Field>
                        </div>
                    </Panel>

                    <Panel
                        title="Alokasi ke tagihan sewa"
                        description="Pilih tagihan bila sebagian atau seluruh transfer untuk sewa."
                    >
                        {#if invoices.length === 0}
                            <p
                                class="rounded-xl border border-dashed bg-muted/30 p-4 text-sm text-muted-foreground"
                            >
                                Tidak ada saldo tagihan sewa yang perlu dibayar.
                            </p>
                        {:else}
                            <div class="space-y-4">
                                <Field
                                    label="Tagihan"
                                    htmlFor="invoice_allocation"
                                    error={errors['allocations.0.invoice_id']}
                                >
                                    <select
                                        id="invoice_allocation"
                                        bind:value={selectedInvoice}
                                    >
                                        <option value=""
                                            >Tidak dialokasikan ke tagihan</option
                                        >
                                        {#each invoices as invoice (invoice.id)}
                                            <option value={invoice.id}>
                                                {invoice.invoice_number} ·
                                                {invoice.resident ??
                                                    'Penyewa'} · sisa
                                                {formatRupiah(
                                                    invoice.balance_rupiah,
                                                )}
                                            </option>
                                        {/each}
                                    </select>
                                </Field>

                                {#if selectedInvoice}
                                    <input
                                        type="hidden"
                                        name="allocations[0][invoice_id]"
                                        value={selectedInvoice}
                                    />
                                    <Field
                                        label="Alokasi sewa (Rupiah)"
                                        htmlFor="invoice_amount"
                                        hint={selectedInvoiceTarget
                                            ? `Sisa tagihan ${formatRupiah(selectedInvoiceTarget.balance_rupiah)}`
                                            : ''}
                                        error={errors['allocations.0.amount_rupiah']}
                                    >
                                        <Input
                                            id="invoice_amount"
                                            name="allocations[0][amount_rupiah]"
                                            type="number"
                                            min="1"
                                            step="1"
                                            bind:value={invoiceAmount}
                                            required
                                        />
                                    </Field>
                                {/if}
                            </div>
                        {/if}
                    </Panel>

                    <Panel
                        title="Alokasi ke deposit jaminan"
                        description="Uang muka booking dan deposit jaminan memakai kewajiban yang sama."
                    >
                        {#if deposits.length === 0}
                            <p
                                class="rounded-xl border border-dashed bg-muted/30 p-4 text-sm text-muted-foreground"
                            >
                                Tidak ada saldo kewajiban deposit yang perlu
                                dibayar.
                            </p>
                        {:else}
                            <div class="space-y-4">
                                <Field
                                    label="Akun deposit"
                                    htmlFor="deposit_allocation"
                                    error={errors['allocations.1.deposit_account_id']}
                                >
                                    <select
                                        id="deposit_allocation"
                                        bind:value={selectedDeposit}
                                    >
                                        <option value=""
                                            >Tidak dialokasikan ke deposit</option
                                        >
                                        {#each deposits as deposit (deposit.id)}
                                            <option value={deposit.id}>
                                                {deposit.resident ?? 'Penyewa'} ·
                                                kewajiban
                                                {formatRupiah(
                                                    deposit.required_amount_rupiah,
                                                )} · diterima
                                                {formatRupiah(
                                                    deposit.balance_rupiah,
                                                )}
                                            </option>
                                        {/each}
                                    </select>
                                </Field>

                                {#if selectedDeposit}
                                    <input
                                        type="hidden"
                                        name="allocations[1][deposit_account_id]"
                                        value={selectedDeposit}
                                    />
                                    <Field
                                        label="Alokasi deposit (Rupiah)"
                                        htmlFor="deposit_amount"
                                        hint={selectedDepositTarget
                                            ? `Sisa kewajiban ${formatRupiah(Math.max(0, selectedDepositTarget.required_amount_rupiah - selectedDepositTarget.balance_rupiah))}`
                                            : ''}
                                        error={errors['allocations.1.amount_rupiah']}
                                    >
                                        <Input
                                            id="deposit_amount"
                                            name="allocations[1][amount_rupiah]"
                                            type="number"
                                            min="1"
                                            step="1"
                                            bind:value={depositAmount}
                                            required
                                        />
                                    </Field>
                                {/if}
                            </div>
                        {/if}
                    </Panel>
                </div>

                <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                    <Panel title="Total alokasi">
                        <p class="text-2xl font-extrabold tabular-nums">
                            {formatRupiah(totalAllocation)}
                        </p>
                        <p class="mt-1 text-xs leading-5 text-muted-foreground">
                            Nominal ini harus sama dengan transfer aktual yang
                            diterima. Total dihitung dari alokasi sewa dan
                            deposit.
                        </p>
                        <dl
                            class="mt-4 space-y-2 border-t border-border/60 pt-3 text-xs"
                        >
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted-foreground">Sewa</dt>
                                <dd class="font-semibold tabular-nums">
                                    {formatRupiah(Number(invoiceAmount || 0))}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-muted-foreground">Deposit</dt>
                                <dd class="font-semibold tabular-nums">
                                    {formatRupiah(Number(depositAmount || 0))}
                                </dd>
                            </div>
                        </dl>
                        {#if totalAllocation === 0}
                            <p
                                class="mt-3 rounded-lg bg-amber-500/10 px-3 py-2 text-xs font-medium text-amber-700 dark:text-amber-300"
                            >
                                Pilih minimal satu tujuan alokasi.
                            </p>
                        {/if}
                    </Panel>

                    <div
                        class="flex items-start gap-2.5 rounded-xl border border-sky-600/20 bg-sky-500/8 p-3.5 text-xs leading-5 text-sky-800 dark:text-sky-300"
                    >
                        <Info class="mt-0.5 size-4 shrink-0" />
                        <p>
                            Setiap transfer dicatat sekali. Gunakan referensi
                            unik agar rekonsiliasi mudah ditelusuri.
                        </p>
                    </div>
                </aside>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs text-muted-foreground">
                    {#if errors.allocations}
                        <p class="font-medium text-destructive">
                            {errors.allocations}
                        </p>
                    {/if}
                    {#if errors.idempotency_key}
                        <p class="font-medium text-destructive">
                            {errors.idempotency_key}
                        </p>
                    {/if}
                </div>
                <div class="flex gap-2">
                    <Link
                        href="/owner/payments"
                        class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                        >Batal</Link
                    >
                    <Button
                        type="submit"
                        disabled={processing || totalAllocation === 0}
                    >
                        <Banknote class="size-4" />
                        {processing ? 'Mencatat…' : 'Catat penerimaan'}
                    </Button>
                </div>
            </div>
        {/snippet}
    </Form>
</main>

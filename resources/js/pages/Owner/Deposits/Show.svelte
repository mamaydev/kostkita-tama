<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Deposit', href: '/owner/deposits' },
            { title: 'Detail akun', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowDownLeft from '@lucide/svelte/icons/arrow-down-left';
    import ArrowUpRight from '@lucide/svelte/icons/arrow-up-right';
    import PiggyBank from '@lucide/svelte/icons/piggy-bank';
    import Receipt from '@lucide/svelte/icons/receipt';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatCard from '@/components/StatCard.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah, statusLabel } from '@/lib/format';

    type Deposit = {
        id: number;
        required_amount_rupiah: number;
        received_rupiah: number;
        balance_rupiah: number;
        resident: {
            full_name: string;
            whatsapp_number: string;
        } | null;
        property: { name: string } | null;
        room: { code: string } | null;
        booking_id: number | null;
        tenancy_id: number | null;
        settlement_status: string | null;
        booking_status: string | null;
        tenancy_status: string | null;
        settlement_id: number | null;
        can_reconcile_external_overpayment: boolean;
        invoices: {
            id: number;
            invoice_number: string;
            due_date: string;
            balance_rupiah: number;
            status: string;
        }[];
        movements: {
            id: number;
            kind: string;
            amount_rupiah: number;
            reason: string;
            created_at: string;
            cash_transaction_id: number | null;
            invoice_number: string | null;
        }[];
        temporary_liabilities: {
            id: number;
            initial_amount_rupiah: number;
            balance_rupiah: number;
            idempotency_key: string;
        }[];
    };

    let {
        deposit,
        idempotency_key,
    }: { deposit: Deposit; idempotency_key: string } = $props();

    const canSettle = $derived(
        deposit.balance_rupiah > 0 &&
            !deposit.settlement_id &&
            (['cancelled', 'no_show'].includes(deposit.booking_status ?? '') ||
                ['completed', 'terminated'].includes(
                    deposit.tenancy_status ?? '',
                )),
    );
    const outstandingRequired = $derived(
        Math.max(0, deposit.required_amount_rupiah - deposit.received_rupiah),
    );
    const activeLiabilities = $derived(
        deposit.temporary_liabilities.filter(
            (item) => item.balance_rupiah > 0,
        ),
    );
    const movementLabels: Record<string, string> = {
        receipt: 'Penerimaan deposit',
        refund: 'Refund deposit',
        invoice_deduction: 'Pelunasan tagihan',
        damage_deduction: 'Deduction kerusakan',
        held_claim: 'Klaim ditahan',
    };
</script>

<AppHead title="Deposit jaminan" />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow={`${deposit.property?.name ?? 'Deposit'}${deposit.room ? ` · Kamar ${deposit.room.code}` : ''}`}
        title="Deposit jaminan"
        description={`${deposit.resident?.full_name ?? '—'}${deposit.resident?.whatsapp_number ? ` · ${deposit.resident.whatsapp_number}` : ''}`}
    >
        {#if deposit.settlement_status}
            <StatusBadge status={deposit.settlement_status} />
        {/if}
        <LinkButton href="/owner/deposits" variant="outline">
            Semua akun
        </LinkButton>
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <StatCard
            label="Kewajiban disepakati"
            value={formatRupiah(deposit.required_amount_rupiah)}
            hint={`Diterima ${formatRupiah(deposit.received_rupiah)}`}
            icon={PiggyBank}
            tone="sky"
        />
        <StatCard
            label="Kas deposit diterima"
            value={formatRupiah(deposit.received_rupiah)}
            hint={`Sisa kewajiban ${formatRupiah(outstandingRequired)}`}
            icon={Wallet}
            tone="emerald"
        />
        <StatCard
            label="Saldo kewajiban"
            value={formatRupiah(deposit.balance_rupiah)}
            hint={
                deposit.settlement_status
                    ? `Settlement: ${statusLabel(deposit.settlement_status)}`
                    : 'Belum ada settlement'
            }
            icon={ArrowDownLeft}
            tone="amber"
        />
    </section>

    {#if deposit.received_rupiah === 0}
        <Panel
            title="Perbarui nominal deposit"
            description="Nilai hanya dapat diubah sebelum penerimaan deposit pertama."
        >
            <Form
                action={`/owner/deposits/${deposit.id}/requirement`}
                method="put"
                class="grid gap-4 sm:grid-cols-[1fr_2fr_auto] sm:items-end"
            >
                {#snippet children({ errors, processing })}
                    <Field
                        label="Nominal (Rp)"
                        htmlFor="required_amount_rupiah"
                        error={errors.required_amount_rupiah}
                    >
                        <Input
                            id="required_amount_rupiah"
                            name="required_amount_rupiah"
                            type="number"
                            min={0}
                            step={1}
                            value={deposit.required_amount_rupiah}
                            required
                        />
                    </Field>
                    <Field
                        label="Alasan kesepakatan"
                        htmlFor="reason"
                        error={errors.reason}
                    >
                        <Input
                            id="reason"
                            name="reason"
                            minlength={3}
                            maxlength={1000}
                            required
                            placeholder="Contoh: deposit disepakati saat survei"
                        />
                    </Field>
                    <Button type="submit" disabled={processing}>
                        {processing ? 'Menyimpan…' : 'Perbarui'}
                    </Button>
                {/snippet}
            </Form>
        </Panel>
    {/if}

    {#if canSettle}
        <div
            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-amber-600/25 bg-amber-500/8 p-5"
        >
            <div>
                <h2 class="text-sm font-bold">Penyelesaian deposit tersedia</h2>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-muted-foreground">
                    Buat pernyataan terperinci setelah check-out, pembatalan,
                    atau no-show. Aplikasi tidak mengirim atau mengembalikan uang
                    secara otomatis.
                </p>
            </div>
            <LinkButton
                href={`/owner/deposits/${deposit.id}/settlements/create`}
            >
                Buat settlement
            </LinkButton>
        </div>
    {/if}

    {#if deposit.settlement_id}
        <Panel
            title="Settlement deposit"
            description={`Status ${statusLabel(deposit.settlement_status)}`}
        >
            <LinkButton
                href={`/owner/deposit-settlements/${deposit.settlement_id}`}
                variant="outline"
            >
                Lihat settlement
            </LinkButton>
        </Panel>
    {/if}

    {#if deposit.can_reconcile_external_overpayment}
        <Panel
            title="Rekonsiliasi kelebihan dana eksternal"
            description="Gunakan hanya bila transfer sudah benar-benar diterima di luar aplikasi. Nominal wajib mencakup seluruh transfer; kelebihannya menjadi kewajiban sementara."
        >
            <Form
                action="/owner/payments/reconcile-external-overpayment"
                method="post"
                class="grid gap-4 sm:grid-cols-2"
            >
                {#snippet children({ errors, processing })}
                    <input
                        type="hidden"
                        name="deposit_account_id"
                        value={deposit.id}
                    />
                    <input
                        type="hidden"
                        name="idempotency_key"
                        value={idempotency_key}
                    />
                    <Field
                        label="Total transfer aktual (Rp)"
                        htmlFor="external_amount"
                        error={errors.amount_rupiah}
                    >
                        <Input
                            id="external_amount"
                            name="amount_rupiah"
                            type="number"
                            min={Math.max(1, outstandingRequired + 1)}
                            step={1}
                            required
                        />
                    </Field>
                    <Field
                        label="Bagian untuk deposit (Rp)"
                        htmlFor="deposit_allocation_rupiah"
                        error={errors.deposit_allocation_rupiah}
                        hint={`Maksimal ${formatRupiah(outstandingRequired)}`}
                    >
                        <Input
                            id="deposit_allocation_rupiah"
                            name="deposit_allocation_rupiah"
                            type="number"
                            min={0}
                            max={outstandingRequired}
                            value={outstandingRequired}
                            step={1}
                            required
                        />
                    </Field>
                    <Field
                        label="Tanggal diterima"
                        htmlFor="occurred_on"
                        error={errors.occurred_on}
                    >
                        <Input
                            id="occurred_on"
                            name="occurred_on"
                            type="date"
                            required
                        />
                    </Field>
                    <Field
                        label="Metode"
                        htmlFor="method"
                        error={errors.method}
                    >
                        <select id="method" name="method" required>
                            <option value="bank_transfer">Transfer bank</option>
                            <option value="cash">Tunai</option>
                            <option value="e_wallet">Dompet digital</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </Field>
                    <Field
                        label="Referensi transfer"
                        htmlFor="external_reference"
                        error={errors.external_reference}
                    >
                        <Input
                            id="external_reference"
                            name="external_reference"
                            maxlength={160}
                            required
                        />
                    </Field>
                    <Field
                        label="Alasan rekonsiliasi"
                        htmlFor="reason"
                        error={errors.reason}
                    >
                        <Input
                            id="reason"
                            name="reason"
                            minlength={3}
                            maxlength={1000}
                            required
                        />
                    </Field>
                    <Field
                        label="Bukti penerimaan"
                        htmlFor="evidence"
                        error={errors.evidence}
                        hint="JPG, PNG, WEBP, atau PDF."
                        class="sm:col-span-2"
                    >
                        <input
                            id="evidence"
                            name="evidence"
                            type="file"
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            required
                            class="block w-full rounded-lg border border-input bg-background p-2 text-sm"
                        />
                    </Field>
                    <div class="flex justify-end sm:col-span-2">
                        <Button type="submit" disabled={processing}>
                            {processing ? 'Mencatat…' : 'Catat dana eksternal'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {/if}

    {#if activeLiabilities.length > 0}
        <Panel
            title="Kelebihan dana sementara"
            description="Refund hanya dicatat setelah benar-benar dilakukan."
        >
            <div class="space-y-4">
                {#each activeLiabilities as liability (liability.id)}
                    <Form
                        action={`/owner/temporary-liabilities/${liability.id}/refunds`}
                        method="post"
                        class="grid gap-3 rounded-xl border border-border/60 p-4 sm:grid-cols-2"
                    >
                        {#snippet children({ errors, processing })}
                            <input
                                type="hidden"
                                name="idempotency_key"
                                value={liability.idempotency_key}
                            />
                            <div
                                class="flex items-center justify-between gap-3 text-sm sm:col-span-2"
                            >
                                <span class="font-semibold"
                                    >Saldo
                                    {formatRupiah(liability.balance_rupiah)}</span
                                >
                                <Link
                                    href="/owner/payments/create"
                                    class="text-xs font-semibold text-primary hover:underline"
                                    >Riwayat penerimaan</Link
                                >
                            </div>
                            <Field
                                label="Nominal refund (Rp)"
                                htmlFor={`temporary_amount_${liability.id}`}
                                error={errors.amount_rupiah}
                            >
                                <Input
                                    id={`temporary_amount_${liability.id}`}
                                    name="amount_rupiah"
                                    type="number"
                                    min={1}
                                    max={liability.balance_rupiah}
                                    step={1}
                                    required
                                />
                            </Field>
                            <Field
                                label="Tanggal refund"
                                htmlFor={`temporary_date_${liability.id}`}
                                error={errors.occurred_on}
                            >
                                <Input
                                    id={`temporary_date_${liability.id}`}
                                    name="occurred_on"
                                    type="date"
                                    required
                                />
                            </Field>
                            <Field
                                label="Metode"
                                htmlFor={`temporary_method_${liability.id}`}
                            >
                                <select
                                    id={`temporary_method_${liability.id}`}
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
                                htmlFor={`temporary_reference_${liability.id}`}
                                error={errors.external_reference}
                            >
                                <Input
                                    id={`temporary_reference_${liability.id}`}
                                    name="external_reference"
                                    maxlength={160}
                                />
                            </Field>
                            <Field
                                label="Keterangan"
                                htmlFor={`temporary_description_${liability.id}`}
                                error={errors.description}
                                class="sm:col-span-2"
                            >
                                <Input
                                    id={`temporary_description_${liability.id}`}
                                    name="description"
                                    minlength={3}
                                    maxlength={1000}
                                    required
                                />
                            </Field>
                            <div class="flex justify-end sm:col-span-2">
                                <Button
                                    variant="outline"
                                    type="submit"
                                    disabled={processing}
                                >
                                    {processing
                                        ? 'Mencatat…'
                                        : 'Catat refund aktual'}
                                </Button>
                            </div>
                        {/snippet}
                    </Form>
                {/each}
            </div>
        </Panel>
    {/if}

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 lg:items-start">
        <Panel title="Tagihan penyewa" flush>
            {#if deposit.invoices.length === 0}
                <p class="px-5 py-6 text-sm text-muted-foreground">
                    Tidak ada tagihan tenancy.
                </p>
            {:else}
                <ul class="divide-y divide-border/60">
                    {#each deposit.invoices as invoice (invoice.id)}
                        <li>
                            <Link
                                href={`/owner/invoices/${invoice.id}`}
                                class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm transition-colors hover:bg-muted/30"
                            >
                                <div>
                                    <p class="font-semibold">
                                        {invoice.invoice_number}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        Jatuh tempo
                                        {formatDate(invoice.due_date)} ·
                                        <StatusBadge status={invoice.status} />
                                    </p>
                                </div>
                                <span
                                    class="tabular font-semibold whitespace-nowrap"
                                    >{formatRupiah(invoice.balance_rupiah)}</span
                                >
                            </Link>
                        </li>
                    {/each}
                </ul>
            {/if}
        </Panel>

        <Panel title="Riwayat kewajiban deposit" flush>
            {#if deposit.movements.length === 0}
                <p class="px-5 py-6 text-sm text-muted-foreground">
                    Belum ada pergerakan dana deposit.
                </p>
            {:else}
                <ul class="divide-y divide-border/60">
                    {#each deposit.movements as movement (movement.id)}
                        <li
                            class="flex items-start justify-between gap-3 px-5 py-3.5 text-sm"
                        >
                            <div class="flex items-start gap-3">
                                <span
                                    class={`mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg ${movement.kind === 'receipt'
                                        ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'
                                        : 'bg-rose-500/10 text-rose-700 dark:text-rose-300'}`}
                                >
                                    {#if movement.kind === 'receipt'}
                                        <ArrowDownLeft class="size-4" />
                                    {:else}
                                        <ArrowUpRight class="size-4" />
                                    {/if}
                                </span>
                                <div>
                                    <p class="font-semibold">
                                        {movementLabels[movement.kind] ??
                                            statusLabel(movement.kind)}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {movement.reason}{movement.invoice_number
                                            ? ` · ${movement.invoice_number}`
                                            : ''}
                                    </p>
                                    <p class="mt-0.5 text-[0.6875rem] text-muted-foreground">
                                        {formatDate(
                                            movement.created_at.slice(0, 10),
                                        )}
                                    </p>
                                </div>
                            </div>
                            <span
                                class={`tabular font-semibold whitespace-nowrap ${movement.kind === 'receipt'
                                    ? 'text-emerald-700 dark:text-emerald-300'
                                    : 'text-rose-700 dark:text-rose-300'}`}
                            >
                                {movement.kind === 'receipt' ? '+' : '−'}{formatRupiah(
                                    movement.amount_rupiah,
                                )}
                            </span>
                        </li>
                    {/each}
                </ul>
            {/if}
        </Panel>
    </div>

    <div
        class="flex items-start gap-2.5 rounded-xl border bg-muted/40 p-4 text-xs leading-5 text-muted-foreground"
    >
        <Receipt class="mt-0.5 size-4 shrink-0" />
        <p>
            Deposit adalah kewajiban yang harus dikembalikan atau diselesaikan,
            bukan pendapatan sewa. Refund dan deduction hanya tercatat setelah
            tindakan aktual dilakukan.
        </p>
    </div>
</main>

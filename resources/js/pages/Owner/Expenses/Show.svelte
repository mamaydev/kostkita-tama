<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Biaya', href: '/owner/expenses' },
            { title: 'Detail biaya', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Receipt from '@lucide/svelte/icons/receipt';
    import AppHead from '@/components/AppHead.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatCard from '@/components/StatCard.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import {
        formatDate,
        formatRupiah,
        methodLabels,
        statusLabel,
    } from '@/lib/format';

    type Payment = {
        id: number;
        kind: string;
        amount_rupiah: number;
        occurred_on: string | null;
        method: string | null;
        external_reference: string | null;
        cash_transaction_id: number;
    };
    type Expense = {
        id: number;
        kind: string;
        category: string;
        description: string;
        amount_due_rupiah: number;
        paid_rupiah: number;
        outstanding_rupiah: number;
        incurred_on: string;
        property: { name: string } | null;
        room: { code: string } | null;
        maintenance_job: {
            id: number;
            category: string;
            description: string;
        } | null;
        created_by: string | null;
        payments: Payment[];
    };

    let {
        expense,
        idempotency_key,
    }: { expense: Expense; idempotency_key: string } = $props();
</script>

<AppHead title={`Biaya ${expense.category}`} />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow={`${expense.property?.name ?? 'Biaya'}${expense.room ? ` · Kamar ${expense.room.code}` : ''}`}
        title={expense.category}
        description={expense.description}
    >
        <StatusBadge
            status={expense.outstanding_rupiah === 0
                ? 'paid'
                : expense.paid_rupiah > 0
                  ? 'partial'
                  : 'unpaid'}
        />
        <LinkButton href="/owner/expenses" variant="outline">
            Daftar biaya
        </LinkButton>
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <StatCard
            label="Kewajiban"
            value={formatRupiah(expense.amount_due_rupiah)}
            hint={`Dicatat ${formatDate(expense.incurred_on)}`}
            tone="sky"
        />
        <StatCard
            label="Kas keluar aktual"
            value={formatRupiah(expense.paid_rupiah)}
            hint={`${expense.payments.length} pembayaran`}
            tone="emerald"
        />
        <StatCard
            label="Belum dibayar"
            value={formatRupiah(expense.outstanding_rupiah)}
            hint="Bukan kas keluar sampai dibayar"
            tone={expense.outstanding_rupiah > 0 ? 'amber' : 'primary'}
        />
    </section>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
        <div class="space-y-5">
            {#if expense.outstanding_rupiah > 0}
                <Panel
                    title="Catat pembayaran biaya"
                    description="Nominal dibatasi pada sisa kewajiban dan tercatat sebagai kas keluar aktual."
                >
                    <Form
                        action={`/owner/expenses/${expense.id}/payments`}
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
                                <div class="space-y-1.5">
                                    <label
                                        for="amount_rupiah"
                                        class="field-label"
                                        >Dibayar (Rp)
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <Input
                                        id="amount_rupiah"
                                        name="amount_rupiah"
                                        type="number"
                                        min="1"
                                        max={expense.outstanding_rupiah}
                                        step="1"
                                        required
                                    />
                                    {#if errors.amount_rupiah}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.amount_rupiah}</p
                                        >
                                    {/if}
                                </div>
                                <div class="space-y-1.5">
                                    <label
                                        for="occurred_on"
                                        class="field-label"
                                        >Tanggal dibayar
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <Input
                                        id="occurred_on"
                                        name="occurred_on"
                                        type="date"
                                        required
                                    />
                                    {#if errors.occurred_on}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.occurred_on}</p
                                        >
                                    {/if}
                                </div>
                                <div class="space-y-1.5">
                                    <label for="method" class="field-label"
                                        >Metode
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <select id="method" name="method" required>
                                        <option value="bank_transfer"
                                            >Transfer bank</option
                                        >
                                        <option value="cash">Tunai</option>
                                        <option value="e_wallet"
                                            >Dompet digital</option
                                        >
                                        <option value="other">Lainnya</option>
                                    </select>
                                    {#if errors.method}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.method}</p
                                        >
                                    {/if}
                                </div>
                                <div class="space-y-1.5">
                                    <label
                                        for="external_reference"
                                        class="field-label"
                                        >Referensi</label
                                    >
                                    <Input
                                        id="external_reference"
                                        name="external_reference"
                                        maxlength={160}
                                        placeholder="Nomor transaksi atau catatan"
                                    />
                                    {#if errors.external_reference}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.external_reference}</p
                                        >
                                    {/if}
                                </div>
                            </div>
                            {#if errors.expense}
                                <p class="text-xs font-medium text-destructive"
                                    >{errors.expense}</p
                                >
                            {/if}
                            <div class="flex justify-end border-t border-border/60 pt-4">
                                <Button type="submit" disabled={processing}>
                                    {processing
                                        ? 'Mencatat…'
                                        : 'Catat pembayaran'}
                                </Button>
                            </div>
                        {/snippet}
                    </Form>
                </Panel>
            {:else}
                <div
                    class="flex items-start gap-3 rounded-xl border border-emerald-600/20 bg-emerald-500/8 p-4 text-sm text-emerald-800 dark:text-emerald-300"
                >
                    <Receipt class="mt-0.5 size-4 shrink-0" />
                    <p>Biaya ini sudah lunas. Tidak ada kewajiban tersisa.</p>
                </div>
            {/if}

            <Panel title="Riwayat pembayaran" flush>
                {#if expense.payments.length === 0}
                    <p class="px-5 py-6 text-sm text-muted-foreground">
                        Belum ada pembayaran. Nilai kewajiban tidak dihitung
                        sebagai kas keluar.
                    </p>
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each expense.payments as payment (payment.id)}
                            <li>
                                <Link
                                    href={`/owner/payments/${payment.cash_transaction_id}`}
                                    class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm transition-colors hover:bg-muted/30"
                                >
                                    <div>
                                        <p class="font-medium">
                                            {payment.occurred_on
                                                ? formatDate(payment.occurred_on)
                                                : 'Tanggal tidak tersedia'}
                                            · {methodLabels[
                                                payment.method ?? ''
                                            ] ?? payment.method ?? 'Transfer'}
                                        </p>
                                        <p
                                            class="text-xs text-muted-foreground"
                                        >
                                            {payment.external_reference ||
                                                statusLabel(payment.kind)}
                                        </p>
                                    </div>
                                    <span
                                        class="tabular font-semibold whitespace-nowrap"
                                        >{formatRupiah(
                                            payment.amount_rupiah,
                                        )}</span
                                    >
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>
        </div>

        <Panel title="Rincian biaya">
            <dl class="space-y-3 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground">Jenis</dt>
                    <dd class="font-semibold">
                        {expense.kind === 'maintenance'
                            ? 'Maintenance'
                            : 'Operasional'}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground">Tanggal</dt>
                    <dd class="font-medium">
                        {formatDate(expense.incurred_on)}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground">Lokasi</dt>
                    <dd class="text-right font-medium">
                        {expense.property?.name ?? '—'}{expense.room
                            ? ` · ${expense.room.code}`
                            : ''}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground">Dicatat oleh</dt>
                    <dd class="text-right font-medium">
                        {expense.created_by || '—'}
                    </dd>
                </div>
                {#if expense.maintenance_job}
                    <div
                        class="flex items-start justify-between gap-3 border-t border-border/60 pt-3"
                    >
                        <dt class="text-muted-foreground">Pekerjaan</dt>
                        <dd class="text-right font-medium">
                            <Link
                                href={`/owner/maintenance/${expense.maintenance_job.id}`}
                                class="text-primary hover:underline"
                                >{expense.maintenance_job.category}</Link
                            >
                        </dd>
                    </div>
                {/if}
            </dl>
        </Panel>
    </div>
</main>

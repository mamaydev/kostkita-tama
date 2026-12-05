<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Deposit', href: '/owner/deposits' },
            { title: 'Settlement', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import ClipboardCheck from '@lucide/svelte/icons/clipboard-check';
    import FileText from '@lucide/svelte/icons/file-text';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDateTime, formatRupiah } from '@/lib/format';

    type Line = {
        id: number;
        kind: string;
        amount_rupiah: number;
        reason: string;
        agreement_basis: string | null;
        invoice: { id: number; invoice_number: string } | null;
        approved_at: string | null;
        refund_remaining_rupiah: number;
        can_finalize_claim: boolean;
        evidence: { id: number; filename: string; mime_type: string }[];
        resolution: {
            actual_damage_amount_rupiah: number;
            refund_amount_rupiah: number;
            resolution_basis: string;
        } | null;
    };

    let {
        settlement,
        refund_idempotency_keys,
        claim_idempotency_keys,
    }: {
        settlement: {
            id: number;
            deposit_account_id: number;
            status: string;
            resident: string | null;
            exit_inspection_notes: string;
            opened_at: string;
            day7_deadline_at: string;
            day30_deadline_at: string;
            whatsapp_notified_at: string | null;
            approved_at: string | null;
            cancelled_at: string | null;
            cancellation_reason: string | null;
            lines: Line[];
            actions: {
                can_notify: boolean;
                can_approve: boolean;
                can_cancel: boolean;
            };
        };
        refund_idempotency_keys: Record<number, string>;
        claim_idempotency_keys: Record<number, string>;
    } = $props();

    const labels: Record<string, string> = {
        draft: 'Draf',
        approved: 'Disetujui',
        partially_settled: 'Sebagian diselesaikan',
        finalized: 'Selesai',
        late: 'Terlambat',
        cancelled: 'Dibatalkan',
    };
    const lineLabels: Record<string, string> = {
        refund: 'Saldo untuk refund',
        invoice_deduction: 'Pelunasan invoice',
        damage_deduction: 'Deduction kerusakan',
        held_claim: 'Klaim tertahan',
    };
</script>

<AppHead title="Settlement deposit" />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow={`Deposit · ${settlement.resident ?? 'Penyewa'}`}
        title={`Settlement #${settlement.id}`}
        description="Persetujuan hanya mencatat deduction non-kas. Refund dan klaim dicatat setelah tindakan aktual."
    >
        <StatusBadge
            status={settlement.status}
            label={labels[settlement.status] ?? settlement.status}
        />
        <LinkButton
            href={`/owner/deposits/${settlement.deposit_account_id}`}
            variant="outline"
        >
            Akun deposit
        </LinkButton>
    </PageHeader>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 lg:items-start">
        <Panel title="Jadwal penyelesaian">
            <dl class="space-y-3 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground">Dibuka</dt>
                    <dd class="text-right font-medium">
                        {formatDateTime(settlement.opened_at)}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground"
                        >Batas refund saldo tidak disengketakan</dt
                    >
                    <dd class="text-right font-medium">
                        {formatDateTime(settlement.day7_deadline_at)}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted-foreground"
                        >Batas finalisasi klaim</dt
                    >
                    <dd class="text-right font-medium">
                        {formatDateTime(settlement.day30_deadline_at)}
                    </dd>
                </div>
                {#if settlement.approved_at}
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Disetujui</dt>
                        <dd class="text-right font-medium">
                            {formatDateTime(settlement.approved_at)}
                        </dd>
                    </div>
                {/if}
            </dl>
        </Panel>

        <Panel title="Inspeksi keluar">
            <p class="whitespace-pre-wrap text-sm leading-6 text-muted-foreground">
                {settlement.exit_inspection_notes}
            </p>
            <p
                class="mt-3 flex items-center gap-2 border-t border-border/60 pt-3 text-sm"
            >
                <MessageCircle class="size-4 text-muted-foreground" />
                Notifikasi WhatsApp:
                <span class="font-medium">
                    {settlement.whatsapp_notified_at
                        ? formatDateTime(settlement.whatsapp_notified_at)
                        : 'Belum dicatat'}
                </span>
            </p>
        </Panel>
    </div>

    <section class="space-y-4">
        <h2 class="text-lg font-bold tracking-tight">Item settlement</h2>

        {#each settlement.lines as line (line.id)}
            <Panel
                title={lineLabels[line.kind] ?? line.kind}
                class="border-border/60"
            >
                <div class="space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-muted-foreground">
                                {line.reason}
                            </p>
                            {#if line.agreement_basis}
                                <p class="mt-2 text-xs text-muted-foreground">
                                    Dasar: {line.agreement_basis}
                                </p>
                            {/if}
                            {#if line.invoice}
                                <p class="mt-1 text-xs text-muted-foreground">
                                    Tagihan terkait:
                                    {line.invoice.invoice_number}
                                </p>
                            {/if}
                            {#if line.approved_at}
                                <p class="mt-1 text-xs text-muted-foreground">
                                    Disetujui {formatDateTime(line.approved_at)}
                                </p>
                            {/if}
                        </div>
                        <p class="tabular text-lg font-extrabold">
                            {formatRupiah(line.amount_rupiah)}
                        </p>
                    </div>

                    {#if line.evidence.length > 0}
                        <div class="flex flex-wrap gap-2">
                            {#each line.evidence as evidence (evidence.id)}
                                <a
                                    href={`/owner/deposit-evidence/${evidence.id}`}
                                    class="inline-flex items-center gap-1.5 rounded-lg border bg-card px-3 py-1.5 text-xs font-semibold text-primary hover:bg-accent"
                                >
                                    <FileText class="size-3.5" />
                                    {evidence.filename}
                                </a>
                            {/each}
                        </div>
                    {/if}

                    {#if line.kind === 'refund' && line.approved_at && line.refund_remaining_rupiah > 0}
                        <Form
                            action={`/owner/deposits/${settlement.deposit_account_id}/refunds`}
                            method="post"
                            class="grid gap-3 border-t border-border/60 pt-4 sm:grid-cols-2"
                            enctype="multipart/form-data"
                        >
                            {#snippet children({ errors, processing })}
                                <input
                                    type="hidden"
                                    name="settlement_line_id"
                                    value={line.id}
                                />
                                <input
                                    type="hidden"
                                    name="idempotency_key"
                                    value={refund_idempotency_keys[line.id]}
                                />
                                <div class="sm:col-span-2">
                                    <h3 class="text-sm font-bold">
                                        Catat refund yang sudah dilakukan
                                    </h3>
                                    <p
                                        class="text-sm text-muted-foreground"
                                    >
                                        Sisa yang disetujui:
                                        {formatRupiah(
                                            line.refund_remaining_rupiah,
                                        )}. Catat setelah transfer benar-benar
                                        dikirim.
                                    </p>
                                </div>
                                <Field
                                    label="Nominal refund (Rp)"
                                    htmlFor={`refund_amount_${line.id}`}
                                    error={errors.amount_rupiah}
                                >
                                    <Input
                                        id={`refund_amount_${line.id}`}
                                        name="amount_rupiah"
                                        type="number"
                                        min={1}
                                        max={line.refund_remaining_rupiah}
                                        step={1}
                                        required
                                    />
                                </Field>
                                <Field
                                    label="Tanggal transfer"
                                    htmlFor={`refund_date_${line.id}`}
                                    error={errors.occurred_on}
                                >
                                    <Input
                                        id={`refund_date_${line.id}`}
                                        name="occurred_on"
                                        type="date"
                                        required
                                    />
                                </Field>
                                <Field
                                    label="Metode"
                                    htmlFor={`refund_method_${line.id}`}
                                >
                                    <select
                                        id={`refund_method_${line.id}`}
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
                                    htmlFor={`refund_ref_${line.id}`}
                                    error={errors.external_reference}
                                >
                                    <Input
                                        id={`refund_ref_${line.id}`}
                                        name="external_reference"
                                        maxlength={160}
                                        required
                                    />
                                </Field>
                                <Field
                                    label="Keterangan"
                                    htmlFor={`refund_reason_${line.id}`}
                                    error={errors.reason}
                                    class="sm:col-span-2"
                                >
                                    <Input
                                        id={`refund_reason_${line.id}`}
                                        name="reason"
                                        minlength={3}
                                        maxlength={1000}
                                        required
                                    />
                                </Field>
                                <Field
                                    label="Bukti transfer aktual"
                                    htmlFor={`refund_evidence_${line.id}`}
                                    error={errors.evidence}
                                    class="sm:col-span-2"
                                >
                                    <input
                                        id={`refund_evidence_${line.id}`}
                                        name="evidence[]"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp,application/pdf"
                                        multiple
                                        required
                                        class="block w-full rounded-lg border border-input bg-background p-2 text-sm"
                                    />
                                </Field>
                                <div class="flex justify-end sm:col-span-2">
                                    <Button
                                        type="submit"
                                        variant="outline"
                                        disabled={processing}
                                    >
                                        {processing
                                            ? 'Mencatat…'
                                            : 'Catat refund'}
                                    </Button>
                                </div>
                            {/snippet}
                        </Form>
                    {/if}

                    {#if line.can_finalize_claim}
                        <Form
                            action={`/owner/deposit-settlements/${settlement.id}/claims/${line.id}/finalize`}
                            method="post"
                            class="grid gap-3 border-t border-border/60 pt-4 sm:grid-cols-2"
                            enctype="multipart/form-data"
                        >
                            {#snippet children({ errors, processing })}
                                <input
                                    type="hidden"
                                    name="idempotency_key"
                                    value={claim_idempotency_keys[line.id]}
                                />
                                <div class="sm:col-span-2">
                                    <h3 class="text-sm font-bold">
                                        Finalisasi klaim tertahan
                                    </h3>
                                    <p
                                        class="text-sm text-muted-foreground"
                                    >
                                        Nominal kerusakan aktual tidak boleh
                                        melebihi hold
                                        {formatRupiah(line.amount_rupiah)}.
                                        Selisih harus direfund aktual.
                                    </p>
                                </div>
                                <Field
                                    label="Biaya aktual (Rp)"
                                    htmlFor={`damage_amount_${line.id}`}
                                    error={errors.actual_damage_amount_rupiah}
                                >
                                    <Input
                                        id={`damage_amount_${line.id}`}
                                        name="actual_damage_amount_rupiah"
                                        type="number"
                                        min={0}
                                        max={line.amount_rupiah}
                                        step={1}
                                        required
                                    />
                                </Field>
                                <Field
                                    label="Dasar penyelesaian"
                                    htmlFor={`resolution_basis_${line.id}`}
                                    error={errors.resolution_basis}
                                >
                                    <Input
                                        id={`resolution_basis_${line.id}`}
                                        name="resolution_basis"
                                        minlength={3}
                                        maxlength={2000}
                                        required
                                    />
                                </Field>
                                <Field
                                    label="Tanggal refund selisih"
                                    htmlFor={`resolution_date_${line.id}`}
                                    error={errors.occurred_on}
                                >
                                    <Input
                                        id={`resolution_date_${line.id}`}
                                        name="occurred_on"
                                        type="date"
                                    />
                                </Field>
                                <Field
                                    label="Metode transfer"
                                    htmlFor={`resolution_method_${line.id}`}
                                >
                                    <select
                                        id={`resolution_method_${line.id}`}
                                        name="method"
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
                                    label="Referensi refund"
                                    htmlFor={`resolution_ref_${line.id}`}
                                    error={errors.external_reference}
                                >
                                    <Input
                                        id={`resolution_ref_${line.id}`}
                                        name="external_reference"
                                        maxlength={160}
                                    />
                                </Field>
                                <Field
                                    label="Bukti biaya aktual / transfer refund"
                                    htmlFor={`resolution_evidence_${line.id}`}
                                    error={errors.evidence ?? errors.claim}
                                    class="sm:col-span-2"
                                >
                                    <input
                                        id={`resolution_evidence_${line.id}`}
                                        name="evidence[]"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp,application/pdf"
                                        multiple
                                        class="block w-full rounded-lg border border-input bg-background p-2 text-sm"
                                    />
                                </Field>
                                <div class="flex justify-end sm:col-span-2">
                                    <Button
                                        type="submit"
                                        variant="outline"
                                        disabled={processing}
                                    >
                                        {processing
                                            ? 'Menyimpan…'
                                            : 'Finalisasi klaim'}
                                    </Button>
                                </div>
                            {/snippet}
                        </Form>
                    {/if}

                    {#if line.resolution}
                        <div
                            class="rounded-lg bg-muted/40 p-3 text-sm"
                        >
                            <p class="font-medium">
                                Biaya aktual:
                                {formatRupiah(
                                    line.resolution
                                        .actual_damage_amount_rupiah,
                                )}
                                · Refund:
                                {formatRupiah(
                                    line.resolution.refund_amount_rupiah,
                                )}
                            </p>
                            <p class="mt-1 text-muted-foreground">
                                {line.resolution.resolution_basis}
                            </p>
                        </div>
                    {/if}
                </div>
            </Panel>
        {/each}
    </section>

    {#if settlement.actions.can_notify}
        <Panel
            title="Catat notifikasi WhatsApp manual"
            description="Aplikasi tidak mengirim pesan; pemilik mencatat setelah mengirim pernyataan settlement."
        >
            <Form
                action={`/owner/deposit-settlements/${settlement.id}/record-whatsapp-notification`}
                method="post"
                class="space-y-4"
            >
                {#snippet children({ errors, processing })}
                    <input type="hidden" name="confirmation" value="1" />
                    {#if errors.settlement}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.settlement}</p
                        >
                    {/if}
                    <div class="flex justify-end">
                        <Button type="submit" disabled={processing}>
                            {processing
                                ? 'Mencatat…'
                                : 'Saya sudah mengirim pernyataan'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {/if}

    {#if settlement.status === 'cancelled'}
        <Panel title="Draft dibatalkan">
            <p class="text-sm text-muted-foreground">
                {settlement.cancellation_reason ?? 'Tidak ada alasan tercatat.'}{settlement.cancelled_at
                    ? ` · ${formatDateTime(settlement.cancelled_at)}`
                    : ''}
            </p>
            <p class="mt-2 text-sm text-muted-foreground">
                Riwayat draft tetap tersimpan. Buat proposal pengganti dari akun
                deposit.
            </p>
        </Panel>
    {/if}

    {#if settlement.actions.can_cancel}
        <Panel
            title="Batalkan draft"
            description="Draft tetap disimpan sebagai histori; setelah dibatalkan, pemilik dapat membuat proposal pengganti dari akun deposit."
            class="border-destructive/30"
        >
            <Form
                action={`/owner/deposit-settlements/${settlement.id}/cancel`}
                method="post"
                class="space-y-4"
            >
                {#snippet children({ errors, processing })}
                    <Field
                        label="Alasan pembatalan"
                        htmlFor="cancel_reason"
                        required
                        error={errors.reason ?? errors.settlement}
                    >
                        <Input
                            id="cancel_reason"
                            name="reason"
                            minlength={3}
                            maxlength={1000}
                            required
                        />
                    </Field>
                    <div class="flex justify-end">
                        <Button
                            type="submit"
                            variant="outline"
                            disabled={processing}
                        >
                            {processing ? 'Membatalkan…' : 'Batalkan draft'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {/if}

    {#if settlement.actions.can_approve}
        <Panel
            title="Setujui settlement"
            description="Persetujuan hanya mencatat deduction non-kas. Refund tetap harus dicatat setelah transfer aktual."
            class="border-amber-600/25"
        >
            <Form
                action={`/owner/deposit-settlements/${settlement.id}/approve`}
                method="post"
                class="space-y-4"
            >
                {#snippet children({ errors, processing })}
                    <input type="hidden" name="confirmation" value="1" />
                    {#if errors.settlement}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.settlement}</p
                        >
                    {/if}
                    <div
                        class="flex items-start gap-2.5 rounded-lg bg-muted/40 p-3 text-xs leading-5 text-muted-foreground"
                    >
                        <ClipboardCheck class="mt-0.5 size-4 shrink-0" />
                        <p>
                            Pastikan seluruh item dan bukti sudah sesuai sebelum
                            menyetujui.
                        </p>
                    </div>
                    <div class="flex justify-end">
                        <Button type="submit" disabled={processing}>
                            {processing
                                ? 'Menyetujui…'
                                : 'Setujui proposal'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {/if}

    <p
        class="flex items-start gap-2 rounded-xl border bg-muted/40 p-4 text-xs leading-5 text-muted-foreground"
    >
        <CalendarClock class="mt-0.5 size-4 shrink-0" />
        Tenggat hari ke-7 dan ke-30 dihitung dari tanggal settlement dibuka.
        Keterlambatan tidak mengubah status secara otomatis.
    </p>
</main>

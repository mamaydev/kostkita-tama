<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Deposit', href: '/owner/deposits' },
            { title: 'Buat settlement', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Plus from '@lucide/svelte/icons/plus';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah } from '@/lib/format';

    type Line = { key: string; kind: string };

    let {
        deposit,
        invoices,
    }: {
        deposit: {
            id: number;
            resident: string | null;
            required_amount_rupiah: number;
            balance_rupiah: number;
        };
        invoices: {
            id: number;
            invoice_number: string;
            due_date: string;
            balance_rupiah: number;
        }[];
    } = $props();

    let lines = $state<Line[]>([{ key: 'line-0', kind: 'refund' }]);

    function addLine(): void {
        lines = [...lines, { key: crypto.randomUUID(), kind: 'refund' }];
    }

    function removeLine(key: string): void {
        if (lines.length > 1) {
            lines = lines.filter((line) => line.key !== key);
        }
    }
</script>

<AppHead title="Buat settlement deposit" />

<main class="page-container max-w-4xl">
    <PageHeader
        eyebrow={`Deposit · ${deposit.resident ?? 'Penyewa'}`}
        title="Proposal settlement"
        description={`Saldo kewajiban saat ini ${formatRupiah(deposit.balance_rupiah)}. Catat pemeriksaan keluar dan item settlement satu per satu.`}
    >
        <LinkButton
            href={`/owner/deposits/${deposit.id}`}
            variant="outline"
        >
            Kembali
        </LinkButton>
    </PageHeader>

    <Form
        action={`/owner/deposits/${deposit.id}/settlements`}
        method="post"
        class="space-y-5"
        enctype="multipart/form-data"
    >
        {#snippet children({ errors, processing })}
            <Panel title="Pemeriksaan keluar">
                <Field
                    label="Catatan inspeksi keluar"
                    htmlFor="exit_inspection_notes"
                    required
                    error={errors.exit_inspection_notes}
                    hint="Jelaskan kondisi kamar dan dasar item settlement."
                >
                    <textarea
                        id="exit_inspection_notes"
                        name="exit_inspection_notes"
                        required
                        minlength="3"
                        maxlength="4000"
                        rows={4}
                        placeholder="Kondisi kamar, kerusakan yang ditemukan, dan kesepakatan dengan penyewa"
                    ></textarea>
                </Field>
            </Panel>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold tracking-tight">
                            Item settlement
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Total seluruh item harus sama dengan saldo kewajiban
                            deposit.
                        </p>
                    </div>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onclick={addLine}
                    >
                        <Plus class="size-4" />
                        Tambah item
                    </Button>
                </div>

                {#each lines as line, index (line.key)}
                    <Panel
                        title={`Item ${index + 1}`}
                        class="border-border/60"
                    >
                        <div class="space-y-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <Field
                                    label="Jenis"
                                    htmlFor={`line_kind_${index}`}
                                    error={errors[`lines.${index}.kind`]}
                                >
                                    <select
                                        id={`line_kind_${index}`}
                                        name={`lines[${index}][kind]`}
                                        bind:value={line.kind}
                                        required
                                    >
                                        <option value="refund"
                                            >Saldo tidak disengketakan untuk
                                            refund</option
                                        >
                                        <option value="invoice_deduction"
                                            >Pelunasan tagihan jatuh tempo dari
                                            deposit</option
                                        >
                                        <option value="damage_deduction"
                                            >Deduction kerusakan aktual</option
                                        >
                                        <option value="held_claim"
                                            >Klaim kerusakan sementara</option
                                        >
                                    </select>
                                </Field>
                                <Field
                                    label="Nominal (Rp)"
                                    htmlFor={`line_amount_${index}`}
                                    error={errors[`lines.${index}.amount_rupiah`]}
                                >
                                    <Input
                                        id={`line_amount_${index}`}
                                        name={`lines[${index}][amount_rupiah]`}
                                        type="number"
                                        min={1}
                                        max={deposit.balance_rupiah}
                                        step={1}
                                        required
                                    />
                                </Field>
                            </div>

                            {#if line.kind === 'invoice_deduction'}
                                <Field
                                    label="Tagihan jatuh tempo"
                                    htmlFor={`line_invoice_${index}`}
                                    error={errors[`lines.${index}.invoice_id`]}
                                >
                                    <select
                                        id={`line_invoice_${index}`}
                                        name={`lines[${index}][invoice_id]`}
                                        required
                                    >
                                        <option value="">Pilih invoice</option>
                                        {#each invoices as invoice (invoice.id)}
                                            <option value={invoice.id}
                                                >{invoice.invoice_number} ·
                                                jatuh tempo
                                                {formatDate(invoice.due_date)} ·
                                                sisa
                                                {formatRupiah(
                                                    invoice.balance_rupiah,
                                                )}</option
                                            >
                                        {/each}
                                    </select>
                                </Field>
                            {/if}

                            <Field
                                label="Alasan / rincian item"
                                htmlFor={`line_reason_${index}`}
                                error={errors[`lines.${index}.reason`]}
                            >
                                <Input
                                    id={`line_reason_${index}`}
                                    name={`lines[${index}][reason]`}
                                    minlength={3}
                                    maxlength={1000}
                                    required
                                />
                            </Field>

                            {#if ['invoice_deduction', 'damage_deduction', 'held_claim'].includes(line.kind)}
                                <Field
                                    label="Dasar perjanjian tertulis"
                                    htmlFor={`line_basis_${index}`}
                                    error={errors[`lines.${index}.agreement_basis`]}
                                >
                                    <textarea
                                        id={`line_basis_${index}`}
                                        name={`lines[${index}][agreement_basis]`}
                                        required
                                        minlength="3"
                                        maxlength="2000"
                                        rows={2}
                                        placeholder="Rujukan perjanjian atau kesepakatan tertulis"
                                    ></textarea>
                                </Field>
                            {/if}

                            {#if ['damage_deduction', 'held_claim'].includes(line.kind)}
                                <Field
                                    label="Bukti privat"
                                    htmlFor={`line_evidence_${index}`}
                                    error={errors[`lines.${index}.evidence`] ??
                                        errors[`lines.${index}.evidence.0`]}
                                    hint="PDF, JPG, PNG, atau WEBP. Maksimal 10 MB per file."
                                >
                                    <input
                                        id={`line_evidence_${index}`}
                                        name={`lines[${index}][evidence][]`}
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp,application/pdf"
                                        multiple
                                        required
                                        class="block w-full rounded-lg border border-input bg-background p-2 text-sm"
                                    />
                                </Field>
                            {/if}

                            {#if lines.length > 1}
                                <div class="flex justify-end">
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        onclick={() => removeLine(line.key)}
                                    >
                                        <Trash2 class="size-4" />
                                        Hapus item
                                    </Button>
                                </div>
                            {/if}
                        </div>
                    </Panel>
                {/each}
            </div>

            {#if errors.lines}
                <p class="text-xs font-medium text-destructive"
                    >{errors.lines}</p
                >
            {/if}
            {#if errors.deposit}
                <p class="text-xs font-medium text-destructive"
                    >{errors.deposit}</p
                >
            {/if}

            <div
                class="rounded-xl border border-sky-600/20 bg-sky-500/8 p-4 text-sm leading-6 text-sky-800 dark:text-sky-300"
            >
                Refund saldo tidak disengketakan ditargetkan paling lambat hari
                ke-7. Klaim yang didukung bukti diselesaikan paling lambat hari
                ke-30. Tidak ada refund otomatis.
            </div>

            <div class="flex justify-end gap-2">
                <Link
                    href={`/owner/deposits/${deposit.id}`}
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan…' : 'Buat draft settlement'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>

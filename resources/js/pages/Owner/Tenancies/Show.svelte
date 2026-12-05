<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Masa sewa', href: '/owner/tenancies' },
            { title: 'Detail masa sewa', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import CircleCheck from '@lucide/svelte/icons/circle-check';
    import FileText from '@lucide/svelte/icons/file-text';
    import PiggyBank from '@lucide/svelte/icons/piggy-bank';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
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
        whatsappUrl,
    } from '@/lib/format';

    type Tenancy = {
        id: number;
        status: string;
        property: { id: number; name: string };
        room: { id: number; code: string };
        resident: {
            id: number;
            full_name: string;
            whatsapp_number: string;
        };
        planned_start_date: string;
        planned_end_exclusive: string;
        actual_start_date: string | null;
        actual_check_in_at: string | null;
        actual_checkout_date: string | null;
        agreed_monthly_rent_rupiah: number;
        current_monthly_rent_rupiah: number;
        billing_anchor_day: number | null;
        payment_terms: string | null;
        notes: string | null;
    };
    type Invoice = {
        id: number;
        invoice_number: string;
        due_date: string;
        cycle_start_date: string | null;
        cycle_end_exclusive: string | null;
        lines: { kind: string; description: string; amount_rupiah: number }[];
        adjustments: {
            kind: 'credit' | 'debit';
            amount_rupiah: number;
            reason: string;
        }[];
        adjusted_total_rupiah: number;
        adjustment_label: string | null;
    };
    type DepositAccount = {
        id: number;
        required_amount_rupiah: number;
        booking_id: number | null;
        tenancy_id: number | null;
    } | null;
    type Extension = {
        id: number;
        old_planned_end_exclusive: string;
        new_planned_end_exclusive: string;
        old_monthly_rent_rupiah: number;
        new_monthly_rent_rupiah: number;
        effective_from: string;
        reason: string | null;
    };

    let {
        tenancy,
        invoices,
        deposit_account,
        extensions,
        actions,
    }: {
        tenancy: Tenancy;
        invoices: Invoice[];
        deposit_account: DepositAccount;
        extensions: Extension[];
        actions: {
            can_check_in: boolean;
            can_cancel: boolean;
            can_extend: boolean;
            can_check_out: boolean;
        };
    } = $props();

    const originalRentSubtotal = (invoice: Invoice) =>
        invoice.lines
            .filter((line) => line.kind === 'rent')
            .reduce((sum, line) => sum + line.amount_rupiah, 0);
</script>

<AppHead title={`Masa Sewa #${tenancy.id}`} />

<main class="page-container max-w-6xl">
    <div>
        <Link
            href="/owner/tenancies"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke daftar masa sewa
        </Link>
    </div>

    <PageHeader
        eyebrow={`${tenancy.property.name} · Kamar ${tenancy.room.code}`}
        title={`Masa sewa #${tenancy.id}`}
        description={`${tenancy.resident.full_name} · ${formatDate(tenancy.planned_start_date)} sampai ${formatDate(tenancy.planned_end_exclusive)}`}
    >
        <StatusBadge status={tenancy.status} />
        <LinkButton href="/owner/tenancies" variant="outline"
            >Daftar masa sewa</LinkButton
        >
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Tarif efektif saat ini
            </p>
            <p class="mt-1.5 text-xl font-extrabold">
                {formatRupiah(tenancy.current_monthly_rent_rupiah)}
            </p>
            <p class="mt-0.5 text-xs text-muted-foreground">
                Kesepakatan awal
                {formatRupiah(tenancy.agreed_monthly_rent_rupiah)}
            </p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Billing anchor
            </p>
            <p class="mt-1.5 text-xl font-extrabold">
                {tenancy.billing_anchor_day
                    ? `Tanggal ${tenancy.billing_anchor_day}`
                    : 'Menunggu check-in'}
            </p>
            <p class="mt-0.5 text-xs text-muted-foreground">
                Siklus tagihan bulanan
            </p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Check-in aktual
            </p>
            <p class="mt-1.5 text-xl font-extrabold">
                {tenancy.actual_start_date
                    ? formatDate(tenancy.actual_start_date)
                    : 'Belum dicatat'}
            </p>
            <p class="mt-0.5 text-xs text-muted-foreground">
                {tenancy.actual_check_in_at
                    ? formatDateTime(tenancy.actual_check_in_at)
                    : 'Masa sewa terjadwal'}
            </p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Check-out terakhir
            </p>
            <p class="mt-1.5 text-xl font-extrabold">
                {tenancy.actual_checkout_date
                    ? formatDate(tenancy.actual_checkout_date)
                    : 'Belum dicatat'}
            </p>
            <p class="mt-0.5 text-xs text-muted-foreground">
                Hari terakhir ditempati
            </p>
        </div>
    </section>

    <section class="grid gap-5 lg:grid-cols-3">
        <Panel class="lg:col-span-2" title="Informasi masa sewa">
            <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Penyewa
                    </dt>
                    <dd class="mt-1">
                        <Link
                            href={`/owner/residents/${tenancy.resident.id}`}
                            class="font-semibold hover:text-primary hover:underline"
                            >{tenancy.resident.full_name}</Link
                        >
                    </dd>
                    <dd class="mt-0.5">
                        <a
                            href={whatsappUrl(tenancy.resident.whatsapp_number)}
                            target="_blank"
                            rel="noreferrer"
                            class="text-xs text-primary hover:underline"
                            >{tenancy.resident.whatsapp_number}</a
                        >
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Periode rencana
                    </dt>
                    <dd class="mt-1 font-semibold">
                        {formatDate(tenancy.planned_start_date)} –
                        {formatDate(tenancy.planned_end_exclusive)}
                    </dd>
                    <dd class="mt-0.5 text-xs text-muted-foreground">
                        Tanggal akhir adalah batas eksklusif kamar
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Properti / kamar
                    </dt>
                    <dd class="mt-1 font-semibold">{tenancy.property.name}</dd>
                    <dd class="mt-0.5 text-xs text-muted-foreground">
                        Kamar {tenancy.room.code}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Deposit jaminan
                    </dt>
                    <dd class="mt-1 font-semibold">
                        {deposit_account
                            ? formatRupiah(
                                  deposit_account.required_amount_rupiah,
                              )
                            : 'Belum ditetapkan'}
                    </dd>
                    <dd class="mt-0.5 text-xs text-muted-foreground">
                        Penerimaan dan refund dicatat lewat alur keuangan
                    </dd>
                </div>
            </dl>

            {#if tenancy.payment_terms || tenancy.notes}
                <div
                    class="mt-5 grid gap-4 border-t border-border/60 pt-4 sm:grid-cols-2"
                >
                    {#if tenancy.payment_terms}
                        <div>
                            <p class="text-xs font-medium text-muted-foreground">
                                Ketentuan pembayaran
                            </p>
                            <p
                                class="mt-1.5 text-sm leading-6 whitespace-pre-wrap text-muted-foreground"
                                >{tenancy.payment_terms}</p
                            >
                        </div>
                    {/if}
                    {#if tenancy.notes}
                        <div>
                            <p class="text-xs font-medium text-muted-foreground">
                                Catatan
                            </p>
                            <p
                                class="mt-1.5 text-sm leading-6 whitespace-pre-wrap text-muted-foreground"
                                >{tenancy.notes}</p
                            >
                        </div>
                    {/if}
                </div>
            {/if}
        </Panel>

        <Panel title="Status & tindakan">
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-muted-foreground">Status saat ini</span>
                <StatusBadge status={tenancy.status} />
            </div>
            <ol class="mt-4 space-y-3 border-t border-border/60 pt-4 text-sm">
                <li class="flex items-center gap-2.5">
                    <CircleCheck
                        class="size-4 {tenancy.status !== 'scheduled'
                            ? 'text-primary'
                            : 'text-muted-foreground/40'}"
                    />
                    <span
                        class={tenancy.status !== 'scheduled'
                            ? 'font-medium'
                            : 'text-muted-foreground'}>Masa sewa terjadwal</span
                    >
                </li>
                <li class="flex items-center gap-2.5">
                    <CircleCheck
                        class="size-4 {tenancy.actual_start_date
                            ? 'text-primary'
                            : 'text-muted-foreground/40'}"
                    />
                    <span
                        class={tenancy.actual_start_date
                            ? 'font-medium'
                            : 'text-muted-foreground'}>Check-in aktual</span
                    >
                </li>
                <li class="flex items-center gap-2.5">
                    <CircleCheck
                        class="size-4 {tenancy.actual_checkout_date
                            ? 'text-primary'
                            : 'text-muted-foreground/40'}"
                    />
                    <span
                        class={tenancy.actual_checkout_date
                            ? 'font-medium'
                            : 'text-muted-foreground'}>Check-out</span
                    >
                </li>
            </ol>
            <p class="mt-4 text-xs leading-5 text-muted-foreground">
                Invoice pertama terbit saat check-in aktual. Tagihan berikutnya
                mengikuti billing anchor.
            </p>
        </Panel>
    </section>

    <Panel
        title="Invoice masa sewa"
        description="Total setelah penyesuaian mengikuti data invoice backend."
        flush
    >
        {#if invoices.length === 0}
            <EmptyState
                icon={ReceiptText}
                title="Belum ada invoice"
                description="Masa sewa terjadwal belum ditagih. Invoice pertama terbit saat check-in aktual."
            />
        {:else}
            <div class="divide-y divide-border/60">
                {#each invoices as invoice (invoice.id)}
                    <article class="p-5">
                        <div
                            class="flex flex-wrap items-start justify-between gap-3"
                        >
                            <div>
                                <Link
                                    href={`/owner/invoices/${invoice.id}`}
                                    class="font-bold hover:text-primary hover:underline"
                                    >{invoice.invoice_number}</Link
                                >
                                <p class="mt-0.5 text-xs text-muted-foreground">
                                    Jatuh tempo
                                    {formatDate(invoice.due_date)}
                                    {invoice.cycle_start_date &&
                                    invoice.cycle_end_exclusive
                                        ? ` · siklus ${formatDate(invoice.cycle_start_date)} – ${formatDate(invoice.cycle_end_exclusive)}`
                                        : ''}
                                </p>
                            </div>
                            <LinkButton
                                href={`/owner/invoices/${invoice.id}`}
                                size="sm"
                                variant="outline"
                            >
                                Buka invoice
                            </LinkButton>
                        </div>

                        <div class="mt-3 grid gap-4 sm:grid-cols-2">
                            <ul class="divide-y divide-border/60 text-sm">
                                {#each invoice.lines as line, index (index)}
                                    <li
                                        class="flex justify-between gap-3 py-2"
                                    >
                                        <span
                                            >{line.description}
                                            <span
                                                class="ml-1 text-[0.625rem] tracking-wide text-muted-foreground uppercase"
                                                >{line.kind}</span
                                            ></span
                                        >
                                        <span class="shrink-0 tabular-nums"
                                            >{formatRupiah(
                                                line.amount_rupiah,
                                            )}</span
                                        >
                                    </li>
                                {/each}
                            </ul>
                            <dl class="space-y-2 text-sm">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-muted-foreground"
                                        >Subtotal sewa</dt
                                    >
                                    <dd class="font-medium tabular-nums">
                                        {formatRupiah(
                                            originalRentSubtotal(invoice),
                                        )}
                                    </dd>
                                </div>
                                {#each invoice.adjustments as adjustment, index (index)}
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-muted-foreground"
                                            >{adjustment.reason ||
                                                (adjustment.kind === 'credit'
                                                    ? 'Kredit prorata'
                                                    : 'Penyesuaian debit')}</dt
                                        >
                                        <dd class="font-medium tabular-nums">
                                            {adjustment.kind === 'credit'
                                                ? '− '
                                                : '+ '}{formatRupiah(
                                                adjustment.amount_rupiah,
                                            )}
                                        </dd>
                                    </div>
                                {/each}
                                <div
                                    class="flex justify-between gap-3 border-t border-border/60 pt-2"
                                >
                                    <dt class="font-semibold"
                                        >Total setelah penyesuaian</dt
                                    >
                                    <dd class="font-extrabold tabular-nums">
                                        {formatRupiah(
                                            invoice.adjusted_total_rupiah,
                                        )}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </article>
                {/each}
            </div>
        {/if}
    </Panel>

    <Panel
        title="Riwayat perpanjangan"
        description="Tarif baru berlaku mulai siklus tagihan berikutnya, atau siklus saat ini bila tepat di batas."
        flush
    >
        {#if extensions.length === 0}
            <EmptyState
                icon={CalendarClock}
                title="Belum ada perpanjangan"
                description="Perpanjangan masa sewa akan tercatat di sini berikut alasan dan perubahan tarif."
            />
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Periode baru</th>
                            <th class="px-5 py-3 font-semibold">Tarif lama</th>
                            <th class="px-5 py-3 font-semibold">Tarif baru</th>
                            <th class="px-5 py-3 font-semibold">Efektif</th>
                            <th class="px-5 py-3 font-semibold">Alasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each extensions as extension (extension.id)}
                            <tr class="hover:bg-muted/30">
                                <td class="px-5 py-3 text-xs"
                                    >{formatDate(
                                        extension.old_planned_end_exclusive,
                                    )} →
                                    {formatDate(
                                        extension.new_planned_end_exclusive,
                                    )}</td
                                >
                                <td class="px-5 py-3 tabular-nums"
                                    >{formatRupiah(
                                        extension.old_monthly_rent_rupiah,
                                    )}</td
                                >
                                <td class="px-5 py-3 font-semibold tabular-nums"
                                    >{formatRupiah(
                                        extension.new_monthly_rent_rupiah,
                                    )}</td
                                >
                                <td class="px-5 py-3 text-xs"
                                    >{formatDate(extension.effective_from)}</td
                                >
                                <td class="px-5 py-3 text-xs text-muted-foreground"
                                    >{extension.reason ?? '—'}</td
                                >
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        {/if}
    </Panel>

    <section class="space-y-4">
        <div>
            <h2 class="text-lg font-extrabold tracking-tight">
                Tindakan masa sewa
            </h2>
            <p class="text-sm text-muted-foreground">
                Perubahan jadwal dan status meminta konfirmasi serta dicatat
                pada audit tenant.
            </p>
        </div>

        <div class="grid gap-5 xl:grid-cols-2">
            {#if actions.can_check_in}
                <Form
                    action={`/owner/tenancies/${tenancy.id}/check-in`}
                    method="post"
                    class="surface space-y-4 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Catat check-in aktual</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Billing anchor dan invoice pertama dimulai dari
                                tanggal aktual.
                            </p>
                        </div>
                        <Field
                            label="Tanggal check-in"
                            htmlFor="actual_start_date"
                            required
                            error={errors.actual_start_date}
                        >
                            <Input
                                id="actual_start_date"
                                name="actual_start_date"
                                type="date"
                                required
                            />
                        </Field>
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
                            <span>Saya mencatat penyewa telah check-in.</span>
                        </label>
                        {#if errors.tenancy || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.tenancy ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button type="submit" disabled={processing}>
                                {processing
                                    ? 'Mencatat…'
                                    : 'Aktifkan masa sewa'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}

            {#if actions.can_extend}
                <Form
                    action={`/owner/tenancies/${tenancy.id}/extensions`}
                    method="post"
                    class="surface space-y-4 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Perpanjang masa sewa</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Konflik booking masa depan akan diperiksa. Tarif
                                baru berlaku pada batas siklus tagihan yang
                                sesuai.
                            </p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <Field
                                label="Kamar tersedia kembali"
                                htmlFor="new_planned_end_exclusive"
                                required
                                error={errors.new_planned_end_exclusive}
                            >
                                <Input
                                    id="new_planned_end_exclusive"
                                    name="new_planned_end_exclusive"
                                    type="date"
                                    value={tenancy.planned_end_exclusive}
                                    required
                                />
                            </Field>
                            <Field
                                label="Tarif bulanan baru (Rp)"
                                htmlFor="agreed_monthly_rent_rupiah"
                                required
                                error={errors.agreed_monthly_rent_rupiah}
                            >
                                <Input
                                    id="agreed_monthly_rent_rupiah"
                                    name="agreed_monthly_rent_rupiah"
                                    type="number"
                                    min="1"
                                    step="1"
                                    value={tenancy.current_monthly_rent_rupiah}
                                    required
                                />
                            </Field>
                        </div>
                        <Field
                            label="Catatan kesepakatan"
                            htmlFor="extension_reason"
                            error={errors.reason}
                        >
                            <textarea
                                id="extension_reason"
                                name="reason"
                                rows={2}
                                maxlength="1000"
                                class="w-full"
                            ></textarea>
                        </Field>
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
                                >Saya menyetujui perubahan masa sewa dan tarif
                                ini.</span
                            >
                        </label>
                        {#if errors.tenancy || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.tenancy ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button type="submit" disabled={processing}>
                                {processing
                                    ? 'Memeriksa…'
                                    : 'Simpan perpanjangan'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}

            {#if actions.can_check_out}
                <Form
                    action={`/owner/tenancies/${tenancy.id}/check-out`}
                    method="post"
                    class="surface space-y-4 border-amber-600/25 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Catat check-out</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Masukkan hari terakhir penyewa memakai kamar.
                                Prorata dihitung per hari kalender; refund tidak
                                dilakukan otomatis.
                            </p>
                        </div>
                        <Field
                            label="Hari terakhir ditempati"
                            htmlFor="actual_checkout_date"
                            required
                            error={errors.actual_checkout_date}
                        >
                            <Input
                                id="actual_checkout_date"
                                name="actual_checkout_date"
                                type="date"
                                required
                            />
                        </Field>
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
                                >Saya telah mencatat check-out aktual
                                penyewa.</span
                            >
                        </label>
                        {#if errors.tenancy || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.tenancy ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button
                                type="submit"
                                variant="outline"
                                disabled={processing}
                            >
                                {processing
                                    ? 'Menyimpan…'
                                    : 'Catat check-out'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}

            {#if actions.can_cancel}
                <Form
                    action={`/owner/tenancies/${tenancy.id}/cancel`}
                    method="post"
                    class="surface space-y-4 border-amber-600/25 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Batalkan masa sewa</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Histori tetap disimpan; tanggal mulai yang belum
                                terjadi tidak membuat invoice.
                            </p>
                        </div>
                        <Field
                            label="Alasan"
                            htmlFor="cancel_reason"
                            required
                            error={errors.reason}
                        >
                            <textarea
                                id="cancel_reason"
                                name="reason"
                                rows={2}
                                required
                                maxlength="500"
                                class="w-full"
                            ></textarea>
                        </Field>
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
                                >Saya memahami masa sewa terjadwal akan
                                dihentikan.</span
                            >
                        </label>
                        {#if errors.tenancy || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.tenancy ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button
                                type="submit"
                                variant="destructive"
                                disabled={processing}
                            >
                                {processing
                                    ? 'Menyimpan…'
                                    : 'Batalkan masa sewa'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}
        </div>

        {#if !actions.can_check_in && !actions.can_extend && !actions.can_check_out && !actions.can_cancel}
            <div
                class="rounded-2xl border border-dashed p-5 text-sm text-muted-foreground"
            >
                Masa sewa ini sudah ditutup. Histori tetap tersedia untuk
                ditinjau.
            </div>
        {/if}
    </section>
</main>

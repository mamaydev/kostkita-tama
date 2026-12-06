<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Booking', href: '/owner/bookings' },
            { title: 'Detail booking', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import CalendarCheck2 from '@lucide/svelte/icons/calendar-check-2';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import CircleCheck from '@lucide/svelte/icons/circle-check';
    import Info from '@lucide/svelte/icons/info';
    import UserRound from '@lucide/svelte/icons/user-round';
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
        whatsappUrl,
    } from '@/lib/format';

    type Booking = {
        id: number;
        status: string;
        property: { id: number; name: string };
        room: { id: number; code: string };
        resident: { id: number; full_name: string; whatsapp_number: string };
        planned_start_date: string;
        planned_end_exclusive: string;
        agreed_monthly_rent_rupiah: number;
        check_in_deadline_at: string | null;
        notes: string | null;
    };
    type DepositAccount = {
        id: number;
        required_amount_rupiah: number;
        booking_id: number | null;
        tenancy_id: number | null;
    } | null;

    let {
        booking,
        deposit_account,
        tenancy,
        actions,
        grace_extension_idempotency_key,
    }: {
        booking: Booking;
        deposit_account: DepositAccount;
        tenancy: { id: number; status: string } | null;
        actions: {
            can_confirm: boolean;
            can_cancel: boolean;
            can_extend_grace: boolean;
            can_check_in: boolean;
        };
        grace_extension_idempotency_key: string;
    } = $props();

    let graceExtensionIdempotencyKey = $state('');

    $effect(() => {
        if (!graceExtensionIdempotencyKey) {
            graceExtensionIdempotencyKey = grace_extension_idempotency_key;
        }
    });

    function rotateGraceExtensionIdempotencyKey() {
        graceExtensionIdempotencyKey = crypto.randomUUID();
    }

    const stage = $derived(
        booking.status === 'checked_in'
            ? 3
            : booking.status === 'confirmed'
              ? 2
              : booking.status === 'pending'
                ? 1
                : 0,
    );
    const isClosed = $derived(
        ['cancelled', 'no_show'].includes(booking.status),
    );
</script>

<AppHead title={`Booking #${booking.id}`} />

<main class="page-container max-w-6xl">
    <div>
        <Link
            href="/owner/bookings"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke daftar booking
        </Link>
    </div>

    <PageHeader
        eyebrow={`${booking.property.name} · Kamar ${booking.room.code}`}
        title={`Booking #${booking.id}`}
        description={`Dibuat untuk ${booking.resident.full_name} · ${booking.resident.whatsapp_number}`}
    >
        <StatusBadge status={booking.status} />
        <LinkButton href="/owner/bookings" variant="outline"
            >Daftar booking</LinkButton
        >
    </PageHeader>

    {#if !isClosed}
        <section class="surface p-5">
            <ol class="flex flex-col gap-3 sm:flex-row sm:items-center">
                {#each [{ label: 'Dicatat', icon: CalendarClock }, { label: 'Dikonfirmasi', icon: CalendarCheck2 }, { label: 'Check-in', icon: CircleCheck }] as item, index (item.label)}
                    {@const done = stage > index}
                    <li class="flex flex-1 items-center gap-3">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-full border {done
                                ? 'border-primary bg-primary text-primary-foreground'
                                : stage === index
                                  ? 'border-primary bg-primary/10 text-primary'
                                  : 'bg-muted text-muted-foreground'}"
                        >
                            <item.icon class="size-4" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold">{item.label}</p>
                            <p class="text-xs text-muted-foreground">
                                {index === 0
                                    ? 'Booking pending dicatat'
                                    : index === 1
                                      ? 'Kamar ditahan setelah konfirmasi'
                                      : 'Masa sewa dimulai'}
                            </p>
                        </div>
                        {#if index < 2}
                            <span
                                class="hidden h-px flex-1 bg-border sm:block"
                            ></span>
                        {/if}
                    </li>
                {/each}
            </ol>
        </section>
    {:else}
        <div
            class="flex items-start gap-2.5 rounded-2xl border border-rose-600/20 bg-rose-500/8 p-4 text-sm text-rose-800 dark:text-rose-300"
        >
            <Info class="mt-0.5 size-4 shrink-0" />
            <p>
                Booking ini {booking.status === 'cancelled'
                    ? 'dibatalkan'
                    : 'ditandai tidak hadir'}
                dan tidak lagi menahan kamar. Histori tetap tersimpan.
            </p>
        </div>
    {/if}

    <section class="grid gap-5 lg:grid-cols-3">
        <Panel class="lg:col-span-2" title="Rincian booking">
            <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Penyewa
                    </dt>
                    <dd class="mt-1">
                        <Link
                            href={`/owner/residents/${booking.resident.id}`}
                            class="font-semibold hover:text-primary hover:underline"
                            >{booking.resident.full_name}</Link
                        >
                    </dd>
                    <dd class="mt-0.5 text-xs">
                        <a
                            href={whatsappUrl(booking.resident.whatsapp_number)}
                            target="_blank"
                            rel="noreferrer"
                            class="inline-flex items-center gap-1 text-primary hover:underline"
                        >
                            <UserRound class="size-3" />
                            {booking.resident.whatsapp_number}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Properti / kamar
                    </dt>
                    <dd class="mt-1 font-semibold">{booking.property.name}</dd>
                    <dd class="mt-0.5 text-xs text-muted-foreground">
                        Kamar {booking.room.code}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Rencana masuk
                    </dt>
                    <dd class="mt-1 font-semibold">
                        {formatDate(booking.planned_start_date)}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Kamar tersedia kembali
                    </dt>
                    <dd class="mt-1 font-semibold">
                        {formatDate(booking.planned_end_exclusive)}
                    </dd>
                    <dd class="mt-0.5 text-xs text-muted-foreground">
                        Batas eksklusif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Tarif bulanan
                    </dt>
                    <dd class="mt-1 text-lg font-extrabold">
                        {formatRupiah(booking.agreed_monthly_rent_rupiah)}
                    </dd>
                    <dd class="text-xs text-muted-foreground">
                        Snapshot kesepakatan
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-muted-foreground">
                        Deposit jaminan
                    </dt>
                    <dd class="mt-1 font-semibold">
                        {deposit_account
                            ? formatRupiah(deposit_account.required_amount_rupiah)
                            : 'Belum ditetapkan'}
                    </dd>
                    <dd class="mt-0.5 text-xs text-muted-foreground">
                        Kewajiban yang sama sampai masa sewa
                    </dd>
                </div>
            </dl>
            {#if booking.notes}
                <div class="mt-5 border-t border-border/60 pt-4">
                    <p class="text-xs font-medium text-muted-foreground">
                        Catatan
                    </p>
                    <p
                        class="mt-1.5 text-sm leading-6 whitespace-pre-wrap text-muted-foreground"
                        >{booking.notes}</p
                    >
                </div>
            {/if}
        </Panel>

        <div class="space-y-5">
            <Panel title="Batas check-in">
                {#if booking.check_in_deadline_at}
                    <p class="text-lg font-extrabold">
                        {formatDateTime(booking.check_in_deadline_at)}
                    </p>
                    <p class="mt-1 text-xs leading-5 text-muted-foreground">
                        Grace period berlangsung sampai akhir hari kalender
                        berikutnya setelah tanggal rencana masuk.
                    </p>
                {:else}
                    <p class="text-sm text-muted-foreground">
                        Batas no-show dibuat saat booking dikonfirmasi.
                    </p>
                {/if}
            </Panel>

            {#if tenancy}
                <Panel title="Masa sewa terkait">
                    <div class="flex items-center justify-between gap-3">
                        <StatusBadge status={tenancy.status} />
                        <Link
                            href={`/owner/tenancies/${tenancy.id}`}
                            class="text-xs font-semibold text-primary hover:underline"
                            >Lihat masa sewa</Link
                        >
                    </div>
                </Panel>
            {/if}

            <div
                class="rounded-2xl border border-sky-600/20 bg-sky-500/8 p-4 text-xs leading-5 text-sky-800 dark:text-sky-300"
            >
                Konfirmasi dan check-in selalu memeriksa ulang konflik jadwal di
                backend. Aplikasi tidak mengirim pesan otomatis ke penyewa.
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <div>
            <h2 class="text-lg font-extrabold tracking-tight">
                Tindakan booking
            </h2>
            <p class="text-sm text-muted-foreground">
                Setiap perubahan status meminta konfirmasi dan dicatat pada
                audit.
            </p>
        </div>

        <div class="grid gap-5 xl:grid-cols-2">
            {#if actions.can_confirm}
                <Form
                    action={`/owner/bookings/${booking.id}/confirm`}
                    method="post"
                    class="surface space-y-4 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Konfirmasi booking</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Kamar akan ditahan setelah server memeriksa ulang
                                konflik jadwal.
                            </p>
                        </div>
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
                                >Saya mengonfirmasi kesepakatan booking ini dan
                                memahami kamar akan ditahan.</span
                            >
                        </label>
                        {#if errors.booking || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.booking ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button type="submit" disabled={processing}>
                                {processing
                                    ? 'Memeriksa…'
                                    : 'Konfirmasi booking'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}

            {#if actions.can_check_in}
                <Form
                    action={`/owner/bookings/${booking.id}/check-in`}
                    method="post"
                    class="surface space-y-4 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Check-in dari booking</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Check-in menghubungkan booking dengan masa sewa
                                dan menerbitkan invoice pertama satu kali.
                            </p>
                        </div>
                        <Field
                            label="Tanggal check-in aktual"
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
                            <span>Saya mencatat check-in penyewa.</span>
                        </label>
                        {#if errors.booking || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.booking ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button type="submit" disabled={processing}>
                                {processing ? 'Mencatat…' : 'Catat check-in'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}

            {#if actions.can_extend_grace}
                <Form
                    action={`/owner/bookings/${booking.id}/extend-grace-period`}
                    method="post"
                    onSuccess={rotateGraceExtensionIdempotencyKey}
                    class="surface space-y-4 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Perpanjang grace period</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Perpanjangan tidak mengubah tanggal rencana masuk
                                dan tidak dapat dilakukan setelah batas expiry.
                            </p>
                        </div>
                        <input
                            type="hidden"
                            name="idempotency_key"
                            bind:value={graceExtensionIdempotencyKey}
                        />
                        <Field
                            label="Batas check-in baru"
                            htmlFor="new_deadline_at"
                            required
                            error={errors.new_deadline_at}
                        >
                            <Input
                                id="new_deadline_at"
                                name="new_deadline_at"
                                type="datetime-local"
                                required
                            />
                        </Field>
                        <Field
                            label="Alasan perubahan"
                            htmlFor="grace_reason"
                            required
                            error={errors.reason}
                        >
                            <textarea
                                id="grace_reason"
                                name="reason"
                                rows={2}
                                required
                                maxlength="1000"
                                class="w-full"
                            ></textarea>
                        </Field>
                        <div class="flex justify-end">
                            <Button
                                type="submit"
                                variant="outline"
                                disabled={processing}
                            >
                                {processing
                                    ? 'Menyimpan…'
                                    : 'Simpan batas baru'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}

            {#if actions.can_cancel}
                <Form
                    action={`/owner/bookings/${booking.id}/cancel`}
                    method="post"
                    class="surface space-y-4 border-amber-600/25 p-5"
                >
                    {#snippet children({ errors, processing })}
                        <div>
                            <h3 class="font-bold">Batalkan booking</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Aplikasi tidak otomatis mengembalikan atau
                                menghanguskan deposit. Penyelesaian dilakukan
                                pemilik secara terpisah.
                            </p>
                        </div>
                        <Field
                            label="Alasan pembatalan"
                            htmlFor="cancel_reason"
                            error={errors.reason}
                        >
                            <textarea
                                id="cancel_reason"
                                name="reason"
                                rows={2}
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
                                >Saya memahami booking dibatalkan dan tidak lagi
                                menahan kamar.</span
                            >
                        </label>
                        {#if errors.booking || errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.booking ?? errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex justify-end">
                            <Button
                                type="submit"
                                variant="destructive"
                                disabled={processing}
                            >
                                {processing
                                    ? 'Membatalkan…'
                                    : 'Batalkan booking'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            {/if}
        </div>

        {#if !actions.can_confirm && !actions.can_check_in && !actions.can_extend_grace && !actions.can_cancel}
            <div
                class="rounded-2xl border border-dashed p-5 text-sm text-muted-foreground"
            >
                Tidak ada tindakan yang tersedia untuk status booking ini.
            </div>
        {/if}
    </section>
</main>

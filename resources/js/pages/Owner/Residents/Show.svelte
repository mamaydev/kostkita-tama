<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Penyewa', href: '/owner/residents' },
            { title: 'Detail penyewa', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import CalendarCheck2 from '@lucide/svelte/icons/calendar-check-2';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import Mail from '@lucide/svelte/icons/mail';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import Pencil from '@lucide/svelte/icons/pencil';
    import TriangleAlert from '@lucide/svelte/icons/triangle-alert';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDate, whatsappUrl } from '@/lib/format';
    import { getInitials } from '@/lib/initials';

    type Resident = {
        id: number;
        full_name: string;
        whatsapp_number: string;
        contact_info: string | null;
        notes: string | null;
        archived_at: string | null;
    };
    type Tenancy = {
        id: number;
        status: string;
        room_code: string;
        planned_start_date: string;
        planned_end_exclusive: string;
    };
    type Booking = {
        id: number;
        status: string;
        planned_start_date: string;
        planned_end_exclusive: string;
    };

    let {
        resident,
        tenancies,
        bookings,
    }: {
        resident: Resident;
        tenancies: Tenancy[];
        bookings: Booking[];
    } = $props();
</script>

<AppHead title={resident.full_name} />

<main class="page-container max-w-5xl">
    <div>
        <Link
            href="/owner/residents"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke daftar penyewa
        </Link>
    </div>

    <PageHeader
        eyebrow="Kontak penyewa"
        title={resident.full_name}
        description={resident.archived_at ? 'Kontak diarsipkan' : 'Kontak aktif'}
    >
        <span
            class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[0.6875rem] font-semibold {resident.archived_at
                ? 'bg-muted/60 text-muted-foreground'
                : 'border-emerald-600/20 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'}"
        >
            <span
                class="size-1.5 rounded-full {resident.archived_at
                    ? 'bg-muted-foreground/50'
                    : 'bg-emerald-500'}"
            ></span>
            {resident.archived_at ? 'Diarsipkan' : 'Aktif'}
        </span>
        {#if !resident.archived_at}
            <LinkButton
                href={`/owner/residents/${resident.id}/edit`}
                variant="outline"
            >
                <Pencil class="size-4" />
                Ubah kontak
            </LinkButton>
        {/if}
    </PageHeader>

    <section class="grid gap-5 md:grid-cols-[18rem_minmax(0,1fr)]">
        <Panel>
            <div class="flex flex-col items-center text-center">
                <span
                    class="flex size-16 items-center justify-center rounded-2xl bg-primary/10 text-xl font-extrabold text-primary"
                    >{getInitials(resident.full_name)}</span
                >
                <h2 class="mt-3 font-bold">{resident.full_name}</h2>
                <a
                    href={whatsappUrl(resident.whatsapp_number)}
                    target="_blank"
                    rel="noreferrer"
                    class="mt-1 inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                >
                    <MessageCircle class="size-4" />
                    {resident.whatsapp_number}
                </a>
            </div>
            <dl class="mt-5 space-y-3 border-t border-border/60 pt-4 text-sm">
                <div>
                    <dt
                        class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                        >Kontak tambahan</dt
                    >
                    <dd class="mt-0.5 flex items-center gap-1.5 text-muted-foreground">
                        <Mail class="size-3.5 shrink-0" />
                        {resident.contact_info ?? 'Belum diisi'}
                    </dd>
                </div>
                <div>
                    <dt
                        class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                        >Catatan</dt
                    >
                    <dd
                        class="mt-0.5 leading-6 whitespace-pre-wrap text-muted-foreground"
                        >{resident.notes ?? 'Belum ada catatan.'}</dd
                    >
                </div>
            </dl>
        </Panel>

        <div class="space-y-5">
            <Panel title="Booking" description="Riwayat booking penyewa." flush>
                {#if bookings.length === 0}
                    <EmptyState
                        icon={CalendarCheck2}
                        title="Belum ada booking"
                        description="Booking baru untuk penyewa ini akan tampil di sini."
                    />
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each bookings as booking (booking.id)}
                            <li>
                                <Link
                                    href={`/owner/bookings/${booking.id}`}
                                    class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div>
                                        <p class="text-sm font-semibold">
                                            Booking #{booking.id}
                                        </p>
                                        <p class="text-xs text-muted-foreground">
                                            {formatDate(
                                                booking.planned_start_date,
                                            )} – {formatDate(
                                                booking.planned_end_exclusive,
                                            )}
                                        </p>
                                    </div>
                                    <StatusBadge status={booking.status} />
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>

            <Panel
                title="Riwayat masa sewa"
                description="Check-out menutup masa sewa tanpa menghapus histori."
                flush
            >
                {#if tenancies.length === 0}
                    <EmptyState
                        icon={CalendarClock}
                        title="Belum ada masa sewa"
                        description="Masa sewa aktif maupun selesai akan tampil di sini."
                    />
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each tenancies as tenancy (tenancy.id)}
                            <li>
                                <Link
                                    href={`/owner/tenancies/${tenancy.id}`}
                                    class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div>
                                        <p class="text-sm font-semibold">
                                            Kamar {tenancy.room_code}
                                        </p>
                                        <p class="text-xs text-muted-foreground">
                                            {formatDate(
                                                tenancy.planned_start_date,
                                            )} – {formatDate(
                                                tenancy.planned_end_exclusive,
                                            )}
                                        </p>
                                    </div>
                                    <StatusBadge status={tenancy.status} />
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>
        </div>
    </section>

    {#if !resident.archived_at}
        <Panel
            class="border-amber-600/25"
            title="Arsipkan penyewa"
            description="Data riwayat tetap tersimpan. Arsip hanya dapat dilakukan bila tidak ada alur aktif yang memerlukan kontak ini."
        >
            <div
                class="mb-4 flex items-start gap-2.5 rounded-xl border border-amber-600/20 bg-amber-500/8 p-3 text-xs leading-5 text-amber-800 dark:text-amber-300"
            >
                <TriangleAlert class="mt-0.5 size-4 shrink-0" />
                <p>
                    Penyewa yang diarsipkan tidak muncul pada pilihan booking
                    atau check-in baru.
                </p>
            </div>
            <Form
                action={`/owner/residents/${resident.id}/archive`}
                method="post"
                class="space-y-3"
            >
                {#snippet children({ errors, processing })}
                    <label class="flex items-start gap-2.5 text-sm">
                        <input
                            type="checkbox"
                            name="confirmation"
                            value="1"
                            required
                            class="mt-0.5 size-4 rounded border-input"
                        />
                        <span
                            >Saya memahami kontak ini akan diarsipkan.</span
                        >
                    </label>
                    {#if errors.confirmation || errors.archive}
                        <p class="text-xs font-medium text-destructive">
                            {errors.confirmation ?? errors.archive}
                        </p>
                    {/if}
                    <div class="flex justify-end">
                        <Button
                            type="submit"
                            variant="destructive"
                            disabled={processing}
                        >
                            {processing ? 'Mengarsipkan…' : 'Arsipkan penyewa'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {/if}
</main>

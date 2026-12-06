<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Booking', href: '/owner/bookings' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import CalendarCheck2 from '@lucide/svelte/icons/calendar-check-2';
    import CalendarPlus from '@lucide/svelte/icons/calendar-plus';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah } from '@/lib/format';

    type Booking = {
        id: number;
        status: string;
        planned_start_date: string;
        planned_end_exclusive: string;
        agreed_monthly_rent_rupiah: number;
        check_in_deadline_at: string | null;
        room: { id: number; code: string };
        property: { id: number; name: string };
        resident: { id: number; full_name: string; whatsapp_number: string };
    };

    let {
        bookings,
        properties,
        filters,
    }: {
        bookings: {
            data: Booking[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        properties: { id: number; name: string }[];
        filters: {
            status: string;
            property_id: string;
            room_id: string;
            from: string;
            to: string;
        };
    } = $props();

    const hasFilters = $derived(
        Boolean(
            filters.status ||
                filters.property_id ||
                filters.room_id ||
                filters.from ||
                filters.to,
        ),
    );
</script>

<AppHead title="Booking" />

<main class="page-container">
    <PageHeader
        eyebrow="Operasional"
        title="Booking"
        description="Catat kesepakatan setelah dikonfirmasi bersama calon penyewa. Booking pending belum menahan kamar."
    >
        <LinkButton href="/owner/bookings/create">
            <CalendarPlus class="size-4" />
            Tambah booking
        </LinkButton>
    </PageHeader>

    <Form
        action="/owner/bookings"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6 lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" value={filters.status}>
                    <option value="">Semua status</option>
                    <option value="pending">Menunggu</option>
                    <option value="confirmed">Dikonfirmasi</option>
                    <option value="checked_in">Sudah check-in</option>
                    <option value="cancelled">Dibatalkan</option>
                    <option value="no_show">Tidak hadir</option>
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="property_id" class="field-label">Properti</label>
                <select
                    id="property_id"
                    name="property_id"
                    value={filters.property_id}
                >
                    <option value="">Semua properti</option>
                    {#each properties as property (property.id)}
                        <option value={property.id}>{property.name}</option>
                    {/each}
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="room_id" class="field-label">ID kamar</label>
                <Input
                    id="room_id"
                    name="room_id"
                    type="number"
                    min="1"
                    value={filters.room_id}
                    placeholder="Semua"
                />
            </div>
            <div class="space-y-1.5">
                <label for="from" class="field-label">Masuk mulai</label>
                <Input id="from" name="from" type="date" value={filters.from} />
            </div>
            <div class="space-y-1.5">
                <label for="to" class="field-label">Masuk sampai</label>
                <Input id="to" name="to" type="date" value={filters.to} />
            </div>
            <div class="flex gap-2">
                <Button type="submit" disabled={processing}>Terapkan</Button>
                {#if hasFilters}
                    <Link
                        href="/owner/bookings"
                        class="inline-flex h-10 items-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                        >Reset</Link
                    >
                {/if}
            </div>
        {/snippet}
    </Form>

    <Panel flush>
        <div
            class="flex flex-wrap items-center justify-between gap-2 border-b border-border/60 px-5 py-4"
        >
            <div>
                <h2 class="text-[0.9375rem] font-bold">Daftar booking</h2>
                <p class="text-xs text-muted-foreground">
                    {bookings.total} booking tercatat
                </p>
            </div>
            {#if hasFilters}
                <span
                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary"
                    >Filter aktif</span
                >
            {/if}
        </div>

        {#if bookings.data.length === 0}
            <EmptyState
                icon={CalendarCheck2}
                title={hasFilters
                    ? 'Tidak ada booking yang cocok'
                    : 'Belum ada booking'}
                description={hasFilters
                    ? 'Coba ubah filter status, properti, atau rentang tanggal.'
                    : 'Booking pending tidak menahan ketersediaan kamar sampai dikonfirmasi.'}
            >
                {#if hasFilters}
                    <LinkButton href="/owner/bookings" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {:else}
                    <LinkButton href="/owner/bookings/create"
                        >Tambah booking</LinkButton
                    >
                {/if}
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[58rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Penyewa</th>
                            <th class="px-5 py-3 font-semibold">
                                Properti / kamar
                            </th>
                            <th class="px-5 py-3 font-semibold">Periode</th>
                            <th class="px-5 py-3 font-semibold">Tarif</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each bookings.data as booking (booking.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <Link
                                        href={`/owner/residents/${booking.resident.id}`}
                                        class="block truncate font-semibold hover:text-primary"
                                        >{booking.resident.full_name}</Link
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {booking.resident.whatsapp_number}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium"
                                        >{booking.property.name}</p
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        Kamar {booking.room.code}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    <p class="font-medium">
                                        {formatDate(
                                            booking.planned_start_date,
                                        )}
                                    </p>
                                    <p class="mt-0.5 text-muted-foreground">
                                        kembali
                                        {formatDate(
                                            booking.planned_end_exclusive,
                                        )}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold tabular-nums">
                                        {formatRupiah(
                                            booking.agreed_monthly_rent_rupiah,
                                        )}
                                    </p>
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                        >/ bulan</p
                                    >
                                </td>
                                <td class="px-5 py-3.5">
                                    <StatusBadge status={booking.status} />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/owner/bookings/${booking.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Detail</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={bookings} noun="booking" />
        {/if}
    </Panel>
</main>

<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Ketersediaan', href: '/owner/availability' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import CalendarRange from '@lucide/svelte/icons/calendar-range';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Wrench from '@lucide/svelte/icons/wrench';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import {
        formatDate,
        formatDateRange,
        formatRupiah,
        statusLabel,
    } from '@/lib/format';

    type Property = { id: number; name: string };
    type Conflict = {
        type: string;
        id: number;
        status: string;
        start_date: string;
        end_exclusive: string;
        description: string;
    };
    type Room = {
        id: number;
        code: string;
        operational_status: string;
        price: { monthly_rent_rupiah: number; source: string } | null;
        conflicts: Conflict[];
    };

    let {
        properties,
        filters,
        rooms,
    }: {
        properties: Property[];
        filters: {
            property_id: string;
            room_id: string;
            start_date: string;
            end_exclusive: string;
        };
        rooms: Room[];
    } = $props();

    const conflictLabel: Record<string, string> = {
        booking: 'Booking',
        tenancy: 'Masa sewa',
        maintenance: 'Maintenance',
        operational_status: 'Status operasional',
    };

    const selectedProperty = $derived(
        properties.find(
            (property) => String(property.id) === String(filters.property_id),
        ),
    );
    const availableCount = $derived(
        rooms.filter(
            (room) =>
                room.operational_status === 'rentable' &&
                room.conflicts.length === 0,
        ).length,
    );
    const blockedCount = $derived(rooms.length - availableCount);
</script>

<AppHead title="Ketersediaan Kamar" />

<main class="page-container">
    <PageHeader
        eyebrow="Jadwal kamar"
        title="Ketersediaan"
        description="Ketersediaan dihitung dari status kamar, booking terkonfirmasi, masa sewa, dan maintenance aktif. Hasil bersifat informatif; backend tetap memeriksa konflik saat menyimpan."
    />

    <Form
        action="/owner/availability"
        method="get"
        class="surface grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4 lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="property_id" class="field-label"
                    >Properti <span class="text-destructive">*</span></label
                >
                <select
                    id="property_id"
                    name="property_id"
                    value={filters.property_id}
                    required
                >
                    <option value="">Pilih properti</option>
                    {#each properties as property (property.id)}
                        <option value={property.id}>{property.name}</option>
                    {/each}
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="room_id" class="field-label">Kamar</label>
                <select id="room_id" name="room_id" value={filters.room_id}>
                    <option value="">Semua kamar</option>
                    {#each rooms as room (room.id)}
                        <option value={room.id}>Kamar {room.code}</option>
                    {/each}
                </select>
                <p class="field-hint">Pilih properti dahulu.</p>
            </div>
            <div class="space-y-1.5">
                <label for="start_date" class="field-label">Tanggal mulai</label>
                <Input
                    id="start_date"
                    name="start_date"
                    type="date"
                    value={filters.start_date}
                    required
                />
            </div>
            <div class="space-y-1.5">
                <label for="end_exclusive" class="field-label"
                    >Kamar tersedia kembali</label
                >
                <Input
                    id="end_exclusive"
                    name="end_exclusive"
                    type="date"
                    value={filters.end_exclusive}
                    required
                />
                <p class="field-hint">Batas akhir tidak termasuk.</p>
            </div>
            <div class="sm:col-span-2 lg:col-span-4">
                <Button type="submit" disabled={processing}>
                    {processing ? 'Memeriksa…' : 'Periksa ketersediaan'}
                </Button>
            </div>
        {/snippet}
    </Form>

    {#if !filters.property_id}
        <Panel>
            <EmptyState
                icon={CalendarRange}
                title="Pilih properti dan rentang tanggal"
                description="Setelah properti dipilih, setiap kamar akan ditampilkan beserta konflik jadwal yang ditemukan backend."
            />
        </Panel>
    {:else}
        <section class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight">
                    {selectedProperty?.name ?? 'Hasil ketersediaan'}
                </h2>
                <p class="text-sm text-muted-foreground">
                    {formatDateRange(
                        filters.start_date,
                        filters.end_exclusive,
                    )} · {rooms.length} kamar diperiksa
                </p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                <span
                    class="rounded-full border border-emerald-600/20 bg-emerald-500/10 px-2.5 py-1 text-emerald-700 dark:text-emerald-300"
                    >{availableCount} tersedia</span
                >
                <span
                    class="rounded-full border bg-muted/60 px-2.5 py-1 text-muted-foreground"
                    >{blockedCount} terblokir</span
                >
            </div>
        </section>

        {#if rooms.length === 0}
            <Panel>
                <EmptyState
                    icon={DoorOpen}
                    title="Tidak ada kamar pada filter ini"
                    description="Ubah pilihan kamar atau rentang tanggal untuk melihat hasil lain."
                />
            </Panel>
        {:else}
            <section
                aria-label="Hasil ketersediaan"
                class="grid gap-4 lg:grid-cols-2"
            >
                {#each rooms as room (room.id)}
                    {@const isAvailable =
                        room.operational_status === 'rentable' &&
                        room.conflicts.length === 0}
                    <article
                        class="surface flex flex-col p-5 {isAvailable
                            ? 'border-emerald-600/20'
                            : ''}"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-extrabold">
                                        Kamar {room.code}
                                    </h3>
                                    <StatusBadge
                                        status={room.operational_status}
                                        label={statusLabel(
                                            room.operational_status,
                                        )}
                                    />
                                </div>
                                {#if room.price}
                                    <p class="mt-1 text-sm">
                                        <span class="font-bold"
                                            >{formatRupiah(
                                                room.price
                                                    .monthly_rent_rupiah,
                                            )}</span
                                        >
                                        <span class="text-muted-foreground"
                                            >/ bulan · tarif {room.price
                                                .source === 'room'
                                                ? 'khusus kamar'
                                                : 'tipe kamar'}</span
                                        >
                                    </p>
                                {:else}
                                    <p class="mt-1 text-sm text-muted-foreground">
                                        Tarif belum ditetapkan
                                    </p>
                                {/if}
                            </div>
                            <span
                                class="rounded-full border px-3 py-1 text-xs font-bold {isAvailable
                                    ? 'border-emerald-600/25 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'
                                    : 'border-amber-600/25 bg-amber-500/10 text-amber-700 dark:text-amber-300'}"
                            >
                                {isAvailable ? 'Tersedia' : 'Terblokir'}
                            </span>
                        </div>

                        {#if room.conflicts.length > 0}
                            <ul
                                class="mt-4 space-y-2 border-t border-border/60 pt-4"
                            >
                                {#each room.conflicts as conflict (conflict.type + conflict.id)}
                                    <li
                                        class="flex items-start justify-between gap-3 rounded-lg bg-muted/40 px-3 py-2 text-xs"
                                    >
                                        <div class="min-w-0">
                                            <p class="font-semibold">
                                                {conflictLabel[conflict.type] ??
                                                    'Jadwal'}
                                                <span
                                                    class="ml-1 font-normal text-muted-foreground"
                                                    >· {statusLabel(
                                                        conflict.status,
                                                    )}</span
                                                >
                                            </p>
                                            <p
                                                class="mt-0.5 text-muted-foreground"
                                            >
                                                {conflict.description}
                                            </p>
                                        </div>
                                        <span
                                            class="shrink-0 text-right whitespace-nowrap text-muted-foreground"
                                            >{formatDate(
                                                conflict.start_date,
                                            )}<br />s.d.
                                            {formatDate(
                                                conflict.end_exclusive,
                                            )}</span
                                        >
                                    </li>
                                {/each}
                            </ul>
                        {:else}
                            <div
                                class="mt-4 border-t border-border/60 pt-4 text-xs text-muted-foreground"
                            >
                                Tidak ada booking, masa sewa, atau maintenance
                                yang bertabrakan pada rentang ini.
                            </div>
                        {/if}

                        <div
                            class="mt-auto flex flex-wrap gap-2 pt-4 text-xs font-semibold"
                        >
                            <LinkButton
                                href={`/owner/bookings/create?room_id=${room.id}&planned_start_date=${filters.start_date}&planned_end_exclusive=${filters.end_exclusive}`}
                                size="sm"
                                variant={isAvailable ? 'default' : 'outline'}
                            >
                                Catat booking
                            </LinkButton>
                            <LinkButton
                                href={`/owner/direct-check-ins/create?room_id=${room.id}&planned_start_date=${filters.start_date}&planned_end_exclusive=${filters.end_exclusive}`}
                                size="sm"
                                variant="outline"
                            >
                                Check-in langsung
                            </LinkButton>
                            <LinkButton
                                href={`/owner/rooms/${room.id}`}
                                size="sm"
                                variant="ghost"
                            >
                                Detail kamar
                            </LinkButton>
                        </div>
                    </article>
                {/each}
            </section>
        {/if}
    {/if}
</main>

<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Booking', href: '/owner/bookings' },
            { title: 'Tambah booking', href: '/owner/bookings/create' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import CalendarDays from '@lucide/svelte/icons/calendar-days';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Info from '@lucide/svelte/icons/info';
    import UserRound from '@lucide/svelte/icons/user-round';
    import AppHead from '@/components/AppHead.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah } from '@/lib/format';

    type RoomPrice = { monthly_rent_rupiah: number };
    type Property = {
        id: number;
        name: string;
        rooms: {
            id: number;
            code: string;
            operational_status: string;
            price: RoomPrice | null;
        }[];
    };
    type Resident = { id: number; full_name: string; whatsapp_number: string };

    let {
        properties,
        residents,
        initial,
    }: {
        properties: Property[];
        residents: Resident[];
        initial: {
            room_id: number | null;
            planned_start_date: string;
            planned_end_exclusive: string;
            agreed_monthly_rent_rupiah: number | null;
            required_deposit_rupiah: number;
        };
    } = $props();

    let residentMode = $state<'existing' | 'new'>(
        untrack(() => (residents.length > 0 ? 'existing' : 'new')),
    );
    let roomId = $state(untrack(() => initial.room_id?.toString() ?? ''));
    let startDate = $state(untrack(() => initial.planned_start_date));
    let endDate = $state(
        untrack(() => initial.planned_end_exclusive ?? ''),
    );
    let rent = $state(
        untrack(() => initial.agreed_monthly_rent_rupiah?.toString() ?? ''),
    );
    let deposit = $state(
        untrack(() => initial.required_deposit_rupiah.toString() ?? '0'),
    );

    const roomCount = $derived(
        properties.reduce((count, property) => count + property.rooms.length, 0),
    );
    const selectedRoom = $derived(
        properties
            .flatMap((property) =>
                property.rooms.map((room) => ({
                    ...room,
                    propertyName: property.name,
                })),
            )
            .find((room) => String(room.id) === String(roomId)),
    );
    function applyCatalogPrice(event: Event): void {
        const room = properties
            .flatMap((property) => property.rooms)
            .find(
                (item) =>
                    String(item.id) ===
                    (event.target as HTMLSelectElement).value,
            );

        if (room?.price && !rent) {
            rent = String(room.price.monthly_rent_rupiah);
        }
    }

    const durationDays = $derived.by(() => {
        if (!startDate || !endDate) {
            return 0;
        }

        const start = new Date(`${startDate}T00:00:00+07:00`).getTime();
        const end = new Date(`${endDate}T00:00:00+07:00`).getTime();

        return Math.max(0, Math.round((end - start) / 86_400_000));
    });
</script>

<AppHead title="Tambah Booking" />

<main class="page-container max-w-6xl">
    <PageHeader
        eyebrow="Booking"
        title="Tambah booking"
        description="Booking disimpan sebagai pending terlebih dahulu. Konfirmasi akan memeriksa ulang ketersediaan kamar di backend."
    >
        <LinkButton href="/owner/bookings" variant="outline">
            Kembali
        </LinkButton>
    </PageHeader>

    <Form action="/owner/bookings" method="post" class="space-y-5">
        {#snippet children({ errors, processing })}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]">
                <div class="space-y-5">
                    <Panel title="Kamar dan periode">
                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label for="room_id" class="field-label"
                                    >Kamar
                                    <span class="text-destructive">*</span></label
                                >
                                <select
                                    id="room_id"
                                    name="room_id"
                                    bind:value={roomId}
                                    onchange={applyCatalogPrice}
                                    required
                                >
                                    <option value="">Pilih kamar</option>
                                    {#each properties as property (property.id)}
                                        <optgroup label={property.name}>
                                            {#each property.rooms as room (room.id)}
                                                <option
                                                    value={room.id}
                                                    disabled={room.operational_status !==
                                                        'rentable'}
                                                >
                                                    {room.code}
                                                    {room.operational_status !==
                                                    'rentable'
                                                        ? ' · tidak beroperasi'
                                                        : ''}
                                                </option>
                                            {/each}
                                        </optgroup>
                                    {/each}
                                </select>
                                {#if roomCount === 0}
                                    <p class="field-hint">
                                        Tambahkan kamar yang dapat disewakan
                                        terlebih dahulu.
                                    </p>
                                {/if}
                                {#if errors.room_id}
                                    <p
                                        class="text-xs font-medium text-destructive"
                                        >{errors.room_id}</p
                                    >
                                {/if}
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="space-y-1.5">
                                    <label
                                        for="planned_start_date"
                                        class="field-label"
                                        >Tanggal rencana masuk
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <Input
                                        id="planned_start_date"
                                        name="planned_start_date"
                                        type="date"
                                        bind:value={startDate}
                                        required
                                    />
                                    {#if errors.planned_start_date}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.planned_start_date}</p
                                        >
                                    {/if}
                                </div>
                                <div class="space-y-1.5">
                                    <label
                                        for="planned_end_exclusive"
                                        class="field-label"
                                        >Kamar tersedia kembali
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <Input
                                        id="planned_end_exclusive"
                                        name="planned_end_exclusive"
                                        type="date"
                                        bind:value={endDate}
                                        required
                                    />
                                    <p class="field-hint">
                                        Tanggal ini tidak termasuk masa huni.
                                    </p>
                                    {#if errors.planned_end_exclusive}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.planned_end_exclusive}</p
                                        >
                                    {/if}
                                </div>
                            </div>
                        </div>
                    </Panel>

                    <Panel title="Data penyewa">
                        <div class="space-y-4">
                            <p class="text-sm text-muted-foreground">
                                Penyewa tidak memerlukan akun aplikasi. Pilih
                                kontak yang sudah ada atau tambahkan kontak baru.
                            </p>

                            {#if residents.length > 0}
                                <fieldset
                                    class="inline-flex rounded-xl border bg-muted/40 p-1"
                                >
                                    <legend class="sr-only"
                                        >Sumber data penyewa</legend
                                    >
                                    <label
                                        class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {residentMode ===
                                        'existing'
                                            ? 'bg-card text-foreground shadow-sm'
                                            : 'text-muted-foreground'}"
                                    >
                                        <input
                                            type="radio"
                                            name="resident_mode"
                                            value="existing"
                                            bind:group={residentMode}
                                            class="sr-only"
                                        />
                                        Penyewa terdaftar
                                    </label>
                                    <label
                                        class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {residentMode ===
                                        'new'
                                            ? 'bg-card text-foreground shadow-sm'
                                            : 'text-muted-foreground'}"
                                    >
                                        <input
                                            type="radio"
                                            name="resident_mode"
                                            value="new"
                                            bind:group={residentMode}
                                            class="sr-only"
                                        />
                                        Kontak baru
                                    </label>
                                </fieldset>
                            {/if}

                            {#if residentMode === 'existing' && residents.length > 0}
                                <div class="space-y-1.5">
                                    <label for="resident_id" class="field-label"
                                        >Penyewa
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <select
                                        id="resident_id"
                                        name="resident_id"
                                        required
                                    >
                                        <option value="">Pilih penyewa</option>
                                        {#each residents as resident (resident.id)}
                                            <option value={resident.id}
                                                >{resident.full_name} ·
                                                {resident.whatsapp_number}</option
                                            >
                                        {/each}
                                    </select>
                                    {#if errors.resident_id}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.resident_id}</p
                                        >
                                    {/if}
                                </div>
                            {:else}
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="space-y-1.5">
                                        <label
                                            for="resident_full_name"
                                            class="field-label"
                                            >Nama penyewa
                                            <span class="text-destructive"
                                                >*</span
                                            ></label
                                        >
                                        <Input
                                            id="resident_full_name"
                                            name="resident[full_name]"
                                            required
                                            maxlength={160}
                                            autocomplete="name"
                                        />
                                        {#if errors['resident.full_name']}
                                            <p
                                                class="text-xs font-medium text-destructive"
                                                >{errors[
                                                    'resident.full_name'
                                                ]}</p
                                            >
                                        {/if}
                                    </div>
                                    <div class="space-y-1.5">
                                        <label
                                            for="resident_whatsapp_number"
                                            class="field-label"
                                            >Nomor WhatsApp
                                            <span class="text-destructive"
                                                >*</span
                                            ></label
                                        >
                                        <Input
                                            id="resident_whatsapp_number"
                                            name="resident[whatsapp_number]"
                                            type="tel"
                                            required
                                            maxlength={40}
                                            autocomplete="tel"
                                            placeholder="+62 812 3456 7890"
                                        />
                                        {#if errors['resident.whatsapp_number']}
                                            <p
                                                class="text-xs font-medium text-destructive"
                                                >{errors[
                                                    'resident.whatsapp_number'
                                                ]}</p
                                            >
                                        {/if}
                                    </div>
                                    <div class="space-y-1.5 sm:col-span-2">
                                        <label
                                            for="resident_contact_info"
                                            class="field-label"
                                            >Kontak tambahan</label
                                        >
                                        <Input
                                            id="resident_contact_info"
                                            name="resident[contact_info]"
                                            maxlength={255}
                                            placeholder="Email atau kontak darurat (opsional)"
                                        />
                                    </div>
                                </div>
                            {/if}
                        </div>
                    </Panel>

                    <Panel title="Kesepakatan">
                        <div class="space-y-4">
                            <p class="text-sm text-muted-foreground">
                                Tarif katalog terisi sebagai nilai awal dan dapat
                                disesuaikan dengan kesepakatan.
                            </p>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="space-y-1.5">
                                    <label
                                        for="agreed_monthly_rent_rupiah"
                                        class="field-label"
                                        >Harga sewa per bulan (Rp)
                                        <span class="text-destructive"
                                            >*</span
                                        ></label
                                    >
                                    <Input
                                        id="agreed_monthly_rent_rupiah"
                                        name="agreed_monthly_rent_rupiah"
                                        type="number"
                                        min="1"
                                        step="1"
                                        bind:value={rent}
                                        required
                                    />
                                    {#if errors.agreed_monthly_rent_rupiah}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors[
                                                'agreed_monthly_rent_rupiah'
                                            ]}</p
                                        >
                                    {/if}
                                </div>
                                <div class="space-y-1.5">
                                    <label
                                        for="required_deposit_rupiah"
                                        class="field-label"
                                        >Deposit jaminan (Rp)</label
                                    >
                                    <Input
                                        id="required_deposit_rupiah"
                                        name="required_deposit_rupiah"
                                        type="number"
                                        min="0"
                                        step="1"
                                        bind:value={deposit}
                                    />
                                    <p class="field-hint">
                                        Uang muka booking dan deposit memakai
                                        kewajiban yang sama.
                                    </p>
                                    {#if errors.required_deposit_rupiah}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors[
                                                'required_deposit_rupiah'
                                            ]}</p
                                        >
                                    {/if}
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label for="notes" class="field-label"
                                    >Catatan</label
                                >
                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows={3}
                                    maxlength="4000"
                                    placeholder="Kesepakatan tambahan, jadwal pembayaran, atau permintaan khusus"
                                ></textarea>
                                {#if errors.notes}
                                    <p
                                        class="text-xs font-medium text-destructive"
                                        >{errors.notes}</p
                                    >
                                {/if}
                            </div>
                        </div>
                    </Panel>
                </div>

                <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                    <Panel title="Ringkasan booking">
                        <dl class="space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-muted-foreground">Kamar</dt>
                                <dd class="text-right font-semibold">
                                    {selectedRoom
                                        ? `${selectedRoom.propertyName} · ${selectedRoom.code}`
                                        : 'Belum dipilih'}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-muted-foreground">Masuk</dt>
                                <dd class="text-right font-medium">
                                    {startDate
                                        ? formatDate(startDate)
                                        : 'Belum diisi'}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-muted-foreground"
                                    >Kamar kembali</dt
                                >
                                <dd class="text-right font-medium">
                                    {endDate
                                        ? formatDate(endDate)
                                        : 'Belum diisi'}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-muted-foreground">Durasi</dt>
                                <dd class="text-right font-medium">
                                    {durationDays > 0
                                        ? `${durationDays} hari`
                                        : '—'}
                                </dd>
                            </div>
                            <div
                                class="flex items-start justify-between gap-3 border-t border-border/60 pt-3"
                            >
                                <dt class="text-muted-foreground">Sewa</dt>
                                <dd class="text-right font-bold">
                                    {rent
                                        ? formatRupiah(Number(rent))
                                        : 'Belum diisi'}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-muted-foreground">Deposit</dt>
                                <dd class="text-right font-semibold">
                                    {formatRupiah(Number(deposit || 0))}
                                </dd>
                            </div>
                        </dl>
                    </Panel>

                    <div
                        class="flex items-start gap-2.5 rounded-xl border border-sky-600/20 bg-sky-500/8 p-3.5 text-xs leading-5 text-sky-800 dark:text-sky-300"
                    >
                        <Info class="mt-0.5 size-4 shrink-0" />
                        <p>
                            Setelah disimpan, booking berstatus menunggu dan
                            belum menahan kamar. Konfirmasi diperlukan sebelum
                            check-in.
                        </p>
                    </div>
                </aside>
            </div>

            <div
                class="flex flex-wrap items-center justify-end gap-3 border-t border-border/60 pt-4"
            >
                <Link
                    href="/owner/bookings"
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button
                    type="submit"
                    disabled={processing || roomCount === 0}
                >
                    {processing ? 'Menyimpan…' : 'Simpan sebagai pending'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>

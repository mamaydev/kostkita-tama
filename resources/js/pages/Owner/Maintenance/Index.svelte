<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Maintenance', href: '/owner/maintenance' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Wrench from '@lucide/svelte/icons/wrench';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate } from '@/lib/format';

    type Room = { id: number; code: string };
    type Property = { id: number; name: string; rooms: Room[] };
    type Job = {
        id: number;
        status: string;
        category: string;
        description: string;
        blocks_room: boolean;
        scheduled_start_date: string | null;
        scheduled_end_exclusive: string | null;
        room: Room | null;
        property: { id: number; name: string };
        vendor_name: string | null;
    };

    let {
        jobs,
        properties,
        filters,
    }: {
        jobs: {
            data: Job[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        properties: Property[];
        filters: { property_id: string; status: string };
    } = $props();

    let blockRoom = $state(false);
    const hasFilters = $derived(
        Boolean(filters.property_id || filters.status),
    );
    const categoryLabels: Record<string, string> = {
        ac: 'AC',
        bathroom: 'Kamar mandi',
        electrical: 'Listrik',
        water: 'Air',
        door: 'Pintu',
        painting: 'Pengecatan',
        common_facility: 'Fasilitas umum',
        other: 'Lainnya',
    };
</script>

<AppHead title="Maintenance" />

<main class="page-container">
    <PageHeader
        eyebrow="Perawatan"
        title="Maintenance"
        description="Catat pekerjaan servis dan atur jadwalnya. Jadwal yang memblokir kamar tidak boleh bertabrakan dengan booking atau masa sewa."
    />

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_22rem] xl:items-start">
        <div class="space-y-5">
            <Form
                action="/owner/maintenance"
                method="get"
                class="surface grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] sm:items-end"
            >
                {#snippet children({ processing })}
                    <div class="space-y-1.5">
                        <label for="filter_property_id" class="field-label"
                            >Properti</label
                        >
                        <select
                            id="filter_property_id"
                            name="property_id"
                            value={filters.property_id}
                        >
                            <option value="">Semua properti</option>
                            {#each properties as property (property.id)}
                                <option value={property.id}
                                    >{property.name}</option
                                >
                            {/each}
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label for="filter_status" class="field-label"
                            >Status</label
                        >
                        <select
                            id="filter_status"
                            name="status"
                            value={filters.status}
                        >
                            <option value="">Semua status</option>
                            <option value="reported">Dilaporkan</option>
                            <option value="scheduled">Dijadwalkan</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <Button type="submit" disabled={processing}
                            >Terapkan</Button
                        >
                        {#if hasFilters}
                            <Link
                                href="/owner/maintenance"
                                class="inline-flex h-10 items-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                                >Reset</Link
                            >
                        {/if}
                    </div>
                {/snippet}
            </Form>

            <Panel
                title="Riwayat maintenance"
                description={`${jobs.total} pekerjaan`}
                flush
            >
                {#if jobs.data.length === 0}
                    <EmptyState
                        icon={Wrench}
                        title={hasFilters
                            ? 'Tidak ada pekerjaan yang cocok'
                            : 'Belum ada pekerjaan'}
                        description={hasFilters
                            ? 'Coba ubah filter properti atau status.'
                            : 'Kerusakan dan servis yang dilaporkan akan tersimpan di sini.'}
                    >
                        {#if hasFilters}
                            <Link
                                href="/owner/maintenance"
                                class="inline-flex h-9 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                                >Hapus filter</Link
                            >
                        {/if}
                    </EmptyState>
                {:else}
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[52rem] text-left text-sm">
                            <thead
                                class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                            >
                                <tr>
                                    <th class="px-5 py-3 font-semibold"
                                        >Pekerjaan</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Properti / kamar</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Jadwal</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Status</th
                                    >
                                    <th class="px-5 py-3 text-right font-semibold"
                                        >Aksi</th
                                    >
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/60">
                                {#each jobs.data as job (job.id)}
                                    <tr
                                        class="transition-colors hover:bg-muted/30"
                                    >
                                        <td class="px-5 py-3.5">
                                            <p class="font-semibold">
                                                {categoryLabels[job.category] ??
                                                    job.category}
                                            </p>
                                            <p
                                                class="mt-0.5 max-w-sm truncate text-xs text-muted-foreground"
                                            >
                                                {job.description}
                                            </p>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <p class="font-medium">
                                                {job.property.name}
                                            </p>
                                            <p
                                                class="text-xs text-muted-foreground"
                                            >
                                                {job.room
                                                    ? `Kamar ${job.room.code}`
                                                    : 'Fasilitas umum'}{job.blocks_room
                                                    ? ' · memblokir kamar'
                                                    : ''}
                                            </p>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            {#if job.scheduled_start_date && job.scheduled_end_exclusive}
                                                <p class="font-medium">
                                                    {formatDate(
                                                        job.scheduled_start_date,
                                                    )}
                                                </p>
                                                <p
                                                    class="text-xs text-muted-foreground"
                                                >
                                                    sampai
                                                    {formatDate(
                                                        job.scheduled_end_exclusive,
                                                    )}
                                                </p>
                                            {:else}
                                                <span
                                                    class="text-xs text-muted-foreground"
                                                    >Belum dijadwalkan</span
                                                >
                                            {/if}
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <StatusBadge status={job.status} />
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <Link
                                                href={`/owner/maintenance/${job.id}`}
                                                class="text-xs font-semibold text-primary hover:underline"
                                                >Detail</Link
                                            >
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                    <Pagination paginator={jobs} noun="pekerjaan" />
                {/if}
            </Panel>
        </div>

        <Panel
            title="Laporkan pekerjaan"
            description="Biaya dan pembayaran maintenance dicatat terpisah di menu biaya."
        >
            <Form action="/owner/maintenance" method="post" class="space-y-4">
                {#snippet children({ errors, processing })}
                    <div class="space-y-1.5">
                        <label for="property_id" class="field-label"
                            >Properti
                            <span class="text-destructive">*</span></label
                        >
                        <select id="property_id" name="property_id" required>
                            <option value="">Pilih properti</option>
                            {#each properties as property (property.id)}
                                <option value={property.id}
                                    >{property.name}</option
                                >
                            {/each}
                        </select>
                        {#if errors.property_id}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.property_id}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="room_id" class="field-label"
                            >Kamar terkait</label
                        >
                        <select id="room_id" name="room_id">
                            <option value=""
                                >Fasilitas umum / tanpa kamar</option
                            >
                            {#each properties as property (property.id)}
                                <optgroup label={property.name}>
                                    {#each property.rooms as room (room.id)}
                                        <option value={room.id}
                                            >{room.code}</option
                                        >
                                    {/each}
                                </optgroup>
                            {/each}
                        </select>
                        {#if errors.room_id}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.room_id}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="category" class="field-label"
                            >Kategori
                            <span class="text-destructive">*</span></label
                        >
                        <select id="category" name="category" required>
                            <option value="">Pilih kategori</option>
                            {#each Object.entries(categoryLabels) as [value, label] (value)}
                                <option {value}>{label}</option>
                            {/each}
                        </select>
                        {#if errors.category}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.category}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="vendor_name" class="field-label"
                            >Teknisi / vendor</label
                        >
                        <Input
                            id="vendor_name"
                            name="vendor_name"
                            maxlength={160}
                            placeholder="Opsional"
                        />
                        {#if errors.vendor_name}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.vendor_name}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="description" class="field-label"
                            >Deskripsi pekerjaan
                            <span class="text-destructive">*</span></label
                        >
                        <textarea
                            id="description"
                            name="description"
                            rows={3}
                            required
                            maxlength="4000"
                            placeholder="Jelaskan kerusakan atau pekerjaan yang dibutuhkan"
                        ></textarea>
                        {#if errors.description}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.description}</p
                            >
                        {/if}
                    </div>

                    <label
                        class="flex items-start gap-2.5 rounded-lg border bg-muted/30 p-3 text-sm"
                    >
                        <input
                            type="checkbox"
                            name="blocks_room"
                            value="1"
                            bind:checked={blockRoom}
                            class="mt-0.5 size-4 rounded border-input"
                        />
                        <span>
                            Jadwalkan sebagai pekerjaan yang membuat kamar
                            tidak tersedia
                        </span>
                    </label>

                    {#if blockRoom}
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label
                                    for="scheduled_start_date"
                                    class="field-label">Mulai</label
                                >
                                <Input
                                    id="scheduled_start_date"
                                    name="scheduled_start_date"
                                    type="date"
                                    required
                                />
                                {#if errors.scheduled_start_date}
                                    <p
                                        class="text-xs font-medium text-destructive"
                                        >{errors.scheduled_start_date}</p
                                    >
                                {/if}
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    for="scheduled_end_exclusive"
                                    class="field-label"
                                    >Kamar tersedia kembali</label
                                >
                                <Input
                                    id="scheduled_end_exclusive"
                                    name="scheduled_end_exclusive"
                                    type="date"
                                    required
                                />
                                <p class="field-hint">
                                    Batas akhir tidak termasuk.
                                </p>
                                {#if errors.scheduled_end_exclusive}
                                    <p
                                        class="text-xs font-medium text-destructive"
                                        >{errors.scheduled_end_exclusive}</p
                                    >
                                {/if}
                            </div>
                        </div>
                    {/if}

                    {#if errors.maintenance}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.maintenance}</p
                        >
                    {/if}
                    <div class="flex justify-end border-t border-border/60 pt-4">
                        <Button type="submit" disabled={processing}>
                            {processing
                                ? 'Menyimpan…'
                                : 'Simpan pekerjaan'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    </div>
</main>

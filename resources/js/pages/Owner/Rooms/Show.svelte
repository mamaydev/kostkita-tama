<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Kamar', href: '#' },
            { title: 'Detail kamar', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Sparkles from '@lucide/svelte/icons/sparkles';
    import Tag from '@lucide/svelte/icons/tag';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import PhotoManager from '@/components/PhotoManager.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDate, formatRupiah } from '@/lib/format';

    type Price = {
        monthly_rent_rupiah: number;
        source: 'room' | 'room_type';
        effective_from: string;
        effective_until_exclusive: string | null;
    };
    type Room = {
        id: number;
        property_id: number;
        room_type_id: number | null;
        code: string;
        operational_status: string;
        description: string | null;
        archived_at: string | null;
        updated_at: string;
        room_type: { id: number; name: string; status: string } | null;
        facilities: string[];
        price: Price | null;
        price_effective_on: string;
    };
    type Photo = {
        id: number;
        url: string;
        is_cover: boolean;
        original_filename: string;
        size_bytes: number;
        width: number;
        height: number;
    };

    let {
        property,
        room,
        photos,
        photoLimit,
    }: {
        property: { id: number; name: string };
        room: Room;
        photos: Photo[];
        photoLimit: number;
    } = $props();
</script>

<AppHead title={`Kamar ${room.code}`} />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow={property.name}
        title={`Kamar ${room.code}`}
        description={room.description || 'Belum ada keterangan kamar.'}
    >
        <StatusBadge status={room.operational_status} />
        <LinkButton
            href={`/owner/properties/${property.id}/rooms`}
            variant="outline"
        >
            Daftar kamar
        </LinkButton>
        {#if room.operational_status !== 'archived'}
            <LinkButton href={`/owner/rooms/${room.id}/edit`}>
                Ubah kamar
            </LinkButton>
        {/if}
    </PageHeader>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_21rem] lg:items-start">
        <div class="space-y-5">
            <Panel
                title={`Tarif untuk ${formatDate(room.price_effective_on)}`}
                description="Tarif katalog adalah nilai awal untuk kesepakatan baru."
                href={`/owner/rooms/${room.id}/prices`}
                linkLabel="Riwayat tarif"
            >
                {#if room.price}
                    <div class="flex items-start gap-3">
                        <span
                            class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary ring-1 ring-primary/15"
                        >
                            <Tag class="size-5" />
                        </span>
                        <div>
                            <p class="tabular text-2xl font-extrabold tracking-tight">
                                {formatRupiah(room.price.monthly_rent_rupiah)}
                            </p>
                            <p class="mt-1 text-sm text-muted-foreground">
                                {room.price.source === 'room'
                                    ? 'Override khusus kamar'
                                    : 'Tarif tipe kamar'}
                                · mulai
                                {formatDate(room.price.effective_from)}
                                {room.price.effective_until_exclusive
                                    ? ` · sampai ${formatDate(room.price.effective_until_exclusive)}`
                                    : ''}
                            </p>
                        </div>
                    </div>
                {:else}
                    <div
                        class="rounded-lg border border-dashed border-border p-4 text-sm text-muted-foreground"
                    >
                        Belum ada tarif yang berlaku. Harga kesepakatan dapat
                        dimasukkan manual saat booking atau check-in.
                    </div>
                {/if}
            </Panel>

            <Panel title="Fasilitas">
                {#if room.facilities.length > 0}
                    <ul class="flex flex-wrap gap-2">
                        {#each room.facilities as facility (facility)}
                            <li
                                class="rounded-full border border-border/60 bg-muted/40 px-3 py-1 text-sm font-medium"
                            >
                                {facility}
                            </li>
                        {/each}
                    </ul>
                {:else}
                    <p class="text-sm text-muted-foreground">
                        Belum ada fasilitas tercatat.
                    </p>
                {/if}
            </Panel>

            <PhotoManager
                {photos}
                limit={photoLimit}
                uploadAction={`/owner/rooms/${room.id}/photos`}
                title="Foto kamar"
                description={`Maksimal ${photoLimit} foto. Foto bertanda sampul tampil di halaman detail kost.`}
                disabled={room.operational_status === 'archived'}
            />

            {#if room.operational_status !== 'archived'}
                <Panel
                    title="Arsipkan kamar"
                    description="Histori dipertahankan. Arsip ditolak bila masih ada booking, masa sewa, atau maintenance aktif."
                    class="border-amber-600/25"
                >
                    <Form
                        action={`/owner/rooms/${room.id}/archive`}
                        method="post"
                        class="space-y-4"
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
                                <span>
                                    Saya memahami kamar ini akan diarsipkan.
                                </span>
                            </label>
                            {#if errors.archive}
                                <p
                                    class="text-xs font-medium text-destructive"
                                    >{errors.archive}</p
                                >
                            {/if}
                            <div class="flex justify-end">
                                <Button
                                    type="submit"
                                    variant="destructive"
                                    disabled={processing}
                                >
                                    {processing
                                        ? 'Mengarsipkan…'
                                        : 'Arsipkan kamar'}
                                </Button>
                            </div>
                        {/snippet}
                    </Form>
                </Panel>
            {:else}
                <Panel title="Kamar diarsipkan">
                    <p class="text-sm text-muted-foreground">
                        Tanggal arsip:
                        {room.archived_at
                            ? formatDate(room.archived_at.slice(0, 10))
                            : '—'}
                    </p>
                </Panel>
            {/if}
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <Panel title="Rincian kamar">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Status</dt>
                        <dd>
                            <StatusBadge status={room.operational_status} />
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Tipe</dt>
                        <dd class="text-right font-medium">
                            {room.room_type?.name ?? 'Tanpa tipe'}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Fasilitas</dt>
                        <dd class="text-right font-medium">
                            {room.facilities.length} item
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Diperbarui</dt>
                        <dd class="text-right font-medium">
                            {formatDate(room.updated_at.slice(0, 10))}
                        </dd>
                    </div>
                </dl>
            </Panel>

            <div
                class="flex items-start gap-2.5 rounded-xl border bg-muted/40 p-3.5 text-xs leading-5 text-muted-foreground"
            >
                <CalendarClock class="mt-0.5 size-4 shrink-0" />
                <p>
                    Ketersediaan kamar dihitung dari booking confirmed, masa sewa
                    aktif, dan maintenance yang memblokir kamar.
                </p>
            </div>
        </aside>
    </div>
</main>

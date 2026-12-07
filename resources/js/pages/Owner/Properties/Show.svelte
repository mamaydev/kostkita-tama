<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Properti', href: '/owner/properties' },
            { title: 'Detail properti', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import BedDouble from '@lucide/svelte/icons/bed-double';
    import Building2 from '@lucide/svelte/icons/building-2';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Tag from '@lucide/svelte/icons/tag';
    import TriangleAlert from '@lucide/svelte/icons/triangle-alert';
    import AppHead from '@/components/AppHead.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import PhotoManager from '@/components/PhotoManager.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDateTime } from '@/lib/format';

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
        photos,
        photoLimit,
    }: {
        property: {
            id: number;
            name: string;
            address: string | null;
            status: 'active' | 'archived';
            archived_at: string | null;
            updated_at: string;
            rooms_count: number;
            room_types_count: number;
        };
        photos: Photo[];
        photoLimit: number;
    } = $props();
</script>

<AppHead title={property.name} />

<main class="page-container max-w-5xl">
    <div>
        <Link
            href="/owner/properties"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke daftar properti
        </Link>
    </div>

    <PageHeader
        eyebrow="Detail properti"
        title={property.name}
        description={property.address ?? 'Alamat belum diisi'}
    >
        <StatusBadge status={property.status} />
        {#if property.status === 'active'}
            <LinkButton
                href={`/owner/properties/${property.id}/edit`}
                variant="outline"
            >
                <Pencil class="size-4" />
                Ubah
            </LinkButton>
        {/if}
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">Kamar aktif</p>
            <p class="mt-1.5 text-2xl font-extrabold">
                {property.rooms_count}
            </p>
            <p class="text-xs text-muted-foreground">Tidak termasuk arsip</p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">Tipe kamar</p>
            <p class="mt-1.5 text-2xl font-extrabold">
                {property.room_types_count}
            </p>
            <p class="text-xs text-muted-foreground">Katalog tarif properti</p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Status properti
            </p>
            <p class="mt-1.5 text-sm font-bold">
                {property.status === 'active' ? 'Aktif' : 'Diarsipkan'}
            </p>
            <p class="text-xs text-muted-foreground">
                {property.archived_at
                    ? formatDateTime(property.archived_at)
                    : 'Beroperasi normal'}
            </p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-medium text-muted-foreground">
                Terakhir diperbarui
            </p>
            <p class="mt-1.5 text-sm font-bold"
                >{formatDateTime(property.updated_at)}</p
            >
        </div>
    </section>

    <PhotoManager
        {photos}
        limit={photoLimit}
        uploadAction={`/owner/properties/${property.id}/photos`}
        title="Foto properti"
        description={`Maksimal ${photoLimit} foto. Foto bertanda sampul tampil di katalog publik dan halaman detail.`}
        disabled={property.status !== 'active'}
    />

    <section class="grid gap-4 sm:grid-cols-2">
        <Link
            href={`/owner/properties/${property.id}/rooms`}
            class="surface group flex gap-4 p-5 transition-all hover:border-primary/30 hover:shadow-md"
        >
            <span
                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-sky-500/10 text-sky-700 dark:text-sky-300"
            >
                <DoorOpen class="size-5" />
            </span>
            <div>
                <h2 class="font-bold group-hover:text-primary">Kamar</h2>
                <p class="mt-1 text-sm leading-6 text-muted-foreground">
                    Kelola kode kamar, status operasional, fasilitas, dan tipe
                    kamar.
                </p>
                <p class="mt-2 text-xs font-semibold text-primary">
                    {property.rooms_count} kamar aktif →
                </p>
            </div>
        </Link>
        <Link
            href={`/owner/properties/${property.id}/room-types`}
            class="surface group flex gap-4 p-5 transition-all hover:border-primary/30 hover:shadow-md"
        >
            <span
                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-violet-500/10 text-violet-700 dark:text-violet-300"
            >
                <Tag class="size-5" />
            </span>
            <div>
                <h2 class="font-bold group-hover:text-primary">
                    Tipe kamar dan tarif
                </h2>
                <p class="mt-1 text-sm leading-6 text-muted-foreground">
                    Atur tipe kamar dan tarif bulanan default yang dipakai
                    katalog.
                </p>
                <p class="mt-2 text-xs font-semibold text-primary">
                    {property.room_types_count} tipe kamar →
                </p>
            </div>
        </Link>
    </section>

    <Panel title="Informasi properti">
        <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-xs font-medium text-muted-foreground">Nama</dt>
                <dd class="mt-1 font-semibold">{property.name}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-muted-foreground"
                    >Alamat atau lokasi</dt
                >
                <dd class="mt-1 flex items-start gap-1.5 text-muted-foreground">
                    <MapPin class="mt-0.5 size-3.5 shrink-0" />
                    {property.address ?? 'Belum diisi'}
                </dd>
            </div>
        </dl>
    </Panel>

    {#if property.status === 'active'}
        <Panel
            class="border-amber-600/25"
            title="Arsipkan properti"
            description="Properti tidak dihapus. Histori tetap tersedia; pengarsipan ditolak bila masih ada booking, masa sewa, atau maintenance aktif."
        >
            <div
                class="mb-4 flex items-start gap-2.5 rounded-xl border border-amber-600/20 bg-amber-500/8 p-3 text-xs leading-5 text-amber-800 dark:text-amber-300"
            >
                <TriangleAlert class="mt-0.5 size-4 shrink-0" />
                <p>
                    Setelah diarsipkan, properti tidak muncul pada pilihan
                    operasional baru.
                </p>
            </div>
            <Form
                action={`/owner/properties/${property.id}/archive`}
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
                            >Saya memahami properti ini akan dinonaktifkan.</span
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
                            {processing ? 'Mengarsipkan…' : 'Arsipkan properti'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {:else}
        <div class="surface-muted p-5">
            <h2 class="font-bold">Properti diarsipkan</h2>
            <p class="mt-1 text-sm text-muted-foreground">
                Tanggal pengarsipan: {property.archived_at
                    ? formatDateTime(property.archived_at)
                    : '—'}
            </p>
        </div>
    {/if}
</main>

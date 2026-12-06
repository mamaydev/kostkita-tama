<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Properti', href: '/owner/properties' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Building2 from '@lucide/svelte/icons/building-2';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import Plus from '@lucide/svelte/icons/plus';
    import Search from '@lucide/svelte/icons/search';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';

    type Property = {
        id: number;
        name: string;
        address: string | null;
        status: 'active' | 'archived';
        archived_at: string | null;
        rooms_count?: number;
        room_types_count?: number;
    };

    let {
        properties,
        filters,
    }: {
        properties: {
            data: Property[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        filters: { q: string; status: string };
    } = $props();

    const hasFilters = $derived(Boolean(filters.q || filters.status));
</script>

<AppHead title="Properti" />

<main class="page-container">
    <PageHeader
        eyebrow="Data kost"
        title="Properti"
        description="Kelola properti, kamar, tipe kamar, dan tarif. Pengarsipan menyimpan histori dan tidak menghapus data."
    >
        <LinkButton href="/owner/properties/create">
            <Plus class="size-4" />
            Tambah properti
        </LinkButton>
    </PageHeader>

    <Form
        action="/owner/properties"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_13rem_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="q" class="field-label">Cari properti</label>
                <div class="relative">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        id="q"
                        name="q"
                        value={filters.q}
                        placeholder="Nama atau alamat"
                        class="pl-9"
                    />
                </div>
            </div>
            <div class="space-y-1.5">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" value={filters.status}>
                    <option value="">Semua status</option>
                    <option value="active">Aktif</option>
                    <option value="archived">Diarsipkan</option>
                </select>
            </div>
            <Button type="submit" disabled={processing}>Terapkan</Button>
            {#if hasFilters}
                <Link
                    href="/owner/properties"
                    class="inline-flex h-10 items-center justify-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                    >Reset</Link
                >
            {/if}
        {/snippet}
    </Form>

    <Panel
        title="Daftar properti"
        description={`${properties.total} properti dalam tenant`}
        flush
    >
        {#if properties.data.length === 0}
            <EmptyState
                icon={Building2}
                title={hasFilters
                    ? 'Tidak ada properti yang cocok'
                    : 'Belum ada properti'}
                description={hasFilters
                    ? 'Coba ubah kata kunci atau filter status.'
                    : 'Tambahkan properti pertama untuk mulai menyiapkan kamar dan tarif.'}
            >
                {#if hasFilters}
                    <LinkButton href="/owner/properties" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {:else}
                    <LinkButton href="/owner/properties/create"
                        >Tambah properti</LinkButton
                    >
                {/if}
            </EmptyState>
        {:else}
            <div class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
                {#each properties.data as property (property.id)}
                    <article
                        class="group flex flex-col rounded-xl border bg-card p-4 transition-all hover:border-primary/30 hover:shadow-md"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <span
                                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary"
                            >
                                <Building2 class="size-5" />
                            </span>
                            <StatusBadge status={property.status} />
                        </div>
                        <h3 class="mt-3 text-base font-bold">
                            <Link
                                href={`/owner/properties/${property.id}`}
                                class="hover:text-primary"
                                >{property.name}</Link
                            >
                        </h3>
                        <p
                            class="mt-1 flex items-start gap-1.5 text-xs leading-5 text-muted-foreground"
                        >
                            <MapPin class="mt-0.5 size-3.5 shrink-0" />
                            {property.address ?? 'Alamat belum diisi'}
                        </p>
                        <div
                            class="mt-3 flex items-center gap-4 border-t border-border/60 pt-3 text-xs text-muted-foreground"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                <DoorOpen class="size-3.5" />
                                <span class="font-semibold text-foreground"
                                    >{property.rooms_count ?? 0}</span
                                >
                                kamar
                            </span>
                            <span
                                ><span class="font-semibold text-foreground"
                                    >{property.room_types_count ?? 0}</span
                                >
                                tipe</span
                            >
                        </div>
                        <div class="mt-3 flex items-center gap-3 text-xs font-semibold">
                            <Link
                                href={`/owner/properties/${property.id}`}
                                class="text-primary hover:underline"
                                >Detail</Link
                            >
                            <Link
                                href={`/owner/properties/${property.id}/rooms`}
                                class="text-muted-foreground hover:text-foreground"
                                >Kamar</Link
                            >
                            <Link
                                href={`/owner/properties/${property.id}/room-types`}
                                class="text-muted-foreground hover:text-foreground"
                                >Tipe & tarif</Link
                            >
                        </div>
                    </article>
                {/each}
            </div>
            <Pagination paginator={properties} noun="properti" />
        {/if}
    </Panel>
</main>

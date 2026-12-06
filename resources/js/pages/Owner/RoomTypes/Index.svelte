<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Properti', href: '/owner/properties' },
            { title: 'Tipe kamar', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Layers from '@lucide/svelte/icons/layers';
    import Plus from '@lucide/svelte/icons/plus';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';

    type RoomType = {
        id: number;
        name: string;
        description: string | null;
        status: 'active' | 'archived';
        rooms_count: number;
    };

    let {
        property,
        roomTypes,
    }: {
        property: { id: number; name: string };
        roomTypes: {
            data: RoomType[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
    } = $props();
</script>

<AppHead title="Tipe kamar" />

<main class="page-container">
    <PageHeader
        eyebrow={property.name}
        title="Tipe kamar"
        description="Tipe menyediakan tarif bulanan default untuk kamar."
    >
        <LinkButton
            href={`/owner/properties/${property.id}`}
            variant="outline"
        >
            Properti
        </LinkButton>
        <LinkButton href={`/owner/properties/${property.id}/room-types/create`}>
            <Plus class="size-4" />
            Tambah tipe
        </LinkButton>
    </PageHeader>

    <Panel
        title="Daftar tipe kamar"
        description={`${roomTypes.total} tipe`}
        flush
    >
        {#if roomTypes.data.length === 0}
            <EmptyState
                icon={Layers}
                title="Belum ada tipe kamar"
                description="Buat tipe untuk mengelompokkan kamar dan menetapkan tarif default."
            >
                <LinkButton
                    href={`/owner/properties/${property.id}/room-types/create`}
                >
                    Tambah tipe
                </LinkButton>
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[46rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama</th>
                            <th class="px-5 py-3 font-semibold">Keterangan</th>
                            <th class="px-5 py-3 font-semibold">Kamar</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each roomTypes.data as roomType (roomType.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5 font-semibold">
                                    {roomType.name}
                                </td>
                                <td
                                    class="max-w-sm px-5 py-3.5 text-muted-foreground"
                                >
                                    <p class="truncate">
                                        {roomType.description || '—'}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    {roomType.rooms_count} kamar
                                </td>
                                <td class="px-5 py-3.5">
                                    <StatusBadge status={roomType.status} />
                                </td>
                                <td class="px-5 py-3.5">
                                    <div
                                        class="flex flex-wrap items-center justify-end gap-3"
                                    >
                                        <Link
                                            href={`/owner/room-types/${roomType.id}/prices`}
                                            class="text-xs font-semibold text-primary hover:underline"
                                            >Tarif</Link
                                        >
                                        {#if roomType.status === 'active'}
                                            <Link
                                                href={`/owner/room-types/${roomType.id}/edit`}
                                                class="text-xs font-semibold text-primary hover:underline"
                                                >Ubah</Link
                                            >
                                            <Form
                                                action={`/owner/room-types/${roomType.id}/archive`}
                                                method="post"
                                                class="inline-flex items-center gap-2"
                                            >
                                                {#snippet children({
                                                    errors,
                                                    processing,
                                                })}
                                                    <label
                                                        class="flex items-center gap-1.5 text-xs text-muted-foreground"
                                                    >
                                                        <input
                                                            type="checkbox"
                                                            name="confirmation"
                                                            value="1"
                                                            required
                                                            aria-label={`Konfirmasi arsip ${roomType.name}`}
                                                            class="size-3.5 rounded border-input"
                                                        />
                                                        Konfirmasi
                                                    </label>
                                                    <Button
                                                        type="submit"
                                                        variant="outline"
                                                        size="sm"
                                                        disabled={processing}
                                                    >
                                                        Arsipkan
                                                    </Button>
                                                {/snippet}
                                            </Form>
                                        {/if}
                                    </div>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={roomTypes} noun="tipe" />
        {/if}
    </Panel>
</main>

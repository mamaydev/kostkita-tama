<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Properti', href: '/owner/properties' },
            { title: 'Kamar', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Plus from '@lucide/svelte/icons/plus';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';

    type Room = {
        id: number;
        code: string;
        operational_status: string;
        description: string | null;
        facilities_count: number;
        room_type: { id: number; name: string; status: string } | null;
    };

    let {
        property,
        rooms,
    }: {
        property: { id: number; name: string };
        rooms: {
            data: Room[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
    } = $props();
</script>

<AppHead title="Kamar" />

<main class="page-container">
    <PageHeader
        eyebrow={property.name}
        title="Kamar"
        description="Status operasional terpisah dari booking dan okupansi."
    >
        <LinkButton
            href={`/owner/properties/${property.id}`}
            variant="outline"
        >
            Properti
        </LinkButton>
        <LinkButton href={`/owner/properties/${property.id}/rooms/create`}>
            <Plus class="size-4" />
            Tambah kamar
        </LinkButton>
    </PageHeader>

    <Panel
        title="Daftar kamar"
        description={`${rooms.total} kamar di ${property.name}`}
        flush
    >
        {#if rooms.data.length === 0}
            <EmptyState
                icon={DoorOpen}
                title="Belum ada kamar"
                description="Tambahkan kamar dan fasilitasnya untuk mulai mengelola ketersediaan."
            >
                <LinkButton
                    href={`/owner/properties/${property.id}/rooms/create`}
                >
                    Tambah kamar
                </LinkButton>
            </EmptyState>
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kamar</th>
                            <th class="px-5 py-3 font-semibold">Tipe</th>
                            <th class="px-5 py-3 font-semibold">Fasilitas</th>
                            <th class="px-5 py-3 font-semibold"
                                >Status operasional</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each rooms.data as room (room.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary"
                                        >
                                            <DoorOpen class="size-4" />
                                        </span>
                                        <div>
                                            <Link
                                                href={`/owner/rooms/${room.id}`}
                                                class="font-semibold hover:text-primary"
                                                >Kamar {room.code}</Link
                                            >
                                            <p
                                                class="max-w-xs truncate text-xs text-muted-foreground"
                                            >
                                                {room.description ||
                                                    'Tanpa keterangan'}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    {room.room_type?.name ?? '—'}
                                </td>
                                <td class="px-5 py-3.5">
                                    {room.facilities_count} fasilitas
                                </td>
                                <td class="px-5 py-3.5">
                                    <StatusBadge
                                        status={room.operational_status}
                                    />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/owner/rooms/${room.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Detail</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={rooms} noun="kamar" />
        {/if}
    </Panel>
</main>

<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Masa sewa', href: '/owner/tenancies' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import DoorOpen from '@lucide/svelte/icons/door-open';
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

    type Tenancy = {
        id: number;
        status: string;
        planned_start_date: string;
        planned_end_exclusive: string;
        agreed_monthly_rent_rupiah: number;
        property: { id: number; name: string };
        room: { id: number; code: string };
        resident: { id: number; full_name: string; whatsapp_number: string };
    };

    let {
        tenancies,
        properties,
        filters,
    }: {
        tenancies: {
            data: Tenancy[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        properties: { id: number; name: string }[];
        filters: { status: string; property_id: string; room_id: string };
    } = $props();

    const hasFilters = $derived(
        Boolean(filters.status || filters.property_id || filters.room_id),
    );
</script>

<AppHead title="Masa Sewa" />

<main class="page-container">
    <PageHeader
        eyebrow="Operasional"
        title="Masa sewa"
        description="Riwayat masa sewa dipertahankan setelah check-out. Status dan tagihan mengikuti aturan backend."
    >
        <LinkButton href="/owner/direct-check-ins/create">
            <DoorOpen class="size-4" />
            Check-in langsung
        </LinkButton>
    </PageHeader>

    <Form
        action="/owner/tenancies"
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_10rem_auto_auto] lg:items-end"
    >
        {#snippet children({ processing })}
            <div class="space-y-1.5">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" value={filters.status}>
                    <option value="">Semua status</option>
                    <option value="scheduled">Terjadwal</option>
                    <option value="active">Aktif</option>
                    <option value="completed">Selesai</option>
                    <option value="terminated">Dihentikan</option>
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
            <Button type="submit" disabled={processing}>Terapkan</Button>
            {#if hasFilters}
                <Link
                    href="/owner/tenancies"
                    class="inline-flex h-10 items-center justify-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                    >Reset</Link
                >
            {/if}
        {/snippet}
    </Form>

    <Panel flush>
        <div
            class="flex flex-wrap items-center justify-between gap-2 border-b border-border/60 px-5 py-4"
        >
            <div>
                <h2 class="text-[0.9375rem] font-bold">Daftar masa sewa</h2>
                <p class="text-xs text-muted-foreground">
                    {tenancies.total} masa sewa tercatat
                </p>
            </div>
            {#if hasFilters}
                <span
                    class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary"
                    >Filter aktif</span
                >
            {/if}
        </div>

        {#if tenancies.data.length === 0}
            <EmptyState
                icon={CalendarClock}
                title={hasFilters
                    ? 'Tidak ada masa sewa yang cocok'
                    : 'Belum ada masa sewa'}
                description={hasFilters
                    ? 'Coba ubah filter status atau properti.'
                    : 'Buat booking atau catat check-in langsung untuk memulai masa sewa.'}
            >
                {#if hasFilters}
                    <LinkButton href="/owner/tenancies" variant="outline"
                        >Hapus filter</LinkButton
                    >
                {:else}
                    <LinkButton href="/owner/direct-check-ins/create"
                        >Check-in langsung</LinkButton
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
                        {#each tenancies.data as tenancy (tenancy.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <Link
                                        href={`/owner/residents/${tenancy.resident.id}`}
                                        class="block truncate font-semibold hover:text-primary"
                                        >{tenancy.resident.full_name}</Link
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        {tenancy.resident.whatsapp_number}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium"
                                        >{tenancy.property.name}</p
                                    >
                                    <p
                                        class="mt-0.5 text-xs text-muted-foreground"
                                    >
                                        Kamar {tenancy.room.code}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    <p class="font-medium">
                                        {formatDate(
                                            tenancy.planned_start_date,
                                        )}
                                    </p>
                                    <p class="mt-0.5 text-muted-foreground">
                                        kembali
                                        {formatDate(
                                            tenancy.planned_end_exclusive,
                                        )}
                                    </p>
                                </td>
                                <td
                                    class="px-5 py-3.5 font-semibold tabular-nums"
                                >
                                    {formatRupiah(
                                        tenancy.agreed_monthly_rent_rupiah,
                                    )}
                                </td>
                                <td class="px-5 py-3.5">
                                    <StatusBadge status={tenancy.status} />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/owner/tenancies/${tenancy.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Detail</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={tenancies} noun="masa sewa" />
        {/if}
    </Panel>
</main>

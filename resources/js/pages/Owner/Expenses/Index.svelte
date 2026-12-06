<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Biaya', href: '/owner/expenses' }],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Receipt from '@lucide/svelte/icons/receipt';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah, statusLabel } from '@/lib/format';

    type Expense = {
        id: number;
        kind: string;
        category: string;
        description: string;
        amount_due_rupiah: number;
        paid_rupiah: number;
        outstanding_rupiah: number;
        status: string;
        incurred_on: string;
        property: { id: number; name: string } | null;
        room: { id: number; code: string } | null;
        maintenance_category: string | null;
    };
    type Property = {
        id: number;
        name: string;
        rooms: { id: number; code: string }[];
    };

    let {
        expenses,
        properties,
        filters,
    }: {
        expenses: {
            data: Expense[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
        properties: Property[];
        filters: { kind: string; property_id: string; status: string };
    } = $props();

    const hasFilters = $derived(
        Boolean(filters.kind || filters.property_id || filters.status),
    );
</script>

<AppHead title="Biaya" />

<main class="page-container">
    <PageHeader
        eyebrow="Keuangan"
        title="Biaya"
        description="Catatan biaya menjadi arus kas keluar hanya setelah pembayaran aktual dicatat."
    />

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_23rem] xl:items-start">
        <div class="space-y-5">
            <Form
                action="/owner/expenses"
                method="get"
                class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[repeat(3,minmax(0,1fr))_auto] lg:items-end"
            >
                {#snippet children({ processing })}
                    <div class="space-y-1.5">
                        <label for="filter_kind" class="field-label"
                            >Jenis</label
                        >
                        <select
                            id="filter_kind"
                            name="kind"
                            value={filters.kind}
                        >
                            <option value="">Semua jenis</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="operational">Operasional</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label for="filter_property" class="field-label"
                            >Properti</label
                        >
                        <select
                            id="filter_property"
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
                            >Status pembayaran</label
                        >
                        <select
                            id="filter_status"
                            name="status"
                            value={filters.status}
                        >
                            <option value="">Semua status</option>
                            <option value="unpaid">Belum dibayar</option>
                            <option value="partial">Dibayar sebagian</option>
                            <option value="paid">Lunas</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <Button type="submit" disabled={processing}
                            >Terapkan</Button
                        >
                        {#if hasFilters}
                            <Link
                                href="/owner/expenses"
                                class="inline-flex h-10 items-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                                >Reset</Link
                            >
                        {/if}
                    </div>
                {/snippet}
            </Form>

            <Panel
                title="Daftar biaya"
                description={`${expenses.total} catatan biaya`}
                flush
            >
                {#if expenses.data.length === 0}
                    <EmptyState
                        icon={Receipt}
                        title={hasFilters
                            ? 'Tidak ada biaya yang cocok'
                            : 'Belum ada biaya'}
                        description={hasFilters
                            ? 'Coba ubah jenis, properti, atau status pembayaran.'
                            : 'Catatan biaya yang dibuat akan muncul di sini.'}
                    >
                        {#if hasFilters}
                            <Link
                                href="/owner/expenses"
                                class="inline-flex h-9 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                                >Hapus filter</Link
                            >
                        {/if}
                    </EmptyState>
                {:else}
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[56rem] text-left text-sm">
                            <thead
                                class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                            >
                                <tr>
                                    <th class="px-5 py-3 font-semibold"
                                        >Biaya</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Lokasi</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Tanggal</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Status</th
                                    >
                                    <th class="px-5 py-3 text-right font-semibold"
                                        >Kewajiban</th
                                    >
                                    <th class="px-5 py-3 text-right font-semibold"
                                        >Sisa</th
                                    >
                                    <th class="px-5 py-3 text-right font-semibold"
                                        >Aksi</th
                                    >
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/60">
                                {#each expenses.data as expense (expense.id)}
                                    <tr
                                        class="transition-colors hover:bg-muted/30"
                                    >
                                        <td class="px-5 py-3.5">
                                            <p class="font-semibold">
                                                {expense.category}
                                            </p>
                                            <p
                                                class="mt-0.5 max-w-sm truncate text-xs text-muted-foreground"
                                            >
                                                {expense.kind === 'maintenance'
                                                    ? 'Maintenance'
                                                    : 'Operasional'} ·
                                                {expense.description}
                                            </p>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <p class="font-medium">
                                                {expense.property?.name ?? '—'}
                                            </p>
                                            <p
                                                class="text-xs text-muted-foreground"
                                            >
                                                {expense.room
                                                    ? `Kamar ${expense.room.code}`
                                                    : 'Area umum'}
                                            </p>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            {formatDate(expense.incurred_on)}
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <StatusBadge
                                                status={expense.status}
                                            />
                                        </td>
                                        <td
                                            class="tabular px-5 py-3.5 text-right"
                                        >
                                            {formatRupiah(
                                                expense.amount_due_rupiah,
                                            )}
                                        </td>
                                        <td
                                            class="tabular px-5 py-3.5 text-right font-semibold"
                                        >
                                            {formatRupiah(
                                                expense.outstanding_rupiah,
                                            )}
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <Link
                                                href={`/owner/expenses/${expense.id}`}
                                                class="text-xs font-semibold text-primary hover:underline"
                                                >Detail</Link
                                            >
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                    <Pagination paginator={expenses} noun="biaya" />
                {/if}
            </Panel>
        </div>

        <Panel
            title="Catat kewajiban biaya"
            description="Biaya yang belum dibayar tidak dihitung sebagai kas keluar."
        >
            <Form action="/owner/expenses" method="post" class="space-y-4">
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
                            >Kamar (opsional)</label
                        >
                        <select id="room_id" name="room_id">
                            <option value="">Area umum / tanpa kamar</option>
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
                        <label for="kind" class="field-label"
                            >Jenis biaya
                            <span class="text-destructive">*</span></label
                        >
                        <select id="kind" name="kind" required>
                            <option value="operational">Operasional</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                        {#if errors.kind}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.kind}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="category" class="field-label"
                            >Kategori
                            <span class="text-destructive">*</span></label
                        >
                        <Input
                            id="category"
                            name="category"
                            maxlength={100}
                            required
                            placeholder="Contoh: internet, listrik, perbaikan AC"
                        />
                        {#if errors.category}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.category}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="amount_due_rupiah" class="field-label"
                            >Jumlah kewajiban (Rp)
                            <span class="text-destructive">*</span></label
                        >
                        <Input
                            id="amount_due_rupiah"
                            name="amount_due_rupiah"
                            type="number"
                            min="1"
                            step="1"
                            required
                        />
                        {#if errors.amount_due_rupiah}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.amount_due_rupiah}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="incurred_on" class="field-label"
                            >Tanggal biaya
                            <span class="text-destructive">*</span></label
                        >
                        <Input
                            id="incurred_on"
                            name="incurred_on"
                            type="date"
                            required
                        />
                        {#if errors.incurred_on}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.incurred_on}</p
                            >
                        {/if}
                    </div>
                    <div class="space-y-1.5">
                        <label for="description" class="field-label"
                            >Keterangan
                            <span class="text-destructive">*</span></label
                        >
                        <textarea
                            id="description"
                            name="description"
                            rows={3}
                            maxlength="2000"
                            required
                            placeholder="Rincian singkat biaya"
                        ></textarea>
                        {#if errors.description}
                            <p class="text-xs font-medium text-destructive"
                                >{errors.description}</p
                            >
                        {/if}
                    </div>
                    {#if errors.expense}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.expense}</p
                        >
                    {/if}
                    <div class="flex justify-end border-t border-border/60 pt-4">
                        <Button type="submit" disabled={processing}>
                            {processing ? 'Menyimpan…' : 'Simpan biaya'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    </div>
</main>

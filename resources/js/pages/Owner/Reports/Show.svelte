<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Laporan', href: '/owner/reports' },
            { title: 'Detail laporan', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Download from '@lucide/svelte/icons/download';
    import FileSpreadsheet from '@lucide/svelte/icons/file-spreadsheet';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatNumber, formatRupiah } from '@/lib/format';

    type Column = {
        key: string;
        label: string;
        type?: 'money' | 'number' | 'date';
    };
    type Dataset = {
        key: string;
        title: string;
        columns: Column[];
        rows: Record<string, string | number | null>[];
        summary: Record<string, string | number>;
        summary_labels: Record<string, string>;
        period: { from: string; to: string };
        generated_at: string;
    };
    type PropertyOption = { id: number; name: string; status: string };
    type RoomOption = {
        id: number;
        property_id: number;
        code: string;
        property_name: string | null;
    };
    type PageInfo = {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };

    let {
        dataset,
        filters,
        filterOptions,
        showTypeFilter,
        showStatusFilter,
        pagination,
    }: {
        dataset: Dataset;
        filters: Record<string, string | number | null>;
        filterOptions: {
            properties: PropertyOption[];
            rooms: RoomOption[];
            types: string[];
            statuses: string[];
        };
        showTypeFilter: boolean;
        showStatusFilter: boolean;
        pagination: PageInfo;
    } = $props();

    const reportPath = $derived(`/owner/reports/${dataset.key}`);
    const exportQuery = $derived(
        new URLSearchParams(
            Object.entries(filters).flatMap(([key, value]) =>
                value === null || value === ''
                    ? []
                    : [[key, String(value)]],
            ),
        ).toString(),
    );
    const statusLabels: Record<string, string> = {
        unpaid: 'Belum dibayar',
        partial: 'Dibayar sebagian',
        paid: 'Lunas',
        overdue: 'Terlambat',
        pending: 'Menunggu',
        confirmed: 'Dikonfirmasi',
        checked_in: 'Sudah check-in',
        cancelled: 'Dibatalkan',
        no_show: 'Tidak datang',
        scheduled: 'Terjadwal',
        active: 'Aktif',
        completed: 'Selesai',
        terminated: 'Dihentikan',
        reported: 'Dilaporkan',
    };
    const typeLabels: Record<string, string> = {
        rent_receipt: 'Penerimaan sewa',
        deposit_receipt: 'Penerimaan deposit',
        temporary_liability: 'Liability sementara',
        rent_refund: 'Refund sewa',
        deposit_refund: 'Refund deposit',
        temporary_liability_refund: 'Refund liability sementara',
        maintenance_expense: 'Biaya maintenance',
        operating_expense: 'Biaya operasional',
    };

    function formatValue(
        value: string | number | null,
        type?: Column['type'],
    ): string {
        if (value === null || value === '') {
            return '—';
        }

        if (type === 'money') {
            return formatRupiah(Number(value));
        }

        if (type === 'number') {
            return formatNumber(Number(value));
        }

        if (typeof value === 'string' && statusLabels[value]) {
            return statusLabels[value];
        }

        if (typeof value === 'string' && typeLabels[value]) {
            return typeLabels[value];
        }

        return String(value);
    }

    function pageHref(pageNumber: number): string {
        return `${reportPath}?${new URLSearchParams({
            ...Object.fromEntries(
                Object.entries(filters).map(([key, value]) => [
                    key,
                    String(value ?? ''),
                ]),
            ),
            page: String(pageNumber),
        })}`;
    }
</script>

<AppHead title={dataset.title} />

<main class="page-container">
    <PageHeader
        eyebrow="Laporan"
        title={dataset.title}
        description={`Periode ${dataset.period.from} sampai ${dataset.period.to} · Dibuat ${dataset.generated_at} WIB`}
    >
        <LinkButton href="/owner/reports" variant="ghost" size="sm">
            <ArrowLeft class="size-4" />
            Semua laporan
        </LinkButton>
        <a
            href={`${reportPath}/exports/xlsx?${exportQuery}`}
            class="inline-flex h-9 items-center gap-2 rounded-lg border bg-card px-4 text-sm font-semibold shadow-xs transition-colors hover:bg-accent"
        >
            <FileSpreadsheet class="size-4" />
            XLSX
        </a>
        <a
            href={`${reportPath}/exports/pdf?${exportQuery}`}
            class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:bg-primary/90"
        >
            <Download class="size-4" />
            PDF
        </a>
    </PageHeader>

    <Form
        action={reportPath}
        method="get"
        class="surface grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end"
    >
        {#snippet children({ errors, processing })}
            <div class="space-y-1.5">
                <label for="report_from" class="field-label"
                    >Dari tanggal</label
                >
                <Input
                    id="report_from"
                    name="from"
                    type="date"
                    value={filters.from ?? ''}
                    required
                />
                {#if errors.from}
                    <p class="text-xs font-medium text-destructive"
                        >{errors.from}</p
                    >
                {/if}
            </div>
            <div class="space-y-1.5">
                <label for="report_to" class="field-label"
                    >Sampai tanggal</label
                >
                <Input
                    id="report_to"
                    name="to"
                    type="date"
                    value={filters.to ?? ''}
                    required
                />
                {#if errors.to}
                    <p class="text-xs font-medium text-destructive"
                        >{errors.to}</p
                    >
                {/if}
            </div>
            <div class="space-y-1.5">
                <label for="report_property" class="field-label"
                    >Properti</label
                >
                <select
                    id="report_property"
                    name="property_id"
                    value={filters.property_id ?? ''}
                >
                    <option value="">Semua properti</option>
                    {#each filterOptions.properties as property (property.id)}
                        <option value={property.id}
                            >{property.name}{property.status === 'archived'
                                ? ' · Diarsipkan'
                                : ''}</option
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
                <label for="report_room" class="field-label">Kamar</label>
                <select
                    id="report_room"
                    name="room_id"
                    value={filters.room_id ?? ''}
                >
                    <option value="">Semua kamar</option>
                    {#each filterOptions.rooms as room (room.id)}
                        <option value={room.id}
                            >{room.property_name
                                ? `${room.property_name} · `
                                : ''}{room.code}</option
                        >
                    {/each}
                </select>
                {#if errors.room_id}
                    <p class="text-xs font-medium text-destructive"
                        >{errors.room_id}</p
                    >
                {/if}
            </div>
            {#if showTypeFilter}
                <div class="space-y-1.5">
                    <label for="report_type" class="field-label">Jenis</label>
                    <select
                        id="report_type"
                        name="type"
                        value={filters.type ?? ''}
                    >
                        <option value="">Semua jenis</option>
                        {#each filterOptions.types as type (type)}
                            <option value={type}
                                >{typeLabels[type] ?? type}</option
                            >
                        {/each}
                    </select>
                    {#if errors.type}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.type}</p
                        >
                    {/if}
                </div>
            {/if}
            {#if showStatusFilter}
                <div class="space-y-1.5">
                    <label for="report_status" class="field-label"
                        >Status</label
                    >
                    <select
                        id="report_status"
                        name="status"
                        value={filters.status ?? ''}
                    >
                        <option value="">Semua status</option>
                        {#each filterOptions.statuses as status (status)}
                            <option value={status}
                                >{statusLabels[status] ?? status}</option
                            >
                        {/each}
                    </select>
                    {#if errors.status}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.status}</p
                        >
                    {/if}
                </div>
            {/if}
            <div
                class="flex justify-end gap-2 sm:col-span-2 lg:col-span-4"
            >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Memuat…' : 'Terapkan filter'}
                </Button>
            </div>
        {/snippet}
    </Form>

    {#if Object.keys(dataset.summary).length > 0}
        <section
            aria-label="Ringkasan laporan"
            class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4"
        >
            {#each Object.entries(dataset.summary) as [key, value] (key)}
                <article class="surface p-4">
                    <p class="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                        {dataset.summary_labels[key] ?? key}
                    </p>
                    <p class="tabular mt-2 text-xl font-extrabold tracking-tight">
                        {formatValue(
                            value,
                            key.includes('rupiah') ? 'money' : 'number',
                        )}
                    </p>
                </article>
            {/each}
        </section>
    {/if}

    <Panel title="Data laporan" flush>
        {#if dataset.rows.length === 0}
            <EmptyState
                icon={FileSpreadsheet}
                title="Tidak ada data pada filter ini"
                description="Ubah rentang tanggal, properti, atau filter lain lalu terapkan kembali."
            />
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[56rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            {#each dataset.columns as column (column.key)}
                                <th
                                    class={`px-5 py-3 font-semibold ${column.type === 'money' ? 'text-right' : ''}`}
                                >
                                    {column.label}
                                </th>
                            {/each}
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each dataset.rows as row, index (index)}
                            <tr class="transition-colors hover:bg-muted/30">
                                {#each dataset.columns as column (column.key)}
                                    <td
                                        class={`px-5 py-3 align-top ${column.type === 'money' ? 'tabular text-right font-medium' : ''}`}
                                    >
                                        {formatValue(
                                            row[column.key] ?? null,
                                            column.type,
                                        )}
                                    </td>
                                {/each}
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <footer
                class="flex flex-wrap items-center justify-between gap-3 border-t border-border/60 px-5 py-3.5 text-sm"
            >
                <p class="text-xs text-muted-foreground">
                    Menampilkan
                    <span class="font-semibold text-foreground"
                        >{pagination.total === 0
                            ? 0
                            : (pagination.current_page - 1) *
                                  pagination.per_page +
                              1}</span
                    >–<span class="font-semibold text-foreground"
                        >{Math.min(
                            pagination.current_page * pagination.per_page,
                            pagination.total,
                        )}</span
                    >
                    dari
                    <span class="font-semibold text-foreground"
                        >{pagination.total}</span
                    >
                    baris
                </p>
                <div class="flex gap-2">
                    {#if pagination.current_page > 1}
                        <a
                            href={pageHref(pagination.current_page - 1)}
                            class="inline-flex h-8 items-center rounded-lg border bg-card px-3 text-xs font-semibold hover:bg-accent"
                            >Sebelumnya</a
                        >
                    {/if}
                    {#if pagination.current_page < pagination.last_page}
                        <a
                            href={pageHref(pagination.current_page + 1)}
                            class="inline-flex h-8 items-center rounded-lg border bg-card px-3 text-xs font-semibold hover:bg-accent"
                            >Berikutnya</a
                        >
                    {/if}
                </div>
            </footer>
        {/if}
    </Panel>

    {#if dataset.key === 'cash-flow'}
        <p class="text-xs leading-5 text-muted-foreground">
            Arus Kas Bersih (Net Cash Flow) adalah laporan kas operasional, bukan
            laporan laba rugi akuntansi.
        </p>
    {/if}
</main>

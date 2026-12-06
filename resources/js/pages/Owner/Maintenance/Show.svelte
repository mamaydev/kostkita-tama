<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Maintenance', href: '/owner/maintenance' },
            { title: 'Detail pekerjaan', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import Wrench from '@lucide/svelte/icons/wrench';
    import AppHead from '@/components/AppHead.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatDateTime } from '@/lib/format';

    type Job = {
        id: number;
        status: string;
        category: string;
        description: string;
        blocks_room: boolean;
        scheduled_start_date: string | null;
        scheduled_end_exclusive: string | null;
        room: { id: number; code: string } | null;
        property: { id: number; name: string };
        vendor_name: string | null;
        completed_at: string | null;
        created_at: string;
    };

    let { job }: { job: Job } = $props();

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
    const canTransition = $derived(
        job.status === 'reported' || job.status === 'scheduled',
    );
</script>

<AppHead title={`Maintenance ${job.id}`} />

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow={`${job.property.name}${job.room ? ` · Kamar ${job.room.code}` : ' · Fasilitas umum'}`}
        title={categoryLabels[job.category] ?? job.category}
        description={`Dilaporkan ${formatDateTime(job.created_at)}${job.vendor_name ? ` · Vendor ${job.vendor_name}` : ''}`}
    >
        <StatusBadge status={job.status} />
        <LinkButton href="/owner/maintenance" variant="outline">
            Daftar maintenance
        </LinkButton>
    </PageHeader>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
        <div class="space-y-5">
            <Panel title="Deskripsi pekerjaan">
                <p class="whitespace-pre-wrap text-sm leading-6 text-muted-foreground">
                    {job.description}
                </p>
            </Panel>

            {#if canTransition}
                <section class="space-y-4">
                    <h2 class="text-lg font-bold tracking-tight">
                        Tindakan pekerjaan
                    </h2>

                    {#if job.status === 'reported'}
                        <Panel
                            title="Jadwalkan pekerjaan"
                            description="Jadwal yang memblokir kamar ditolak bila bertabrakan dengan booking confirmed atau masa sewa scheduled/active."
                        >
                            <Form
                                action={`/owner/maintenance/${job.id}/schedule`}
                                method="post"
                                class="space-y-4"
                            >
                                {#snippet children({ errors, processing })}
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div class="space-y-1.5">
                                            <label
                                                for="scheduled_start_date"
                                                class="field-label"
                                                >Mulai
                                                <span class="text-destructive"
                                                    >*</span
                                                ></label
                                            >
                                            <Input
                                                id="scheduled_start_date"
                                                name="scheduled_start_date"
                                                type="date"
                                                value={job.scheduled_start_date ??
                                                    ''}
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
                                                >Kamar tersedia kembali
                                                <span class="text-destructive"
                                                    >*</span
                                                ></label
                                            >
                                            <Input
                                                id="scheduled_end_exclusive"
                                                name="scheduled_end_exclusive"
                                                type="date"
                                                value={job.scheduled_end_exclusive ??
                                                    ''}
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

                                    <input
                                        type="hidden"
                                        name="blocks_room"
                                        value="0"
                                    />
                                    <label
                                        class="flex items-start gap-2.5 rounded-lg border bg-muted/30 p-3 text-sm"
                                    >
                                        <input
                                            type="checkbox"
                                            name="blocks_room"
                                            value="1"
                                            checked={job.blocks_room}
                                            class="mt-0.5 size-4 rounded border-input"
                                        />
                                        <span>
                                            Kamar tidak dapat digunakan selama
                                            jadwal ini
                                        </span>
                                    </label>

                                    {#if errors.blocks_room}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.blocks_room}</p
                                        >
                                    {/if}
                                    {#if errors.maintenance}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.maintenance}</p
                                        >
                                    {/if}
                                    <div class="flex justify-end">
                                        <Button
                                            type="submit"
                                            disabled={processing}
                                        >
                                            {processing
                                                ? 'Memeriksa…'
                                                : 'Simpan jadwal'}
                                        </Button>
                                    </div>
                                {/snippet}
                            </Form>
                        </Panel>
                    {/if}

                    {#if job.status === 'scheduled'}
                        <Panel
                            title="Tandai selesai"
                            description="Pekerjaan selesai tidak lagi memblokir kamar. Pembayaran biaya dicatat di alur keuangan."
                        >
                            <Form
                                action={`/owner/maintenance/${job.id}/complete`}
                                method="post"
                                class="space-y-4"
                            >
                                {#snippet children({ errors, processing })}
                                    <label
                                        class="flex items-start gap-2.5 rounded-lg border bg-muted/30 p-3 text-sm"
                                    >
                                        <input
                                            type="checkbox"
                                            name="confirmation"
                                            value="1"
                                            required
                                            class="mt-0.5 size-4 rounded border-input"
                                        />
                                        <span>
                                            Saya mengonfirmasi pekerjaan telah
                                            selesai.
                                        </span>
                                    </label>
                                    {#if errors.maintenance}
                                        <p
                                            class="text-xs font-medium text-destructive"
                                            >{errors.maintenance}</p
                                        >
                                    {/if}
                                    <div class="flex justify-end">
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            disabled={processing}
                                        >
                                            {processing
                                                ? 'Menyimpan…'
                                                : 'Tandai selesai'}
                                        </Button>
                                    </div>
                                {/snippet}
                            </Form>
                        </Panel>

                        <Panel
                            title="Batalkan jadwal"
                            description="Jadwal yang dibatalkan tidak lagi menahan ketersediaan kamar."
                            class="border-amber-600/25"
                        >
                            <Form
                                action={`/owner/maintenance/${job.id}/cancel`}
                                method="post"
                                class="space-y-4"
                            >
                                {#snippet children({ errors, processing })}
                                    <div class="space-y-1.5">
                                        <label
                                            for="cancel_reason"
                                            class="field-label"
                                            >Alasan pembatalan
                                            <span class="text-destructive"
                                                >*</span
                                            ></label
                                        >
                                        <textarea
                                            id="cancel_reason"
                                            name="reason"
                                            rows={2}
                                            required
                                            maxlength="500"
                                            placeholder="Jelaskan alasan jadwal dibatalkan"
                                        ></textarea>
                                        {#if errors.reason}
                                            <p
                                                class="text-xs font-medium text-destructive"
                                                >{errors.reason}</p
                                            >
                                        {/if}
                                    </div>
                                    <label
                                        class="flex items-start gap-2.5 text-sm"
                                    >
                                        <input
                                            type="checkbox"
                                            name="confirmation"
                                            value="1"
                                            required
                                            class="mt-0.5 size-4 rounded border-input"
                                        />
                                        <span>
                                            Saya memahami jadwal ini akan
                                            dibatalkan.
                                        </span>
                                    </label>
                                    <div class="flex justify-end">
                                        <Button
                                            type="submit"
                                            variant="destructive"
                                            disabled={processing}
                                        >
                                            {processing
                                                ? 'Membatalkan…'
                                                : 'Batalkan jadwal'}
                                        </Button>
                                    </div>
                                {/snippet}
                            </Form>
                        </Panel>
                    {/if}
                </section>
            {/if}
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <Panel title="Rincian">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Status</dt>
                        <dd><StatusBadge status={job.status} /></dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Kamar diblokir</dt>
                        <dd class="font-semibold">
                            {job.blocks_room ? 'Ya' : 'Tidak'}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Vendor</dt>
                        <dd class="text-right font-medium">
                            {job.vendor_name || '—'}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-muted-foreground">Dilaporkan</dt>
                        <dd class="text-right font-medium">
                            {formatDateTime(job.created_at)}
                        </dd>
                    </div>
                    {#if job.completed_at}
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-muted-foreground">Selesai</dt>
                            <dd class="text-right font-medium">
                                {formatDateTime(job.completed_at)}
                            </dd>
                        </div>
                    {/if}
                </dl>
            </Panel>

            <Panel title="Jadwal">
                {#if job.scheduled_start_date && job.scheduled_end_exclusive}
                    <div class="flex items-start gap-3">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary"
                        >
                            <CalendarClock class="size-4.5" />
                        </span>
                        <div class="text-sm">
                            <p class="font-semibold">
                                {formatDate(job.scheduled_start_date)} –
                                {formatDate(job.scheduled_end_exclusive)}
                            </p>
                            <p class="mt-0.5 text-xs text-muted-foreground">
                                Kamar tersedia kembali pada tanggal akhir.
                            </p>
                        </div>
                    </div>
                {:else}
                    <div class="flex items-start gap-3 text-sm">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-muted text-muted-foreground"
                        >
                            <Wrench class="size-4.5" />
                        </span>
                        <p class="text-muted-foreground">
                            Belum ada jadwal maintenance.
                        </p>
                    </div>
                {/if}
            </Panel>
        </aside>
    </div>
</main>

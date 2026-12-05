<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Laporan', href: '/owner/reports' }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Banknote from '@lucide/svelte/icons/banknote';
    import CalendarRange from '@lucide/svelte/icons/calendar-range';
    import ClipboardList from '@lucide/svelte/icons/clipboard-list';
    import FileText from '@lucide/svelte/icons/file-text';
    import Wrench from '@lucide/svelte/icons/wrench';
    import AppHead from '@/components/AppHead.svelte';
    import PageHeader from '@/components/PageHeader.svelte';

    type Report = { key: string; title: string; description: string };

    let { reports }: { reports: Report[] } = $props();

    const icons = {
        'cash-flow': Banknote,
        invoices: FileText,
        tenancies: CalendarRange,
        bookings: ClipboardList,
        maintenance: Wrench,
    } as const;
</script>

<AppHead title="Laporan" />

<main class="page-container">
    <PageHeader
        eyebrow="Operasional"
        title="Laporan"
        description="Semua angka mengikuti filter dan sumber data yang sama dengan file ekspor."
    />

    <section
        aria-label="Daftar laporan"
        class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
    >
        {#each reports as report (report.key)}
            {@const Icon = icons[report.key as keyof typeof icons] ?? FileText}
            <Link
                href={`/owner/reports/${report.key}`}
                class="surface group flex flex-col p-5 transition-all hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-md"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-xl bg-primary/10 text-primary ring-1 ring-primary/15"
                >
                    <Icon class="size-5" />
                </span>
                <h2 class="mt-4 text-base font-bold tracking-tight">
                    {report.title}
                </h2>
                <p class="mt-1 flex-1 text-sm leading-6 text-muted-foreground">
                    {report.description}
                </p>
                <span
                    class="mt-5 inline-flex items-center gap-1 text-xs font-semibold text-primary"
                >
                    Buka laporan
                    <ArrowRight
                        class="size-3.5 transition-transform group-hover:translate-x-0.5"
                    />
                </span>
            </Link>
        {/each}
    </section>

    <p
        class="rounded-xl border border-border/60 bg-muted/30 px-4 py-3 text-xs leading-5 text-muted-foreground"
    >
        Ekspor PDF dan XLSX tersedia di setiap laporan. Arus kas adalah laporan
        kas operasional aktual, bukan laporan laba rugi akuntansi.
    </p>
</main>

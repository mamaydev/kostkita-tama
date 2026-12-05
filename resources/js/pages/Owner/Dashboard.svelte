<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Dasbor', href: '/owner' }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowUpRight from '@lucide/svelte/icons/arrow-up-right';
    import Banknote from '@lucide/svelte/icons/banknote';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import CalendarPlus from '@lucide/svelte/icons/calendar-plus';
    import ChartColumn from '@lucide/svelte/icons/chart-column';
    import CircleDollarSign from '@lucide/svelte/icons/circle-dollar-sign';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import PiggyBank from '@lucide/svelte/icons/piggy-bank';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import TriangleAlert from '@lucide/svelte/icons/triangle-alert';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatCard from '@/components/StatCard.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import {
        formatDate,
        formatDateTime,
        formatLongDate,
        formatPercent,
        formatRupiah,
    } from '@/lib/format';

    type Property = {
        id: number;
        name: string;
        address: string | null;
        status: string;
    };
    type Activity = {
        id: number;
        action: string;
        subject_type: string;
        occurred_at: string;
    };
    type InvoiceReminder = {
        id: number;
        invoice_number: string;
        resident_name: string;
        room_code: string;
        property_name: string;
        due_date: string;
        balance_rupiah: number;
        href: string;
    };
    type TenancyReminder = {
        id: number;
        resident_name: string;
        room_code: string;
        property_name: string;
        planned_last_day: string;
        days_remaining: number;
        href: string;
    };
    type DepositReminder = {
        settlement_id: number;
        deposit_account_id: number;
        resident_name: string;
        room_code: string;
        property_name: string;
        deadline: string;
        late_days: number;
        balance_rupiah: number;
        href: string;
    };

    let {
        ownerName,
        tenantName,
        asOfDate,
        propertyCounts,
        occupancy,
        finance,
        cashFlowTrend,
        invoiceSummary,
        reminders,
        recentProperties,
        recentActivity,
    }: {
        ownerName: string;
        tenantName: string;
        asOfDate: string;
        propertyCounts: { active: number; archived: number };
        occupancy: {
            occupied: number;
            capacity: number;
            available: number;
            maintenanceBlocked: number;
            occupancyPercent: number;
        };
        finance: {
            cashIn: number;
            cashOut: number;
            netCashFlow: number;
            rentReceived: number;
            depositReceived: number;
            maintenancePaid: number;
            operationalPaid: number;
            depositRefunded: number;
            rentRefunded: number;
        };
        cashFlowTrend: {
            month: string;
            label: string;
            cashIn: number;
            cashOut: number;
            netCashFlow: number;
        }[];
        invoiceSummary: { amount_rupiah: number; invoice_count: number };
        reminders: {
            dueSoon: InvoiceReminder[];
            overdue: InvoiceReminder[];
            tenanciesEnding: TenancyReminder[];
            depositRefundsPastDeadline: DepositReminder[];
            lateDepositClaims: DepositReminder[];
        };
        recentProperties: Property[];
        recentActivity: Activity[];
    } = $props();

    const firstName = $derived(ownerName.split(' ')[0]);
    const maxTrend = $derived(
        Math.max(
            1,
            ...cashFlowTrend.flatMap((month) => [month.cashIn, month.cashOut]),
        ),
    );
    const trendHeight = (amount: number) =>
        `${amount === 0 ? 0 : Math.max(3, Math.round((amount / maxTrend) * 100))}%`;

    const activityLabels: Record<string, string> = {
        'owner.registered': 'Akun pemilik dibuat',
        'property.created': 'Properti ditambahkan',
        'property.updated': 'Properti diperbarui',
        'property.archived': 'Properti diarsipkan',
        'room.created': 'Kamar ditambahkan',
        'room.updated': 'Kamar diperbarui',
        'booking.created': 'Booking dicatat',
        'booking.confirmed': 'Booking dikonfirmasi',
        'booking.cancelled': 'Booking dibatalkan',
        'booking.checked_in': 'Booking menjadi check-in',
        'booking.no_show': 'Booking ditandai tidak hadir',
        'tenancy.checked_in': 'Penyewa check-in',
        'tenancy.extended': 'Masa sewa diperpanjang',
        'tenancy.checked_out': 'Penyewa check-out',
        'tenancy.terminated': 'Masa sewa dihentikan',
        'payment.received': 'Pembayaran dicatat',
        'expense.created': 'Biaya dicatat',
        'expense.payment_recorded': 'Pembayaran biaya dicatat',
        'maintenance.reported': 'Perawatan dilaporkan',
        'maintenance.scheduled': 'Perawatan dijadwalkan',
        'deposit.settlement_approved': 'Settlement deposit disetujui',
    };

    const totalReminders = $derived(
        reminders.dueSoon.length +
            reminders.overdue.length +
            reminders.tenanciesEnding.length +
            reminders.depositRefundsPastDeadline.length +
            reminders.lateDepositClaims.length,
    );
</script>

<AppHead title="Dasbor Pemilik" />

<main class="page-container">
    <PageHeader
        eyebrow={tenantName}
        title={`Selamat datang, ${firstName}`}
        description={`Ringkasan operasional per ${formatLongDate(asOfDate)}. Semua angka mengikuti data tenant milikmu.`}
    >
        <LinkButton href="/owner/payments/create">
            <Banknote class="size-4" />
            Catat penerimaan
        </LinkButton>
        <LinkButton href="/owner/reports" variant="outline">
            <ChartColumn class="size-4" />
            Laporan
        </LinkButton>
    </PageHeader>

    <section
        aria-label="Ringkasan operasional"
        class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
    >
        <StatCard
            label="Okupansi kamar"
            value={formatPercent(occupancy.occupancyPercent)}
            hint={`${occupancy.occupied} dari ${occupancy.capacity} kamar siap sewa terisi`}
            icon={DoorOpen}
            tone="emerald"
        >
            <div class="h-1.5 overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-primary"
                    style={`width: ${Math.min(100, occupancy.occupancyPercent)}%`}
                ></div>
            </div>
        </StatCard>
        <StatCard
            label="Kas masuk bulan ini"
            value={formatRupiah(finance.cashIn)}
            hint={`Penerimaan sewa ${formatRupiah(finance.rentReceived)}`}
            icon={Wallet}
            tone="sky"
        />
        <StatCard
            label="Kas keluar bulan ini"
            value={formatRupiah(finance.cashOut)}
            hint={`Termasuk refund ${formatRupiah(finance.depositRefunded + finance.rentRefunded)}`}
            icon={CircleDollarSign}
            tone="rose"
        />
        <StatCard
            label="Tagihan belum lunas"
            value={formatRupiah(invoiceSummary.amount_rupiah)}
            hint={`${invoiceSummary.invoice_count} tagihan masih bersaldo`}
            icon={ReceiptText}
            tone="amber"
        />
    </section>

    <section class="grid gap-5 xl:grid-cols-3">
        <Panel
            class="xl:col-span-2"
            title="Arus kas enam bulan"
            description="Kas aktual yang diterima dan dikeluarkan, bukan laba-rugi akuntansi."
        >
            <div class="flex flex-wrap items-center gap-4 text-xs font-medium">
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-2.5 rounded-sm bg-primary"></span> Kas masuk
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-2.5 rounded-sm bg-rose-400"></span> Kas keluar
                </span>
                <span class="ml-auto text-muted-foreground">
                    Bersih bulan ini:
                    <span class="font-bold text-foreground"
                        >{formatRupiah(finance.netCashFlow)}</span
                    >
                </span>
            </div>

            <div class="mt-5 flex h-44 items-end gap-3 sm:gap-5">
                {#each cashFlowTrend as month (month.month)}
                    <div class="flex h-full flex-1 flex-col items-center justify-end">
                        <div class="flex h-full w-full items-end justify-center gap-1">
                            <div
                                class="w-1/2 max-w-5 rounded-t-md bg-primary/85 transition-all hover:bg-primary"
                                style={`height: ${trendHeight(month.cashIn)}`}
                                title={`Kas masuk ${month.label}: ${formatRupiah(month.cashIn)}`}
                                role="img"
                                aria-label={`Kas masuk ${month.label}: ${formatRupiah(month.cashIn)}`}
                            ></div>
                            <div
                                class="w-1/2 max-w-5 rounded-t-md bg-rose-400/80 transition-all hover:bg-rose-400"
                                style={`height: ${trendHeight(month.cashOut)}`}
                                title={`Kas keluar ${month.label}: ${formatRupiah(month.cashOut)}`}
                                role="img"
                                aria-label={`Kas keluar ${month.label}: ${formatRupiah(month.cashOut)}`}
                            ></div>
                        </div>
                        <span
                            class="mt-2 text-[0.6875rem] font-semibold text-muted-foreground uppercase"
                            >{month.label}</span
                        >
                    </div>
                {/each}
            </div>

            <dl
                class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 border-t border-border/60 pt-4 text-xs sm:grid-cols-3"
            >
                <div>
                    <dt class="text-muted-foreground">Penerimaan sewa</dt>
                    <dd class="mt-0.5 font-bold tabular-nums">
                        {formatRupiah(finance.rentReceived)}
                    </dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Deposit diterima</dt>
                    <dd class="mt-0.5 font-bold tabular-nums">
                        {formatRupiah(finance.depositReceived)}
                    </dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Maintenance dibayar</dt>
                    <dd class="mt-0.5 font-bold tabular-nums">
                        {formatRupiah(finance.maintenancePaid)}
                    </dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Biaya operasional</dt>
                    <dd class="mt-0.5 font-bold tabular-nums">
                        {formatRupiah(finance.operationalPaid)}
                    </dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Refund deposit</dt>
                    <dd class="mt-0.5 font-bold tabular-nums">
                        {formatRupiah(finance.depositRefunded)}
                    </dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Refund sewa</dt>
                    <dd class="mt-0.5 font-bold tabular-nums">
                        {formatRupiah(finance.rentRefunded)}
                    </dd>
                </div>
            </dl>
        </Panel>

        <div class="space-y-5">
            <Panel title="Kesehatan hunian">
                <div class="flex items-center gap-4">
                    <div
                        class="relative flex size-24 shrink-0 items-center justify-center rounded-full"
                        style={`background: conic-gradient(var(--primary) ${Math.min(100, occupancy.occupancyPercent) * 3.6}deg, var(--muted) 0deg)`}
                    >
                        <div
                            class="flex size-[4.5rem] flex-col items-center justify-center rounded-full bg-card"
                        >
                            <span class="text-xl font-extrabold"
                                >{formatPercent(
                                    occupancy.occupancyPercent,
                                )}</span
                            >
                            <span class="text-[0.625rem] text-muted-foreground"
                                >terisi</span
                            >
                        </div>
                    </div>
                    <div class="space-y-2 text-xs">
                        <p class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-primary"></span>
                            <span class="text-muted-foreground">Terisi</span>
                            <span class="ml-auto font-bold"
                                >{occupancy.occupied}</span
                            >
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-border"></span>
                            <span class="text-muted-foreground">Tersedia</span>
                            <span class="ml-auto font-bold"
                                >{occupancy.available}</span
                            >
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-amber-400"
                            ></span>
                            <span class="text-muted-foreground"
                                >Maintenance</span
                            >
                            <span class="ml-auto font-bold"
                                >{occupancy.maintenanceBlocked}</span
                            >
                        </p>
                    </div>
                </div>
                <div
                    class="mt-4 flex items-center justify-between gap-3 border-t border-border/60 pt-3 text-xs"
                >
                    <span class="text-muted-foreground"
                        >{propertyCounts.active} properti aktif</span
                    >
                    <Link
                        href="/owner/availability"
                        class="font-semibold text-primary hover:underline"
                        >Cek ketersediaan</Link
                    >
                </div>
            </Panel>

            <Panel title="Aksi cepat" description="Pekerjaan yang paling sering.">
                <div class="grid grid-cols-2 gap-2">
                    <Link
                        href="/owner/bookings/create"
                        class="flex flex-col gap-2 rounded-xl border bg-muted/25 p-3 text-xs font-semibold transition-colors hover:border-primary/30 hover:bg-primary/5"
                    >
                        <CalendarPlus class="size-4 text-primary" />
                        Booking baru
                    </Link>
                    <Link
                        href="/owner/direct-check-ins/create"
                        class="flex flex-col gap-2 rounded-xl border bg-muted/25 p-3 text-xs font-semibold transition-colors hover:border-primary/30 hover:bg-primary/5"
                    >
                        <DoorOpen class="size-4 text-primary" />
                        Check-in
                    </Link>
                    <Link
                        href="/owner/payments/create"
                        class="flex flex-col gap-2 rounded-xl border bg-muted/25 p-3 text-xs font-semibold transition-colors hover:border-primary/30 hover:bg-primary/5"
                    >
                        <Wallet class="size-4 text-primary" />
                        Pembayaran
                    </Link>
                    <Link
                        href="/owner/maintenance"
                        class="flex flex-col gap-2 rounded-xl border bg-muted/25 p-3 text-xs font-semibold transition-colors hover:border-primary/30 hover:bg-primary/5"
                    >
                        <TriangleAlert class="size-4 text-primary" />
                        Maintenance
                    </Link>
                </div>
            </Panel>
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight">
                    Perlu ditindaklanjuti
                </h2>
                <p class="text-sm text-muted-foreground">
                    Pengingat hanya tampil di dasbor pemilik; aplikasi tidak
                    mengirim pesan ke penyewa.
                </p>
            </div>
            <span
                class="rounded-full border bg-card px-3 py-1 text-xs font-semibold text-muted-foreground"
                >{totalReminders} item</span
            >
        </div>

        <div class="grid gap-5 xl:grid-cols-2">
            <Panel
                title="Jatuh tempo dalam 7 hari"
                description={`${reminders.dueSoon.length} tagihan`}
                flush
            >
                {#if reminders.dueSoon.length === 0}
                    <EmptyState
                        icon={ReceiptText}
                        title="Tidak ada tagihan mendesak"
                        description="Tagihan yang jatuh tempo dalam sepekan akan muncul di sini."
                    />
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each reminders.dueSoon as invoice (invoice.id)}
                            <li>
                                <Link
                                    href={invoice.href}
                                    class="flex items-start justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold">
                                            {invoice.resident_name} ·
                                            {invoice.room_code}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            {invoice.property_name} ·
                                            {invoice.invoice_number} · jatuh
                                            tempo {formatDate(invoice.due_date)}
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 text-sm font-bold tabular-nums"
                                        >{formatRupiah(
                                            invoice.balance_rupiah,
                                        )}</span
                                    >
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>

            <Panel
                title="Tagihan terlambat"
                description={`${reminders.overdue.length} tagihan`}
                flush
            >
                {#if reminders.overdue.length === 0}
                    <EmptyState
                        icon={ReceiptText}
                        title="Tidak ada tagihan terlambat"
                        description="Semua tagihan yang beredar masih dalam tenggat."
                    />
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each reminders.overdue as invoice (invoice.id)}
                            <li>
                                <Link
                                    href={invoice.href}
                                    class="flex items-start justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold">
                                            {invoice.resident_name} ·
                                            {invoice.room_code}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            {invoice.property_name} · sejak
                                            {formatDate(invoice.due_date)}
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 text-sm font-bold tabular-nums text-rose-600 dark:text-rose-400"
                                        >{formatRupiah(
                                            invoice.balance_rupiah,
                                        )}</span
                                    >
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>

            <Panel
                title="Masa sewa berakhir dalam 30 hari"
                description={`${reminders.tenanciesEnding.length} masa sewa`}
                flush
            >
                {#if reminders.tenanciesEnding.length === 0}
                    <EmptyState
                        icon={CalendarClock}
                        title="Tidak ada masa sewa berakhir"
                        description="Masa sewa yang mendekati akhir akan muncul di sini."
                    />
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each reminders.tenanciesEnding as tenancy (tenancy.id)}
                            <li>
                                <Link
                                    href={tenancy.href}
                                    class="flex items-start justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold">
                                            {tenancy.resident_name} ·
                                            {tenancy.room_code}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            {tenancy.property_name} · akhir sewa
                                            {formatDate(
                                                tenancy.planned_last_day,
                                            )}
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 text-xs font-semibold {tenancy.days_remaining <
                                        0
                                            ? 'text-rose-600 dark:text-rose-400'
                                            : 'text-muted-foreground'}"
                                    >
                                        {tenancy.days_remaining < 0
                                            ? `Lewat ${Math.abs(tenancy.days_remaining)} hari`
                                            : `${tenancy.days_remaining} hari lagi`}
                                    </span>
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>

            <Panel
                title="Refund deposit melewati batas"
                description={`${reminders.depositRefundsPastDeadline.length} akun`}
                flush
            >
                {#if reminders.depositRefundsPastDeadline.length === 0}
                    <EmptyState
                        icon={PiggyBank}
                        title="Tidak ada refund tertunda"
                        description="Refund yang melewati batas hari ke-7 akan muncul di sini."
                    />
                {:else}
                    <ul class="divide-y divide-border/60">
                        {#each reminders.depositRefundsPastDeadline as refund (`refund-${refund.settlement_id}-${refund.deposit_account_id}`)}
                            <li>
                                <Link
                                    href={refund.href}
                                    class="flex items-start justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold">
                                            {refund.resident_name} ·
                                            {refund.room_code}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            {refund.property_name} · batas
                                            {formatDate(refund.deadline)} ·
                                            lewat {refund.late_days} hari
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 text-sm font-bold tabular-nums"
                                        >{formatRupiah(
                                            refund.balance_rupiah,
                                        )}</span
                                    >
                                </Link>
                            </li>
                        {/each}
                    </ul>
                {/if}
            </Panel>

            {#if reminders.lateDepositClaims.length > 0}
                <Panel
                    title="Klaim deposit melewati batas"
                    description={`${reminders.lateDepositClaims.length} klaim`}
                    flush
                >
                    <ul class="divide-y divide-border/60">
                        {#each reminders.lateDepositClaims as claim (`claim-${claim.settlement_id}`)}
                            <li>
                                <Link
                                    href={claim.href}
                                    class="flex items-start justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold">
                                            {claim.resident_name} ·
                                            {claim.room_code}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-muted-foreground"
                                        >
                                            {claim.property_name} · batas
                                            {formatDate(claim.deadline)} ·
                                            lewat {claim.late_days} hari
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 text-sm font-bold tabular-nums"
                                        >{formatRupiah(
                                            claim.balance_rupiah,
                                        )}</span
                                    >
                                </Link>
                            </li>
                        {/each}
                    </ul>
                </Panel>
            {/if}
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        <Panel
            title="Properti terbaru"
            description="Data yang tampil hanya milik akunmu."
            href="/owner/properties"
            flush
        >
            {#if recentProperties.length === 0}
                <EmptyState
                    icon={DoorOpen}
                    title="Belum ada properti"
                    description="Tambahkan properti pertama untuk mulai menyiapkan data kost."
                >
                    <LinkButton href="/owner/properties/create" size="sm">
                        Tambah properti
                    </LinkButton>
                </EmptyState>
            {:else}
                <ul class="divide-y divide-border/60">
                    {#each recentProperties as property (property.id)}
                        <li>
                            <Link
                                href={`/owner/properties/${property.id}`}
                                class="flex items-center justify-between gap-4 px-5 py-3.5 transition-colors hover:bg-muted/30"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold">
                                        {property.name}
                                    </p>
                                    <p
                                        class="mt-0.5 truncate text-xs text-muted-foreground"
                                    >
                                        {property.address ?? 'Alamat belum diisi'}
                                    </p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <StatusBadge status={property.status} />
                                    <ArrowUpRight
                                        class="size-4 text-muted-foreground"
                                    />
                                </div>
                            </Link>
                        </li>
                    {/each}
                </ul>
            {/if}
        </Panel>

        <Panel
            title="Aktivitas terbaru"
            description="Perubahan yang tercatat pada tenant ini."
            flush
        >
            {#if recentActivity.length === 0}
                <EmptyState
                    icon={CalendarClock}
                    title="Belum ada aktivitas"
                    description="Perubahan data akan tercatat dan tampil di sini."
                />
            {:else}
                <ol class="divide-y divide-border/60">
                    {#each recentActivity as activity (activity.id)}
                        <li class="flex gap-3 px-5 py-3.5">
                            <span
                                class="mt-1.5 size-1.5 shrink-0 rounded-full bg-primary"
                            ></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium">
                                    {activityLabels[activity.action] ??
                                        'Aktivitas tercatat'}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {formatDateTime(activity.occurred_at)}
                                </p>
                            </div>
                        </li>
                    {/each}
                </ol>
            {/if}
        </Panel>
    </section>
</main>

<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Pemilik kost', href: '/platform/owners' },
            { title: 'Detail pemilik', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Building2 from '@lucide/svelte/icons/building-2';
    import CalendarDays from '@lucide/svelte/icons/calendar-days';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Mail from '@lucide/svelte/icons/mail';
    import ShieldAlert from '@lucide/svelte/icons/shield-alert';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatCard from '@/components/StatCard.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatDateTime } from '@/lib/format';
    import { getInitials } from '@/lib/initials';

    type Owner = {
        id: number;
        name: string;
        email: string;
        account_status: string;
        email_verified_at: string | null;
        created_at: string | null;
        tenant_name: string | null;
        property_count: number;
        room_count: number;
    };

    type Property = {
        id: number;
        name: string;
        status: string;
        room_count: number;
    };

    let {
        owner,
        properties,
    }: {
        owner: Owner;
        properties: Property[];
    } = $props();
</script>

<AppHead title={`Pemilik ${owner.name}`} />

<main class="page-container">
    <div>
        <Link
            href="/platform/owners"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke daftar pemilik
        </Link>
    </div>

    <PageHeader title={owner.name} description={owner.email}>
        <StatusBadge status={owner.account_status} />
    </PageHeader>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
            label="Properti"
            value={owner.property_count}
            hint="Properti aktif di tenant"
            icon={Building2}
            tone="sky"
        />
        <StatCard
            label="Kamar"
            value={owner.room_count}
            hint="Kamar tidak diarsipkan"
            icon={DoorOpen}
            tone="violet"
        />
        <StatCard
            label="Status akun"
            value={owner.account_status === 'active' ? 'Aktif' : 'Ditangguhkan'}
            hint={owner.account_status === 'active'
                ? 'Pemilik dapat mengakses aplikasi'
                : 'Akses pemilik sedang dihentikan'}
            icon={owner.account_status === 'active' ? ShieldCheck : ShieldAlert}
            tone={owner.account_status === 'active' ? 'emerald' : 'rose'}
        />
        <StatCard
            label="Bergabung"
            value={formatDate(owner.created_at)}
            hint={owner.email_verified_at
                ? 'Email terverifikasi'
                : 'Email belum terverifikasi'}
            icon={CalendarDays}
            tone="amber"
        />
    </section>

    <section class="grid gap-5 xl:grid-cols-3">
        <div class="space-y-5 xl:col-span-2">
            <Panel
                title="Properti dalam tenant"
                description={owner.tenant_name
                    ? `Tenant ${owner.tenant_name}`
                    : 'Pemilik belum memiliki tenant'}
                flush
            >
                {#if properties.length === 0}
                    <EmptyState
                        icon={Building2}
                        title="Belum ada properti"
                        description="Pemilik ini belum menambahkan properti ke tenant-nya."
                    />
                {:else}
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[30rem] text-left text-sm">
                            <thead
                                class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                            >
                                <tr>
                                    <th class="px-5 py-3 font-semibold"
                                        >Properti</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Kamar</th
                                    >
                                    <th class="px-5 py-3 font-semibold"
                                        >Status</th
                                    >
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/60">
                                {#each properties as property (property.id)}
                                    <tr class="hover:bg-muted/30">
                                        <td
                                            class="px-5 py-3.5 font-semibold"
                                            >{property.name}</td
                                        >
                                        <td class="px-5 py-3.5 text-muted-foreground"
                                            >{property.room_count} kamar</td
                                        >
                                        <td class="px-5 py-3.5">
                                            <StatusBadge
                                                status={property.status}
                                            />
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                {/if}
            </Panel>

            <Panel
                title={owner.account_status === 'active'
                    ? 'Tangguhkan akun pemilik'
                    : 'Aktifkan kembali akun pemilik'}
                description={owner.account_status === 'active'
                    ? 'Penangguhan menghentikan akses login pemilik. Data properti, penyewa, dan keuangan tetap tersimpan.'
                    : 'Pemilik akan dapat masuk kembali dan mengelola tenant seperti biasa.'}
            >
                <div
                    class="mb-4 flex items-start gap-2.5 rounded-xl border p-3 text-xs leading-5 {owner.account_status ===
                    'active'
                        ? 'border-amber-600/20 bg-amber-500/8 text-amber-800 dark:text-amber-300'
                        : 'border-emerald-600/20 bg-emerald-500/8 text-emerald-800 dark:text-emerald-300'}"
                >
                    {#if owner.account_status === 'active'}
                        <ShieldAlert class="mt-0.5 size-4 shrink-0" />
                        <p>
                            Pastikan alasan penangguhan jelas. Tindakan ini
                            dicatat pada audit platform.
                        </p>
                    {:else}
                        <ShieldCheck class="mt-0.5 size-4 shrink-0" />
                        <p>
                            Aktifkan kembali hanya setelah masalah akun
                            diselesaikan.
                        </p>
                    {/if}
                </div>

                <Form
                    action={owner.account_status === 'active'
                        ? `/platform/owners/${owner.id}/suspend`
                        : `/platform/owners/${owner.id}/activate`}
                    method="post"
                    class="space-y-4"
                >
                    {#snippet children({ errors, processing })}
                        <div class="space-y-1.5">
                            <label for="reason" class="field-label"
                                >Alasan tindakan
                                <span class="text-destructive">*</span></label
                            >
                            <textarea
                                id="reason"
                                name="reason"
                                rows={3}
                                required
                                minlength="3"
                                maxlength="1000"
                                placeholder={owner.account_status === 'active'
                                    ? 'Contoh: pelanggaran ketentuan layanan'
                                    : 'Contoh: verifikasi akun telah selesai'}
                            ></textarea>
                            {#if errors.reason}
                                <p class="text-xs font-medium text-destructive">
                                    {errors.reason}
                                </p>
                            {/if}
                        </div>
                        <label
                            class="flex items-start gap-2.5 rounded-xl border bg-muted/30 p-3 text-sm"
                        >
                            <input
                                type="checkbox"
                                name="confirmation"
                                value="1"
                                required
                                class="mt-0.5 size-4 rounded border-input"
                            />
                            <span>
                                {owner.account_status === 'active'
                                    ? 'Saya memahami pemilik tidak dapat masuk sampai akun diaktifkan kembali.'
                                    : 'Saya mengonfirmasi akun pemilik ini layak diaktifkan kembali.'}
                            </span>
                        </label>
                        {#if errors.confirmation}
                            <p class="text-xs font-medium text-destructive">
                                {errors.confirmation}
                            </p>
                        {/if}
                        <div class="flex flex-wrap justify-end gap-2">
                            <Link
                                href="/platform/owners"
                                class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                                >Batal</Link
                            >
                            <Button
                                type="submit"
                                variant={owner.account_status === 'active'
                                    ? 'destructive'
                                    : 'default'}
                                disabled={processing}
                            >
                                {processing
                                    ? 'Memproses…'
                                    : owner.account_status === 'active'
                                      ? 'Tangguhkan akun'
                                      : 'Aktifkan akun'}
                            </Button>
                        </div>
                    {/snippet}
                </Form>
            </Panel>
        </div>

        <Panel title="Informasi akun">
            <dl class="space-y-4 text-sm">
                <div>
                    <dt
                        class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                        >Nama tenant</dt
                    >
                    <dd class="mt-1 font-medium">{owner.tenant_name ?? '—'}</dd>
                </div>
                <div>
                    <dt
                        class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                        >Email</dt
                    >
                    <dd class="mt-1 flex items-center gap-2 break-all">
                        <Mail class="size-3.5 shrink-0 text-muted-foreground" />
                        {owner.email}
                    </dd>
                </div>
                <div>
                    <dt
                        class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                        >Terverifikasi</dt
                    >
                    <dd class="mt-1">
                        {owner.email_verified_at
                            ? formatDateTime(owner.email_verified_at)
                            : 'Belum terverifikasi'}
                    </dd>
                </div>
                <div>
                    <dt
                        class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                        >Akun dibuat</dt
                    >
                    <dd class="mt-1">{formatDateTime(owner.created_at)}</dd>
                </div>
            </dl>
            <div
                class="mt-5 flex items-center gap-3 rounded-xl border bg-muted/30 p-3"
            >
                <span
                    class="flex size-9 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary"
                    >{getInitials(owner.name)}</span
                >
                <div class="min-w-0 text-xs">
                    <p class="font-semibold">ID pemilik #{owner.id}</p>
                    <p class="text-muted-foreground">Akun platform KostKita</p>
                </div>
            </div>
        </Panel>
    </section>
</main>

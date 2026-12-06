<script module lang="ts">
    export const layout = {
        breadcrumbs: [{ title: 'Deposit', href: '/owner/deposits' }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import PiggyBank from '@lucide/svelte/icons/piggy-bank';
    import AppHead from '@/components/AppHead.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import Panel from '@/components/Panel.svelte';
    import StatusBadge from '@/components/StatusBadge.svelte';
    import { formatRupiah } from '@/lib/format';

    type Deposit = {
        id: number;
        required_amount_rupiah: number;
        received_rupiah: number;
        balance_rupiah: number;
        resident: {
            full_name: string;
            whatsapp_number: string;
        } | null;
        property: { name: string } | null;
        room: { code: string } | null;
        booking_id: number | null;
        tenancy_id: number | null;
        settlement_status: string | null;
    };

    let {
        deposits,
    }: {
        deposits: {
            data: Deposit[];
            links: { url: string | null; label: string; active: boolean }[];
            from: number | null;
            to: number | null;
            total: number;
        };
    } = $props();
</script>

<AppHead title="Deposit jaminan" />

<main class="page-container">
    <PageHeader
        eyebrow="Keuangan"
        title="Deposit jaminan"
        description="Deposit termasuk uang muka booking dan tetap dicatat sebagai kewajiban, bukan pendapatan sewa."
    />

    <Panel
        title="Akun deposit"
        description={`${deposits.total} akun`}
        flush
    >
        {#if deposits.data.length === 0}
            <EmptyState
                icon={PiggyBank}
                title="Belum ada akun deposit"
                description="Akun dibuat otomatis saat booking atau check-in dicatat."
            />
        {:else}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[56rem] text-left text-sm">
                    <thead
                        class="border-b bg-muted/40 text-[0.6875rem] tracking-wider text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-semibold">Penyewa</th>
                            <th class="px-5 py-3 font-semibold"
                                >Properti / kamar</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Disepakati</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Diterima</th
                            >
                            <th class="px-5 py-3 text-right font-semibold"
                                >Saldo kewajiban</th
                            >
                            <th class="px-5 py-3 font-semibold">Settlement</th>
                            <th class="px-5 py-3 text-right font-semibold"
                                >Aksi</th
                            >
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60">
                        {#each deposits.data as deposit (deposit.id)}
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold">
                                        {deposit.resident?.full_name ?? '—'}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {deposit.resident?.whatsapp_number ??
                                            ''}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium">
                                        {deposit.property?.name ?? '—'}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {deposit.room
                                            ? `Kamar ${deposit.room.code}`
                                            : '—'}
                                    </p>
                                </td>
                                <td class="tabular px-5 py-3.5 text-right">
                                    {formatRupiah(
                                        deposit.required_amount_rupiah,
                                    )}
                                </td>
                                <td class="tabular px-5 py-3.5 text-right">
                                    {formatRupiah(deposit.received_rupiah)}
                                </td>
                                <td
                                    class="tabular px-5 py-3.5 text-right font-semibold"
                                >
                                    {formatRupiah(deposit.balance_rupiah)}
                                </td>
                                <td class="px-5 py-3.5">
                                    {#if deposit.settlement_status}
                                        <StatusBadge
                                            status={deposit.settlement_status}
                                        />
                                    {:else}
                                        <span
                                            class="text-xs text-muted-foreground"
                                            >Belum diselesaikan</span
                                        >
                                    {/if}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href={`/owner/deposits/${deposit.id}`}
                                        class="text-xs font-semibold text-primary hover:underline"
                                        >Detail</Link
                                    >
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
            <Pagination paginator={deposits} noun="akun" />
        {/if}
    </Panel>
</main>

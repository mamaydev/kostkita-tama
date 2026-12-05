<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import CalendarCheck2 from '@lucide/svelte/icons/calendar-check-2';
    import CalendarClock from '@lucide/svelte/icons/calendar-clock';
    import CalendarRange from '@lucide/svelte/icons/calendar-range';
    import ChartColumn from '@lucide/svelte/icons/chart-column';
    import DoorOpen from '@lucide/svelte/icons/door-open';
    import Building2 from '@lucide/svelte/icons/building-2';
    import LayoutDashboard from '@lucide/svelte/icons/layout-dashboard';
    import PiggyBank from '@lucide/svelte/icons/piggy-bank';
    import Receipt from '@lucide/svelte/icons/receipt';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import ScrollText from '@lucide/svelte/icons/scroll-text';
    import Settings from '@lucide/svelte/icons/settings';
    import UsersRound from '@lucide/svelte/icons/users-round';
    import WalletCards from '@lucide/svelte/icons/wallet-cards';
    import Wrench from '@lucide/svelte/icons/wrench';
    import type { Snippet } from 'svelte';
    import AppLogo from '@/components/AppLogo.svelte';
    import NavMain from '@/components/NavMain.svelte';
    import NavUser from '@/components/NavUser.svelte';
    import {
        Sidebar,
        SidebarContent,
        SidebarFooter,
        SidebarHeader,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import type { NavGroup } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const user = $derived(page.props.auth.user);

    const ownerGroups: NavGroup[] = [
        {
            title: 'Ringkasan',
            items: [
                {
                    title: 'Dasbor',
                    href: '/owner',
                    icon: LayoutDashboard,
                },
            ],
        },
        {
            title: 'Operasional',
            items: [
                {
                    title: 'Ketersediaan',
                    href: '/owner/availability',
                    icon: CalendarRange,
                },
                {
                    title: 'Booking',
                    href: '/owner/bookings',
                    icon: CalendarCheck2,
                },
                {
                    title: 'Masa sewa',
                    href: '/owner/tenancies',
                    icon: CalendarClock,
                },
                {
                    title: 'Check-in langsung',
                    href: '/owner/direct-check-ins/create',
                    icon: DoorOpen,
                },
                {
                    title: 'Maintenance',
                    href: '/owner/maintenance',
                    icon: Wrench,
                },
            ],
        },
        {
            title: 'Data kost',
            items: [
                {
                    title: 'Properti',
                    href: '/owner/properties',
                    icon: Building2,
                },
                {
                    title: 'Penyewa',
                    href: '/owner/residents',
                    icon: UsersRound,
                },
            ],
        },
        {
            title: 'Keuangan',
            items: [
                {
                    title: 'Tagihan',
                    href: '/owner/invoices',
                    icon: ReceiptText,
                },
                {
                    title: 'Penerimaan',
                    href: '/owner/payments',
                    icon: WalletCards,
                },
                {
                    title: 'Deposit',
                    href: '/owner/deposits',
                    icon: PiggyBank,
                },
                {
                    title: 'Biaya',
                    href: '/owner/expenses',
                    icon: Receipt,
                },
                {
                    title: 'Laporan',
                    href: '/owner/reports',
                    icon: ChartColumn,
                },
            ],
        },
        {
            title: 'Akun',
            items: [
                {
                    title: 'Pengaturan',
                    href: '/settings/profile',
                    icon: Settings,
                },
            ],
        },
    ];

    const platformGroups: NavGroup[] = [
        {
            title: 'Ringkasan',
            items: [
                {
                    title: 'Dasbor platform',
                    href: '/platform',
                    icon: LayoutDashboard,
                },
            ],
        },
        {
            title: 'Jaringan',
            items: [
                {
                    title: 'Pemilik kost',
                    href: '/platform/owners',
                    icon: UsersRound,
                },
                {
                    title: 'Statistik',
                    href: '/platform/statistics',
                    icon: ChartColumn,
                },
            ],
        },
        {
            title: 'Pengawasan',
            items: [
                {
                    title: 'Audit & monitoring',
                    href: '/platform/audit',
                    icon: ScrollText,
                },
            ],
        },
        {
            title: 'Akun',
            items: [
                {
                    title: 'Pengaturan',
                    href: '/settings/profile',
                    icon: Settings,
                },
            ],
        },
    ];

    const groups = $derived(
        user?.role === 'super_admin' ? platformGroups : ownerGroups,
    );

    const homeHref = $derived(
        user?.role === 'super_admin' ? '/platform' : '/owner',
    );
</script>

<Sidebar collapsible="icon" variant="inset">
    <SidebarHeader class="px-2 pt-2 pb-1">
        <SidebarMenu>
            <SidebarMenuItem>
                <SidebarMenuButton size="lg" asChild>
                    {#snippet children(props)}
                        <Link {...props} href={homeHref} class={props.class}>
                            <AppLogo />
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarHeader>

    <SidebarContent class="gap-1 overflow-y-auto px-1 pt-1">
        <NavMain {groups} />
    </SidebarContent>

    <SidebarFooter
        class="border-t border-sidebar-border/60 px-2 py-2 [&_[data-sidebar=menu-button]]:hover:bg-sidebar-accent"
    >
        <NavUser />
    </SidebarFooter>
</Sidebar>
{@render children?.()}

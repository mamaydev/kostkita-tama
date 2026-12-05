<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            {
                title: 'Pengaturan',
                href: '/settings/profile',
            },
            {
                title: 'Tampilan',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import AppearanceTabs from '@/components/AppearanceTabs.svelte';
    import AppHead from '@/components/AppHead.svelte';
    import Panel from '@/components/Panel.svelte';
</script>

<AppHead title="Pengaturan tampilan" />

<Panel
    title="Tema tampilan"
    description="Pilih tema terang, gelap, atau ikuti pengaturan perangkat Anda."
>
    <AppearanceTabs />
</Panel>

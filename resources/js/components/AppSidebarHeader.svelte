<script lang="ts">
    import Breadcrumbs from '@/components/Breadcrumbs.svelte';
    import ThemeCycleButton from '@/components/ThemeCycleButton.svelte';
    import { SidebarTrigger } from '@/components/ui/sidebar';
    import type { BreadcrumbItem } from '@/types';

    let {
        breadcrumbs = [],
    }: {
        breadcrumbs?: BreadcrumbItem[];
    } = $props();

    const today = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: 'Asia/Jakarta',
    }).format(new Date());
</script>

<header
    class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-3 border-b border-border/70 bg-background/85 px-4 backdrop-blur-md md:px-6"
>
    <div class="flex min-w-0 items-center gap-2.5">
        <SidebarTrigger
            class="-ml-1 size-8 border border-transparent text-muted-foreground hover:border-border hover:bg-card"
        />
        <span class="hidden h-5 w-px bg-border sm:block"></span>
        {#if breadcrumbs && breadcrumbs.length > 0}
            <div class="min-w-0 truncate">
                <Breadcrumbs {breadcrumbs} />
            </div>
        {/if}
    </div>
    <div class="flex items-center gap-2.5">
        <span
            class="hidden text-xs font-medium text-muted-foreground lg:block"
            >{today}</span
        >
        <span class="hidden h-5 w-px bg-border lg:block"></span>
        <ThemeCycleButton />
    </div>
</header>

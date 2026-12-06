<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import {
        SidebarGroup,
        SidebarGroupLabel,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { toUrl } from '@/lib/utils';
    import type { NavGroup } from '@/types';

    let {
        groups = [],
    }: {
        groups: NavGroup[];
    } = $props();

    const url = currentUrlState();

    function isActive(href: string): boolean {
        if (href === '/owner' || href === '/platform') {
            return url.currentUrl === href;
        }

        return url.isCurrentOrParentUrl(href, url.currentUrl);
    }
</script>

{#each groups as group, index (group.title)}
    <SidebarGroup class="px-2 py-1.5">
        <SidebarGroupLabel
            class="px-2 text-[0.625rem] font-bold tracking-[0.16em] text-sidebar-foreground/45 uppercase"
        >
            {group.title}
        </SidebarGroupLabel>
        <SidebarMenu class="gap-0.5">
            {#each group.items as item (toUrl(item.href))}
                <SidebarMenuItem>
                    <SidebarMenuButton
                        asChild
                        isActive={isActive(toUrl(item.href) as string)}
                        tooltip={item.title}
                        class="relative h-9 rounded-lg data-[active=true]:bg-sidebar-accent data-[active=true]:text-white data-[active=true]:shadow-sm data-[active=true]:before:absolute data-[active=true]:before:top-1/2 data-[active=true]:before:-left-2 data-[active=true]:before:h-5 data-[active=true]:before:w-[3px] data-[active=true]:before:-translate-y-1/2 data-[active=true]:before:rounded-full data-[active=true]:before:bg-sidebar-primary data-[active=true]:before:content-['']"
                    >
                        {#snippet children(props)}
                            <Link
                                {...props}
                                href={toUrl(item.href)}
                                class={props.class}
                            >
                                {#if item.icon}
                                    <item.icon
                                        class="size-[1.05rem] shrink-0 opacity-80"
                                    />
                                {/if}
                                <span>{item.title}</span>
                            </Link>
                        {/snippet}
                    </SidebarMenuButton>
                </SidebarMenuItem>
            {/each}
        </SidebarMenu>
    </SidebarGroup>
{/each}

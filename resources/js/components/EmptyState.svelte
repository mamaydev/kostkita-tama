<script lang="ts">
    import Inbox from '@lucide/svelte/icons/inbox';
    import type { Component, Snippet, SvelteComponent } from 'svelte';

    type IconComponent =
        | Component<{ class?: string }>
        | (new (...args: any[]) => SvelteComponent<{ class?: string }>);

    let {
        icon: Icon = Inbox,
        title,
        description = '',
        children,
    }: {
        icon?: IconComponent;
        title: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<div class="flex flex-col items-center justify-center px-6 py-12 text-center">
    <div
        class="flex size-12 items-center justify-center rounded-2xl bg-primary/8 text-primary ring-1 ring-primary/10"
    >
        <Icon class="size-6" />
    </div>
    <h3 class="mt-4 text-sm font-bold text-foreground">{title}</h3>
    {#if description}
        <p class="mt-1 max-w-sm text-sm leading-6 text-muted-foreground">
            {description}
        </p>
    {/if}
    {#if children}
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
            {@render children()}
        </div>
    {/if}
</div>

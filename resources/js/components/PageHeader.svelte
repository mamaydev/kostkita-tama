<script lang="ts">
    import type { Snippet } from 'svelte';

    let {
        eyebrow = '',
        title,
        description = '',
        children,
    }: {
        eyebrow?: string;
        title: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<header
    class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between"
>
    <div class="min-w-0 space-y-1.5">
        {#if eyebrow}
            <p class="eyebrow">{eyebrow}</p>
        {/if}
        <h1
            class="text-balance text-2xl font-extrabold tracking-tight text-foreground md:text-[1.75rem] md:leading-9"
        >
            {title}
        </h1>
        {#if description}
            <p class="max-w-3xl text-sm leading-6 text-muted-foreground">
                {description}
            </p>
        {/if}
    </div>
    {#if children}
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {@render children()}
        </div>
    {/if}
</header>

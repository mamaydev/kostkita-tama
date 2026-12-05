<script lang="ts">
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        title = '',
        description = '',
        href = '',
        linkLabel = 'Lihat semua',
        flush = false,
        class: className = '',
        actions,
        children,
    }: {
        title?: string;
        description?: string;
        href?: string;
        linkLabel?: string;
        flush?: boolean;
        class?: string;
        actions?: Snippet;
        children?: Snippet;
    } = $props();
</script>

<section class={cn('surface overflow-hidden', className)}>
    {#if title || description || href || actions}
        <header
            class="flex flex-wrap items-start justify-between gap-3 border-b border-border/60 px-5 py-4"
        >
            <div class="min-w-0">
                {#if title}
                    <h2 class="text-[0.9375rem] font-bold tracking-tight">
                        {title}
                    </h2>
                {/if}
                {#if description}
                    <p class="mt-0.5 text-xs leading-5 text-muted-foreground">
                        {description}
                    </p>
                {/if}
            </div>
            <div class="flex shrink-0 items-center gap-2">
                {@render actions?.()}
                {#if href}
                    <Link
                        {href}
                        class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline"
                    >
                        {linkLabel}
                        <ArrowRight class="size-3.5" />
                    </Link>
                {/if}
            </div>
        </header>
    {/if}
    <div class={flush ? '' : 'p-5'}>
        {@render children?.()}
    </div>
</section>

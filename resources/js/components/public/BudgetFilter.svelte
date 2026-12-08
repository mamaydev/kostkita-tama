<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import {
        budgetHref,
        budgetPresets,
        isBudgetActive,
        publicFocusRing,
    } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import type { CatalogFilters } from '@/types/catalog';

    let { filters }: { filters: CatalogFilters } = $props();
</script>

<nav aria-label="Filter budget" class="flex flex-wrap gap-2">
    {#each budgetPresets as preset (preset.label)}
        {@const active = isBudgetActive(filters, preset.min, preset.max)}
        <Link
            href={budgetHref(filters, preset.min, preset.max)}
            class={cn(
                'inline-flex min-h-11 items-center rounded-full border px-4 text-sm font-bold transition',
                publicFocusRing,
                active
                    ? 'border-brand-navy bg-brand-navy text-white'
                    : 'border-brand-input bg-white/70 text-brand-navy hover:border-brand-navy hover:bg-white',
            )}
            aria-current={active ? 'true' : undefined}
        >
            {preset.label}
        </Link>
    {/each}
</nav>

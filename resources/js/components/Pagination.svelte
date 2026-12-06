<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { cn } from '@/lib/utils';

    type PaginationLink = { url: string | null; label: string; active: boolean };

    let {
        paginator,
        noun = 'data',
        class: className = '',
    }: {
        paginator: {
            links: PaginationLink[];
            from: number | null;
            to: number | null;
            total: number;
        };
        noun?: string;
        class?: string;
    } = $props();

    function cleanLabel(label: string): string {
        return label
            .replace('&laquo;', '«')
            .replace('&raquo;', '»')
            .replace('Previous', 'Sebelumnya')
            .replace('Next', 'Berikutnya');
    }
</script>

<div
    class={cn(
        'flex flex-col gap-3 border-t border-border/60 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between',
        className,
    )}
>
    <p class="text-xs text-muted-foreground">
        Menampilkan
        <span class="font-semibold text-foreground">{paginator.from ?? 0}</span
        >–<span class="font-semibold text-foreground">{paginator.to ?? 0}</span>
        dari
        <span class="font-semibold text-foreground">{paginator.total}</span>
        {noun}
    </p>
    {#if paginator.links.length > 3}
        <nav aria-label="Navigasi halaman" class="flex flex-wrap gap-1">
            {#each paginator.links as link, index (index)}
                {#if link.url}
                    <Link
                        href={link.url}
                        class={cn(
                            'inline-flex h-8 min-w-8 items-center justify-center rounded-lg border px-2.5 text-xs font-semibold transition-colors',
                            link.active
                                ? 'border-primary bg-primary text-primary-foreground shadow-sm'
                                : 'bg-card text-muted-foreground hover:bg-accent hover:text-foreground',
                        )}
                        aria-current={link.active ? 'page' : undefined}
                    >
                        {cleanLabel(link.label)}
                    </Link>
                {:else}
                    <span
                        class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border bg-muted/40 px-2.5 text-xs font-medium text-muted-foreground/60"
                    >
                        {cleanLabel(link.label)}
                    </span>
                {/if}
            {/each}
        </nav>
    {/if}
</div>

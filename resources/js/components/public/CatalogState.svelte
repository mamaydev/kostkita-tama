<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import CloudOff from '@lucide/svelte/icons/cloud-off';
    import SearchX from '@lucide/svelte/icons/search-x';
    import { publicButtonClass, publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';

    let {
        variant = 'empty',
        title,
        description,
        actionLabel,
        actionHref,
        actionExternal = false,
        onAction,
        secondaryLabel,
        secondaryHref,
        class: className = '',
    }: {
        variant?: 'empty' | 'error';
        title: string;
        description: string;
        actionLabel?: string;
        actionHref?: string;
        actionExternal?: boolean;
        onAction?: () => void;
        secondaryLabel?: string;
        secondaryHref?: string;
        class?: string;
    } = $props();

    const Icon = $derived(variant === 'error' ? CloudOff : SearchX);
</script>

<div
    class={cn(
        'flex flex-col items-center gap-4 rounded-3xl border border-brand-line bg-white px-6 py-14 text-center',
        className,
    )}
    role={variant === 'error' ? 'alert' : undefined}
>
    <span
        class={cn(
            'flex size-16 items-center justify-center rounded-2xl',
            variant === 'error'
                ? 'bg-brand-sky text-brand-deep'
                : 'bg-brand-cream text-brand-navy',
        )}
    >
        <Icon class="size-8" aria-hidden="true" />
    </span>

    <div class="space-y-1.5">
        <h2 class="text-xl font-extrabold tracking-tight text-brand-navy sm:text-2xl">
            {title}
        </h2>
        <p class="mx-auto max-w-md text-sm leading-6 font-medium text-brand-slate">
            {description}
        </p>
    </div>

    {#if actionLabel}
        <div class="mt-1 flex flex-col items-center gap-3 sm:flex-row">
            {#if onAction}
                <button
                    type="button"
                    class={publicButtonClass('primary')}
                    onclick={onAction}
                >
                    {actionLabel}
                </button>
            {:else if actionHref && actionExternal}
                <a
                    href={actionHref}
                    target="_blank"
                    rel="noopener noreferrer"
                    class={publicButtonClass('primary')}
                >
                    {actionLabel}
                </a>
            {:else if actionHref}
                <Link href={actionHref} class={publicButtonClass('primary')}>
                    {actionLabel}
                </Link>
            {/if}

            {#if secondaryLabel && secondaryHref}
                <Link
                    href={secondaryHref}
                    class={cn(
                        'inline-flex min-h-11 items-center rounded-full px-2 text-sm font-bold text-brand-navy underline-offset-4 transition-colors hover:underline',
                        publicFocusRing,
                    )}
                >
                    {secondaryLabel}
                </Link>
            {/if}
        </div>
    {/if}
</div>

<script lang="ts">
    import type { Component, Snippet, SvelteComponent } from 'svelte';
    import { cn } from '@/lib/utils';

    type IconComponent =
        | Component<{ class?: string }>
        | (new (...args: any[]) => SvelteComponent<{ class?: string }>);
    type Tone = 'primary' | 'emerald' | 'amber' | 'sky' | 'rose' | 'violet';

    let {
        label,
        value,
        hint = '',
        icon,
        tone = 'primary',
        class: className = '',
        children,
    }: {
        label: string;
        value: string | number;
        hint?: string;
        icon?: IconComponent;
        tone?: Tone;
        class?: string;
        children?: Snippet;
    } = $props();

    const toneClasses: Record<Tone, string> = {
        primary: 'bg-primary/10 text-primary ring-primary/15',
        emerald: 'bg-emerald-500/10 text-emerald-700 ring-emerald-600/15 dark:text-emerald-300',
        amber: 'bg-amber-500/12 text-amber-700 ring-amber-600/15 dark:text-amber-300',
        sky: 'bg-sky-500/10 text-sky-700 ring-sky-600/15 dark:text-sky-300',
        rose: 'bg-rose-500/10 text-rose-700 ring-rose-600/15 dark:text-rose-300',
        violet: 'bg-violet-500/10 text-violet-700 ring-violet-600/15 dark:text-violet-300',
    };
</script>

<article class={cn('surface relative overflow-hidden p-5', className)}>
    <div class="flex items-start justify-between gap-3">
        <p
            class="min-w-0 text-[0.8125rem] font-medium text-muted-foreground"
        >
            {label}
        </p>
        {#if icon}
            {@const Icon = icon}
            <span
                class={cn(
                    'flex size-10 shrink-0 items-center justify-center rounded-xl ring-1',
                    toneClasses[tone],
                )}
            >
                <Icon class="size-5" />
            </span>
        {/if}
    </div>
    <p
        class="tabular mt-2 truncate text-[1.55rem] font-extrabold tracking-tight xl:text-[1.65rem]"
    >
        {value}
    </p>
    {#if hint}
        <p class="mt-1.5 text-xs leading-5 text-muted-foreground">
            {hint}
        </p>
    {/if}
    {#if children}
        <div class="mt-3">{@render children()}</div>
    {/if}
</article>

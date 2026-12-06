<script lang="ts">
    import { statusLabel, statusTone } from '@/lib/format';
    import { cn } from '@/lib/utils';

    let {
        status,
        label,
        class: className = '',
    }: {
        status: string | null | undefined;
        label?: string;
        class?: string;
    } = $props();

    const tones = {
        success:
            'border-emerald-600/20 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
        warning:
            'border-amber-600/20 bg-amber-500/12 text-amber-700 dark:text-amber-300',
        danger: 'border-rose-600/20 bg-rose-500/10 text-rose-700 dark:text-rose-300',
        info: 'border-sky-600/20 bg-sky-500/10 text-sky-700 dark:text-sky-300',
        violet: 'border-violet-600/20 bg-violet-500/10 text-violet-700 dark:text-violet-300',
        neutral: 'border-border bg-muted/60 text-muted-foreground',
    };

    const dots = {
        success: 'bg-emerald-500',
        warning: 'bg-amber-500',
        danger: 'bg-rose-500',
        info: 'bg-sky-500',
        violet: 'bg-violet-500',
        neutral: 'bg-muted-foreground/50',
    };

    const tone = $derived(statusTone(status));
</script>

<span
    class={cn(
        'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[0.6875rem] font-semibold whitespace-nowrap',
        tones[tone],
        className,
    )}
>
    <span class={cn('size-1.5 rounded-full', dots[tone])}></span>
    {label ?? statusLabel(status)}
</span>

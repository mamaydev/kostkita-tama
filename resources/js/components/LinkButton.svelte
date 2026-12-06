<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    type Variant = 'default' | 'outline' | 'ghost' | 'secondary' | 'destructive';
    type Size = 'default' | 'sm' | 'lg' | 'icon';

    let {
        href,
        variant = 'default',
        size = 'default',
        class: className = '',
        children,
    }: {
        href: string;
        variant?: Variant;
        size?: Size;
        class?: string;
        children: Snippet;
    } = $props();

    const base =
        'inline-flex items-center justify-center gap-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background';

    const variants: Record<Variant, string> = {
        default:
            'bg-primary text-primary-foreground shadow-sm hover:bg-primary/90',
        outline:
            'border border-input bg-card text-foreground shadow-xs hover:bg-accent hover:text-accent-foreground',
        ghost: 'text-muted-foreground hover:bg-accent hover:text-foreground',
        secondary:
            'bg-secondary text-secondary-foreground shadow-xs hover:bg-secondary/80',
        destructive:
            'bg-destructive text-destructive-foreground shadow-sm hover:bg-destructive/90',
    };

    const sizes: Record<Size, string> = {
        default: 'h-9 px-4 py-2',
        sm: 'h-8 px-3 text-xs',
        lg: 'h-10 px-5',
        icon: 'size-9',
    };
</script>

<Link href={href} class={cn(base, variants[variant], sizes[size], className)}>
    {@render children()}
</Link>

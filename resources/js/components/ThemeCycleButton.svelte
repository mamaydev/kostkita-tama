<script lang="ts">
    import Monitor from '@lucide/svelte/icons/monitor';
    import Moon from '@lucide/svelte/icons/moon';
    import Sun from '@lucide/svelte/icons/sun';
    import { themeState } from '@/lib/theme.svelte';
    import type { Appearance } from '@/types';

    const { appearance, updateAppearance } = themeState();

    const order: Appearance[] = ['light', 'dark', 'system'];
    const labels: Record<Appearance, string> = {
        light: 'Tema terang',
        dark: 'Tema gelap',
        system: 'Ikuti sistem',
    };

    function cycle(): void {
        const current = order.indexOf(appearance.value);
        updateAppearance(order[(current + 1) % order.length]);
    }
</script>

<button
    type="button"
    onclick={cycle}
    class="inline-flex size-9 items-center justify-center rounded-lg border bg-card text-muted-foreground shadow-xs transition-colors hover:bg-accent hover:text-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
    aria-label={labels[appearance.value]}
    title={labels[appearance.value]}
>
    {#if appearance.value === 'light'}
        <Sun class="size-4" />
    {:else if appearance.value === 'dark'}
        <Moon class="size-4" />
    {:else}
        <Monitor class="size-4" />
    {/if}
</button>

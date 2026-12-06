<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        label,
        htmlFor = '',
        hint = '',
        error = '',
        required = false,
        class: className = '',
        children,
    }: {
        label: string;
        htmlFor?: string;
        hint?: string;
        error?: string;
        required?: boolean;
        class?: string;
        children: Snippet;
    } = $props();
</script>

<div class={cn('space-y-1.5', className)}>
    <label for={htmlFor} class="field-label">
        {label}
        {#if required}<span class="ml-0.5 text-destructive" aria-hidden="true"
                >*</span
            >{/if}
    </label>
    {@render children()}
    {#if hint}
        <p class="field-hint">{hint}</p>
    {/if}
    {#if error}
        <p class="text-xs font-medium text-destructive" role="alert">{error}</p>
    {/if}
</div>

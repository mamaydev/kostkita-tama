<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';

    const name = $derived(page.props.name ?? 'KostKita');
</script>

<div
    class="flex aspect-square size-9 shrink-0 items-center justify-center rounded-xl bg-sidebar-primary text-sidebar-primary-foreground shadow-lg shadow-black/20"
>
    <AppLogoIcon class="size-5" />
</div>
<div class="ml-2 grid flex-1 text-left leading-tight">
    <span class="truncate text-sm font-extrabold tracking-tight text-white"
        >{name}</span
    >
    <span
        class="truncate text-[0.625rem] font-semibold tracking-[0.16em] text-sidebar-foreground/60 uppercase"
        >Manajemen kost</span
    >
</div>

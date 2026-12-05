<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Building2 from '@lucide/svelte/icons/building-2';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import Wallet from '@lucide/svelte/icons/wallet';
    import type { Snippet } from 'svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { home } from '@/routes';

    let {
        title = '',
        description = '',
        children,
    }: {
        title?: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<div class="min-h-svh bg-background lg:grid lg:grid-cols-2">
    <aside
        class="relative hidden overflow-hidden bg-[#08251d] text-emerald-50 lg:flex lg:flex-col lg:justify-between lg:p-12"
    >
        <div
            class="pointer-events-none absolute -top-32 -left-24 size-96 rounded-full bg-emerald-500/20 blur-3xl"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute -right-32 -bottom-24 size-[28rem] rounded-full bg-teal-400/10 blur-3xl"
            aria-hidden="true"
        ></div>

        <Link href={home()} class="relative flex items-center gap-3">
            <span
                class="flex size-10 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/15"
            >
                <AppLogoIcon class="size-6 fill-current text-white" />
            </span>
            <span class="text-lg font-extrabold tracking-tight">KostKita</span>
        </Link>

        <div class="relative max-w-md space-y-6">
            <p
                class="text-xs font-semibold tracking-[0.2em] text-emerald-300 uppercase"
            >
                Manajemen kost
            </p>
            <h2
                class="text-balance text-3xl font-extrabold tracking-tight text-white xl:text-4xl xl:leading-tight"
            >
                Properti, penyewa, dan keuangan dalam satu alur yang rapi.
            </h2>
            <p class="text-sm leading-6 text-emerald-100/70">
                KostKita membantu pemilik kost mencatat ketersediaan kamar,
                masa sewa, tagihan, deposit, dan biaya operasional tanpa
                spreadsheet terpisah.
            </p>

            <ul class="space-y-3 pt-2 text-sm text-emerald-50/90">
                <li class="flex items-start gap-3">
                    <span
                        class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-white/10"
                    >
                        <Building2 class="size-4" />
                    </span>
                    <span>Kelola properti, kamar, tipe, dan tarif.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-white/10"
                    >
                        <Wallet class="size-4" />
                    </span>
                    <span
                        >Catat tagihan, pembayaran, deposit, dan arus kas
                        aktual.</span
                    >
                </li>
                <li class="flex items-start gap-3">
                    <span
                        class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-white/10"
                    >
                        <ShieldCheck class="size-4" />
                    </span>
                    <span
                        >Data setiap pemilik dipisahkan dan perubahan penting
                        diaudit.</span
                    >
                </li>
            </ul>
        </div>

        <p class="relative text-xs text-emerald-100/50">
            Akses khusus pemilik kost dan Super Admin.
        </p>
    </aside>

    <div class="flex min-h-svh flex-col">
        <div class="flex items-center justify-between px-6 py-5 lg:justify-end">
            <Link
                href={home()}
                class="flex items-center gap-2.5 lg:hidden"
                aria-label="KostKita"
            >
                <span
                    class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground"
                >
                    <AppLogoIcon class="size-5 fill-current" />
                </span>
                <span class="text-base font-extrabold tracking-tight"
                    >KostKita</span
                >
            </Link>
            <Link
                href={home()}
                class="text-xs font-semibold text-muted-foreground hover:text-foreground"
            >
                Kembali ke beranda
            </Link>
        </div>

        <div
            class="flex flex-1 items-center justify-center px-6 pb-12 lg:px-12"
        >
            <div class="w-full max-w-sm">
                <div class="mb-8 space-y-2">
                    <h1
                        class="text-balance text-2xl font-extrabold tracking-tight"
                    >
                        {title}
                    </h1>
                    {#if description}
                        <p class="text-sm leading-6 text-muted-foreground">
                            {description}
                        </p>
                    {/if}
                </div>
                {@render children?.()}
            </div>
        </div>
    </div>
</div>

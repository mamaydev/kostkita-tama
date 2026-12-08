<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Menu from '@lucide/svelte/icons/menu';
    import type { Snippet } from 'svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import MobileMenu from '@/components/public/MobileMenu.svelte';
    import { publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import { dashboard, homepage, login, register } from '@/routes';

    let { children }: { children?: Snippet } = $props();

    let menuOpen = $state(false);
    let menuButton = $state<HTMLButtonElement>();

    const user = $derived(page.props.auth?.user ?? null);

    const navigation = [
        { label: 'Beranda', href: '/' },
        { label: 'Cari Kost', href: '/#cari-kost' },
        { label: 'Tentang Kami', href: '/#tentang' },
    ];

    const currentUrl = $derived(new URL(page.url, 'http://localhost'));

    const activeLabel = $derived.by(() => {
        if (currentUrl.hash === '#tentang') {
            return 'Tentang Kami';
        }

        if (currentUrl.pathname.startsWith('/kost/')) {
            return 'Cari Kost';
        }

        if (currentUrl.pathname !== '/') {
            return '';
        }

        const searchState =
            ['q', 'min_price', 'max_price'].some((key) =>
                currentUrl.searchParams.has(key),
            ) || currentUrl.hash === '#cari-kost';

        return searchState ? 'Cari Kost' : 'Beranda';
    });

    function closeMenu(): void {
        menuOpen = false;
    }

    $effect(() => {
        // Publik dirancang terang; tema gelap hanya berlaku di area owner/platform.
        const root = document.documentElement;
        const hadDark = root.classList.contains('dark');
        const colorScheme = root.style.colorScheme;

        root.classList.remove('dark');
        root.style.colorScheme = 'light';

        return () => {
            root.classList.toggle('dark', hadDark);
            root.style.colorScheme = colorScheme;
        };
    });

    $effect(() => {
        // Tutup menu saat rute berubah, termasuk navigasi dari dalam menu.
        void page.url;
        menuOpen = false;
    });

    $effect(() => {
        const desktop = window.matchMedia('(min-width: 1024px)');
        const handleChange = (event: MediaQueryListEvent) => {
            if (event.matches) {
                menuOpen = false;
            }
        };

        desktop.addEventListener('change', handleChange);

        return () => desktop.removeEventListener('change', handleChange);
    });
</script>

<div
    class="min-h-screen bg-brand-cream-soft text-brand-navy selection:bg-brand-blue/40 selection:text-brand-navy"
>
    <a
        href="#main"
        class="sr-only inline-flex min-h-11 min-w-11 items-center rounded-full bg-brand-navy px-4 py-2 text-sm font-bold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60]"
    >
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-50 border-b border-brand-line bg-white/95 backdrop-blur-md">
        <div
            class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:grid lg:grid-cols-[1fr_auto_1fr]"
        >
            <Link
                href="/"
                class={cn(
                    'inline-flex min-h-11 items-center gap-2.5 justify-self-start rounded-full',
                    publicFocusRing,
                )}
                onclick={closeMenu}
            >
                <span
                    class="flex size-11 items-center justify-center rounded-xl bg-brand-blue text-white"
                >
                    <AppLogoIcon class="size-6" />
                </span>
                <span class="text-xl font-extrabold tracking-tight text-brand-navy">
                    KostKita
                </span>
            </Link>

            <nav
                class="hidden items-center gap-8 text-sm font-bold text-brand-slate lg:flex"
                aria-label="Navigasi utama"
            >
                {#each navigation as item (item.label)}
                    {@const active = activeLabel === item.label}
                    <Link
                        href={item.href}
                        class={cn(
                            'relative inline-flex min-h-11 items-center px-1 transition-colors hover:text-brand-navy',
                            active ? 'text-brand-navy' : '',
                            publicFocusRing,
                        )}
                        aria-current={active ? 'page' : undefined}
                    >
                        {item.label}
                        {#if active}
                            <span
                                class="absolute inset-x-0 bottom-0 h-0.5 rounded-full bg-brand-blue"
                            ></span>
                        {/if}
                    </Link>
                {/each}
            </nav>

            <div class="flex items-center gap-2 justify-self-end">
                <Link
                    href={homepage()}
                    class={cn(
                        'hidden min-h-11 items-center rounded-full px-3 text-sm font-bold text-brand-slate transition-colors hover:text-brand-navy lg:inline-flex',
                        publicFocusRing,
                    )}
                >
                    Untuk pemilik
                </Link>

                {#if user}
                    <Link
                        href={dashboard()}
                        class={cn(
                            'hidden min-h-11 items-center rounded-full bg-brand-blue px-5 text-sm font-extrabold text-brand-navy transition-colors hover:bg-brand-navy hover:text-white lg:inline-flex',
                            publicFocusRing,
                        )}
                    >
                        Buka dasbor
                    </Link>
                {:else}
                    <Link
                        href={login()}
                        class={cn(
                            'hidden min-h-11 items-center rounded-full border-2 border-brand-deep px-5 text-sm font-extrabold text-brand-navy transition-colors hover:bg-brand-sky lg:inline-flex',
                            publicFocusRing,
                        )}
                    >
                        Login
                    </Link>
                    <Link
                        href={register()}
                        class={cn(
                            'hidden min-h-11 items-center rounded-full bg-brand-orange px-5 text-sm font-extrabold text-brand-navy transition-colors hover:bg-brand-orange-hover lg:inline-flex',
                            publicFocusRing,
                        )}
                    >
                        Daftar
                    </Link>
                {/if}

                <button
                    bind:this={menuButton}
                    type="button"
                    class={cn(
                        'inline-flex size-11 items-center justify-center rounded-full border border-brand-input bg-white text-brand-navy transition-colors hover:bg-brand-sky lg:hidden',
                        publicFocusRing,
                    )}
                    aria-controls="public-mobile-menu"
                    aria-expanded={menuOpen}
                    onclick={() => (menuOpen = true)}
                >
                    <span class="sr-only">Buka menu</span>
                    <Menu class="size-5" aria-hidden="true" />
                </button>
            </div>
        </div>
    </header>

    <MobileMenu
        open={menuOpen}
        {navigation}
        {activeLabel}
        {user}
        trigger={menuButton}
        onClose={closeMenu}
    />

    <main id="main" tabindex="-1">
        {@render children?.()}
    </main>

    <footer class="border-t border-brand-line bg-brand-cream">
        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr]">
                <div class="max-w-sm space-y-4">
                    <Link
                        href="/"
                        class={cn(
                            'inline-flex min-h-11 items-center gap-2.5 rounded-full',
                            publicFocusRing,
                        )}
                    >
                        <span
                            class="flex size-11 items-center justify-center rounded-xl bg-brand-blue text-white"
                        >
                            <AppLogoIcon class="size-6" />
                        </span>
                        <span
                            class="text-xl font-extrabold tracking-tight text-brand-navy"
                        >
                            KostKita
                        </span>
                    </Link>
                    <p class="text-sm leading-6 text-brand-slate">
                        Temukan kost nyaman.<br />
                        Mulai cerita baru.
                    </p>
                </div>

                <div>
                    <p
                        class="text-sm font-extrabold tracking-wide text-brand-navy uppercase"
                    >
                        Jelajahi
                    </p>
                    <ul class="mt-3 space-y-1 text-sm text-brand-slate">
                        {#each navigation as item (item.label)}
                            <li>
                                <Link
                                    href={item.href}
                                    class={cn(
                                        'inline-flex min-h-11 items-center rounded-sm transition-colors hover:text-brand-navy',
                                        publicFocusRing,
                                    )}
                                >
                                    {item.label}
                                </Link>
                            </li>
                        {/each}
                    </ul>
                </div>

                <div>
                    <p
                        class="text-sm font-extrabold tracking-wide text-brand-navy uppercase"
                    >
                        Punya properti kost?
                    </p>
                    <Link
                        href={homepage()}
                        class={cn(
                            'mt-3 inline-flex min-h-11 items-center gap-1.5 rounded-sm text-sm font-bold text-brand-navy underline-offset-4 transition-colors hover:underline',
                            publicFocusRing,
                        )}
                    >
                        Kenal KostKita untuk pemilik
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                    <p class="mt-2 text-sm leading-6 text-brand-slate">
                        Kelola properti, kamar, dan ketersediaan lewat dasbor
                        pemilik.
                    </p>
                </div>
            </div>

            <div
                class="mt-10 flex flex-col gap-3 border-t border-brand-line pt-6 text-xs text-brand-slate sm:flex-row sm:items-center sm:justify-between"
            >
                <p>
                    Kontak WhatsApp tersedia pada detail kost, jika diisi oleh
                    pemilik.
                </p>
                <p>© {new Date().getFullYear()} KostKita</p>
            </div>
        </div>
    </footer>
</div>

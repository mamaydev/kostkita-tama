<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import LogIn from '@lucide/svelte/icons/log-in';
    import Menu from '@lucide/svelte/icons/menu';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import UserPlus from '@lucide/svelte/icons/user-plus';
    import X from '@lucide/svelte/icons/x';
    import type { Snippet } from 'svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { dashboard, login, register } from '@/routes';

    let { children }: { children?: Snippet } = $props();

    let menuOpen = $state(false);
    const user = $derived(page.props.auth?.user ?? null);
    const currentPath = $derived(page.url.split(/[?#]/)[0]);
    const isHome = $derived(currentPath === '/');

    const navigation = [
        { label: 'Beranda', href: '/' },
        { label: 'Cari Kost', href: '/#cari-kost' },
        { label: 'Tentang Kami', href: '/#tentang' },
    ];

    function closeMenu(): void {
        menuOpen = false;
    }
</script>

<div
    class="min-h-screen bg-brand-cream-soft text-brand-navy selection:bg-brand-blue/40 selection:text-brand-navy"
>
    <a
        href="#main-content"
        class="sr-only rounded-full bg-brand-navy px-4 py-2 text-sm font-bold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60]"
    >
        Lewati ke konten
    </a>

    <header
        class="sticky top-0 z-50 border-b border-brand-border/70 bg-white/95 backdrop-blur-md"
    >
        <div
            class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6"
        >
            <Link href="/" class="flex items-center gap-2.5" onclick={closeMenu}>
                <span
                    class="relative flex size-11 items-center justify-center rounded-2xl bg-brand-blue text-white shadow-[0_10px_24px_-12px_rgba(93,187,240,0.9)]"
                >
                    <AppLogoIcon class="size-6" />
                    <span
                        class="absolute -top-0.5 -right-0.5 size-2.5 rounded-full border-2 border-white bg-brand-orange"
                    ></span>
                </span>
                <span class="text-xl font-extrabold tracking-tight text-brand-navy"
                    >KostKita</span
                >
            </Link>

            <nav
                class="hidden items-center gap-8 text-sm font-bold text-brand-slate lg:flex"
                aria-label="Navigasi utama"
            >
                {#each navigation as item (item.label)}
                    {@const active = item.href === '/' && isHome}
                    <a
                        href={item.href}
                        class={`relative py-2 transition-colors hover:text-brand-navy ${active
                            ? 'text-brand-navy'
                            : ''}`}
                        aria-current={active ? 'page' : undefined}
                    >
                        {item.label}
                        {#if active}
                            <span
                                class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-brand-blue"
                            ></span>
                        {/if}
                    </a>
                {/each}
            </nav>

            <div class="flex items-center gap-2">
                {#if user}
                    <Link
                        href={dashboard()}
                        class="hidden h-10 items-center rounded-full bg-brand-blue px-5 text-sm font-extrabold text-brand-navy shadow-[0_10px_22px_-12px_rgba(93,187,240,1)] transition hover:bg-[#49ace4] sm:inline-flex"
                    >
                        Buka dasbor
                    </Link>
                {:else}
                    <Link
                        href={login()}
                        class="hidden h-10 items-center rounded-full border-2 border-brand-blue px-5 text-sm font-extrabold text-brand-navy transition hover:bg-brand-blue-soft sm:inline-flex"
                    >
                        Login
                    </Link>
                    <Link
                        href={register()}
                        class="hidden h-10 items-center rounded-full bg-brand-orange px-5 text-sm font-extrabold text-brand-navy shadow-[0_10px_22px_-10px_rgba(255,103,26,0.85)] transition hover:bg-[#f25a0e] sm:inline-flex"
                    >
                        Daftar
                    </Link>
                {/if}

                <a
                    href="/homepage"
                    class="hidden h-10 items-center rounded-full px-3 text-sm font-bold text-brand-slate transition hover:bg-brand-blue-soft hover:text-brand-navy xl:inline-flex"
                >
                    Untuk pemilik
                </a>

                <button
                    type="button"
                    class="inline-flex size-11 items-center justify-center rounded-full border border-brand-border bg-white text-brand-navy shadow-sm transition hover:bg-brand-cream lg:hidden"
                    aria-controls="public-navigation"
                    aria-expanded={menuOpen}
                    onclick={() => (menuOpen = !menuOpen)}
                >
                    <span class="sr-only"
                        >{menuOpen ? 'Tutup menu' : 'Buka menu'}</span
                    >
                    {#if menuOpen}
                        <X class="size-5" />
                    {:else}
                        <Menu class="size-5" />
                    {/if}
                </button>
            </div>
        </div>

        {#if menuOpen}
            <nav
                id="public-navigation"
                class="border-t border-brand-border/70 bg-white px-4 py-4 shadow-xl lg:hidden"
                aria-label="Navigasi publik"
            >
                <div class="mx-auto flex w-full max-w-7xl flex-col gap-1">
                    {#each navigation as item (item.label)}
                        <a
                            href={item.href}
                            class="rounded-2xl px-4 py-3 text-sm font-bold text-brand-navy hover:bg-brand-cream-soft"
                            onclick={closeMenu}
                        >
                            {item.label}
                        </a>
                    {/each}

                    <div class="my-2 border-t border-brand-border/70"></div>

                    {#if user}
                        <Link
                            href={dashboard()}
                            class="rounded-2xl bg-brand-blue px-4 py-3 text-center text-sm font-extrabold text-brand-navy"
                            onclick={closeMenu}
                        >
                            Buka dasbor
                        </Link>
                    {:else}
                        <Link
                            href={login()}
                            class="inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-brand-blue px-4 py-3 text-sm font-extrabold text-brand-navy"
                            onclick={closeMenu}
                        >
                            <LogIn class="size-4" />
                            Login
                        </Link>
                        <Link
                            href={register()}
                            class="mt-1 inline-flex items-center justify-center gap-2 rounded-2xl bg-brand-orange px-4 py-3 text-sm font-extrabold text-brand-navy"
                            onclick={closeMenu}
                        >
                            <UserPlus class="size-4" />
                            Daftar
                        </Link>
                    {/if}

                    <a
                        href="/homepage"
                        class="mt-2 rounded-2xl px-4 py-3 text-center text-sm font-bold text-brand-slate hover:bg-brand-cream-soft"
                        onclick={closeMenu}
                    >
                        Untuk pemilik kost
                    </a>
                </div>
            </nav>
        {/if}
    </header>

    <main id="main-content">
        {@render children?.()}
    </main>

    <footer class="border-t border-brand-border bg-brand-cream">
        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6">
            <div
                class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.2fr]"
            >
                <div class="max-w-sm space-y-4">
                    <Link href="/" class="flex items-center gap-2.5">
                        <span
                            class="flex size-11 items-center justify-center rounded-2xl bg-brand-blue text-white"
                        >
                            <AppLogoIcon class="size-6" />
                        </span>
                        <span
                            class="text-xl font-extrabold tracking-tight text-brand-navy"
                            >KostKita</span
                        >
                    </Link>
                    <p class="text-sm leading-6 text-brand-slate">
                        Platform pencarian dan penyewaan kost yang membantu
                        menemukan tempat tinggal nyaman, aman, dan sesuai
                        kebutuhanmu.
                    </p>
                </div>

                <div>
                    <p
                        class="text-sm font-extrabold tracking-wide text-brand-navy uppercase"
                    >
                        Navigasi
                    </p>
                    <ul class="mt-4 space-y-2.5 text-sm text-brand-slate">
                        {#each navigation as item (item.label)}
                            <li>
                                <a
                                    href={item.href}
                                    class="transition hover:text-brand-orange"
                                    >{item.label}</a
                                >
                            </li>
                        {/each}
                    </ul>
                </div>

                <div>
                    <p
                        class="text-sm font-extrabold tracking-wide text-brand-navy uppercase"
                    >
                        Untuk Pemilik
                    </p>
                    <ul class="mt-4 space-y-2.5 text-sm text-brand-slate">
                        <li>
                            <a
                                href="/homepage"
                                class="transition hover:text-brand-orange"
                                >Kelola properti kost</a
                            >
                        </li>
                        <li>
                            <Link
                                href={login()}
                                class="transition hover:text-brand-orange"
                                >Masuk ke akun</Link
                            >
                        </li>
                        <li>
                            <Link
                                href={register()}
                                class="transition hover:text-brand-orange"
                                >Daftar sebagai pemilik</Link
                            >
                        </li>
                    </ul>
                </div>

                <div>
                    <p
                        class="text-sm font-extrabold tracking-wide text-brand-navy uppercase"
                    >
                        Kontak
                    </p>
                    <div class="mt-4 space-y-3 text-sm leading-6 text-brand-slate">
                        <p class="flex items-start gap-2">
                            <MessageCircle
                                class="mt-0.5 size-4 shrink-0 text-brand-orange"
                            />
                            <span
                                >Hubungi pemilik langsung melalui tombol
                                WhatsApp di halaman detail kost.</span
                            >
                        </p>
                        <p
                            class="rounded-2xl border border-brand-border/80 bg-white/60 px-4 py-3 text-xs font-semibold text-brand-slate"
                        >
                            Ketersediaan kamar dihitung setiap hari pada zona
                            waktu Asia/Jakarta.
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="mt-10 flex flex-col gap-3 border-t border-brand-border/80 pt-6 text-sm text-brand-slate sm:flex-row sm:items-center sm:justify-between"
            >
                <p>© {new Date().getFullYear()} KostKita. Semua hak dilindungi.</p>
                <p class="font-bold text-brand-navy">
                    Temukan Kost Nyaman, Mulai Cerita Baru.
                </p>
            </div>
        </div>
    </footer>
</div>

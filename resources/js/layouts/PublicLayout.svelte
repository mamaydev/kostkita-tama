<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import Menu from '@lucide/svelte/icons/menu';
    import X from '@lucide/svelte/icons/x';
    import type { Snippet } from 'svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { dashboard, login, register } from '@/routes';

    let { children }: { children?: Snippet } = $props();

    let menuOpen = $state(false);
    const user = $derived(page.props.auth?.user ?? null);

    function closeMenu(): void {
        menuOpen = false;
    }
</script>

<div class="min-h-screen bg-background">
    <header
        class="sticky top-0 z-50 border-b border-border/60 bg-background/90 backdrop-blur-md"
    >
        <div
            class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-4 sm:px-6"
        >
            <Link
                href="/"
                class="flex items-center gap-2.5"
                onclick={closeMenu}
            >
                <span
                    class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-sm"
                >
                    <AppLogoIcon class="size-5 fill-current" />
                </span>
                <span class="text-base font-extrabold tracking-tight"
                    >KostKita</span
                >
            </Link>

            <div class="flex items-center gap-2">
                <Link
                    href="/homepage"
                    class="hidden h-9 items-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground sm:inline-flex"
                    onclick={closeMenu}
                >
                    Untuk pemilik
                </Link>

                <button
                    type="button"
                    class="inline-flex size-10 items-center justify-center rounded-lg border border-border/60 bg-card text-foreground shadow-xs hover:bg-accent"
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
                class="absolute inset-x-0 top-full border-b border-border/60 bg-background shadow-lg"
                aria-label="Navigasi publik"
            >
                <div
                    class="mx-auto flex w-full max-w-6xl flex-col gap-1 px-4 py-3 sm:px-6"
                >
                    <Link
                        href="/"
                        class="rounded-lg px-3 py-2.5 text-sm font-semibold text-foreground hover:bg-accent"
                        onclick={closeMenu}
                    >
                        Cari kost
                    </Link>

                    {#if user}
                        <Link
                            href={dashboard()}
                            class="rounded-lg px-3 py-2.5 text-sm font-semibold text-foreground hover:bg-accent"
                            onclick={closeMenu}
                        >
                            Buka dasbor
                        </Link>
                    {:else}
                        <Link
                            href={login()}
                            class="rounded-lg px-3 py-2.5 text-sm font-semibold text-foreground hover:bg-accent"
                            onclick={closeMenu}
                        >
                            Masuk
                        </Link>
                        <Link
                            href={register()}
                            class="rounded-lg px-3 py-2.5 text-sm font-semibold text-foreground hover:bg-accent"
                            onclick={closeMenu}
                        >
                            Daftar sebagai pemilik
                        </Link>
                    {/if}

                    <div class="my-1 border-t border-border/60"></div>

                    <Link
                        href="/homepage"
                        class="rounded-lg px-3 py-2.5 text-sm font-semibold text-foreground hover:bg-accent"
                        onclick={closeMenu}
                    >
                        Untuk pemilik kost
                    </Link>
                </div>
            </nav>
        {/if}
    </header>

    <main>
        {@render children?.()}
    </main>

    <footer class="border-t border-border/60 bg-muted/20">
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-8 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-6"
        >
            <p>KostKita — katalog kost dengan kamar yang tersedia hari ini.</p>
            <div class="flex items-center gap-4">
                <Link href="/" class="hover:text-foreground">Cari kost</Link>
                <Link href="/homepage" class="hover:text-foreground"
                    >Untuk pemilik</Link
                >
            </div>
        </div>
    </footer>
</div>

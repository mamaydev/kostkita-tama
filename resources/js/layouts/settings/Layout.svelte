<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { toUrl } from '@/lib/utils';
    import { edit as editAppearance } from '@/routes/appearance';
    import { edit as editProfile } from '@/routes/profile';
    import { edit as editSecurity } from '@/routes/security';
    import type { NavItem } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const sidebarNavItems: NavItem[] = [
        {
            title: 'Profil',
            href: editProfile(),
        },
        {
            title: 'Keamanan',
            href: editSecurity(),
        },
        {
            title: 'Tampilan',
            href: editAppearance(),
        },
    ];

    const url = currentUrlState();
</script>

<main class="page-container max-w-5xl">
    <PageHeader
        eyebrow="Akun"
        title="Pengaturan"
        description="Kelola profil, kata sandi, dan preferensi tampilan akun Anda."
    />

    <div class="flex flex-col gap-6 lg:flex-row lg:gap-10">
        <aside class="w-full lg:w-48 lg:shrink-0">
            <nav
                class="flex gap-1 overflow-x-auto lg:flex-col"
                aria-label="Navigasi pengaturan"
            >
                {#each sidebarNavItems as item (toUrl(item.href))}
                    {@const active = url.isCurrentUrl(
                        item.href,
                        url.currentUrl,
                    )}
                    <Link
                        href={toUrl(item.href)}
                        class={`inline-flex h-9 shrink-0 items-center rounded-lg px-3 text-sm font-semibold transition-colors ${active
                            ? 'bg-primary/10 text-primary'
                            : 'text-muted-foreground hover:bg-accent hover:text-foreground'}`}
                        aria-current={active ? 'page' : undefined}
                    >
                        {item.title}
                    </Link>
                {/each}
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            {@render children?.()}
        </div>
    </div>
</main>

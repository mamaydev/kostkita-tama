<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import X from '@lucide/svelte/icons/x';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import { dashboard, homepage, login, register } from '@/routes';
    import type { User } from '@/types/auth';

    type NavigationItem = {
        label: string;
        href: string;
    };

    let {
        open = false,
        navigation = [],
        activeLabel = '',
        user = null,
        trigger = null,
        onClose,
    }: {
        open?: boolean;
        navigation?: NavigationItem[];
        activeLabel?: string;
        user?: User | null;
        trigger?: HTMLButtonElement | null;
        onClose: () => void;
    } = $props();

    let dialog = $state<HTMLDialogElement>();
    let closeButton = $state<HTMLButtonElement>();
    let skipFocusRestore = false;

    $effect(() => {
        const element = dialog;

        if (!element) {
            return;
        }

        if (open && !element.open) {
            element.showModal();
            closeButton?.focus();
        } else if (!open && element.open) {
            element.close();
        }
    });

    $effect(() => {
        if (!open) {
            return;
        }

        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';

        return () => {
            document.body.style.overflow = previousOverflow;
        };
    });

    function handleClose(): void {
        onClose();

        if (!skipFocusRestore) {
            trigger?.focus();
        }

        skipFocusRestore = false;
    }

    function handleNavigate(): void {
        skipFocusRestore = true;
        onClose();
    }

    function trapFocus(event: KeyboardEvent): void {
        if (event.key !== 'Tab' || !dialog) {
            return;
        }

        const focusables = Array.from(
            dialog.querySelectorAll<HTMLElement>(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
            ),
        ).filter((element) => element.getClientRects().length > 0);

        if (focusables.length === 0) {
            return;
        }

        const first = focusables[0];
        const last = focusables[focusables.length - 1];

        if (
            event.shiftKey &&
            (document.activeElement === first ||
                document.activeElement === dialog)
        ) {
            event.preventDefault();
            last.focus();
        } else if (
            !event.shiftKey &&
            document.activeElement === last
        ) {
            event.preventDefault();
            first.focus();
        }
    }

    function itemClass(label: string): string {
        return cn(
            'flex min-h-14 items-center rounded-2xl px-5 text-base font-bold transition-colors',
            publicFocusRing,
            activeLabel === label
                ? 'bg-brand-blue text-brand-navy'
                : 'bg-brand-sky text-brand-navy hover:bg-brand-line',
        );
    }
</script>

<dialog
    id="public-mobile-menu"
    bind:this={dialog}
    onclose={handleClose}
    onkeydown={trapFocus}
    onclick={(event) => {
        if (event.target === dialog) {
            handleClose();
        }
    }}
    aria-labelledby="public-mobile-menu-title"
    aria-modal="true"
    class="m-0 h-dvh max-h-none w-full max-w-none bg-white p-0 text-brand-navy backdrop:bg-brand-navy/40 lg:hidden"
>
    <div class="flex h-full flex-col overflow-y-auto px-4 pt-5 pb-8">
        <div class="flex items-center justify-between gap-3">
            <Link
                href="/"
                onclick={handleNavigate}
                class={cn(
                    'inline-flex min-h-11 items-center gap-2.5 rounded-full',
                    publicFocusRing,
                )}
            >
                <span
                    class="flex size-10 items-center justify-center rounded-xl bg-brand-blue text-white"
                >
                    <AppLogoIcon class="size-5.5" />
                </span>
                <span class="text-xl font-extrabold tracking-tight">
                    KostKita
                </span>
            </Link>

            <button
                bind:this={closeButton}
                type="button"
                class={cn(
                    'inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-cream px-4 text-sm font-extrabold text-brand-navy transition-colors hover:bg-brand-cream-soft',
                    publicFocusRing,
                )}
                onclick={handleClose}
            >
                Tutup
                <X class="size-4" aria-hidden="true" />
            </button>
        </div>

        <h2 id="public-mobile-menu-title" class="sr-only">Menu navigasi</h2>

        <nav aria-label="Navigasi publik" class="mt-6 flex flex-col gap-3">
            {#each navigation as item (item.label)}
                <Link
                    href={item.href}
                    onclick={handleNavigate}
                    class={itemClass(item.label)}
                    aria-current={activeLabel === item.label ? 'page' : undefined}
                >
                    {item.label}
                </Link>
            {/each}

            <div class="my-1 border-t border-brand-line"></div>

            {#if user}
                <Link
                    href={dashboard()}
                    onclick={handleNavigate}
                    class={itemClass('Buka dasbor')}
                >
                    Buka dasbor
                </Link>
            {:else}
                <Link
                    href={login()}
                    onclick={handleNavigate}
                    class={itemClass('Masuk')}
                >
                    Masuk
                </Link>
                <Link
                    href={register()}
                    onclick={handleNavigate}
                    class={itemClass('Daftar')}
                >
                    Daftar
                </Link>
            {/if}

            <Link
                href={homepage()}
                onclick={handleNavigate}
                class={itemClass('Untuk pemilik')}
            >
                Untuk pemilik
            </Link>
        </nav>

        <p class="mt-8 text-sm leading-6 text-brand-slate">
            Temukan kost nyaman.<br />
            Mulai cerita baru.
        </p>
    </div>
</dialog>
